<?php
// 如果已經登入，跳轉到首頁
if (isset($_SESSION['user_id'])) {
    header('Location: main.php?page=home');
    exit;
}
?>

<link rel="stylesheet" href="views/client_style.css">

<div class="register-container">
    <h2 class="register-title">建立您的攝影檔案</h2>
    <p class="register-subtitle">註冊成為會員，享受專屬光學產品尊崇禮遇。</p>
    
    <div id="errorMsg" class="register-error" style="display: none;"></div>
    <div id="successMsg" class="register-success" style="display: none;"></div>
    
    <form id="registerForm" onsubmit="return false;">
        <div class="register-field">
            <label class="register-label">登入帳號 *</label>
            <input type="text" id="username" class="register-input" required>
        </div>
        <div class="register-field">
            <label class="register-label">真實姓名</label>
            <input type="text" id="fullname" class="register-input">
        </div>
        <div class="register-field">
            <label class="register-label">電子郵件 *</label>
            <input type="email" id="email" class="register-input" required>
        </div>
        <div class="register-field">
            <label class="register-label">密碼 *</label>
            <input type="password" id="password" class="register-input" required minlength="6">
        </div>
        <div class="register-field">
            <label class="register-label">確認密碼 *</label>
            <input type="password" id="confirm_password" class="register-input" required>
        </div>
        <button type="submit" class="register-btn" id="registerBtn">完成註冊</button>
    </form>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value.trim();
    const fullname = document.getElementById('fullname').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    
    document.getElementById('errorMsg').style.display = 'none';
    document.getElementById('successMsg').style.display = 'none';
    
    if (!username || !email || !password) {
        showError('請填寫所有必填欄位');
        return;
    }
    
    if (password !== confirm) {
        showError('兩次輸入的密碼不一致');
        return;
    }
    
    if (password.length < 6) {
        showError('密碼長度至少 6 位');
        return;
    }
    
    const registerBtn = document.getElementById('registerBtn');
    registerBtn.disabled = true;
    registerBtn.textContent = '註冊中...';
    
    try {
        const response = await fetch('/api/register.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                username: username,
                full_name: fullname,
                email: email,
                password: password
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showSuccess('註冊成功！正在跳轉到登入頁面...');
            setTimeout(() => {
                window.location.href = '/login.php';
            }, 2000);
        } else {
            showError(data.message || '註冊失敗');
            registerBtn.disabled = false;
            registerBtn.textContent = '完成註冊';
        }
    } catch (error) {
        showError('網路錯誤，請稍後再試');
        registerBtn.disabled = false;
        registerBtn.textContent = '完成註冊';
    }
});

function showError(msg) {
    const errorDiv = document.getElementById('errorMsg');
    errorDiv.textContent = msg;
    errorDiv.style.display = 'block';
}

function showSuccess(msg) {
    const successDiv = document.getElementById('successMsg');
    successDiv.textContent = msg;
    successDiv.style.display = 'block';
}
</script>
