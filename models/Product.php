<?php
class Product {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function getAll() {
        $stmt = $this->pdo->query("SELECT id, name, brand, category, price, stock, image_url, description, created_at FROM products ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT id, name, brand, category, price, stock, image_url, description, created_at FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getImageById($id) {
        $stmt = $this->pdo->prepare("SELECT image_data, image_url FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            // 優先返回 image_data（Base64）
            if (!empty($result['image_data'])) {
                return $result['image_data'];
            }
            // 其次返回 image_url
            if (!empty($result['image_url'])) {
                return $result['image_url'];
            }
        }
        return null;
    }
}
?>
