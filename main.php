<?php
session_start();
require_once 'config/db.php';

$pdo = getDB();

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

$allowed_pages = [
    'home', 'product_detail', 'cart', 'catalog','change_password','profile', 
     'orders_list', 'order_detail', 
    'register', 'order_review', 'credit_card_api', 'payment_result', 
    'login', 'logout', 'order_detail'
];

if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// 需要登入的頁面
$need_login = ['profile', 'change_password', 'orders_list', 'order_detail', 'cart'];

if (in_array($page, $need_login) && !isset($_SESSION['user_id'])) {
    header('Location: main.php?page=login');
    exit;
}

// 如果是產品詳情，從資料庫抓資料
$product = null;
if ($page === 'detail' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}

// 載入頁面
include('views/client/client_header.php');
if ($page === 'login' || $page === 'logout'){
    include('views/' . $page . '.php');
}else{
    include('views/client/client_' . $page . '.php');
}

include('views/client/client_footer.php');
?>
