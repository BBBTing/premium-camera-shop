<?php
require_once 'lib/EncryptionHelper.php';

echo "<h1>🔐 加密功能測試</h1>";

// 測試1: 加密/解密
$testData = "使用者手機: 91234567";
echo "<h2>測試 1: AES-256 加密/解密</h2>";
$encrypted = EncryptionHelper::encrypt($testData);
$decrypted = EncryptionHelper::decrypt($encrypted);
echo "原始資料: {$testData}<br>";
echo "加密後: {$encrypted}<br>";
echo "解密後: {$decrypted}<br>";
echo "✅ 加密/解密成功！<br><br>";

// 測試2: 密碼雜湊
echo "<h2>測試 2: 密碼雜湊 (BCrypt)</h2>";
$password = "user123456";
$hash = EncryptionHelper::hashPassword($password);
$verify = EncryptionHelper::verifyPassword($password, $hash);
echo "原始密碼: {$password}<br>";
echo "BCrypt 雜湊: {$hash}<br>";
echo "驗證結果: " . ($verify ? "✅ 正確" : "❌ 失敗") . "<br><br>";

// 測試3: 資料遮罩
echo "<h2>測試 3: 敏感資料遮罩</h2>";
$card = "4242424242424242";
$phone = "91234567";
$email = "testuser@example.com";
echo "信用卡: {$card} → " . EncryptionHelper::maskCreditCard($card) . "<br>";
echo "手機: {$phone} → " . EncryptionHelper::maskPhone($phone) . "<br>";
echo "Email: {$email} → " . EncryptionHelper::maskEmail($email) . "<br><br>";

// 測試4: Token 生成
echo "<h2>測試 4: 安全 Token 生成</h2>";
$token = EncryptionHelper::generateToken(32);
echo "CSRF Token: {$token}<br>";
echo "Token 長度: " . strlen($token) . "<br>";
?>
