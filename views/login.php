<?php
// 檢查是否已登入
if (isset($_SESSION['user_id'])) {
    header('Location: main.php?page=home');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        
        if ($user['role'] === 'admin') {
            header('Location: admin.php');
        } else {
            header('Location: main.php?page=home');
        }
        exit;
    } else {
        $error = '帳號或密碼錯誤';
    }
}
?>

<script src="https://accounts.google.com/gsi/client" async defer></script>

<div class="login-body">
    <div class="login-card">
        <h2 class="login-title">LENS & BODY</h2>
        <p class="login-subtitle">請登入您的帳戶</p>
        
        <?php if ($error): ?>
            <div class="login-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" class="login-form">
            <div class="login-field">
                <label class="login-label">帳號 / Email</label>
                <input type="text" name="username" class="login-input" required>
            </div>
            <div class="login-field">
                <label class="login-label">密碼</label>
                <input type="password" name="password" class="login-input" required>
            </div>
            <button type="submit" class="login-btn">登入</button>
        </form>

        <div class="login-divider">
            <span>或</span>
        </div>
        
        <div class="google-login">
            <div id="g_id_onload"
                 data-client_id="<?= htmlspecialchars(Env::get('GOOGLE_CLIENT_ID', ''), ENT_QUOTES, 'UTF-8') ?>"
                 data-callback="handleGoogleLogin"
                 data-auto_prompt="false">
            </div>
            <div class="g_id_signin"
                 data-type="standard"
                 data-size="large"
                 data-theme="outline"
                 data-text="sign_in_with"
                 data-shape="rectangular"
                 data-width="318">
            </div>
        </div>

        <div class="login-register">
            還沒有帳號？ <a href="main.php?page=register" class="register-link">立即註冊</a>
        </div>
    </div>
</div>

<script>
function handleGoogleLogin(response) {
    const googleToken = response.credential;
    
    fetch('/api/google_auth.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ token: googleToken })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.user.role === 'admin' ? '/admin.php' : '/main.php?page=home';
        } else {
            alert(data.message || 'Google 登入失敗');
        }
    })
    .catch(err => {
        console.error('Google 登入錯誤:', err);
        alert('無法連接到伺服器');
    });
}
</script>
