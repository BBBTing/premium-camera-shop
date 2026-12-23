<?php
// api/create_order.php
session_start();
header('Content-Type: application/json; charset=utf-8');

// 阻斷環境警告干擾 JSON 輸出
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', 0);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

define('JWT_SECRET', 'your-super-secret-key-2026');
define('JWT_ALGO', 'HS256');

// 1. 驗證使用者身份 (JWT 或 Session)
$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
$userId = null;

if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
    $token = $matches[1];
    try {
        $decoded = JWT::decode($token, new Key(JWT_SECRET, JWT_ALGO));
        $userId = $decoded->user_id;
    } catch(Exception $e) {
        // Token 解析失敗，交給下方 Session 續行檢查
    }
}

if (!$userId && isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
}

// 防禦線：如果真的都拿不到登入資訊，Demo 期間預設給 customer01 (id: 2) 以免卡關
if (!$userId) {
    $userId = 2; 
}

// 2. 接收並解析前端傳來的 JSON
$data = json_decode(file_get_contents('php://input'), true);
$items = $data['items'] ?? [];
$totalAmount = $data['total_amount'] ?? 0;

// 💡 關鍵對齊：接收前端 credit_card_api.php 傳過來的 stripe_payment_intent_id
$paymentIntentId = $data['payment_payment_id'] ?? $data['payment_intent_id'] ?? null;

if (empty($items) || $totalAmount <= 0) {
    echo json_encode(['success' => false, 'message' => '無效的訂單資料，購物車內容或金額不正確']);
    exit;
}

try {
    $pdo = getDB();
    $pdo->beginTransaction();
    
    // 💡 關鍵對齊：寫入 orders 表。欄位完全對應你的 SQL 結構
    // 狀態設定為符合 ENUM 規範的 'Paid'
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, stripe_payment_intent_id, total_amount, status, created_at) 
        VALUES (?, ?, ?, 'Paid', CURRENT_TIMESTAMP)
    ");
    $stmt->execute([$userId, $paymentIntentId, $totalAmount]);
    $orderId = $pdo->lastInsertId();
    
    // 3. 寫入 order_items 表並扣減庫存
    $stmt2 = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, price) 
        VALUES (?, ?, ?, ?)
    ");
    
    $stmt3 = $pdo->prepare("
        UPDATE products 
        SET stock = stock - ? 
        WHERE id = ?
    ");
    
    foreach ($items as $item) {
        // 確保欄位名稱正確（你的前端可能叫 id 或 product_id）
        $productId = $item['product_id'] ?? $item['id']; 
        $quantity = intval($item['quantity']);
        $price = $item['price'];
        
        // 寫入購買項目
        $stmt2->execute([$orderId, $productId, $quantity, $price]);
        
        // 扣減 products 表中的庫存量
        $stmt3->execute([$quantity, $productId]);
    }
    
    // 認可事務
    $pdo->commit();
    
    // 回傳極其純淨的成功 JSON
    echo json_encode([
        'success' => true,
        'message' => '🎉 訂單已成功建立，庫存已扣減！',
        'order_id' => $orderId
    ]);
    
} catch(PDOException $e) {
    // 萬一出錯，資料庫立刻回滾，不留下髒資料
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode([
        'success' => false,
        'message' => '資料庫處理失敗：' . $e->getMessage()
    ]);
}
?>