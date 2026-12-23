<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    private $productModel;
    
    public function __construct($pdo) {
        $this->productModel = new Product($pdo);
    }
    
    // API: 獲取所有產品
    public function apiIndex() {
        $products = $this->productModel->getAll();
        echo json_encode($products);
    }
    
    // API: 獲取單一產品
    public function apiShow($id) {
        $product = $this->productModel->getById($id);
        if ($product) {
            echo json_encode($product);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
    }
    
    // API: 獲取產品圖片（直接輸出圖片內容）
    public function apiGetImage($id) {
        $imageData = $this->productModel->getImageById($id);
        
        if ($imageData) {
            // 判斷圖片類型
            if (strpos($imageData, 'data:image') === 0) {
                // 已經是 Base64 格式，輸出為圖片
                header('Content-Type: image/jpeg');
                $base64 = explode(',', $imageData);
                echo base64_decode($base64[1]);
            } else {
                // 是 URL，重定向
                header('Location: ' . $imageData);
            }
        } else {
            // 沒有圖片，返回預設圖片
            header('Content-Type: image/jpeg');
            echo file_get_contents(__DIR__ . '/../assets/images/placeholder.jpg');
        }
    }
}
?>
