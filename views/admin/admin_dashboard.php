<div class="content-header admin-panel-fade">
    <h1>控制台概覽 (Overview)</h1>
    <p>歡迎回來！以下是今日實時的相機網店銷售與訂單數據。點擊指標卡片可執行智能快捷分流。</p>
</div>

<div class="summary-cards admin-panel-fade" id="dashboard-stats">
    
    <div class="card interactive-metric-card" onclick="window.location.href='admin.php?page=orders'" style="cursor: pointer;">
        <h3>待處理訂單 (Pending)</h3>
        <div class="card-value warning" id="pending-count">載入中...</div>
        <div class="card-shortcut-tip">進入審查 ➔</div>
    </div>
    
    <div class="card interactive-metric-card" onclick="window.location.href='admin.php?page=sales_report'" style="cursor: pointer;">
        <h3>今日總營業額</h3>
        <div class="card-value success" id="today-revenue">載入中...</div>
        <div class="card-shortcut-tip">歷史對數 ➔</div>
    </div>
    
    <div class="card interactive-metric-card" onclick="window.location.href='admin.php?page=manage_products&filter=low_stock'" style="cursor: pointer;">
        <h3>低庫存商品警告</h3>
        <div class="card-value danger" id="low-stock">載入中...</div>
        <div class="card-shortcut-tip">即時補貨 ➔</div>
    </div>

</div>

<div class="table-container admin-panel-fade">
    <h2>最近訂單狀況</h2>
    <table class="admin-table" id="recent-orders">
        <thead>
            <tr><th>訂單編號</th><th>客戶姓名</th><th>訂單總額</th><th>訂單狀態</th><th>操作</th></tr>
        </thead>
        <tbody id="recent-orders-tbody">
            <tr><td colspan="5" style="text-align:center;">載入中...</td></tr>
        </tbody>
    </table>
</div>

<script>
async function loadDashboard() {
    try {
        const statsRes = await fetch('/api/admin_stats.php');
        const stats = await statsRes.json();
        
        if (stats.success) {
            document.getElementById('pending-count').innerText = stats.pending_orders;
            document.getElementById('today-revenue').innerText = '$' + Number(stats.today_revenue).toLocaleString();
            document.getElementById('low-stock').innerText = stats.low_stock_count;
        }
        
        const ordersRes = await fetch('/api/admin_orders.php?limit=5');
        const orders = await ordersRes.json();
        
        if (orders.success && orders.orders.length > 0) {
            document.getElementById('recent-orders-tbody').innerHTML = orders.orders.map(order => `
                <tr>
                    <td><strong>#${order.id}</strong></td>
                    <td>${escapeHtml(order.customer_name || 'N/A')}</td>
                    <td>$${Number(order.total_amount).toLocaleString()}</td>
                    <td><span class=\"status-badge status-${order.status.toLowerCase()}\">${order.status}</span></td>
                    <td><button class=\"btn btn-ship\" onclick=\"updateOrderStatus(${order.id}, 'shipped')\">一鍵出貨</button></td>
                </tr>
            `).join('');
        } else {
            document.getElementById('recent-orders-tbody').innerHTML = '<tr><td colspan=\"5\" style=\"text-align:center;\">暫無訂單</td></tr>';
        }
    } catch (error) {
        console.error('載入失敗:', error);
    }
}

async function updateOrderStatus(orderId, status) {
    try {
        const response = await fetch('/api/admin_update_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ order_id: orderId, status: status })
        });
        const result = await response.json();
        
        if (result.success) {
            alert('訂單狀態已更新');
            loadDashboard();
        } else {
            alert('更新失敗：' + result.message);
        }
    } catch (error) {
        alert('網路錯誤');
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

loadDashboard();
</script>