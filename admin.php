<?php
session_start();

// 檢查是否為管理員
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
// 💡 核心修改：將 'sales_report'（銷售報告）正式加入後台路由白名單
$allowed_pages = ['dashboard', 'orders', 'new_product', 'customers', 'profile', 'manage_products', 'product_detail', 'sales_report', 'order_detail','customer_detail'];
if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LENS & BODY - 員工管理系統</title>
    <link rel="stylesheet" href="views/admin/admin_style.css">
</head>
<body>

<header class="top-navbar">
    <a href="admin.php?page=dashboard" class="logo">LENS & BODY <span>• 員工管理系統</span></a>
    

    <div class="admin-profile">
        <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'] ?? $_SESSION['username'], 0, 1)) ?></div>
        <a href="admin.php?page=profile" class="admin-name" style="text-decoration: none; color: #e5e5ea; transition: color 0.2s ease;" onmouseover="this.style.color='var(--accent-blue)'" onmouseout="this.style.color='#e5e5ea'">
            <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?>
        </a>
    </div>
</header>

<div class="dashboard-wrapper">
    <aside class="sidebar">
        <nav>
            <ul>
                <li class="<?= $page == 'dashboard' ? 'active' : '' ?>"><a href="admin.php?page=dashboard">📊 控制台概覽</a></li>
                <li class="<?= $page == 'orders' ? 'active' : '' ?>"><a href="admin.php?page=orders">📦 訂單管理系統</a></li>
                <li class="<?= $page == 'new_product' ? 'active' : '' ?>"><a href="admin.php?page=new_product">📷 相機產品上架</a></li>
                <li class="<?= $page == 'manage_products' ? 'active' : '' ?>"><a href="admin.php?page=manage_products">🏷️ 管理現時商品</a></li>
                <li class="<?= $page == 'sales_report' ? 'active' : '' ?>"><a href="admin.php?page=sales_report">📈 銷售數據報告</a></li>
                <li class="<?= $page == 'customers' ? 'active' : '' ?>"><a href="admin.php?page=customers">👥 顧客資料清單</a></li>
                <li class="logout"><a href="views/logout.php">🚪 安全登出</a></li>
            </ul>
        </nav>
    </aside>
    
    <main class="main-content">
        <div id="page-content">
            <?php include_once "views/admin/admin_{$page}.php"; ?>
        </div>
    </main>
</div>

<footer class="admin-footer">
    <p>&copy; 2026 LENS & BODY Premium Camera Store. All Rights Reserved.</p>
</footer>

<script>
document.getElementById('searchInput')?.addEventListener('keyup', function(e) {
    const keyword = e.target.value.toLowerCase();
    const currentPage = '<?= $page ?>';
    
    if (currentPage === 'orders') {
        document.querySelectorAll('#orders-table tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
        });
    } else if (currentPage === 'customers') {
        document.querySelectorAll('#customers-table tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
        });
    } else if (currentPage === 'products') {
        document.querySelectorAll('#products-table tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
        });
    } else if (currentPage === 'manage_products') {
        document.querySelectorAll('#products-table tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
        });
    }
});
</script>
</body>
</html>