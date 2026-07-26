<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../includes/settings_functions.php';
require_once '../includes/paystack.php';

requireLogin(); // must be logged in — no guest checkout

$userId = $_SESSION['user_id'];

// Pull the logged-in user's cart with live product prices/stock
$stmt = $pdo->prepare(
    "SELECT ci.quantity, p.id AS product_id, p.name, p.price, p.stock_qty
     FROM cart_items ci
     JOIN products p ON ci.product_id = p.id
     WHERE ci.user_id = ?"
);
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) {
    setFlash('error', 'Your cart is empty.');
    redirect(BASE_URL . '/index.php');
}

// Validate stock before charging anyone
foreach ($cartItems as $item) {
    if ($item['quantity'] > $item['stock_qty']) {
        setFlash('error', "Sorry, only {$item['stock_qty']} of \"{$item['name']}\" left in stock.");
        redirect(BASE_URL . '/index.php');
    }
}

$subtotal    = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cartItems));
$deliveryFee = (float) getSetting($pdo, 'default_delivery_fee', 0);
$total       = $subtotal + $deliveryFee;

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deliveryAddress = sanitize($_POST['delivery_address'] ?? '');
    $deliveryPhone   = sanitize($_POST['delivery_phone'] ?? '');

    if (empty($deliveryAddress) || empty($deliveryPhone)) {
        $errors[] = 'Delivery address and phone number are required.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $email = $stmt->fetchColumn();

        $reference = generatePaymentReference();

        try {
            $pdo->beginTransaction();

            // Create the order in 'pending' state — it only becomes 'paid'
            // after Paystack verification succeeds in payment_callback.php
            $stmt = $pdo->prepare(
                "INSERT INTO orders (user_id, subtotal, delivery_fee, total_amount, delivery_address, delivery_phone, status, paystack_reference)
                 VALUES (?, ?, ?, ?, ?, ?, 'pending', ?)"
            );
            $stmt->execute([$userId, $subtotal, $deliveryFee, $total, $deliveryAddress, $deliveryPhone, $reference]);
            $orderId = $pdo->lastInsertId();

            $stmt = $pdo->prepare(
                "INSERT INTO order_items (order_id, product_id, product_name, quantity, price_at_purchase)
                 VALUES (?, ?, ?, ?, ?)"
            );
            foreach ($cartItems as $item) {
                $stmt->execute([$orderId, $item['product_id'], $item['name'], $item['quantity'], $item['price']]);
            }

            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Something went wrong creating your order. Please try again.';
        }

        if (empty($errors)) {
            $callbackUrl = 'http://' . $_SERVER['HTTP_HOST'] . BASE_URL . '/customer/payment_callback.php';
            $paystack = paystackInitializeTransaction($pdo, $email, $total, $reference, $callbackUrl);

            if ($paystack['status']) {
                redirect($paystack['authorization_url']); // send customer to Paystack's payment page
            } else {
                $errors[] = $paystack['message'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-container" style="max-width:480px;">
        <h2><i class="fa-solid fa-credit-card"></i> Checkout</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?><p><?= htmlspecialchars($error) ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div style="margin-bottom:16px;">
            <?php foreach ($cartItems as $item): ?>
                <div style="display:flex;justify-content:space-between;font-size:0.9rem;padding:4px 0;">
                    <span><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></span>
                    <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                </div>
            <?php endforeach; ?>
            <hr>
            <div style="display:flex;justify-content:space-between;font-size:0.9rem;"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
            <div style="display:flex;justify-content:space-between;font-size:0.9rem;"><span>Delivery Fee</span><span><?= formatPrice($deliveryFee) ?></span></div>
            <div style="display:flex;justify-content:space-between;font-weight:600;margin-top:6px;"><span>Total</span><span><?= formatPrice($total) ?></span></div>
        </div>

        <form method="POST" action="checkout.php">
            <textarea name="delivery_address" placeholder="Delivery Address" required></textarea>
            <input type="text" name="delivery_phone" placeholder="Phone Number" required>
            <button type="submit"><i class="fa-solid fa-lock"></i> Pay <?= formatPrice($total) ?> with Paystack</button>
        </form>
    </div>
</body>
</html>
