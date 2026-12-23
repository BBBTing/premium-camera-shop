<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => '無權限']);
    exit;
}

try {
    $pdo = getDB();
    
    // 待處理訂單數量
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
    $pendingOrders = $stmt->fetchColumn();
    
    // 今日營業額
    $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE DATE(created_at) = CURDATE()");
    $todayRevenue = $stmt->fetchColumn();
    
    // 低庫存商品（小於 10 件）
    $stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE stock < 10");
    $lowStock = $stmt->fetchColumn();
    
    echo json_encode([
        'success' => true,
        'pending_orders' => $pendingOrders,
        'today_revenue' => $todayRevenue,
        'low_stock_count' => $lowStock
    ]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
