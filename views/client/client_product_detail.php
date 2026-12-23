<div class="detail-container" id="detail-container">
    <div class="loading" style="text-align:center; padding:50px;">載入中...</div>
</div>

<script>
// 從 URL 獲取產品 ID
function getProductId() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('id');
}

// 從 API 載入產品詳情
async function loadProductDetail() {
    const productId = getProductId();
    
    if (!productId) {
        document.getElementById('detail-container').innerHTML = '<div class="detail-container"><p style="color:red;">無效的產品 ID</p></div>';
        return;
    }
    
    try {
        const response = await fetch(`/api/products.php?controller=products&action=get&id=${productId}`);
        const product = await response.json();
        
        if (!product || !product.id) {
            document.getElementById('detail-container').innerHTML = '<div class="detail-container"><p style="color:red;">產品不存在</p></div>';
            return;
        }
        
        renderProductDetail(product);
    } catch (error) {
        console.error('載入失敗:', error);
        document.getElementById('detail-container').innerHTML = '<div class="detail-container"><p style="color:red;">載入失敗</p></div>';
    }
}

// 渲染產品詳情
function renderProductDetail(product) {
    const categoryText = product.category === 'Body' ? '全片幅無反機身' : (product.category === 'Lens' ? '專業鏡頭' : '原廠配件');
    const stockStatus = product.stock > 0 ? `🟢 庫存充足 (餘 ${product.stock} 件)` : '🔴 缺貨中';
    
    const html = `
        <div class="detail-main-info">
            <div class="detail-gallery">
                <div class="main-image-holder">
                    <img src="/api/products.php?controller=products&action=get_image&id=${product.id}" alt="${escapeHtml(product.name)}" onerror="this.src='/images/placeholder.jpg'">
                </div>
                <p class="zoom-tip">💡 提示：將滑鼠懸停於圖片上可放大細節</p>
            </div>

            <div class="detail-actions-box">
                <span class="detail-brand-tag">${escapeHtml(product.brand)} • ${categoryText}</span>
                <h1>${escapeHtml(product.name)}</h1>
                <p class="detail-stock-status">${stockStatus}</p>
                <div class="detail-price-tag">$${Number(product.price).toLocaleString()}</div>
                
                <p class="detail-short-desc">
                    ${escapeHtml(product.description || '暫無描述').replace(/\n/g, '<br>')}
                </p>

                <button class="btn-add-to-cart" onclick="addToCart(${product.id}, '${escapeHtml(product.name).replace(/'/g, "\\'")}', ${product.price})">📥 加到購物車</button>
            </div>
        </div>
    `;
    
    document.getElementById('detail-container').innerHTML = html;
}

// 加入購物車
function addToCart(id, name, price) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const existingIndex = cart.findIndex(item => item.id === id);
    
    if (existingIndex !== -1) {
        cart[existingIndex].quantity += 1;
    } else {
        cart.push({ id: id, name: name, price: price, quantity: 1 });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    alert(`已將 ${name} 加入購物車！`);
    updateCartCount();
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.querySelectorAll('.cart-count').forEach(el => el.innerText = count);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// 頁面載入
loadProductDetail();
updateCartCount();
</script>
