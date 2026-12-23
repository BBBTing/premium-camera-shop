<?php
require_once __DIR__ . '/config/env.php';
$stripeKey = Env::get('STRIPE_PUBLISHABLE_KEY', 'pk_test_your_key');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Stripe 測試</title>
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        body { background: #0c0c0e; color: #fff; font-family: Arial; padding: 40px; }
        #card-element { background: #1a1a1e; padding: 14px; border-radius: 8px; border: 1px solid #333; }
        button { background: #007aff; color: #fff; padding: 12px 24px; border: none; border-radius: 6px; margin-top: 20px; cursor: pointer; }
        #error { color: #ff453a; margin-top: 10px; }
        #success { color: #34c759; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Stripe 付款測試</h1>
    <div id="card-element"></div>
    <button id="pay-btn">付款</button>
    <div id="error"></div>
    <div id="success"></div>

    <script>
        const stripe = Stripe('<?= $stripeKey ?>');
        const elements = stripe.elements();
        
        const cardElement = elements.create('card');
        cardElement.mount('#card-element');
        
        document.getElementById('pay-btn').addEventListener('click', async () => {
            const { paymentMethod, error } = await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement
            });
            
            if (error) {
                document.getElementById('error').innerText = error.message;
            } else {
                document.getElementById('success').innerText = '成功！PaymentMethod ID: ' + paymentMethod.id;
                document.getElementById('error').innerText = '';
            }
        });
    </script>
</body>
</html>
