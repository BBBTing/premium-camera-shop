<?php
// 💡 強制清除所有輸出，確保只會吐出 JSON
ob_start();
error_reporting(0); 

header('Content-Type: application/json; charset=UTF-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/env.php';

// 原生 JWT 編碼函式 (不依賴任何外部套件)
function native_jwt_encode($payload, $secret) {
    $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
    $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
    $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], json_encode($payload));
    $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, $secret, true);
    $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
    return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
}

try {
    $pdo = getDB();
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data) throw new Exception('Invalid JSON input');

    $user = null;

    // A. 常規登入
    if (isset($data['username']) && isset($data['password'])) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$data['username'], $data['username']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user || !password_verify($data['password'], $user['password'])) {
            throw new Exception('帳號或密碼錯誤');
        }
    } 
    // B. Google 登入
    elseif (isset($data['token'])) {
        $ch = curl_init("https://oauth2.googleapis.com/tokeninfo?id_token=" . $data['token']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $res = curl_exec($ch);
        $payload = json_decode($res, true);
        curl_close($ch);

        if (!$payload || !isset($payload['email'])) throw new Exception('Google 驗證失敗');

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$payload['email']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $username = explode('@', $payload['email'])[0] . '_' . rand(100, 999);
            $dummy_pass = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, email, full_name, role, google_id) VALUES (?, ?, ?, ?, 'customer', ?)");
            $stmt->execute([$username, $dummy_pass, $payload['email'], $payload['name'] ?? '', $payload['sub']]);
            $user = $pdo->query("SELECT * FROM users WHERE id = " . $pdo->lastInsertId())->fetch(PDO::FETCH_ASSOC);
        }
    }

    if ($user) {
        $token = native_jwt_encode(['user_id' => $user['id'], 'role' => $user['role'], 'exp' => time() + 86400], Env::get('JWT_SECRET', 'secret'));
        ob_clean(); // 清除緩衝，確保 JSON 純淨
        echo json_encode(['success' => true, 'token' => $token, 'user' => $user]);
        exit;
    }
} catch (Throwable $e) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}