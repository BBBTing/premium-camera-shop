<?php
// 檢查 session 是否已啟動
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 獲取付款結果參數
$status = isset($_GET['status']) ? $_GET['status'] : '';
$txId = isset($_GET['tx']) ? $_GET['tx'] : '';
$reason = isset($_GET['reason']) ? $_GET['reason'] : '';

// 如果是成功狀態，清除購物車相關的 session 資料
if ($status === 'success' && !empty($txId)) {
    unset($_SESSION['checkout_cart']);
    unset($_SESSION['checkout_total']);
    unset($_SESSION['payment_total']);
    unset($_SESSION['pickup_location']);
}
?>

<link rel="stylesheet" href="views/client_style.css">

<div id="result-wrapper" class="result-wrapper">
    
    <div id="view-success" class="result-view" style="display: <?= $status === 'success' ? 'block' : 'none' ?>;">
        <div class="result-icon success-icon">✓</div>
        
        <h1 class="result-title">交易已順利完成</h1>
        <p class="result-subtitle">授權成功！系統已為您安全建立訂單</p>
        
        <div class="result-info">
            <span class="info-label">🏪 訂單資訊：</span>
            <p class="info-content">
                <strong>訂單編號：</strong> <?= htmlspecialchars($txId) ?><br>
                <strong>訂單狀態：</strong> <span class="status-success">付款完成</span><br>
                <strong>取貨方式：</strong> 門市自取<br>
                <strong>預計可取貨時間：</strong> 2-3 個工作天
            </p>
        </div>
        
        <div class="result-actions">
            <a href="main.php?page=home" class="btn-result btn-primary">繼續購物</a>
            <a href="main.php?page=orders_list" class="btn-result btn-secondary">查看訂單</a>
        </div>
    </div>

    <div id="view-declined" class="result-view" style="display: <?= $status === 'declined' ? 'block' : 'none' ?>;">
        <div class="result-icon declined-icon">✕</div>
        
        <h1 class="result-title">交易授權失敗</h1>
        <p class="result-subtitle error">付款未能成功處理</p>
        
        <div class="result-info error-info">
            <span class="info-label error">❌ 失敗原因：</span>
            <p class="info-content" id="declined-reason-text">
                <?php 
                if ($reason === 'insufficient_funds') {
                    echo '您的信用卡可用餘額不足，請更換其他卡片支付。';
                } else {
                    echo '付款授權被拒絕，請確認卡片資訊是否正確。';
                }
                ?>
            </p>
        </div>
        
        <div class="result-actions">
            <a href="main.php?page=credit_card_api" class="btn-result btn-primary">重新付款</a>
            <a href="main.php?page=cart" class="btn-result btn-secondary">返回購物車</a>
        </div>
    </div>

    <div id="view-pending" class="result-view" style="display: <?= (!$status && !$txId) ? 'block' : 'none' ?>;">
        <div class="result-icon pending-icon">⏳</div>
        
        <h1 class="result-title">等待付款確認</h1>
        <p class="result-subtitle warning">訂單已建立，等待付款授權</p>
        
        <div class="result-actions">
            <a href="main.php?page=cart" class="btn-result btn-secondary">返回購物車</a>
            <a href="main.php?page=home" class="btn-result btn-primary">繼續購物</a>
        </div>
    </div>
</div>

<script>
<?php if ($status === 'success'): ?>
localStorage.removeItem('cart');
<?php endif; ?>
</script>
