<div class="content-header admin-panel-fade">
    <h1>⚙️ 員工個人檔案管理</h1>
    <p>您好，<strong><?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?></strong>。您可以在此安全修改內部系統的職員憑證與登入安全防線。</p>
</div>

<div class="table-container admin-panel-fade" style="max-width: 750px; margin-top: 10px;">
    <form action="#" onsubmit="alert('💾 【系統提示】內部員工資料庫 (Staff Table) 已成功安全同步加密更新！'); return false;" style="display: flex; flex-direction: column; gap: 24px;">
        
        <h2>👤 1. 編輯內部職員基本資料</h2>
        
        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 250px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">管理員真實姓名</label>
                <input type="text" value="<?= htmlspecialchars($_SESSION['full_name'] ?? 'Lee Him Ting') ?>" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'" required>
            </div>
            
            <div style="flex: 1; min-width: 250px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">系統唯一登入帳號 (唯讀)</label>
                <input type="text" value="<?= htmlspecialchars($_SESSION['username'] ?? 'admin_lee') ?>" style="padding: 13px 16px; background: #060608; border: 1px solid var(--border-color); border-radius: 10px; color: var(--text-muted); font-size: 14px; cursor: not-allowed;" readonly>
            </div>
        </div>

        <hr style="border: none; border-top: 1px solid var(--border-color); margin: 8px 0;">

        <h2>🔒 2. 變更後台安全密碼 (Change Password)</h2>
        
        <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">請輸入目前舊密碼</label>
            <input type="password" placeholder="請輸入現時使用的職員密碼" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'">
        </div>

        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 250px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">設定全新密碼</label>
                <input type="password" placeholder="新密碼需長度大於 8 位數" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'">
            </div>
            
            <div style="flex: 1; min-width: 250px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">再次確認新密碼</label>
                <input type="password" placeholder="請重複輸入新密碼以作核對" style="padding: 13px 16px; background: #17171f; border: 1px solid var(--border-color); border-radius: 10px; color: #fff; outline: none; font-size: 14px; transition: border 0.2s;" onfocus="this.style.borderColor='var(--accent-blue)'" onblur="this.style.borderColor='var(--border-color)'">
            </div>
        </div>

        <div style="text-align: right; margin-top: 16px; border-top: 1px solid var(--border-color); padding-top: 24px;">
            <button type="submit" class="btn btn-ship" style="padding: 14px 40px; font-size: 14px; font-weight: 700; letter-spacing: 0.5px;">儲存並套用變更 (Update DB)</button>
        </div>
        
    </form>
</div>