<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    redirect('categories.php');
}

try {
    // categories.parent_id has ON DELETE CASCADE, so subcategories are
    // removed automatically. products.category_id has ON DELETE RESTRICT,
    // so this will throw if any product (in this category or a subcategory)
    // still references it — protecting you from orphaned products.
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    setFlash('success', 'Category deleted successfully.');
} catch (PDOException $e) {
    setFlash('error', 'Cannot delete this category — it (or one of its subcategories) still has products assigned to it. Move or delete those products first.');
}

redirect('categories.php');
