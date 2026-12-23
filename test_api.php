<?php
// 簡單測試 API 連線

$api_url = 'http://localhost:8000/api/login.php';
$test_data = ['username' => 'tom', 'password' => '123456'];

// 使用 curl 呼叫 API
$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($test_data));

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>API 測試</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #0c0c0e; color: #fff; }
        .success { color: #34c759; }
        .error { color: #ff453a; }
        pre { background: #1a1a1e; padding: 15px; border-radius: 8px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🔌 API 連線測試</h1>
    
    <h2>請求資訊：</h2>
    <p>API URL: <?= htmlspecialchars($api_url) ?></p>
    <p>請求資料: <pre><?= json_encode($test_data, JSON_PRETTY_PRINT) ?></pre></p>
    
    <h2>回應結果：</h2>
    
    <?php if ($error): ?>
        <p class="error">❌ CURL 錯誤: <?= htmlspecialchars($error) ?></p>
    <?php else: ?>
        <p>HTTP 狀態碼: <?= $http_code ?></p>
        <p>回應內容:</p>
        <pre><?= htmlspecialchars($response) ?></pre>
        
        <?php 
        $data = json_decode($response, true);
        if ($data && isset($data['success'])): 
        ?>
            <h2>解析結果：</h2>
            <?php if ($data['success']): ?>
                <p class="success">✅ 登入成功！</p>
                <p>用戶: <?= htmlspecialchars($data['user']['username']) ?></p>
                <p>角色: <?= htmlspecialchars($data['user']['role']) ?></p>
                <?php if (isset($data['token'])): ?>
                    <p>Token: <?= substr($data['token'], 0, 50) ?>...</p>
                <?php endif; ?>
            <?php else: ?>
                <p class="error">❌ 登入失敗: <?= htmlspecialchars($data['message']) ?></p>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>
    
    <hr>
    <p><a href="login.php" style="color: #007aff;">返回登入頁面</a></p>
</body>
</html>
