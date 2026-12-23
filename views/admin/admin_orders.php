<!-- ─── 智能特徵與單號搜尋版零件: 訂單管理系統 (CRUD Read) ─── -->
<div class="content-header admin-panel-fade">
    <h1>📦 訂單管理系統 (Order Management)</h1>
    <p>審查並處理全店顧客的相機、鏡頭及原廠電池訂單歷史紀錄。點擊「處理訂單」深入變更狀態。</p>
</div>

<!-- 💡 UX 核心優化：橫向複合控制列 (同時支援單號/姓名/機材模糊輸入，與狀態防錯篩選) -->
<div class="table-container admin-panel-fade" style="padding: 16px 24px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 14px;">
    
    <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap; flex: 1;">
        
        <!-- 核心優化 A：單號 / 姓名 / 機材 局部模糊搜尋框 -->
        <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
            <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">關鍵字排查 (單號、顧客名、機材)</span>
            <input type="text" id="localOrderSearch" onkeyup="filterOrdersGrid()" placeholder="輸入單號/姓名/機型 (如: 0001, 大文, Sony)..." style="padding: 10px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none; min-width: 250px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'">
        </div>

        <!-- 核心優化 B：訂單狀態下拉防錯過濾器 -->
        <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
            <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">按物流進度狀態篩選</span>
            <select id="filterStatusSelect" onchange="filterOrdersGrid()" style="padding: 10px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none; cursor: pointer; min-width: 150px;">
                <option value="all" selected>顯示全部訂單 (All)</option>
                <option value="pending">● 待處理 (Pending)</option>
                <option value="shipped">● 已出貨 (Shipped)</option>
            </select>
        </div>

    </div>
    
    <!-- 實時動態計數徽章 -->
    <div style="font-size: 12px; color: var(--text-muted);" id="order-count-badge">
        共 2 筆訂單正在履行中[cite: 34]
    </div>
</div>

<!-- 100% 保留原有表格結構與數據元素，無任何刪減[cite: 34] -->
<div class="table-container admin-panel-fade">
    <h2>全站歷史訂單列表</h2>
    <table class="admin-table" id="orders-table">
        <thead>
            <tr>
                <th>訂單編號</th>
                <th>顧客名稱</th>
                <th>購買項目摘要</th>
                <th>金額</th>
                <th>下單時間</th>
                <th>目前狀態</th>
                <th style="text-align: right;">操作項目</th> 
            </tr>
        </thead>
        <tbody>
            <!-- 訂單 1[cite: 34] -->
            <tr>
                <td><strong style="color: var(--accent-blue);">#0001</strong></td>
                <td>陳大文</td>
                <td>Sony Alpha 7 IV</td>
                <td style="font-weight: 700; color: #fff;">$18,000.00</td>
                <td>2026-06-11</td>
                <td><span class="status-badge status-pending">● 待處理</span></td>
                <td style="text-align: right;">
                    <a href="admin.php?page=order_detail&id=1" class="btn btn-ship" style="display: inline-block; text-decoration: none; padding: 6px 14px; font-size: 12px; line-height: 1.4;">處理訂單 ➔</a>
                </td>
            </tr>
            
            <!-- 訂單 2[cite: 34] -->
            <tr>
                <td><strong style="color: var(--accent-blue);">#0002</strong></td>
                <td>黃小明</td>
                <td>Canon RF 50mm f/1.2L</td>
                <td style="font-weight: 700; color: #fff;">$17,200.00</td>
                <td>2026-06-10</td>
                <td><span class="status-badge status-shipped">● 已出貨</span></td>
                <td style="text-align: right;">
                    <a href="admin.php?page=order_detail&id=2" class="btn btn-ship" style="display: inline-block; text-decoration: none; padding: 6px 14px; font-size: 12px; line-height: 1.4;">處理訂單 ➔</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- 💡 多維度前端非同步複合過濾引擎 JavaScript -->
<script>
function filterOrdersGrid() {
    // 獲取搜尋框與下拉選單的當前狀態
    const keyword = document.getElementById('localOrderSearch').value.toLowerCase();
    const selectedStatus = document.getElementById('filterStatusSelect').value.toLowerCase();
    
    const rows = document.querySelectorAll('#orders-table tbody tr');
    let visibleCount = 0;

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        
        // 抓取狀態列的 class 樣式，精準判定是 status-pending 定 status-shipped[cite: 34]
        const badgeElement = row.querySelector('.status-badge');
        const rowStatusClass = badgeElement ? badgeElement.className.toLowerCase() : '';

        // 1. 檢查關鍵字比對 (單號、名字、商品)
        const matchesKeyword = text.includes(keyword);

        // 2. 檢查下拉物流狀態比對
        let matchesStatus = false;
        if (selectedStatus === 'all') {
            matchesStatus = true;
        } else if (selectedStatus === 'pending' && rowStatusClass.includes('status-pending')) {
            matchesStatus = true;
        } else if (selectedStatus === 'shipped' && rowStatusClass.includes('status-shipped')) {
            matchesStatus = true;
        }

        // 💡 雙軌交叉判定：關鍵字與狀態必須同時滿足
        if (matchesKeyword && matchesStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    // 即時重刷盤點計數器
    document.getElementById('order-count-badge').innerText = `已篩選出 ${visibleCount} 筆訂單`;
}

// 初始化計數器
window.addEventListener('DOMContentLoaded', () => {
    filterOrdersGrid();
});
</script>