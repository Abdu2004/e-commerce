<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect(BASE_URL . '/index.php');
}

$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-container" style="max-width:480px;text-align:center;">
        <?php if ($order['status'] === 'paid'): ?>
            <i class="fa-solid fa-circle-check" style="font-size:2.5rem;color:#16a34a;"></i>
            <h2>Order Confirmed!</h2>
            <p style="color:var(--muted-foreground);">Order #<?= $order['id'] ?> — <?= formatPrice($order['total_amount']) ?></p>
        <?php else: ?>
            <i class="fa-solid fa-circle-exclamation" style="font-size:2.5rem;color:#dc2626;"></i>
            <h2>Order Status: <?= htmlspecialchars($order['status']) ?></h2>
        <?php endif; ?>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" style="text-align:left;margin-top:16px;">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div style="text-align:left;margin-top:20px;">
            <?php foreach ($items as $item): ?>
                <div style="display:flex;justify-content:space-between;font-size:0.9rem;padding:4px 0;">
                    <span><?= htmlspecialchars($item['product_name']) ?> × <?= $item['quantity'] ?></span>
                    <span><?= formatPrice($item['price_at_purchase'] * $item['quantity']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <p style="margin-top:20px;"><a href="../index.php">Continue Shopping</a></p>
    </div>
</body>
</html>
