<?php
// 檢查是否登入
if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

// 獲取用戶資料
$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="profile-container admin-panel-fade">
    <div class="content-header">
        <h1>⚙️ 帳戶設定與檔案管理</h1>
        <p>專屬攝影師會員：<strong><?php echo htmlspecialchars($user['full_name'] ?? $_SESSION['username']); ?></strong>。您可以在這裡修改您的聯絡資訊。</p>
    </div>

    <div class="profile-layout">
        <aside class="profile-sidebar">
            <ul class="profile-menu">
                <li class="active"><a href="main.php?page=profile">👤 個人基本資料</a></li>
                <li><a href="main.php?page=change_password">🔒 變更帳戶密碼</a></li>
                <li><a href="main.php?page=orders_list">🗂️ 歷史訂單紀錄</a></li>
            </ul>
        </aside>

        <div class="profile-main-content">
            <div id="message" style="display: none; padding: 12px; border-radius: 8px; margin-bottom: 20px;"></div>
            
            <form id="profileForm" class="premium-form" onsubmit="return false;">
                <div class="form-section-title">安全會員檔案 (Personal Profile)</div>
                
                <div class="form-group-row">
                    <div class="form-field">
                        <label>使用者帳號</label>
                        <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled style="opacity: 0.7;">
                    </div>
                    <div class="form-field">
                        <label>電子郵件</label>
                        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity: 0.7;">
                    </div>
                </div>

                <div class="form-group-row">
                    <div class="form-field">
                        <label>真實姓名 (Full Name)</label>
                        <input type="text" id="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>">
                    </div>
                    <div class="form-field">
                        <label>聯絡電話 (Phone Number)</label>
                        <input type="tel" id="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-field">
                    <label>預設收貨地址 (Default Shipping Address)</label>
                    <textarea id="shipping_address" rows="3"><?= htmlspecialchars($user['shipping_address'] ?? '') ?></textarea>
                </div>

                <div class="form-actions" style="margin-top: 32px; border-top: 1px solid var(--border-color); padding-top: 24px; text-align: right;">
                    <button type="submit" class="btn-save-profile" id="saveBtn">儲存檔案變更</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const saveBtn = document.getElementById('saveBtn');
    const messageDiv = document.getElementById('message');
    
    const data = {
        full_name: document.getElementById('full_name').value,
        phone: document.getElementById('phone').value,
        shipping_address: document.getElementById('shipping_address').value
    };
    
    saveBtn.disabled = true;
    saveBtn.textContent = '儲存中...';
    
    try {
        const response = await fetch('/api/update_profile.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showMessage('✅ ' + result.message, 'success');
        } else {
            showMessage('❌ ' + result.message, 'error');
        }
    } catch (error) {
        showMessage('❌ 網路錯誤，請稍後再試', 'error');
    } finally {
        saveBtn.disabled = false;
        saveBtn.textContent = '儲存檔案變更';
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
