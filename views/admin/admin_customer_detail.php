<?php
// 安全讀取 URL 會員參數，預設為陳大文 (2)
$usrId = isset($_GET['id']) ? (int)$_GET['id'] : 2;
?>
<!-- ─── 獨立面板零件: 顧客權限詳情與安全操作中心 (CRUD Read/Update 連動) ─── -->
<div class="content-header admin-panel-fade">
    <h1>🔎 會員安全授權與歷史訂單審查</h1>
    <p>正在代表 LENS & BODY 職員終端調閱會員檔案：<span style="color: var(--accent-blue); font-weight: 700;">#USR-00<?= $usrId ?></span>[cite: 24, 30, 33]。</p>
</div>

<!-- 麵包屑導航[cite: 30] -->
<div class="admin-panel-fade" style="margin-bottom: 24px;">
    <a href="admin.php?page=customers" style="color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--text-muted)'">← 返回顧客資料清單</a>
</div>

<!-- 雙欄旗艦佈局[cite: 30] -->
<div class="profile-layout admin-panel-fade" style="display: flex; gap: 32px; align-items: flex-start; margin-top: 10px;">
    
    <!-- 左側欄：顧客核心基本資料與「停權/恢復」安全開關網關[cite: 30] -->
    <div class="table-container" style="width: 380px; padding: 28px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px;">
            <h3 style="font-size: 15px; font-weight: 700; letter-spacing: 0.5px;">👤 會員基本資料</h3>
            <!-- 動態狀態徽章[cite: 30] -->
            <span class="status-badge status-shipped" id="detail-status-badge">● 帳戶正常</span>
        </div>
        
        <div style="display: flex; flex-direction: column; gap: 16px; text-align: left; font-size: 14px; margin-bottom: 32px;">
            <div>
                <span style="color: var(--text-muted); font-size: 12px; display: block; margin-bottom: 4px;">會員帳號</span>
                <strong style="color: #fff; font-family: monospace;" id="lbl-username">chan_taiman</strong>
            </div>
            <div>
                <span style="color: var(--text-muted); font-size: 12px; display: block; margin-bottom: 4px;">真實姓名</span>
                <span style="color: #fff; font-weight: 600;" id="lbl-fullname">陳大文</span>
            </div>
            <div>
                <span style="color: var(--text-muted); font-size: 12px; display: block; margin-bottom: 4px;">電子郵件 (Email)</span>
                <span style="color: #fff;" id="lbl-email">taiman@email.com</span>
            </div>
            <div>
                <span style="color: var(--text-muted); font-size: 12px; display: block; margin-bottom: 4px;">聯絡電話</span>
                <span style="color: #fff; font-family: monospace;" id="lbl-phone">6123 4567</span>
            </div>
            <div>
                <span style="color: var(--text-muted); font-size: 12px; display: block; margin-bottom: 4px;">預設收貨地址</span>
                <span style="color: #e5e5ea; font-size: 13px; line-height: 1.4;" id="lbl-address">香港九龍旺角彌敦道700號15樓</span>
            </div>
        </div>

        <!-- 💡 安全更新控鈕區：一鍵停權 / 恢復帳戶操作[cite: 30] -->
        <div style="border-top: 1px solid var(--border-color); padding-top: 24px;">
            <button id="btn-toggle-auth" onclick="toggleAccountAuthorization()" class="btn" style="width: 100%; padding: 14px; border-radius: 10px; font-weight: 700; font-size: 13px; cursor: pointer; transition: all 0.2s; background: rgba(255,69,58,0.08); color: #ff453a; border: 1px solid rgba(255,69,58,0.2);">
                🚨 執行安全停權 (Suspend Account)
            </button>
        </div>
    </div>

    <!-- 右側欄：此特定顧客的歷史訂單紀錄表[cite: 28, 30] -->
    <div class="table-container" style="flex: 1; padding: 32px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px;">
        <h2 style="font-size: 16px; font-weight: 700; margin-bottom: 24px;">📦 該會員光學器材購買歷史明細</h2>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>訂單編號</th>
                    <th>購買裝備摘要</th>
                    <th>財務總計</th>
                    <th>交易時間</th>
                    <th>訂單狀態</th>
                </tr>
            </thead>
            <tbody id="customer-orders-tbody">
                <!-- 數據由 JS 根據 URL 傳入的 ID 動態秒速渲染[cite: 31] -->
                <tr>
                    <td><strong style="color: var(--accent-blue);">#0001</strong></td>
                    <td>Sony Alpha 7 IV + SD極速卡</td>
                    <td style="font-weight: 700; color: #fff;">$18,280.00</td>
                    <td>2026-06-11</td>
                    <td><span class="status-badge status-pending">Pending</span></td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<!-- 處理 CRM 資料撈取與狀態更新更新 UPDATE 邏輯[cite: 31] -->
<script>
const usrId = <?= $usrId ?>;

window.addEventListener('DOMContentLoaded', () => {
    // 1. 智能模擬讀取：如果是黃小明 (3)，動態切換基礎資料與他的專屬 Canon 歷史訂單[cite: 24, 28, 33]
    if (usrId === 3) {
        document.getElementById('lbl-username').innerText = "wong_shiuming";
        document.getElementById('lbl-fullname').innerText = "黃小明";
        document.getElementById('lbl-email').innerText = "shiuming@email.com";
        document.getElementById('lbl-phone').innerText = "5123 4567";
        document.getElementById('lbl-address').innerText = "新界沙田沙田正街18號";
        
        document.getElementById('customer-orders-tbody').innerHTML = `
            <tr>
                <td><strong style="color: var(--accent-blue);">#0002</strong></td>
                <td>Canon RF 50mm f/1.2L 鏡皇</td>
                <td style="font-weight: 700; color: #fff;">$17,200.00</td>
                <td>2026-06-10</td>
                <td><span class="status-badge status-shipped">Shipped</span></td>
            </tr>`;
    }

    // 2. 初始化帳戶權限狀態防線
    const isSuspended = sessionStorage.getItem(`usr_${usrId}_suspended`) === 'true';
    const badge = document.getElementById('detail-status-badge');
    const btn = document.getElementById('btn-toggle-auth');

    if (isSuspended) {
        badge.style.background = "rgba(255,69,58,0.12)";
        badge.style.color = "#ff453a";
        badge.innerText = "● 已被停權";
        
        btn.style.background = "rgba(48,209,88,0.08)";
        btn.style.color = "#30d158";
        btn.style.borderColor = "rgba(48,209,88,0.2)";
        btn.innerText = "🍏 恢復帳戶權限 (Activate Account)";
    }
});

// 3. 執行權限變更狀態機 (UPDATE SQL 模擬防線)
function toggleAccountAuthorization() {
    const isSuspended = sessionStorage.getItem(`usr_${usrId}_suspended`) === 'true';
    const fullname = document.getElementById('lbl-fullname').innerText;

    if (!isSuspended) {
        // 執行停權
        if (confirm(`🚨 安全警告：您確定要即時凍結顧客 [${fullname}] 的登入權限嗎？\n停權後該會員將無法在前台登入或提交相機購物車！`)) {
            sessionStorage.setItem(`usr_${usrId}_suspended`, 'true');
            alert(`🔒 【停權成功】已成功向資料庫提交 UPDATE 命令。會員帳戶已被安全鎖定。`);
            window.location.reload();
        }
    } else {
        // 執行恢復
        if (confirm(`🍏 您確定要解凍並恢復顧客 [${fullname}] 的正常會員權限嗎？`)) {
            sessionStorage.setItem(`usr_${usrId}_suspended`, 'false');
            alert(`🔓 【激活成功】該攝影師會員已成功恢復前台相機訂購與登入權限。`);
            window.location.reload();
        }
    }
}
</script>