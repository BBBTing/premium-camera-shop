<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LENS & BODY | 頂級數碼相機與鏡頭專家</title>
    <link rel="stylesheet" href="views/client/client_style.css">
</head>
<body>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="top-navbar">
    <a href="main.php?page=home" class="logo">LENS & BODY <span>• Premium Camera</span></a>
    
    <nav class="client-nav">
        <ul>
            <li><a href="main.php?page=home" class="<?php echo ($page == 'home') ? 'active' : ''; ?>">首頁</a></li>
            <li><a href="main.php?page=catalog" class="<?php echo ($page == 'catalog') ? 'active' : ''; ?>">相機與鏡頭</a></li>
            
            <?php if (isset($_SESSION['username'])): ?>
                <li><a href="main.php?page=profile" class="<?php echo ($page == 'profile') ? 'active' : ''; ?>">我的帳戶</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    
    <div class="client-auth">
        <?php if (isset($_SESSION['username'])): ?>
            <span class="user-welcome" style="font-size: 14px; color: var(--text-muted); font-weight: 500;">
                📸 👤 <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>
            </span>
            <a href="main.php?page=logout" class="btn-login" style="color: #ff453a; margin-left: 15px; font-weight: 600;">登出</a>
            
        <?php else: ?>
            <a href="main.php?page=login" class="btn-login">登入 / 註冊</a>
        <?php endif; ?>
        
        <a href="main.php?page=cart" class="cart-icon" style="margin-left: 20px;">🛒 <span class="cart-count">0</span></a>
    </div>
</header>

<main class="client-content-wrapper">
