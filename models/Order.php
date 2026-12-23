<?php
class Order {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // 建立訂單
    public function create($userId, $items, $totalAmount) {
        try {
            $this->pdo->beginTransaction();
            
            // 建立訂單
            $stmt = $this->pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'Pending')");
            $stmt->execute([$userId, $totalAmount]);
            $orderId = $this->pdo->lastInsertId();
            
            // 建立訂單項目
            foreach ($items as $item) {
                $stmt2 = $this->pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt2->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
                
                // 更新庫存
                $stmt3 = $this->pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt3->execute([$item['quantity'], $item['product_id']]);
            }
            
            $this->pdo->commit();
            return ['success' => true, 'order_id' => $orderId];
        } catch(Exception $e) {
            $this->pdo->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    // 獲取使用者的訂單
    public function getUserOrders($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($orders as &$order) {
            $stmt2 = $this->pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
            $stmt2->execute([$order['id']]);
            $order['items'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        }
        
        return $orders;
    }
    
    // 獲取所有訂單（管理員用）
    public function getAllOrders() {
        $stmt = $this->pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // 更新訂單狀態
    public function updateStatus($orderId, $status) {
        $stmt = $this->pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $orderId]);
    }
}
?>
