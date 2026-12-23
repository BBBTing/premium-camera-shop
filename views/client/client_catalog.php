<div class="catalog-container">
    <aside class="catalog-sidebar">
        <h3>篩選條件 (Filters)</h3>
        
        <div class="filter-group">
            <h4>品牌 Brand</h4>
            <label><input type="radio" name="brand-filter" value="all" checked onchange="filterProducts()"> 全部品牌</label>
            <label><input type="radio" name="brand-filter" value="Sony" onchange="filterProducts()"> Sony</label>
            <label><input type="radio" name="brand-filter" value="Canon" onchange="filterProducts()"> Canon</label>
            <label><input type="radio" name="brand-filter" value="Nikon" onchange="filterProducts()"> Nikon</label>
            <label><input type="radio" name="brand-filter" value="Third-Party" onchange="filterProducts()"> Third-Party</label>
        </div>

        <div class="filter-group">
            <h4>類別 Category</h4>
            <label><input type="radio" name="cat-filter" value="all" checked onchange="filterProducts()"> 全部商品</label>
            <label><input type="radio" name="cat-filter" value="Body" onchange="filterProducts()"> 相機機身</label>
            <label><input type="radio" name="cat-filter" value="Lens" onchange="filterProducts()"> 專業鏡頭</label>
            <label><input type="radio" name="cat-filter" value="Accessory" onchange="filterProducts()"> 原廠配件</label>
        </div>
    </aside>

    <div class="catalog-main">
        <div class="catalog-header">
            <h2>所有產品 (<span id="product-count">0</span>)</h2>
        </div>

        <div class="products-grid" id="catalog-grid">
            <div class="loading" style="text-align:center; padding:50px;">載入中...</div>
        </div>
    </div>
</div>

<script>
let allProducts = [];

// 從 API 載入產品
async function loadProducts() {
    try {
        const response = await fetch('/api/products.php?controller=products&action=all');
        const data = await response.json();
        
        if (Array.isArray(data)) {
            allProducts = data;
            renderProducts();
        } else {
            console.error('API 錯誤:', data);
            document.getElementById('catalog-grid').innerHTML = '<div class="loading" style="color:#ff453a;">載入失敗</div>';
        }
    } catch (error) {
        console.error('載入錯誤:', error);
        document.getElementById('catalog-grid').innerHTML = '<div class="loading" style="color:#ff453a;">載入失敗</div>';
    }
}

// 渲染產品
function renderProducts() {
    const brand = document.querySelector('input[name="brand-filter"]:checked')?.value || 'all';
    const cat = document.querySelector('input[name="cat-filter"]:checked')?.value || 'all';
    
    const filtered = allProducts.filter(product => {
        const brandMatch = brand === 'all' || product.brand === brand;
        const catMatch = cat === 'all' || product.category === cat;
        return brandMatch && catMatch;
    });
    
    const grid = document.getElementById('catalog-grid');
    document.getElementById('product-count').innerText = filtered.length;
    
    if (filtered.length === 0) {
        grid.innerHTML = '<div class="loading">暫無商品</div>';
        return;
    }
    
    grid.innerHTML = filtered.map(product => `
        <div class="product-card" data-brand="${escapeHtml(product.brand)}" data-category="${escapeHtml(product.category)}">
            <div class="product-img">
                <img src="/api/products.php?controller=products&action=get_image&id=${product.id}" alt="${escapeHtml(product.name)}" onerror="this.src='/images/placeholder.jpg'">
            </div>
            <div class="product-details">
                <span class="product-brand-tag">${escapeHtml(product.brand)}</span>
                <h4 class="product-name">${escapeHtml(product.name)}</h4>
                <p class="product-price">$${Number(product.price).toLocaleString()}</p>
                <a href="main.php?page=product_detail&id=${product.id}" class="btn-view">查看詳情</a>
            </div>
        </div>
    `).join('');
}

// 篩選功能
function filterProducts() {
    renderProducts();
}

// 防止 XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// 頁面載入時讀取產品
loadProducts();
</script>
