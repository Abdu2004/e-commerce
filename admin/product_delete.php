<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/admin/products.php');
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    setFlash('error', 'Invalid product ID.');
    redirect(BASE_URL . '/admin/products.php');
}

// Check if product is in any order (RESTRICT constraint)
$check = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = ?");
$check->execute([$id]);
$orderCount = (int)$check->fetchColumn();

if ($orderCount > 0) {
    setFlash('error', "Cannot delete: product is part of $orderCount order(s). Deactivate it instead.");
    redirect(BASE_URL . '/admin/products.php');
}

// Get image to delete
$imgStmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
$imgStmt->execute([$id]);
$img = $imgStmt->fetchColumn();

$del = $pdo->prepare("DELETE FROM products WHERE id = ?");
$del->execute([$id]);

if ($img && file_exists(__DIR__ . '/../uploads/' . $img)) {
    @unlink(__DIR__ . '/../uploads/' . $img);
}

setFlash('success', 'Product deleted.');
redirect(BASE_URL . '/admin/products.php');
