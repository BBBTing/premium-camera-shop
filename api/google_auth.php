<?php
// 啟動 Session，這非常重要，否則存不進去
session_start();

header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/env.php';

$data = json_decode(file_get_contents('php://input'), true);
$google_token = $data['token'] ?? '';

if (empty($google_token)) {
    echo json_encode(['success' => false, 'message' => '無效的 Token']);
    exit;
}

// 驗證 Google Token (改用 curl 最簡單穩定)
$client_id = Env::get('GOOGLE_CLIENT_ID');
$url = "https://oauth2.googleapis.com/tokeninfo?id_token=" . $google_token;
$response = file_get_contents($url);
$payload = json_decode($response, true);

if (!$payload || $payload['aud'] !== $client_id) {
    echo json_encode(['success' => false, 'message' => 'Google 驗證失敗']);
    exit;
}

$email = $payload['email'];
$pdo = getDB();

// 查詢用戶
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    // 自動註冊 (符合你的資料庫 NOT NULL 約束)
    $stmt = $pdo->prepare("INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, 'customer')");
    $stmt->execute([explode('@', $email)[0], password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT), $email, $payload['name'] ?? '']);
    $user = $pdo->query("SELECT * FROM users WHERE id = " . $pdo->lastInsertId())->fetch(PDO::FETCH_ASSOC);
}

// 💡 關鍵：將用戶寫入 SESSION
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

echo json_encode(['success' => true, 'user' => $user]);