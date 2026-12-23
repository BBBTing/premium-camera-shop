<?php
// 安全撈取 URL 上的商品編號
$prodId = isset($_GET['id']) ? (int)$_GET['id'] : 1;
?>
<div class="content-header admin-panel-fade">
    <h1>⚙️ 商品參數詳情與修改控制流</h1>
    <p>您正在審查內部商品編號：<span style="color: var(--accent-blue); font-weight: 700;">#PROD-<?= sprintf("%04d", $prodId) ?></span> 的實時核心規格與倉庫庫存盤點。</p>
</div>

<div class="admin-panel-fade" style="margin-bottom: 24px;">
    <a href="admin.php?page=manage_products" style="color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--text-muted)'">← 返回現時商品管理清單</a>
</div>

<div class="profile-layout admin-panel-fade" style="display: flex; gap: 32px; align-items: flex-start;">
    
    <div class="table-container" style="width: 320px; text-align: center; padding: 30px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px; box-shadow: 0 8px 24px rgba(0,0,0,0.2);">
        <span style="color: var(--text-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; display: block; margin-bottom: 15px;">庫存硬照預覽</span>
        
        <div style="background: radial-gradient(circle at center, #1f1f27 0%, #09090d 100%); width: 100%; height: 240px; border-radius: 12px; display: flex; justify-content: center; align-items: center; padding: 20px; border: 1px solid var(--border-color);" id="detail-image-box">
            <img id="detail-img-element" src="images/products/sony_a7iv.jpg" alt="Product" style="max-width: 100%; max-height: 100%; object-fit: contain; transition: transform 0.3s ease;">
        </div>
        
        <input type="file" id="change-img-file" accept="image/*" style="display: none;" onchange="updateDetailImage(this)">
        <button type="button" class="btn" style="margin-top: 20px; width: 100%; background: rgba(255,255,255,0.03); color: var(--text-muted); border: 1px solid var(--border-color);" onclick="document.getElementById('change-img-file').click()">更換商品宣傳照</button>
    </div>

    <div class="table-container" style="flex: 1; padding: 40px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px;">
        <form action="#" onsubmit="triggerDBUpdate(event)" style="display: flex; flex-direction: column; gap: 24px;">
            
            <h3 style="font-size: 16px; font-weight: 700; border-bottom: 1px solid var(--border-color); padding-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">📋 修改商品核心參數 (Update Specification)</h3>
            
            <div style="display: flex; flex-direction: column; gap: 8px; text-align: left;">
                <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">商品官方名稱</label>
                <input type="text" id="edit-name" value="Sony Alpha 7 IV" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'" required>
            </div>

            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px; display: flex; flex-direction: column; gap: 8px; text-align: left;">
                    <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">原廠品牌 (唯讀防錯)</label>
                    <select id="edit-brand" style="padding: 13px 16px; background: #060608; border: 1px solid var(--border-color); border-radius: 10px; color: var(--text-muted); outline: none; font-size: 14px; cursor: not-allowed;" disabled>
                        <option value="Sony">Sony (索尼系統)</option>
                        <option value="Canon">Canon (佳能系統)</option>
                        <option value="Nikon">Nikon (尼康系統)</option>
                    </select>
                </div>

                <div style="flex: 1; min-width: 200px; display: flex; flex-direction: column; gap: 8px; text-align: left;">
                    <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">機材類別</label>
                    <select id="edit-cat" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; cursor: pointer; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'">
                        <option value="Body">相機機身 (Body)</option>
                        <option value="Lens">專業鏡頭 (Lens)</option>
                        <option value="Accessory">原廠高級配件 (Accessory)</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px; display: flex; flex-direction: column; gap: 8px; text-align: left;">
                    <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">零售單價 (HKD)</label>
                    <input type="number" id="edit-price" value="18000" min="1" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'" required>
                </div>

                <div style="flex: 1; min-width: 200px; display: flex; flex-direction: column; gap: 8px; text-align: left;">
                    <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">現時更新倉庫庫存量 (Update Quantity)</label>
                    <input type="number" id="edit-stock" value="15" min="0" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'" required>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 8px; text-align: left;">
                <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">官方詳細機材描述</label>
                <textarea id="edit-desc" style="width: 100%; height: 100px; padding: 14px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; resize: none; line-height: 1.6; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'" required>配備全新 3300 萬像素全片幅背照式 CMOS 感應器，帶來頂尖的實時眼睛自動對焦與 4K 專業短片錄製能力。</textarea>
            </div>

            <div style="text-align: right; margin-top: 12px; border-top: 1px solid var(--border-color); padding-top: 20px;">
                <button type="submit" class="btn btn-ship" style="padding: 14px 40px; font-size: 14px; font-weight: 700; letter-spacing: 0.5px;">💾 儲存並執行資料庫更新 (Execute UPDATE)</button>
            </div>

        </form>
    </div>
</div>

<script>
// 💡 智能模擬：根據網址傳過來的 ID 自動動態填入對應的商品數據
window.addEventListener('DOMContentLoaded', () => {
    const prodId = <?= $prodId ?>;
    const nameInput = document.getElementById('edit-name');
    const brandInput = document.getElementById('edit-brand');
    const catInput = document.getElementById('edit-cat');
    const priceInput = document.getElementById('edit-price');
    const stockInput = document.getElementById('edit-stock');
    const descInput = document.getElementById('edit-desc');
    const imgElement = document.getElementById('detail-img-element');

    if (prodId === 4) {
        nameInput.value = "Canon RF 50mm f/1.2L USM";
        brandInput.value = "Canon";
        catInput.value = "Lens";
        priceInput.value = "17200";
        stockInput.value = "2";
        descInput.value = "佳能紅圈大三元頂級定焦鏡頭，f/1.2 超大光圈帶來極致唯美的背景虛化與低光拍攝能力。";
        imgElement.src = "images/products/canon_rf50.jpg";
    } else if (prodId === 7) {
        nameInput.value = "Sony NP-FZ100 原廠鋰電池";
        brandInput.value = "Sony";
        catInput.value = "Accessory";
        priceInput.value = "650";
        stockInput.value = "42";
        descInput.value = "索尼原廠高容量 Z 系列電池，為 Alpha 系列相機提供持久耐用的續航電力防線。";
        imgElement.src = "images/products/sony_battery.jpg";
    }
});

// 職員現場更換圖片即時預覽流
function updateDetailImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('detail-img-element').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// 觸發模擬 SQL UPDATE 的資料庫確認提示
function triggerDBUpdate(e) {
    e.preventDefault();
    const name = document.getElementById('edit-name').value;
    const price = document.getElementById('edit-price').value;
    const stock = document.getElementById('edit-stock').value;

    alert(
        `💾 【UPDATE 成功】商品參數已安全同步同步更新至資料庫！\n\n` +
        `📦 商品名稱: ${name}\n` +
        `💰 最新定價: $${Number(price).toLocaleString()}.00\n` +
        `🏭 調整後庫存: ${stock} 件\n\n` +
        `前台網店已同步清除緩存，即時顯示最新庫存數量。`
    );
    window.location.href = 'admin.php?page=manage_products';
}
</script>