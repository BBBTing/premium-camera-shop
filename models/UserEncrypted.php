<?php
require_once __DIR__ . '/../lib/EncryptionHelper.php';

class UserEncrypted {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // 註冊新使用者（加密敏感資料）
    public function registerWithEncryption($data) {
        // 檢查是否已存在
        $check = $this->pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->execute([$data['username'], $data['email']]);
        if ($check->fetch()) {
            return ['success' => false, 'message' => '帳號或 Email 已存在'];
        }
        
        // 加密敏感資料
        $encryptedPhone = $data['phone'] ? EncryptionHelper::encrypt($data['phone']) : null;
        $encryptedAddress = $data['shipping_address'] ? EncryptionHelper::encrypt($data['shipping_address']) : null;
        
        $hashedPassword = EncryptionHelper::hashPassword($data['password']);
        $sql = "INSERT INTO users (username, password, email, full_name, encrypted_phone, encrypted_address, role) 
                VALUES (?, ?, ?, ?, ?, ?, 'customer')";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([
            $data['username'],
            $hashedPassword,
            $data['email'],
            $data['full_name'] ?? null,
            $encryptedPhone,
            $encryptedAddress
        ]);
        
        return ['success' => $result, 'message' => $result ? '註冊成功' : '註冊失敗'];
    }
    
    // 獲取使用者資料（自動解密）
    public function getDecryptedUser($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // 解密敏感資料
            $user['phone_decrypted'] = $user['encrypted_phone'] ? EncryptionHelper::decrypt($user['encrypted_phone']) : null;
            $user['address_decrypted'] = $user['encrypted_address'] ? EncryptionHelper::decrypt($user['encrypted_address']) : null;
            
            // 遮罩版本（用於顯示）
            $user['phone_masked'] = $user['phone_decrypted'] ? EncryptionHelper::maskPhone($user['phone_decrypted']) : null;
            $user['email_masked'] = EncryptionHelper::maskEmail($user['email']);
        }
        
        return $user;
    }
}
?>
