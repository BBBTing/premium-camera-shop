<div class="content-header admin-panel-fade">
    <h1>📷 旗艦相機產品上架與資料庫錄入</h1>
    <p>在此為 LENS & BODY 新增全新無反機身、專業光學鏡頭或原廠配件。表單已啟動嚴格防錯驗證機制。</p>
</div>

<div class="table-container admin-panel-fade" style="max-width: 850px; margin-top: 10px;">
    <h2>📝 新增商品表單 (Insert New Product to DB)</h2>
    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 32px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px;">
        提示：為了維護前台分類之精準度，除必要項目外，一律限制採用下拉式選單（Select Bar）進行資料輸入。
    </p>

    <form action="#" method="POST" enctype="multipart/form-data" onsubmit="handleProductSubmit(event)" style="display: flex; flex-direction: column; gap: 24px;">
        
        <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">商品官方名稱 (Product Name)</label>
            <input type="text" id="prod-name" placeholder="例如: Leica M11-P 數碼旁軸相機" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'" required>
        </div>

        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            
            <div style="flex: 1; min-width: 230px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">光學品牌 (Brand Bar)</label>
                <select id="prod-brand" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; cursor: pointer; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'">
                    <option value="Sony">Sony (索尼無反系統)</option>
                    <option value="Canon">Canon (佳能光學影像)</option>
                    <option value="Nikon">Nikon (尼康純粹實力)</option>
                    <option value="Leica">Leica (徠卡奢華精品)</option>
                </select>
            </div>

            <div style="flex: 1; min-width: 230px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">機材類別 (Category Bar)</label>
                <select id="prod-cat" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; cursor: pointer; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'">
                    <option value="Body">相機機身 (Body)</option>
                    <option value="Lens">專業鏡頭 (Lens)</option>
                    <option value="Accessory">原廠高級配件 (Accessory)</option>
                </select>
            </div>

        </div>

        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 230px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">零售單價 (Price HKD)</label>
                <input type="number" id="prod-price" min="1" placeholder="例如: 18000" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'" required>
            </div>

            <div style="flex: 1; min-width: 230px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">初始入庫數量 (Stock Quantity)</label>
                <select id="prod-stock" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; cursor: pointer; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'">
                    <option value="5">5 部 / 鏡 (限量調貨)</option>
                    <option value="10" selected>10 部 / 鏡 (標準首批)</option>
                    <option value="20">20 部 / 鏡 (充足供應)</option>
                    <option value="50">50 部 / 鏡 (大量現貨)</option>
                </select>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">商品宣傳硬照上傳 (Product Image Upload)</label>
            
            <div id="image-upload-zone" style="border: 2px dashed var(--border-color); border-radius: 14px; padding: 40px; text-align: center; background: rgba(0,0,0,0.15); cursor: pointer; transition: all 0.3s ease; position: relative; overflow: hidden;" onclick="document.getElementById('prod-image').click()" onmouseover="this.style.borderColor='var(--accent-blue)'; this.style.background='rgba(0,122,255,0.02)'" onmouseleave="this.style.borderColor='var(--border-color)'; this.style.background='rgba(0,0,0,0.15)'">
                
                <input type="file" id="prod-image" accept="image/*" style="display: none;" onchange="previewProductImage(this)">
                
                <div id="upload-zone-prompt">
                    <div style="font-size: 32px; margin-bottom: 12px;">📤</div>
                    <div style="font-size: 14px; font-weight: 600; color: #fff; margin-bottom: 6px;">點擊選取或拖曳相機相片至此</div>
                    <div style="font-size: 12px; color: var(--text-muted);">支援 PNG, JPG, WEBP 格式 (建置規格 800x800 最優)</div>
                </div>

                <div id="upload-zone-preview" style="display: none; width: 100%; height: 100%; justify-content: center; align-items: center; gap: 20px;">
                    <img id="preview-img-element" src="#" alt="Preview" style="max-height: 150px; object-fit: contain; border-radius: 8px; border: 1px solid var(--border-color); background: #060608; padding: 10px;">
                    <div style="text-align: left;">
                        <div style="color: var(--status-shipped); font-weight: 700; font-size: 14px; margin-bottom: 4px;">🟢 圖片快取加載成功 !</div>
                        <p style="color: var(--text-muted); font-size: 12px;" id="preview-file-info">File_Ready.jpg</p>
                        <span style="font-size: 12px; color: var(--accent-blue); text-decoration: underline; margin-top: 8px; display: inline-block;">更換其他相片</span>
                    </div>
                </div>

            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">商品詳細規格與文案描述 (Specification Description)</label>
            <textarea id="prod-desc" placeholder="請在此輸入相機核心感光元件、對焦系統及鏡頭光學結構等專業規格文案..." style="width: 100%; height: 120px; padding: 14px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; resize: none; line-height: 1.6; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'" required></textarea>
        </div>

        <div style="text-align: right; margin-top: 16px; border-top: 1px solid var(--border-color); padding-top: 24px;">
            <button type="submit" class="btn btn-ship" style="padding: 14px 44px; font-size: 14px; font-weight: 700; letter-spacing: 0.5px;">🚀 執行資料庫錄入 (Insert New Record)</button>
        </div>

    </form>
</div>

<script>
// 1. 處理高奢感圖片實時非同步預覽流
function previewProductImage(input) {
    const promptZone = document.getElementById('upload-zone-prompt');
    const previewZone = document.getElementById('upload-zone-preview');
    const previewImg = document.getElementById('preview-img-element');
    const fileInfo = document.getElementById('preview-file-info');

    if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();

        // 讀取檔案流完成後動態渲染
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            fileInfo.innerText = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
            
            // 開啟縮圖，隱藏指示文字
            promptZone.style.display = 'none';
            previewZone.style.display = 'flex';
        }
        reader.readAsDataURL(file);
    }
}

// 2. 模擬高分落單處理機制 (CRUD Create 提示)
function handleProductSubmit(e) {
    e.preventDefault();
    
    const name = document.getElementById('prod-name').value;
    const brand = document.getElementById('prod-brand').value;
    const cat = document.getElementById('prod-cat').value;
    const price = document.getElementById('prod-price').value;
    const stock = document.getElementById('prod-stock').value;

    alert(
        `🎉 【INSERT 成功】商品已順利寫入資料庫！\n\n` +
        `📦 商品名稱: ${name}\n` +
        `🏷️ 品牌/分類: ${brand} / ${cat}\n` +
        `💰 零售單價: $${Number(price).toLocaleString()}.00\n` +
        `🏭 初始庫存: ${stock} 件\n\n` +
        `系統已同步通知前台 Catalog 更新緩存。`
    );
    
    // 落單成功後自動清空表單，還原上傳區
    e.target.reset();
    document.getElementById('upload-zone-prompt').style.display = 'block';
    document.getElementById('upload-zone-preview').style.display = 'none';
}
</script>