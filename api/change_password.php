<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

// 檢查是否登入
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => '請先登入']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$oldPassword = $data['old_password'] ?? '';
$newPassword = $data['new_password'] ?? '';

if (empty($oldPassword) || empty($newPassword)) {
    echo json_encode(['success' => false, 'message' => '請填寫所有欄位']);
    exit;
}

if (strlen($newPassword) < 6) {
    echo json_encode(['success' => false, 'message' => '新密碼長度至少 6 位']);
    exit;
}

try {
    $pdo = getDB();
    
    // 獲取使用者目前密碼
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => '使用者不存在']);
        exit;
    }
    
    // 驗證舊密碼
    if (!password_verify($oldPassword, $user['password'])) {
        echo json_encode(['success' => false, 'message' => '舊密碼錯誤']);
        exit;
    }
    
    // 更新新密碼
    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $result = $stmt->execute([$newHash, $_SESSION['user_id']]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => '密碼已成功變更']);
    } else {
        echo json_encode(['success' => false, 'message' => '密碼變更失敗']);
    }
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => '資料庫錯誤：' . $e->getMessage()]);
}
?>
