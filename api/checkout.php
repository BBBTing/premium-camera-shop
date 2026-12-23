<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => '請先登入']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$cart = $data['cart'] ?? [];
$totalAmount = $data['total_amount'] ?? 0;
$paymentMethod = $data['payment_method'] ?? 'credit_card';
$pickupLocation = $data['pickup_location'] ?? '觀塘核心概念店';

if (empty($cart) || $totalAmount <= 0) {
    echo json_encode(['success' => false, 'message' => '購物車為空']);
    exit;
}

try {
    $pdo = getDB();
    $pdo->beginTransaction();
    
    // 建立訂單
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, total_amount, status, shipping_address) 
        VALUES (?, ?, 'pending', ?)
    ");
    $stmt->execute([$_SESSION['user_id'], $totalAmount, $pickupLocation]);
    $orderId = $pdo->lastInsertId();
    
    // 建立訂單項目
    $totalItems = 0;
    foreach ($cart as $item) {
        $stmt2 = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, quantity, price) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt2->execute([$orderId, $item['id'], $item['quantity'], $item['price']]);
        
        // 更新庫存
        $stmt3 = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $stmt3->execute([$item['quantity'], $item['id']]);
        
        $totalItems += $item['quantity'];
    }
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'order_id' => $orderId,
        'total_items' => $totalItems,
        'total_amount' => $totalAmount
    ]);
    
} catch(PDOException $e) {
    $pdo->rollBack();
    echo json_encode([
        'success' => false,
        'message' => '訂單建立失敗：' . $e->getMessage()
    ]);
}
?>
