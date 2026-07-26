<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/index.php');
}

$productId = (int)($_POST['product_id'] ?? 0);
$quantity  = max(1, (int)($_POST['quantity'] ?? 1));

$stmt = $pdo->prepare("SELECT id, stock_qty, slug FROM products WHERE id = ? AND is_active = 1");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Product not found.');
    redirect(BASE_URL . '/index.php');
}

if ($quantity > (int)$product['stock_qty']) {
    setFlash('error', 'Not enough stock available.');
    redirect(BASE_URL . '/customer/product.php?slug=' . urlencode($product['slug']));
}

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
$stmt->execute([$userId, $productId]);
$existing = $stmt->fetch();

if ($existing) {
    $newQty = $existing['quantity'] + $quantity;
    if ($newQty > (int)$product['stock_qty']) {
        $newQty = (int)$product['stock_qty'];
    }
    $upd = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
    $upd->execute([$newQty, $existing['id']]);
} else {
    $ins = $pdo->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)");
    $ins->execute([$userId, $productId, $quantity]);
}

setFlash('success', 'Added to cart.');
redirect(BASE_URL . '/customer/cart.php');
