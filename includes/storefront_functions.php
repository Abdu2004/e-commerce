<?php
/**
 * Storefront helpers — product/category queries used by the public site.
 */

function getActiveCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY name ASC");
    return $stmt->fetchAll();
}

function getFeaturedProducts($pdo, $limit = 8) {
    $stmt = $pdo->prepare(
        "SELECT p.*, c.name AS category_name
         FROM products p
         JOIN categories c ON p.category_id = c.id
         WHERE p.is_active = 1 AND c.is_active = 1
         ORDER BY p.created_at DESC
         LIMIT ?"
    );
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getProductsByCategory($pdo, $categoryId) {
    $stmt = $pdo->prepare(
        "SELECT p.*, c.name AS category_name
         FROM products p
         JOIN categories c ON p.category_id = c.id
         WHERE p.category_id = ? AND p.is_active = 1 AND c.is_active = 1
         ORDER BY p.created_at DESC"
    );
    $stmt->execute([$categoryId]);
    return $stmt->fetchAll();
}

function getProductBySlug($pdo, $slug) {
    $stmt = $pdo->prepare(
        "SELECT p.*, c.name AS category_name, c.slug AS category_slug
         FROM products p
         JOIN categories c ON p.category_id = c.id
         WHERE p.slug = ? AND p.is_active = 1"
    );
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getCategoryBySlug($pdo, $slug) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ? AND is_active = 1");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getProductImages($pdo, $productId) {
    $stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY id ASC");
    $stmt->execute([$productId]);
    return $stmt->fetchAll();
}

function getCartCount($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?");
    $stmt->execute([$userId]);
    return (int) $stmt->fetchColumn();
}

function getCartItems($pdo, $userId) {
    $stmt = $pdo->prepare(
        "SELECT ci.id, ci.quantity, p.id AS product_id, p.name, p.slug, p.price, p.stock_qty, p.image
         FROM cart_items ci
         JOIN products p ON ci.product_id = p.id
         WHERE ci.user_id = ?
         ORDER BY ci.created_at DESC"
    );
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}
