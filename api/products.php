<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../controllers/ProductController.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../controllers/OrderController.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// 獲取資料庫連線
try {
    $pdo = getDB();
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$controller = $_GET['controller'] ?? '';
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;

switch($controller) {
    case 'products':
        $ctrl = new ProductController($pdo);
        if ($action === 'all') {
            $ctrl->apiIndex();
        } elseif ($action === 'get' && $id) {
            $ctrl->apiShow($id);
        } elseif ($action === 'get_image' && $id) {
            $ctrl->apiGetImage($id);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => '無效的 API 請求']);
}
?>
