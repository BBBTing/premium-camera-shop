<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => '無權限']);
    exit;
}

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        SELECT o.*, u.full_name as customer_name 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    $orders = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'orders' => $orders]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
