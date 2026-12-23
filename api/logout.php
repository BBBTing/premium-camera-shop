<?php
session_start();
header('Content-Type: application/json');

// 清除 Session
$_SESSION = array();
session_destroy();

echo json_encode([
    'success' => true,
    'message' => '已成功登出'
]);
?>
