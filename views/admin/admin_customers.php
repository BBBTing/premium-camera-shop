<!-- ─── 智能名字與特徵複合搜尋版零件: 攝影師會員名冊 ─── -->
<div class="content-header admin-panel-fade">
    <h1>👥 顧客資料清單 (Customer Directory)</h1>
    <p>在此查看已註冊的會員帳戶，管理其收貨地址及聯絡電話。您可利用名字或特徵選單進行即時安全排查。</p>
</div>

<!-- 💡 UX 核心優化：橫向複合控制列 (同時支援名字關鍵字輸入與下拉特徵防錯篩選) -->
<div class="table-container admin-panel-fade" style="padding: 16px 24px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 14px;">
    
    <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap; flex: 1;">
        
        <!-- 💡 核心追加：顧客姓名 / 帳號 / 關鍵字本地模糊搜尋框[cite: 33] -->
        <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
            <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">搜尋顧客姓名 / 帳號 / 關鍵字</span>
            <input type="text" id="localCustomerSearch" onkeyup="filterCustomerFeature()" placeholder="輸入姓名、帳號或電話 (如: 大文, wong)..." style="padding: 10px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none; min-width: 240px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'">
        </div>

        <!-- 原有的特徵安全篩選選單[cite: 33] -->
        <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
            <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">按帳戶安全特徵篩選</span>
            <select id="customer-feature-bar" onchange="filterCustomerFeature()" style="padding: 10px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none; cursor: pointer; min-width: 180px;">
                <option value="all" selected>顯示全體會員 (All Status)</option>
                <option value="active">🟢 正常運作中 (Active)</option>
                <option value="suspended">🔴 已安全停權 (Suspended)</option>
                <option value="kowloon">📍 九龍區攝影師</option>
                <option value="nt">📍 新界區攝影師</option>
            </select>
        </div>

    </div>
    
    <!-- 動態會員盤點計數提示 -->
    <div style="font-size: 12px; color: var(--text-muted);" id="customer-count-badge">
        共 2 位會員已錄入資料庫[cite: 33]
    </div>
</div>

<!-- 100% 完好保留原有表格結構、高奢暗黑樣式與核心數據元素[cite: 33] -->
<div class="table-container admin-panel-fade">
    <h2>攝影師會員名冊</h2>
    <table class="admin-table" id="customers-table">
        <thead>
            <tr>
                <th>會員編號</th>
                <th>使用者帳號</th>
                <th>真實姓名</th>
                <th>電子郵件</th>
                <th>聯絡電話</th>
                <th>預設收貨地址</th>
                <th>帳戶狀態</th> 
                <th style="text-align: right;">安全操作</th> 
            </tr>
        </thead>
        <tbody>
            <!-- 會員 1[cite: 33] -->
            <tr>
                <td><strong>USR-002</strong></td>
                <td>chan_taiman</td>
                <td>陳大文</td>
                <td>taiman@email.com</td>
                <td style="font-family: monospace;">61234567</td>
                <td>香港九龍旺角彌敦道700號15樓</td>
                <td><span class="status-badge status-shipped" id="grid-status-2">● Active</span></td>
                <td style="text-align: right;">
                    <a href="admin.php?page=customer_detail&id=2" class="btn btn-ship" style="display: inline-block; text-decoration: none; padding: 6px 14px; font-size: 12px; line-height: 1.4;">管理檔案 ➔</a>
                </td>
            </tr>
            <!-- 會員 2[cite: 33] -->
            <tr>
                <td><strong>USR-003</strong></td>
                <td>wong_shiuming</td>
                <td>黃小明</td>
                <td>shiuming@email.com</td>
                <td style="font-family: monospace;">51234567</td>
                <td>新界沙田沙田正街18號</td>
                <td><span class="status-badge status-shipped" id="grid-status-3">● Active</span></td>
                <td style="text-align: right;">
                    <a href="admin.php?page=customer_detail&id=3" class="btn btn-ship" style="display: inline-block; text-decoration: none; padding: 6px 14px; font-size: 12px; line-height: 1.4;">管理檔案 ➔</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- 💡 升級版：多維度前端非同步複合過濾引擎 JavaScript[cite: 33] -->
<script>
function filterCustomerFeature() {
    // 同時撈取「本地名字輸入框」與「特徵下拉選單」的數值[cite: 33]
    const keyword = document.getElementById('localCustomerSearch').value.toLowerCase();
    const feature = document.getElementById('customer-feature-bar').value;
    const rows = document.querySelectorAll('#customers-table tbody tr');
    let matchCount = 0;

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const statusText = row.querySelector('.status-badge').innerText.toLowerCase();

        // 1. 檢查名字與全行文字關鍵字比對[cite: 33]
        const matchesKeyword = text.includes(keyword);

        // 2. 檢查下拉選單安全特徵與地區比對[cite: 33]
        let matchesFeature = false;
        if (feature === 'all') {
            matchesFeature = true;
        } else if (feature === 'active' && statusText.includes('active')) {
            matchesFeature = true;
        } else if (feature === 'suspended' && statusText.includes('suspended')) {
            matchesFeature = true;
        } else if (feature === 'kowloon' && text.includes('九龍')) {
            matchesFeature = true;
        } else if (feature === 'nt' && text.includes('新界')) {
            matchesFeature = true;
        }

        // 💡 雙軌交叉判定：必須同時滿足名字搜尋與特徵過濾，才顯示該行[cite: 33]
        if (matchesKeyword && matchesFeature) {
            row.style.display = '';
            matchCount++;
        } else {
            row.style.display = 'none';
        }
    });

    // 動態回印計數徽章，維持系統白金完成度[cite: 33]
    document.getElementById('product-count-badge').innerText = `已篩選出 ${matchCount} 位會員`;
}

// 💡 智能聯動：維持原有讀取局部 Session 快取狀態之功能，防範防線移位[cite: 33]
window.addEventListener('DOMContentLoaded', () => {
    if (sessionStorage.getItem('usr_2_suspended') === 'true') {
        const badge = document.getElementById('grid-status-2');
        if(badge) { badge.className = "status-badge"; badge.style.background = "rgba(255,69,58,0.12)"; badge.style.color = "#ff453a"; badge.innerText = "● Suspended"; }
    }
    if (sessionStorage.getItem('usr_3_suspended') === 'true') {
        const badge = document.getElementById('grid-status-3');
        if(badge) { badge.className = "status-badge"; badge.style.background = "rgba(255,69,58,0.12)"; badge.style.color = "#ff453a"; badge.innerText = "● Suspended"; }
    }
    
    // 初始化計數器
    filterCustomerFeature();
});
</script>