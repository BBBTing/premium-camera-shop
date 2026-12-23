<?php
// 檢查是否登入（session 已由 main.php 啟動）
if (!isset($_SESSION['user_id'])) {
    header('Location: main.php?page=login');
    exit;
}

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>

<link rel="stylesheet" href="views/client_style.css">

<div class="profile-container admin-panel-fade">
    <div class="content-header">
        <h1>🗂️ 訂單追蹤與詳情</h1>
        <p id="order-info">訂單編號：<span class="highlight-text">#<?= $orderId ?></span> • 載入中...</p>
    </div>

    <div class="profile-layout">
        <aside class="profile-sidebar">
            <ul class="profile-menu">
                <li><a href="main.php?page=profile">👤 個人基本資料</a></li>
                <li><a href="main.php?page=change_password">🔒 變更帳戶密碼</a></li>
                <li class="active"><a href="main.php?page=orders_list">🗂️ 歷史訂單紀錄</a></li>
            </ul>
        </aside>

        <div class="profile-main-content" id="order-content">
            <div style="text-align: center; padding: 60px;">
                <div class="spinner"></div>
                <p>載入訂單資料中...</p>
            </div>
        </div>
    </div>
</div>

<script>
const orderId = <?= $orderId ?>;

async function loadOrderDetail() {
    const container = document.getElementById('order-content');
    
    try {
        const response = await fetch(`/api/get_order.php?id=${orderId}`);
        const data = await response.json();
        
        if (data.success && data.order) {
            const order = data.order;
            const statusIndex = getStatusIndex(order.status);
            
            document.getElementById('order-info').innerHTML = `
                訂單編號：<span class="highlight-text">#${order.id}</span> • 
                下單日期：${order.created_at}
            `;
            
            container.innerHTML = `
                <div style="margin-bottom: 24px;">
                    <a href="main.php?page=orders_list" style="color: var(--text-muted); text-decoration: none;">← 返回所有訂單列表</a>
                </div>
                <div class="timeline-wrapper">
                    <div class="timeline-progress-line">
                        <div class="progress-fill" style="width: ${statusIndex * 33}%;"></div>
                    </div>
                    <div class="timeline-steps">
                        <div class="timeline-step ${statusIndex >= 0 ? 'completed' : 'locked'}">
                            <div class="step-node">✓</div>
                            <div class="step-info">
                                <span class="step-label">已建立訂單</span>
                                <p class="step-time">${order.created_at || ''}</p>
                            </div>
                        </div>
                        <div class="timeline-step ${statusIndex >= 1 ? 'completed' : (statusIndex === 0 ? 'active-step' : 'locked')}">
                            <div class="step-node">${statusIndex >= 1 ? '✓' : (statusIndex === 0 ? '●' : '📦')}</div>
                            <div class="step-info">
                                <span class="step-label">${statusIndex >= 1 ? '已付款' : (statusIndex === 0 ? '待付款' : '待付款')}</span>
                                <p class="step-time">${order.paid_at || '等待中'}</p>
                            </div>
                        </div>
                        <div class="timeline-step ${statusIndex >= 2 ? 'completed' : (statusIndex === 1 ? 'active-step' : 'locked')}">
                            <div class="step-node">${statusIndex >= 2 ? '✓' : (statusIndex === 1 ? '●' : '🚚')}</div>
                            <div class="step-info">
                                <span class="step-label">${statusIndex >= 2 ? '已出貨' : (statusIndex === 1 ? '備貨中' : '待出貨')}</span>
                                <p class="step-time">${order.shipped_at || '處理中'}</p>
                            </div>
                        </div>
                        <div class="timeline-step ${statusIndex >= 3 ? 'completed' : (statusIndex === 2 ? 'active-step' : 'locked')}">
                            <div class="step-node">${statusIndex >= 3 ? '✓' : (statusIndex === 2 ? '●' : '🏠')}</div>
                            <div class="step-info">
                                <span class="step-label">已送達</span>
                                <p class="step-time">${order.completed_at || '尚未送達'}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="premium-table-card">
                    <h3>📦 訂單商品明細</h3>
                    <table class="admin-table">
                        <thead>
                            <tr><th>商品名稱</th><th style="text-align:center;">數量</th><th style="text-align:right;">單價</th><th style="text-align:right;">小計</th></tr>
                        </thead>
                        <tbody>
                            ${order.items ? order.items.map(item => `
                                <tr>
                                    <td>
                                        <div class="table-product-item">
                                            <img src="${item.image_url || 'images/placeholder.jpg'}" class="table-thumb" onerror="this.src='/images/placeholder.jpg'">
                                            <div>
                                                <strong>${escapeHtml(item.name)}</strong>
                                                <p style="color: var(--text-muted); font-size: 12px;">類別: ${item.category || '商品'}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="text-align:center;">${item.quantity}</td>
                                    <td style="text-align:right;">$${Number(item.price).toLocaleString()}</td>
                                    <td style="text-align:right; font-weight:700;">$${(item.price * item.quantity).toLocaleString()}</td>
                                </tr>
                            `).join('') : '<tr><td colspan="4" style="text-align:center;">暫無商品資料</td></tr>'}
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" style="text-align:right; font-weight:700;">總計：</td><td style="text-align:right; font-weight:700; color:var(--accent-blue);">$${Number(order.total_amount).toLocaleString()}</td></tr>
                        </tfoot>
                    </table>
                </div>
            `;
        } else {
            container.innerHTML = `<div style="text-align:center; padding:60px;"><p style="color:#ff453a;">❌ ${data.message || '找不到訂單'}</p><a href="main.php?page=orders_list" class="btn-view-order">返回訂單列表</a></div>`;
        }
    } catch (error) {
        container.innerHTML = `<div style="text-align:center; padding:60px;"><p style="color:#ff453a;">❌ 載入失敗：${error.message}</p></div>`;
    }
}

function getStatusIndex(status) {
    const statusMap = { 'pending': 0, 'paid': 1, 'shipped': 2, 'completed': 3 };
    return statusMap[status?.toLowerCase()] ?? 0;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

loadOrderDetail();
</script>
