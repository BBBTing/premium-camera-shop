<?php
require_once __DIR__ . '/env.php';

function getDB() {
    $host = Env::get('DB_HOST', 'localhost');
    $port = Env::get('DB_PORT', '8889');
    $dbname = Env::get('DB_NAME', 'premium_camera_shop');
    $username = Env::get('DB_USER', 'root');
    $password = Env::get('DB_PASS', 'root');
    
    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("資料庫連線失敗: " . $e->getMessage());
    }
}
?>
