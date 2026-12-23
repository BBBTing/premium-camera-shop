<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

$pdo = getDB();
$data = json_decode(file_get_contents('php://input'), true);

$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';
$email = trim($data['email'] ?? '');
$full_name = trim($data['full_name'] ?? '');

if (empty($username) || empty($password) || empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Username, password and email required']);
    exit;
}

// 檢查是否存在
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->execute([$username, $email]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Username or email already exists']);
    exit;
}

// 註冊新用戶
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, 'customer')");
$result = $stmt->execute([$username, $hashedPassword, $email, $full_name]);

echo json_encode([
    'success' => $result,
    'message' => $result ? 'Registration successful' : 'Registration failed',
    'user_id' => $result ? $pdo->lastInsertId() : null
]);
?>
