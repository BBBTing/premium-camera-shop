<?php
// api/stripe_payment.php

// 1. 🛑 核心關鍵：徹底阻斷新版 PHP (PHP 8.5+) 的 Deprecated 警告混入輸出，確保 JSON 100% 純淨
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');

// 2. 載入 Stripe SDK 與環境變數設定
require_once __DIR__ . '/../stripe-php/init.php';
require_once __DIR__ . '/../config/env.php';

// 自動從 .env 獲取金鑰，如果找不到則使用你填入的預設私鑰
\Stripe\Stripe::setApiKey(Env::get('STRIPE_SECRET_KEY', 'sk_test_你的真實測試私鑰'));

try {
    // 3. 讀取前端傳過來的 JSON 原始資料
    $inputData = file_get_contents('php://input');
    $data = json_decode($inputData, true);
    
    $amount = isset($data['amount']) ? intval($data['amount']) : 0;
    $paymentMethodId = isset($data['payment_method_id']) ? $data['payment_method_id'] : '';

    // 4. 基本安全性參數檢查
    if (empty($paymentMethodId) || $amount <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false, 
            'message' => '無效的付款資料（金額必須大於 0 且必須包含有效的支付方法 ID）'
        ]);
        exit;
    }

    // 5. 向 Stripe 官方發起 PaymentIntent (交易意向)
    // 💡 提示：前端傳來的 amount 已經乘過 100 變成「分」了，這裡直接傳入即可
    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => $amount,
        'currency' => 'hkd',
        'payment_method' => $paymentMethodId,
        'confirmation_method' => 'manual',
        'confirm' => true,
        // 配合新版 Stripe 規範，手動確認時必須綁定一個 return_url
        'return_url' => Env::get('APP_URL', 'http://localhost:8888') . '/index.php?page=payment_result'
    ]);
    
    // 6. 成功通關，回傳乾淨的 JSON 給前端 JavaScript 處理 3D 驗證與下單
    echo json_encode([
        'success' => true,
        'client_secret' => $paymentIntent->client_secret,
        'payment_intent_id' => $paymentIntent->id
    ]);

} catch (\Stripe\Exception\ApiErrorException $e) {
    // 捕捉 Stripe 官方伺服器回傳的錯誤 (例如卡號過期、密鑰失效等)
    http_response_code(402);
    echo json_encode([
        'success' => false,
        'message' => 'Stripe 拒絕交易：' . $e->getMessage()
    ]);
} catch (\Exception $e) {
    // 捕捉其他系統層面的未知程式錯誤
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '伺服器內部錯誤：' . $e->getMessage()
    ]);
}
?>