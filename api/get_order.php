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

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($orderId <= 0) {
    echo json_encode(['success' => false, 'message' => '無效的訂單編號']);
    exit;
}

try {
    $pdo = getDB();
    
    // 獲取訂單（確保是用戶自己的訂單）
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$orderId, $_SESSION['user_id']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        echo json_encode(['success' => false, 'message' => '訂單不存在']);
        exit;
    }
    
    // 獲取訂單項目
    $stmt2 = $pdo->prepare("
        SELECT oi.*, p.name, p.category, p.image_url 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $stmt2->execute([$orderId]);
    $order['items'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'order' => $order
    ]);
} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => '資料庫錯誤：' . $e->getMessage()
    ]);
}
?>
