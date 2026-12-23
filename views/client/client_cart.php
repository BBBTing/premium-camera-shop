<div class="cart-container admin-panel-fade">
    
    <div class="cart-main-list">
        <h2>你的購物車 (Items in Cart)</h2>
        
        <div id="cart-items">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>產品影像</th>
                        <th>產品名稱</th>
                        <th>單價</th>
                        <th>數量</th>
                        <th>小計</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody id="cart-tbody">
                    <tr><td colspan="6" style="text-align:center;">載入中...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="cart-summary-sidebar">
        <h3>訂單摘要 (Summary)</h3>
        <div class="summary-row">
            <span>商品小計 (Subtotal)</span>
            <span id="summary-subtotal">$0.00</span>
        </div>
        <div class="summary-row">
            <span>門市自取運費 (Pickup)</span>
            <span style="color: var(--status-shipped);">免運費 FREE</span>
        </div>
        <hr>
        <div class="summary-row total">
            <span>總計 (Total Amount)</span>
            <span id="summary-total" style="color: var(--accent-blue); font-size: 22px; font-weight:700;">$0.00</span>
        </div>
        
        <button class="btn-checkout" onclick="proceedToCheckout()">確認前往結帳 ➔</button>
    </div>
</div>

<script>
let productsMap = {};

// 呼叫 API 獲取所有產品資料
async function fetchProducts() {
    try {
        const response = await fetch('/api/products.php?controller=products&action=all');
        const products = await response.json();
        
        products.forEach(product => {
            productsMap[product.id] = product;
        });
        
        renderCart();
    } catch (error) {
        console.error('載入產品失敗:', error);
        renderCart();
    }
}

// 渲染購物車
function renderCart() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const tbody = document.getElementById('cart-tbody');
    
    if (cart.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;">購物車是空的</td></tr>';
        document.getElementById('summary-subtotal').innerText = '$0.00';
        document.getElementById('summary-total').innerText = '$0.00';
        return;
    }
    
    let subtotal = 0;
    let rows = '';
    
    for (let i = 0; i < cart.length; i++) {
        const item = cart[i];
        const product = productsMap[item.id];
        const productName = product ? product.name : item.name;
        const productPrice = product ? product.price : item.price;
        const itemTotal = productPrice * item.quantity;
        subtotal += itemTotal;
        
        rows += `
            <tr id="cart-item-${i}">
                <td class="cart-img-td">
                    <img src="/api/products.php?controller=products&action=get_image&id=${item.id}" alt="${escapeHtml(productName)}" onerror="this.src='/images/placeholder.jpg'">
                </td>
                <td><strong>${escapeHtml(productName)}</strong></td>
                <td>$${productPrice.toLocaleString()}</td>
                <td class="quantity-cell">
                    <div class="quantity-wrapper">
                        <button class="btn-qty" data-index="${i}" data-delta="-1">−</button>
                        <span class="quantity-num">${item.quantity}</span>
                        <button class="btn-qty" data-index="${i}" data-delta="1">+</button>
                    </div>
                </td>
                <td><strong>$${itemTotal.toLocaleString()}</strong></td>
                <td><button class="btn-remove" data-index="${i}">移除</button></td>
             </tr>
        `;
    }
    
    tbody.innerHTML = rows;
    document.getElementById('summary-subtotal').innerText = '$' + subtotal.toLocaleString();
    document.getElementById('summary-total').innerText = '$' + subtotal.toLocaleString();
    updateCartCount();
}

function updateQuantity(index, delta) {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    if (cart[index]) {
        cart[index].quantity += delta;
        if (cart[index].quantity <= 0) {
            cart.splice(index, 1);
        }
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
    }
}

function removeItem(index) {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.querySelectorAll('.cart-count').forEach(el => el.innerText = count);
}

function proceedToCheckout() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    if (cart.length === 0) {
        alert('您的購物車內空空如也，無法進行結帳。');
        return;
    }
    const total = parseFloat(document.getElementById('summary-total').innerText.replace('$', '').replace(/,/g, ''));
    sessionStorage.setItem('checkout_cart', JSON.stringify(cart));
    sessionStorage.setItem('checkout_total', total);
    window.location.href = 'main.php?page=order_review';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// 頁面載入
fetchProducts();
updateCartCount();

// 事件綁定
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('btn-qty')) {
        const index = parseInt(e.target.dataset.index);
        const delta = parseInt(e.target.dataset.delta);
        updateQuantity(index, delta);
    }
    if (e.target.classList.contains('btn-remove')) {
        const index = parseInt(e.target.dataset.index);
        removeItem(index);
    }
});
</script>
