<?php
// 檢查是否登入
if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}
?>

<div class="profile-container admin-panel-fade">
    <div class="content-header">
        <h1>⚙️ 帳戶設定與檔案管理</h1>
        <p>專屬攝影師會員：<strong><?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?></strong>。為了保障您的帳戶安全，請定期更新您的密碼。</p>
    </div>

    <div class="profile-layout">
        <aside class="profile-sidebar">
            <ul class="profile-menu">
                <li><a href="main.php?page=profile">👤 個人基本資料</a></li>
                <li class="active"><a href="main.php?page=change_password">🔒 變更帳戶密碼</a></li>
                <li><a href="main.php?page=orders_list">🗂️ 歷史訂單紀錄</a></li>
            </ul>
        </aside>

        <div class="profile-main-content">
            <div id="message" style="display: none; padding: 12px; border-radius: 8px; margin-bottom: 20px;"></div>
            
            <form id="passwordForm" class="premium-form" onsubmit="return false;">
                <div class="form-section-title">變更安全密碼 (Change Password)</div>
                
                <div class="form-field">
                    <label>目前舊密碼 (Current Password)</label>
                    <input type="password" id="old_password" placeholder="請輸入您現時使用的登入密碼" required>
                </div>

                <div class="form-group-row">
                    <div class="form-field">
                        <label>全新密碼 (New Password)</label>
                        <input type="password" id="new_password" placeholder="新密碼長度至少為 6 位數" required minlength="6">
                    </div>
                    <div class="form-field">
                        <label>確認新密碼 (Confirm New Password)</label>
                        <input type="password" id="confirm_password" placeholder="請再次輸入全新密碼以作核對" required>
                    </div>
                </div>

                <div class="form-actions" style="margin-top: 32px; border-top: 1px solid var(--border-color); padding-top: 24px; text-align: right;">
                    <button type="submit" class="btn-save-profile" id="changeBtn">儲存新密碼設定</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('passwordForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const oldPassword = document.getElementById('old_password').value;
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const changeBtn = document.getElementById('changeBtn');
    const messageDiv = document.getElementById('message');
    
    messageDiv.style.display = 'none';
    
    if (!oldPassword || !newPassword || !confirmPassword) {
        showMessage('請填寫所有欄位', 'error');
        return;
    }
    
    if (newPassword.length < 6) {
        showMessage('新密碼長度至少需要 6 位', 'error');
        return;
    }
    
    if (newPassword !== confirmPassword) {
        showMessage('兩次輸入的新密碼不一致', 'error');
        return;
    }
    
    changeBtn.disabled = true;
    changeBtn.textContent = '處理中...';
    
    try {
        const response = await fetch('/api/change_password.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                old_password: oldPassword,
                new_password: newPassword
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showMessage('✅ ' + data.message, 'success');
            document.getElementById('old_password').value = '';
            document.getElementById('new_password').value = '';
            document.getElementById('confirm_password').value = '';
        } else {
            showMessage('❌ ' + data.message, 'error');
        }
    } catch (error) {
        showMessage('❌ 網路錯誤，請稍後再試', 'error');
    } finally {
        changeBtn.disabled = false;
        changeBtn.textContent = '儲存新密碼設定';
    }
});

function showMessage(msg, type) {
    const messageDiv = document.getElementById('message');
    messageDiv.innerHTML = msg;
    messageDiv.style.display = 'block';
    
    if (type === 'success') {
        messageDiv.style.backgroundColor = 'rgba(52,199,89,0.1)';
        messageDiv.style.color = '#34c759';
        messageDiv.style.border = '1px solid rgba(52,199,89,0.3)';
    } else {
        messageDiv.style.backgroundColor = 'rgba(255,69,58,0.1)';
        messageDiv.style.color = '#ff453a';
        messageDiv.style.border = '1px solid rgba(255,69,58,0.3)';
    }
    
    setTimeout(() => {
        messageDiv.style.display = 'none';
    }, 3000);
}
</script>
