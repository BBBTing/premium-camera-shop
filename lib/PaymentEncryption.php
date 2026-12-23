<?php
require_once __DIR__ . '/EncryptionHelper.php';

class PaymentEncryption {
    
    // 加密付款資料
    public static function encryptPaymentData($cardNumber, $expiry, $cvv) {
        $paymentData = json_encode([
            'card_last4' => substr($cardNumber, -4),
            'expiry' => $expiry,
            'cvv_hash' => hash('sha256', $cvv),
            'timestamp' => time(),
            'token' => EncryptionHelper::generateToken()
        ]);
        
        return EncryptionHelper::encrypt($paymentData);
    }
    
    // Luhn 演算法驗證信用卡號
    public static function validateCardNumber($cardNumber) {
        $cardNumber = preg_replace('/\D/', '', $cardNumber);
        $sum = 0;
        $alt = false;
        for ($i = strlen($cardNumber) - 1; $i >= 0; $i--) {
            $n = (int)$cardNumber[$i];
            if ($alt) {
                $n *= 2;
                if ($n > 9) $n -= 9;
            }
            $sum += $n;
            $alt = !$alt;
        }
        return ($sum % 10) == 0;
    }
    
    // 記錄加密操作日誌
    public static function logEncryptionAction($action, $userId, $ip) {
        global $pdo;
        if (!$pdo) return;
        try {
            $stmt = $pdo->prepare("INSERT INTO encryption_logs (action, user_id, ip_address) VALUES (?, ?, ?)");
            $stmt->execute([$action, $userId, $ip]);
        } catch(Exception $e) {
            // 日誌記錄失敗不影響主流程
        }
    }
}
?>
