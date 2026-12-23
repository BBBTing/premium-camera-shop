<?php
require_once __DIR__ . '/../models/Order.php';

class OrderController {
    private $orderModel;
    
    public function __construct($pdo) {
        $this->orderModel = new Order($pdo);
    }
    
    // 建立訂單
    public function create() {
        session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: /login.php');
            return;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $this->orderModel->create(
            $_SESSION['user']['id'],
            $data['items'],
            $data['total_amount']
        );
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }
    
    // 獲取使用者訂單
    public function userOrders() {
        session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: /login.php');
            return;
        }
        
        $orders = $this->orderModel->getUserOrders($_SESSION['user']['id']);
        header('Content-Type: application/json');
        echo json_encode($orders);
    }
    
    // 獲取所有訂單（管理員）
    public function allOrders() {
        $orders = $this->orderModel->getAllOrders();
        header('Content-Type: application/json');
        echo json_encode($orders);
    }
    
    // 更新訂單狀態
    public function updateStatus($orderId) {
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $this->orderModel->updateStatus($orderId, $data['status']);
        header('Content-Type: application/json');
        echo json_encode(['success' => $result]);
    }
}
?>
