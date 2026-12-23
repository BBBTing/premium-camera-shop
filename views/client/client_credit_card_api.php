<?php
require_once __DIR__ . '/../config/env.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$total = isset($_SESSION['payment_total']) ? $_SESSION['payment_total'] : 18000;
$stripeKey = Env::get('STRIPE_PUBLISHABLE_KEY', 'pk_test_your_key');
?>

<link rel="stylesheet" href="views/client_style.css">

<div class="payment-container">
    
    <div class="payment-header">
        <span class="payment-badge">🔒 STRIPE SECURE PAYMENT</span>
        <strong class="payment-amount">HKD $<?= number_format($total, 2) ?></strong>
    </div>

    <div id="payment-area">
        <h3 class="payment-title">信用卡付款</h3>
        <p class="payment-hint">測試卡號：4242 4242 4242 4242</p>
        
        <div id="card-element" class="card-element"></div>
        <div id="card-errors" class="card-errors"></div>
        
        <button id="pay-btn" class="btn-checkout">確認付款 $<?= number_format($total, 2) ?></button>
    </div>

    <div id="loading-view" class="loading-view" style="display: none;">
        <div class="spinner"></div>
        <p>正在處理安全加密付款，請勿關閉視窗...</p>
    </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
window.addEventListener('load', function() {
    const stripe = Stripe('<?= $stripeKey ?>');
    const elements = stripe.elements();
    
    const cardElement = elements.create('card', {
        style: {
            base: {
                color: '#ffffff',
                fontSize: '16px',
                '::placeholder': { color: '#8e8e93' }
            },
            invalid: { color: '#ff453a' }
        }
    });
    cardElement.mount('#card-element');
    
    const payBtn = document.getElementById('pay-btn');
    const paymentArea = document.getElementById('payment-area');
    const loadingView = document.getElementById('loading-view');
    const errorDiv = document.getElementById('card-errors');
    const totalAmount = <?= $total ?>;
    
    function getCart() {
        return JSON.parse(localStorage.getItem('cart') || '[]');
    }
    
    payBtn.addEventListener('click', async function() {
        paymentArea.style.display = 'none';
        loadingView.style.display = 'block';
        errorDiv.innerText = '';
        
        const cart = getCart();
        if (cart.length === 0) {
            errorDiv.innerText = '購物車是空的';
            paymentArea.style.display = 'block';
            loadingView.style.display = 'none';
            return;
        }
        
        try {
            const { paymentMethod, error } = await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement
            });
            
            if (error) throw error;
            
            const response = await fetch('/api/stripe_payment.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    amount: totalAmount * 100,
                    payment_method_id: paymentMethod.id
                })
            });
            
            const responseText = await response.text();
            let data;
            try {
                data = JSON.parse(responseText);
            } catch (e) {
                throw new Error("後端錯誤：" + responseText);
            }
            
            if (data.success) {
                const { paymentIntent, error: confirmError } = await stripe.confirmCardPayment(data.client_secret);
                
                if (confirmError) throw confirmError;
                
                if (paymentIntent.status === 'succeeded') {
                    const orderData = {
                        items: cart.map(item => ({ 
                            id: item.id, 
                            price: item.price, 
                            quantity: item.quantity 
                        })),
                        total_amount: totalAmount,
                        payment_intent_id: paymentIntent.id
                    };
                    
                    const token = localStorage.getItem('token') || '';
                    
                    const orderResponse = await fetch('/api/create_order.php', {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json',
                            'Authorization': 'Bearer ' + token
                        },
                        body: JSON.stringify(orderData)
                    });
                    
                    const orderText = await orderResponse.text();
                    let orderResult;
                    try {
                        orderResult = JSON.parse(orderText);
                    } catch(e) {
                        throw new Error("建立訂單錯誤：" + orderText);
                    }
                    
                    if (orderResult.success) {
                        localStorage.removeItem('cart');
                        window.location.href = 'main.php?page=payment_result&status=success&tx=' + paymentIntent.id;
                    } else {
                        throw new Error(orderResult.message);
                    }
                }
            } else {
                throw new Error(data.message);
            }
        } catch (error) {
            errorDiv.innerText = error.message;
            paymentArea.style.display = 'block';
            loadingView.style.display = 'none';
        }
    });
});
</script>
