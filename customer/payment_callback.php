<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../includes/paystack.php';

requireLogin();

$reference = sanitize($_GET['reference'] ?? '');

if (empty($reference)) {
    setFlash('error', 'Missing payment reference.');
    redirect(BASE_URL . '/index.php');
}

// Find the matching pending order for THIS user (prevents one user
// confirming payment on someone else's order by guessing a reference)
$stmt = $pdo->prepare(
    "SELECT * FROM orders WHERE paystack_reference = ? AND user_id = ?"
);
$stmt->execute([$reference, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('error', 'Order not found.');
    redirect(BASE_URL . '/index.php');
}

if ($order['status'] !== 'pending') {
    // Already processed (e.g. user refreshed this page) — just show status
    setFlash('success', 'This order was already processed.');
    redirect(BASE_URL . '/customer/order_success.php?order_id=' . $order['id']);
}

// Server-side verification with Paystack — this is the only source of truth
$verification = paystackVerifyTransaction($pdo, $reference);

if ($verification['status'] && $verification['paid']) {
    try {
        $pdo->beginTransaction();

        // Mark order as paid
        $stmt = $pdo->prepare("UPDATE orders SET status = 'paid' WHERE id = ?");
        $stmt->execute([$order['id']]);

        // Decrement stock for each item, guarding against overselling
        $stmt = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
        $stmt->execute([$order['id']]);
        $items = $stmt->fetchAll();

        foreach ($items as $item) {
            $stmt = $pdo->prepare(
                "UPDATE products SET stock_qty = stock_qty - ? WHERE id = ? AND stock_qty >= ?"
            );
            $stmt->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
        }

        // Clear the user's cart now that the order is placed
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);

        $pdo->commit();

        setFlash('success', 'Payment successful! Your order has been placed.');
        redirect(BASE_URL . '/customer/order_success.php?order_id=' . $order['id']);
    } catch (Exception $e) {
        $pdo->rollBack();
        setFlash('error', 'Payment succeeded but we had trouble finalizing your order. Please contact support with reference: ' . $reference);
        redirect(BASE_URL . '/index.php');
    }
} else {
    $stmt = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
    $stmt->execute([$order['id']]);

    setFlash('error', 'Payment was not successful: ' . ($verification['message'] ?? 'Unknown error'));
    redirect(BASE_URL . '/customer/checkout.php');
}
