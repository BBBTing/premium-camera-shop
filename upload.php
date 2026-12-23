<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    die('請先登入');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? 0;
    
    if ($product_id && isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image = file_get_contents($_FILES['image']['tmp_name']);
        $base64 = 'data:image/jpeg;base64,' . base64_encode($image);
        
        $pdo = getDB();
        $stmt = $pdo->prepare("UPDATE products SET image_data = ? WHERE id = ?");
        
        if ($stmt->execute([$base64, $product_id])) {
            $message = '✅ 圖片上傳成功！';
        } else {
            $message = '❌ 上傳失敗';
        }
    } else {
        $message = '❌ 請選擇圖片和產品';
    }
}

$pdo = getDB();
$products = $pdo->query("SELECT id, name FROM products")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>上傳圖片</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #0c0c0e; color: #fff; }
        .container { max-width: 500px; margin: 0 auto; background: #16161a; padding: 30px; border-radius: 12px; }
        select, input, button { width: 100%; padding: 10px; margin: 10px 0; background: #0c0c0e; border: 1px solid #333; color: #fff; border-radius: 6px; }
        button { background: #007aff; cursor: pointer; }
        .message { padding: 10px; margin: 10px 0; border-radius: 6px; text-align: center; }
        .success { background: #1a3a1a; color: #34c759; }
        .error { background: #3a1a1a; color: #ff453a; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📷 上傳產品圖片</h2>
        
        <?php if ($message): ?>
            <div class="message <?= strpos($message, '✅') !== false ? 'success' : 'error' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <select name="product_id" required>
                <option value="">選擇產品</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= $p['id'] ?> - <?= htmlspecialchars($p['name']) ?></option>
                <?php endforeach; ?>
            </select>
            
            <input type="file" name="image" accept="image/*" required>
            
            <button type="submit">上傳</button>
        </form>
    </div>
</body>
</html>
