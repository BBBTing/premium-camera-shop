<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

// 檢查是否為管理員
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => '請先登入管理員帳號']);
    exit;
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => '請選擇圖片']);
    exit;
}

$file = $_FILES['image'];
$fileTmp = $file['tmp_name'];
$fileType = mime_content_type($fileTmp);
$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => '請提供產品 ID']);
    exit;
}

// 轉換為 Base64
$imageData = base64_encode(file_get_contents($fileTmp));
$imageBase64 = 'data:' . $fileType . ';base64,' . $imageData;

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("UPDATE products SET image_data = ? WHERE id = ?");
    $result = $stmt->execute([$imageBase64, $productId]);
    
    echo json_encode([
        'success' => $result,
        'message' => $result ? '圖片已儲存' : '儲存失敗'
    ]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
