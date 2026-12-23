<?php
header('Content-Type: application/json; charset=UTF-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Google\Client as Google_Client; // 💡 確保有這一行！

// 100% 同步你原本常規登入 API 的安全密鑰設定
define('JWT_SECRET', Env::get('JWT_SECRET', 'your-super-secret-key-2026'));
define('JWT_ALGO', Env::get('JWT_ALGO', 'HS256'));
define('JWT_EXPIRE', Env::get('JWT_EXPIRE', 3600 * 24 * 7));

try {
    $pdo = getDB();
    
    // 接收前端丟過來的 JSON 資料
    $data = json_decode(file_get_contents('php://input'), true);
    $google_token = $data['token'] ?? '';

    if (empty($google_token)) {
        throw new Exception('Google token required');
    }

    // 透過你系統的 Env 類別讀取 Google 用戶端 ID
    $google_client_id = Env::get('GOOGLE_CLIENT_ID');
    
    if (empty($google_client_id)) {
        throw new Exception('Backend Env::get("GOOGLE_CLIENT_ID") 失敗，請檢查 .env 設定');
    }

    // 呼叫 Google 官方 SDK 驗證前端傳來的 Token
    $client = new Google_Client(['client_id' => $google_client_id]);
    $payload = $client->verifyIdToken($google_token);
    
    if (!$payload) {
        throw new Exception('Invalid Google token');
    }

    // 驗證通過，自 Token 中解出用戶的 Email 與 姓名
    $email = $payload['email'];
    $name = $payload['name']; 

    // 查詢資料庫，確認該 Email 是否曾註冊過
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // 如果資料庫沒有這個 Email，代表是新用戶，啟動「自動註冊」機制
    if (!$user) {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, NULL, ?, 'user')");
        
        // 切割 Email 前綴作為預設的 username
        $default_username = explode('@', $email)[0]; 
        $stmt->execute([$default_username, $email, $name]);
        
        // 註冊成功後，重新將該用戶資料完整撈出
        $user_id = $pdo->lastInsertId();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // 封裝與常規登入完全一致的 JWT Payload
    $jwt_payload = [
        'iat' => time(),
        'exp' => time() + JWT_EXPIRE,
        'user_id' => $user['id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'full_name' => $user['full_name'],
        'role' => $user['role']
    ];
    
    // 簽署核發系統專屬的 JWT Token
    $jwt = JWT::encode($jwt_payload, JWT_SECRET, JWT_ALGO);
    
    // 回傳給前端，欄位格式與你原本的常規登入 API 100% 相同
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'token' => $jwt,
        'user' => [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'full_name' => $user['full_name'],
            'role' => $user['role']
        ]
    ]);
    exit;

} catch (Exception $e) {
    // 遇錯時回傳失敗 JSON
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
    exit;
}