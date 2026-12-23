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

$full_name = $data['full_name'] ?? '';
$phone = $data['phone'] ?? '';
$shipping_address = $data['shipping_address'] ?? '';

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        UPDATE users 
        SET full_name = ?, phone = ?, shipping_address = ? 
        WHERE id = ?
    ");
    $result = $stmt->execute([$full_name, $phone, $shipping_address, $_SESSION['user_id']]);
    
    if ($result) {
        // 更新 Session 中的名稱
        $_SESSION['full_name'] = $full_name;
        
        echo json_encode([
            'success' => true,
            'message' => '個人資料已更新'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => '更新失敗'
        ]);
    }
} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => '資料庫錯誤：' . $e->getMessage()
    ]);
}
?>
