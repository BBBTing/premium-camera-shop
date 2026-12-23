<?php
// 檢查是否登入
if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}
?>

<link rel="stylesheet" href="views/client_style.css">

<div class="profile-container admin-panel-fade">
    <div class="content-header">
        <h1>📋 歷史訂單紀錄</h1>
        <p>歡迎回來，<?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?>，以下是您的訂單記錄。</p>
    </div>

    <div class="profile-layout">
        <aside class="profile-sidebar">
            <ul class="profile-menu">
                <li><a href="main.php?page=profile">👤 個人基本資料</a></li>
                <li><a href="main.php?page=change_password">🔒 變更帳戶密碼</a></li>
                <li class="active"><a href="main.php?page=orders_list">🗂️ 歷史訂單紀錄</a></li>
            </ul>
        </aside>

        <div class="profile-main-content">
            <div class="premium-form">
                <div class="form-section-title">我的訂單清單 (Order History)</div>
                
                <div id="orders-container">
                    <div class="loading-spinner">
                        <div class="spinner"></div>
                        <p>載入中...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
async function loadOrders() {
    const container = document.getElementById('orders-container');
    
    try {
        const response = await fetch('/api/get_orders.php');
        const data = await response.json();
        
        if (data.success && data.orders && data.orders.length > 0) {
            container.innerHTML = data.orders.map(order => `
                <div class="order-card">
                    <div class="order-header">
                        <span class="order-id">訂單 #${order.id}</span>
                        <span class="order-date">${order.created_at}</span>
                        <span class="order-status status-${order.status.toLowerCase()}">${getStatusText(order.status)}</span>
                    </div>
                    <div class="order-items">
                        ${order.items ? order.items.map(item => `
                            <div class="order-item">
                                <span>${escapeHtml(item.name)} x ${item.quantity}</span>
                                <span>$${Number(item.price).toLocaleString()}</span>
                            </div>
                        `).join('') : '<div class="order-item">暫無商品資料</div>'}
                    </div>
                    <div class="order-total">
                        總計: $${Number(order.total_amount).toLocaleString()}
                    </div>
                    <div style="text-align: right;">
                        <a href="main.php?page=order_detail&id=${order.id}" class="btn-view-order">查看詳情 →</a>
                    </div>
                </div>
            `).join('');
        } else {
            container.innerHTML = `<div class="empty-orders"><p>📭 暫無訂單記錄</p><a href="main.php?page=catalog" class="btn-view-order">開始購物</a></div>`;
        }
    } catch (error) {
        container.innerHTML = `<div class="empty-orders"><p style="color: #ff453a;">❌ 載入失敗：${error.message}</p></div>`;
    }
}

function getStatusText(status) {
    const statusMap = { 'pending': '待付款', 'paid': '已付款', 'shipped': '運送中', 'completed': '已完成' };
    return statusMap[status.toLowerCase()] || status;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

loadOrders();
</script>
