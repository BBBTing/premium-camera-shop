<div class="cart-container">
    
    <div class="cart-main-list" style="background: var(--card-bg); padding: 30px; border-radius: 12px; border: 1px solid var(--border-color);">
        <h3 style="margin-bottom: 20px; letter-spacing: 1px;">🚚 1. 確認運送資訊</h3>
        
        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:13px; color:var(--text-muted); margin-bottom:6px;">收件人姓名</label>
            <input type="text" value="陳大文" style="width:100%; padding:12px; background:var(--bg-color); border:1px solid var(--border-color); border-radius:6px; color:#fff;">
        </div>
        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:13px; color:var(--text-muted); margin-bottom:6px;">聯絡電話</label>
            <input type="text" value="61234567" style="width:100%; padding:12px; background:var(--bg-color); border:1px solid var(--border-color); border-radius:6px; color:#fff;">
        </div>
        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:13px; color:var(--text-muted); margin-bottom:6px;">香港本地收貨地址</label>
            <textarea style="width:100%; padding:12px; background:var(--bg-color); border:1px solid var(--border-color); border-radius:6px; color:#fff; height: 80px; resize: none;">香港九龍旺角彌敦道700號15樓</textarea>
        </div>
    </div>

    <div class="cart-summary-sidebar">
        <h3>💳 2. 模擬安全信用卡支付</h3>
        <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 20px;">本系統已啟用 256-bit SSL 加密安全傳輸</p>
        
        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:12px; color:var(--text-muted); margin-bottom:6px;">持卡人姓名</label>
            <input type="text" placeholder="CHAN TAI MAN" style="width:100%; padding:10px; background:var(--bg-color); border:1px solid var(--border-color); border-radius:6px; color:#fff; text-transform: uppercase;">
        </div>
        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:12px; color:var(--text-muted); margin-bottom:6px;">信用卡卡號</label>
            <input type="text" placeholder="4563 •••• •••• 8888" maxlength="19" style="width:100%; padding:10px; background:var(--bg-color); border:1px solid var(--border-color); border-radius:6px; color:#fff; letter-spacing: 1px;">
        </div>
        
        <div style="display: flex; gap: 16px; margin-bottom: 24px;">
            <div style="flex: 1;">
                <label style="display:block; font-size:12px; color:var(--text-muted); margin-bottom:6px;">有效日期</label>
                <input type="text" placeholder="MM/YY" maxlength="5" style="width:100%; padding:10px; background:var(--bg-color); border:1px solid var(--border-color); border-radius:6px; color:#fff; text-align: center;">
            </div>
            <div style="flex: 1;">
                <label style="display:block; font-size:12px; color:var(--text-muted); margin-bottom:6px;">安全碼 (CVV)</label>
                <input type="password" placeholder="•••" maxlength="3" style="width:100%; padding:10px; background:var(--bg-color); border:1px solid var(--border-color); border-radius:6px; color:#fff; text-align: center;">
            </div>
        </div>

        <div class="summary-row">
            <span>應付總額</span>
            <span style="font-weight: 700; color: var(--status-shipped); font-size: 18px;">$18,000.00</span>
        </div>

        <button class="btn-checkout" onclick="processMockPayment()">🔒 授權虛擬扣款</button>
    </div>
</div>

<script>
function processMockPayment() {
    alert('【金流驗證中】正在與聯卡中心進行虛擬授權...\n請勿重整網頁。');
    setTimeout(() => {
        alert('🎉 交易成功！付款已確認。\n已自動生成訂單 #0001，您可以隨時到「我的帳戶」追蹤進度。');
        window.location.href = 'main.php?page=order_detail';
    }, 1200);
}
</script>