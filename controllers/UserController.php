<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $userModel;
    
    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }
    
    // 處理登入
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->userModel->login($_POST['username'], $_POST['password']);
            if ($result['success']) {
                session_start();
                $_SESSION['user'] = $result['user'];
                header('Location: /main.php?page=home');
            } else {
                $error = $result['message'];
                include 'views/login.php';
            }
        } else {
            include 'views/login.php';
        }
    }
    
    // 處理登出
    public function logout() {
        session_start();
        session_destroy();
        header('Location: /login.php');
    }
    
    // 處理註冊
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->userModel->register($_POST);
            if ($result['success']) {
                header('Location: /login.php?registered=1');
            } else {
                $error = $result['message'];
                include 'views/client/client_register.php';
            }
        } else {
            include 'views/client/client_register.php';
        }
    }
    
    // API: 註冊 (JSON)
    public function apiRegister() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $this->userModel->register($data);
        echo json_encode($result);
    }
    
    // API: 登入 (JSON)
    public function apiLogin() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $this->userModel->login($data['username'], $data['password']);
        if ($result['success']) {
            session_start();
            $_SESSION['user'] = $result['user'];
        }
        echo json_encode($result);
    }
}
?>
