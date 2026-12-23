<?php
// 獲取購物車資料（從 sessionStorage 傳遞過來）
?>

<link rel="stylesheet" href="views/client_style.css">

<div class="cart-container admin-panel-fade">
    
    <div class="cart-main-list">
        <h2>🛒 步驟 1：核對您的光學裝備</h2>
        
        <!-- 門市通知與取貨地點區塊 -->
        <div class="pickup-notice">
            <h4 class="pickup-notice-title">🏪 門市自取重要通知</h4>
            <p class="pickup-notice-text">
                本網店之專業相機及機王鏡頭一律採用門市親自取貨與現場測試驗機。下單後預計 <strong class="pickup-highlight">2 至 3 個工作天</strong> 內完成調貨，屆時將發出 SMS 通知。
            </p>
            
            <div class="pickup-locations">
                <div class="pickup-label">📍 可選取貨地點</div>
                <div class="pickup-options">
                    <label class="pickup-option">
                        <input type="radio" name="pickup_location" value="觀塘核心概念店" checked>
                        <div>
                            <div class="pickup-name">🏬 觀塘核心概念店</div>
                            <div class="pickup-address">觀塘駿業街 66 號 • 週一至週日 11am-8pm</div>
                        </div>
                    </label>
                    
                    <label class="pickup-option">
                        <input type="radio" name="pickup_location" value="葵芳門市服務中心">
                        <div>
                            <div class="pickup-name">🏪 葵芳門市服務中心</div>
                            <div class="pickup-address">葵芳葵富路 7-11 號 • 週一至週六 10am-7pm</div>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <div id="order-items">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>產品名稱</th>
                        <th class="text-center">數量</th>
                        <th class="text-right">單價</th>
                        <th class="text-right">小計</th>
                    </tr>
                </thead>
                <tbody id="review-tbody">
                    <tr><td colspan="4" class="text-center">載入中...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="cart-summary-sidebar">
        <h3>🧐 最終購買確定</h3>
        <p class="summary-text">
            請攝影師再次核對上述相機裝備。請問您是否確定以上商品與數量？
        </p>
        
        <label class="confirm-checkbox">
            <input type="checkbox" id="chk-confirm-all">
            <span>我已確認清單無誤，並同意於 2-3 日內前往門市取貨。</span>
        </label>

        <div class="summary-row total">
            <span>應付總計</span>
            <span id="order-total" class="total-amount">$0.00</span>
        </div>

        <button class="btn-checkout" onclick="proceedToPayment()">確認無誤，前往付款 ➔</button>
    </div>
</div>

<script>
function loadOrderReview() {
    const cart = JSON.parse(sessionStorage.getItem('checkout_cart') || '[]');
    const total = parseFloat(sessionStorage.getItem('checkout_total') || '0');
    
    if (cart.length === 0) {
        window.location.href = 'main.php?page=cart';
        return;
    }
    
    const tbody = document.getElementById('review-tbody');
    let orderTotal = 0;
    
    tbody.innerHTML = cart.map(item => {
        const itemTotal = item.price * item.quantity;
        orderTotal += itemTotal;
        return `
            <tr>
                <td>
                    <div class="product-name">${escapeHtml(item.name)}</div>
                    ${item.accessories && item.accessories.length ? 
                        `<div class="accessory-tags">
                            ${item.accessories.map(a => `<span class="accessory-tag">+$${a.price} ${escapeHtml(a.name || '配件')}</span>`).join('')}
                        </div>` : ''}
                </td>
                <td class="text-center">${item.quantity}</td>
                <td class="text-right">$${Number(item.price).toLocaleString()}</td>
                <td class="text-right product-subtotal">$${Number(itemTotal).toLocaleString()}</td>
            </tr>
        `;
    }).join('');
    
    document.getElementById('order-total').innerText = '$' + orderTotal.toLocaleString();
}

function proceedToPayment() {
    const isChecked = document.getElementById('chk-confirm-all').checked;
    if (!isChecked) {
        alert('請先勾選確認方塊，以表示您確定以上商品與取貨條款。');
        return;
    }
    
    const total = parseFloat(document.getElementById('order-total').innerText.replace('$', '').replace(/,/g, ''));
    const pickupLocation = document.querySelector('input[name="pickup_location"]:checked')?.value || '觀塘核心概念店';
    
    sessionStorage.setItem('payment_total', total);
    sessionStorage.setItem('pickup_location', pickupLocation);
    
    window.location.href = 'main.php?page=credit_card_api';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

loadOrderReview();
</script>
