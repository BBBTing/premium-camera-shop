<?php
class EncryptionHelper {
    private static $encryptionKey = null;
    private static $cipher = 'AES-256-CBC';
    
    // 獲取加密密鑰
    private static function getKey() {
        if (self::$encryptionKey === null) {
            $keyFile = __DIR__ . '/../config/encryption_key.php';
            if (file_exists($keyFile)) {
                self::$encryptionKey = include($keyFile);
            } else {
                // 生成新密鑰
                self::$encryptionKey = base64_encode(openssl_random_pseudo_bytes(32));
                file_put_contents($keyFile, '<?php return "' . self::$encryptionKey . '"; ?>');
                chmod($keyFile, 0600);
            }
        }
        return base64_decode(self::$encryptionKey);
    }
    
    // 加密函數
    public static function encrypt($data) {
        if ($data === null || $data === '') return null;
        
        $ivLength = openssl_cipher_iv_length(self::$cipher);
        $iv = openssl_random_pseudo_bytes($ivLength);
        $encrypted = openssl_encrypt($data, self::$cipher, self::getKey(), 0, $iv);
        
        return base64_encode($iv . $encrypted);
    }
    
    // 解密函數
    public static function decrypt($encryptedData) {
        if ($encryptedData === null || $encryptedData === '') return null;
        
        $decoded = base64_decode($encryptedData);
        $ivLength = openssl_cipher_iv_length(self::$cipher);
        $iv = substr($decoded, 0, $ivLength);
        $encrypted = substr($decoded, $ivLength);
        
        return openssl_decrypt($encrypted, self::$cipher, self::getKey(), 0, $iv);
    }
    
    // 密碼雜湊
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
    
    // 驗證密碼
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    // 生成安全 token
    public static function generateToken($length = 32) {
        return bin2hex(openssl_random_pseudo_bytes($length));
    }
    
    // 信用卡號遮罩
    public static function maskCreditCard($cardNumber) {
        return '**** **** **** ' . substr($cardNumber, -4);
    }
    
    // 手機號碼遮罩
    public static function maskPhone($phone) {
        if (strlen($phone) >= 7) {
            return substr($phone, 0, 3) . '****' . substr($phone, -4);
        }
        return '****';
    }
    
    // Email 遮罩
    public static function maskEmail($email) {
        $parts = explode('@', $email);
        $name = $parts[0];
        if (strlen($name) >= 4) {
            $maskedName = substr($name, 0, 2) . '****' . substr($name, -2);
        } else {
            $maskedName = $name[0] . '***';
        }
        return $maskedName . '@' . $parts[1];
    }
}
?>
