<!-- ─── 獨立面板零件: 展店現時商品與局部特徵/名字智能過濾中心 (CRUD Read) ─── -->
<div class="content-header admin-panel-fade">
    <h1>🏷️ 管理現時商品 (Product Inventory)</h1>
    <p>即時審查、修改參數或進行店內旗艦相機機身、大三元鏡頭及專屬原廠配件的下架管理防線[cite: 33]。</p>
</div>

<!-- 💡 UX 核心追加：局部商品名字與特徵防錯過濾 Bar (Local Filter Hub) -->
<div class="table-container admin-panel-fade" style="padding: 16px 24px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 14px;">
    
    <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap; flex: 1;">
        
        <!-- 核心優化 A：名字 / 特徵純文字本地模糊搜尋框 -->
        <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
            <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">搜尋商品名稱 / 關鍵字</span>
            <input type="text" id="localProductSearch" onkeyup="filterProductsGrid()" placeholder="輸入名稱 (如: Alpha, RF, 電池)..." style="padding: 10px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none; min-width: 220px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'">
        </div>

        <!-- 核心優化 B：品牌下拉防錯過濾器 -->
        <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
            <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">篩選品牌系統</span>
            <select id="filterBrandSelect" onchange="filterProductsGrid()" style="padding: 10px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none; cursor: pointer; min-width: 140px;">
                <option value="all" selected>所有品牌 (All)</option>
                <option value="Sony">Sony (索尼)</option>
                <option value="Canon">Canon (佳能)</option>
            </select>
        </div>

        <!-- 核心優化 C：機材分類下拉過濾器 -->
        <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
            <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">篩選機材分類</span>
            <select id="filterCatSelect" onchange="filterProductsGrid()" style="padding: 10px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none; cursor: pointer; min-width: 140px;">
                <option value="all" selected>所有分類 (All)</option>
                <option value="Body">機身 (Body)</option>
                <option value="Lens">專業鏡頭 (Lens)</option>
                <option value="Accessory">原廠配件 (Accessory)</option>
            </select>
        </div>

    </div>

    <!-- 實時動態庫存盤點計數徽章 -->
    <div style="font-size: 12px; color: var(--text-muted); font-weight: 500;" id="product-count-badge">
        共 3 項商品已上架[cite: 33]
    </div>
</div>

<!-- 100% 完整保留原有表格結構與按鈕元素，無任何刪減[cite: 33] -->
<div class="table-container admin-panel-fade" style="margin-top: 10px;">
    <h2>全站已上架相機與光學機材總覽[cite: 33]</h2>
    
    <table class="admin-table" id="products-table">
        <thead>
            <tr>
                <th>商品影像</th>
                <th>商品核心名稱</th>
                <th>品牌類別</th>
                <th>機材分類</th>
                <th>零售單價</th>
                <th>當前倉庫庫存</th>
                <th style="text-align: right;">內部職員操作項目</th>
            </tr>
        </thead>
        <tbody>
            
            <!-- 商品 1[cite: 33] -->
            <tr>
                <td>
                    <img src="images/products/sony_a7iv.jpg" alt="Sony A7IV" style="width: 46px; height: 44px; object-fit: contain; background: #17171f; border-radius: 8px; padding: 4px; border: 1px solid var(--border-color);">
                </td>
                <td><strong>Sony Alpha 7 IV</strong></td>
                <td><span class="status-badge" style="background: rgba(0, 122, 255, 0.1); color: var(--accent-blue);">Sony</span></td>
                <td>機身 (Body)</td>
                <td style="font-weight: 700; color: #fff;">$18,000.00</td>
                <td><strong>15 部</strong></td>
                <td style="text-align: right;">
                    <a href="admin.php?page=product_detail&id=1" class="btn btn-ship" style="display: inline-block; text-decoration: none; padding: 6px 14px; font-size: 12px; line-height: 1.4;">編輯參數</a>
                    <button class="btn" style="padding: 6px 14px; font-size: 12px; background: rgba(255,69,58,0.08); color: #ff453a; border: 1px solid rgba(255,69,58,0.15);" onclick="if(confirm('您確定要下架此商品嗎？')) { alert('下架成功'); }">下架</button>
                </td>
            </tr>

            <!-- 商品 2 -->
            <tr>
                <td>
                    <img src="images/products/canon_rf50.jpg" alt="Canon RF 50mm" style="width: 46px; height: 44px; object-fit: contain; background: #17171f; border-radius: 8px; padding: 4px; border: 1px solid var(--border-color);">
                </td>
                <td><strong>Canon RF 50mm f/1.2L USM</strong></td>
                <td><span class="status-badge" style="background: rgba(255, 149, 0, 0.1); color: #ff9500;">Canon</span></td>
                <td>專業鏡頭 (Lens)</td>
                <td style="font-weight: 700; color: #fff;">$17,200.00</td>
                <td><strong style="color: #ff453a; background: rgba(255,69,58,0.08); padding: 4px 8px; border-radius: 6px; font-size: 13px;">⚠️ 僅餘 2 支 (低庫存)</strong></td>
                <td style="text-align: right;">
                    <a href="admin.php?page=product_detail&id=4" class="btn btn-ship" style="display: inline-block; text-decoration: none; padding: 6px 14px; font-size: 12px; line-height: 1.4;">編輯參數</a>
                    <button class="btn" style="padding: 6px 14px; font-size: 12px; background: rgba(255,69,58,0.08); color: #ff453a; border: 1px solid rgba(255,69,58,0.15);" onclick="if(confirm('您確定要下架此商品嗎？')) { alert('下架成功'); }">下架</button>
                </td>
            </tr>

            <!-- 商品 3 -->
            <tr>
                <td>
                    <img src="images/products/sony_battery.jpg" alt="Accessory" style="width: 46px; height: 44px; object-fit: contain; background: #17171f; border-radius: 8px; padding: 4px; border: 1px solid var(--border-color);">
                </td>
                <td><strong>Sony NP-FZ100 原廠鋰電池</strong></td>
                <td><span class="status-badge" style="background: rgba(0, 122, 255, 0.1); color: var(--accent-blue);">Sony</span></td>
                <td>原廠配件 (Accessory)</td>
                <td style="font-weight: 700; color: #fff;">$650.00</td>
                <td><strong>42 粒</strong></td>
                <td style="text-align: right;">
                    <a href="admin.php?page=product_detail&id=7" class="btn btn-ship" style="display: inline-block; text-decoration: none; padding: 6px 14px; font-size: 12px; line-height: 1.4;">編輯參數</a>
                    <button class="btn" style="padding: 6px 14px; font-size: 12px; background: rgba(255,69,58,0.08); color: #ff453a; border: 1px solid rgba(255,69,58,0.15);" onclick="if(confirm('您確定要下架此商品嗎？')) { alert('下架成功'); }">下架</button>
                </td>
            </tr>

        </tbody>
    </table>
</div>

<!-- 💡 多維度前端非同步複合過濾引擎 JavaScript -->
<script>
function filterProductsGrid() {
    // 獲取三個 Local 欄位的當前輸入值
    const keyword = document.getElementById('localProductSearch').value.toLowerCase();
    const selectedBrand = document.getElementById('filterBrandSelect').value.toLowerCase();
    const selectedCat = document.getElementById('filterCatSelect').value.toLowerCase();
    
    const rows = document.querySelectorAll('#products-table tbody tr');
    let visibleCount = 0;

    rows.forEach(row => {
        const cells = row.getElementsByTagName('td');
        if (cells.length < 6) return;

        // 精準分離欄位進行特徵比對[cite: 33]
        const productName = cells[1].innerText.toLowerCase();  // 商品名稱
        const productBrand = cells[2].innerText.toLowerCase(); // 品牌系統
        const productCat = cells[3].innerText.toLowerCase();   // 機材分類
        const fullRowText = row.innerText.toLowerCase();       // 全行文字 (含低庫存等字眼)

        // 核心複合邏輯判定：名字/關鍵字比對 + 品牌比對 + 分類比對
        const matchesKeyword = fullRowText.includes(keyword);
        const matchesBrand = (selectedBrand === 'all' || productBrand.includes(selectedBrand));
        const matchesCat = (selectedCat === 'all' || productCat.includes(selectedCat));

        // 唯有三個條件同時滿足時，該相機行數才顯示[cite: 33]
        if (matchesKeyword && matchesBrand && matchesCat) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    // 動態更新計數，拉高 SaaS 高級感
    document.getElementById('product-count-badge').innerText = `已篩選出 ${visibleCount} 項商品`;
}

// 💡 完美繼承原本由 Dashboard 看板點擊卡片跳轉過來的「低庫存」自動分流邏輯[cite: 33]
window.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    const filterType = urlParams.get('filter');
    const localSearch = document.getElementById('localProductSearch'); // 轉為調用本地搜尋框

    if (filterType === 'low_stock' && localSearch) {
        // 1. 自動在本地搜尋欄注入關鍵字
        localSearch.value = "低庫存";
        // 2. 執行複合篩選
        filterProductsGrid();
        console.log('🟢 【SaaS 自動分流成功】已成功鎖定店內所有低庫存警告商品[cite: 33]。');
    } else {
        // 預設初始化計數器
        filterProductsGrid();
    }
});
</script>