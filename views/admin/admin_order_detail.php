<?php
// 安全讀取 URL 上的訂單編號，預設為 #0001
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 1;
?>
<div class="content-header admin-panel-fade">
    <h1>🔎 審查訂單詳情與物流變更</h1>
    <p>您正代表 LENS & BODY 官方調閱訂單：<span style="color: var(--accent-blue); font-weight: 700;">#000<?= $orderId ?></span> 的全面核心明細及客戶自取檔案。</p>
</div>

<div class="admin-panel-fade" style="margin-bottom: 24px;">
    <a href="admin.php?page=orders" style="color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--text-muted)'">← 返回訂單管理系統清單</a>
</div>

<div class="profile-layout admin-panel-fade" style="display: flex; gap: 32px; align-items: flex-start; margin-top: 10px;">
    
    <div class="table-container" style="width: 360px; padding: 28px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px;">
        <h3 style="font-size: 15px; font-weight: 700; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px; letter-spacing: 0.5px;">👤 顧客自取與聯絡檔案</h3>
        
        <div style="display: flex; flex-direction: column; gap: 16px; text-align: left; font-size: 14px;">
            <div>
                <span style="color: var(--text-muted); font-size: 12px; display: block; margin-bottom: 4px;">顧客真實姓名</span>
                <strong style="color: #fff; font-size: 15px;" id="cust-name">陳大文</strong>
            </div>
            <div>
                <span style="color: var(--text-muted); font-size: 12px; display: block; margin-bottom: 4px;">登記電子郵件</span>
                <span style="color: #fff;" id="cust-email">taiman@email.com</span>
            </div>
            <div>
                <span style="color: var(--text-muted); font-size: 12px; display: block; margin-bottom: 4px;">手機聯絡電話 (SMS 通知線)</span>
                <span style="color: #fff; font-family: monospace;" id="cust-phone">6123 4567</span>
            </div>
            <div style="background: rgba(0,122,255,0.04); border: 1px solid rgba(0,122,255,0.15); padding: 14px; border-radius: 10px; margin-top: 8px;">
                <span style="color: var(--accent-blue); font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">🏪 指定核配自取店點</span>
                <strong style="color: #fff; font-size: 14px;" id="cust-pickup">觀塘核心概念店 (Kwun Tong Store)</strong>
            </div>
        </div>
    </div>

    <div style="flex: 1; display: flex; flex-direction: column; gap: 24px;">
        
        <div class="table-container" style="padding: 28px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px;">
            <h3 style="font-size: 15px; font-weight: 700; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px; letter-spacing: 0.5px;">⚙️ 職員安全權限：調度訂單物流狀態</h3>
            
            <form action="#" onsubmit="executeUpdateStatus(event)" style="display: flex; align-items: flex-end; gap: 20px; flex-wrap: wrap;">
                <div style="display: flex; flex-direction: column; gap: 6px; flex: 1; text-align: left;">
                    <label style="color: var(--text-muted); font-size: 12px; font-weight: 600;">將目前狀態變更為 (Select Status Bar)</label>
                    <select id="update-status-bar" style="padding: 12px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; font-size: 14px; outline: none; cursor: pointer; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'">
                        <option value="pending">● 待處理 (Pending) - 顧客未取貨</option>
                        <option value="paid">● 已付款 (Paid) - 財務已核對</option>
                        <option value="shipped">● 已出貨 (Shipped) - 裝備已運抵指定門市</option>
                        <option value="completed">● 已完成 (Completed) - 門市實機測試驗單成功</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-ship" style="padding: 13px 28px; font-size: 14px; font-weight: 700; height: fit-content;">儲存並同步更新 (UPDATE SQL)</button>
            </form>
        </div>

        <div class="table-container" style="padding: 32px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px;">
            <h2 style="font-size: 16px; font-weight: 700; margin-bottom: 20px;">📦 訂單購買光學機材清單</h2>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>商品影像</th>
                        <th>相機 / 鏡頭型號</th>
                        <th style="text-align: center;">訂購數量</th>
                        <th style="text-align: right;">零售單價</th>
                        <th style="text-align: right;">項目小計</th>
                    </tr>
                </thead>
                <tbody id="detail-tbody">
                    <tr>
                        <td>
                            <img id="prod-img" src="images/products/sony_a7iv.jpg" alt="Sony" style="width: 48px; height: 44px; object-fit: contain; background: #17171f; border-radius: 8px; padding: 4px; border: 1px solid var(--border-color);">
                        </td>
                        <td><strong id="prod-name">Sony Alpha 7 IV</strong><br><span style="font-size:12px; color:var(--text-muted);">系統分類: 無反光鏡機身</span></td>
                        <td style="text-align: center; font-weight: 600;">1</td>
                        <td style="text-align: right;">$18,000.00</td>
                        <td style="text-align: right; font-weight: 700; color: #fff;" id="prod-subtotal">$18,000.00</td>
                    </tr>
                </tbody>
            </table>
            
            <div style="text-align: right; margin-top: 24px; border-top: 1px solid var(--border-color); padding-top: 18px; font-size: 16px; font-weight: 700;">
                <span style="color: var(--text-muted); font-weight: 500; font-size: 14px;">應收財務總計：</span>
                <span style="color: var(--accent-blue); font-size: 22px; font-family: monospace;" id="prod-total">$18,000.00</span>
            </div>
        </div>

    </div>
</div>

<script>
window.addEventListener('DOMContentLoaded', () => {
    const orderId = <?= $orderId ?>;
    const selectBar = document.getElementById('update-status-bar');

    // 💡 智能模擬：如果點進去的是黃小明的訂單 #0002，自動動態切換渲染所有資料 (Read 展現)
    if (orderId === 2) {
        document.getElementById('cust-name').innerText = "黃小明";
        document.getElementById('cust-email').innerText = "wong_shiuming@email.com";
        document.getElementById('cust-phone').innerText = "5123 4567";
        document.getElementById('cust-pickup').innerText = "葵芳門市服務中心 (Kwai Fong Hub)";
        
        document.getElementById('prod-img').src = "images/products/canon_rf50.jpg";
        document.getElementById('prod-name').innerHTML = "Canon RF 50mm f/1.2L USM <br><span style='font-size:12px; color:var(--text-muted);'>系統分類: 頂級大三元定焦鏡</span>";
        document.getElementById('prod-subtotal').innerText = "$17,200.00";
        document.getElementById('prod-total').innerText = "$17,200.00";
        
        selectBar.value = "shipped"; // 預設對應 #0002 已出貨狀態
    }
});

// 職員執行變更指令 (CRUD Update 彈窗確認機制)
function executeStatusStatus(e) {
    e.preventDefault();
    const orderId = <?= $orderId ?>;
    const selectedText = document.getElementById('update-status-bar').options[document.getElementById('update-status-bar').selectedIndex].text;

    alert(
        `💾 【UPDATE 成功】訂單物流鏈狀態已成功改寫！\n\n` +
        `📦 變更訂單: #000${orderId}\n` +
        `🚦 最新調度: ${selectedText}\n\n` +
        `系統已同步發送自動化通知簡訊 (SMS) 至顧客預留手機。`
    );
    window.location.href = 'admin.php?page=orders';
}
</script>