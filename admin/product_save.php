<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/admin/products.php');
}

$id          = (int)($_POST['id'] ?? 0);
$name        = trim($_POST['name'] ?? '');
$categoryId  = (int)($_POST['category_id'] ?? 0);
$price       = (float)($_POST['price'] ?? 0);
$stockQty    = (int)($_POST['stock_qty'] ?? 0);
$description = trim($_POST['description'] ?? '');
$isActive    = isset($_POST['is_active']) ? 1 : 0;

$errors = [];
if ($name === '') $errors[] = 'Name is required.';
if ($categoryId <= 0) $errors[] = 'Category is required.';
if ($price < 0) $errors[] = 'Price must be positive.';
if ($stockQty < 0) $errors[] = 'Stock cannot be negative.';

// Validate category exists
$catCheck = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
$catCheck->execute([$categoryId]);
if (!$catCheck->fetch()) $errors[] = 'Invalid category.';

if (!empty($errors)) {
    setFlash('error', implode(' ', $errors));
    redirect(BASE_URL . '/admin/products.php' . ($id ? "?edit=$id" : ''));
}

// Handle image upload
$imageName = null;
if (!empty($_FILES['image']['name'])) {
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $allowed)) {
        setFlash('error', 'Invalid image type. Use JPG, PNG, GIF, or WEBP.');
        redirect(BASE_URL . '/admin/products.php' . ($id ? "?edit=$id" : ''));
    }
    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
        setFlash('error', 'Image too large (max 5MB).');
        redirect(BASE_URL . '/admin/products.php' . ($id ? "?edit=$id" : ''));
    }

    $imageName = uniqid('prod_', true) . '.' . $ext;
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
        setFlash('error', 'Failed to upload image.');
        redirect(BASE_URL . '/admin/products.php' . ($id ? "?edit=$id" : ''));
    }
}

if ($id > 0) {
    // Update
    if ($imageName) {
        // Delete old image
        $old = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $old->execute([$id]);
        $oldImg = $old->fetchColumn();
        if ($oldImg && file_exists(__DIR__ . '/../uploads/' . $oldImg)) {
            @unlink(__DIR__ . '/../uploads/' . $oldImg);
        }
        $stmt = $pdo->prepare(
            "UPDATE products SET name=?, category_id=?, price=?, stock_qty=?, description=?, image=?, is_active=?
             WHERE id=?"
        );
        $stmt->execute([$name, $categoryId, $price, $stockQty, $description, $imageName, $isActive, $id]);
    } else {
        $stmt = $pdo->prepare(
            "UPDATE products SET name=?, category_id=?, price=?, stock_qty=?, description=?, is_active=?
             WHERE id=?"
        );
        $stmt->execute([$name, $categoryId, $price, $stockQty, $description, $isActive, $id]);
    }
    setFlash('success', 'Product updated.');
} else {
    // Insert
    $slug = generateSlug($name);
    $stmt = $pdo->prepare("SELECT id FROM products WHERE slug = ?");
    $stmt->execute([$slug]);
    if ($stmt->fetch()) $slug .= '-' . uniqid();

    $stmt = $pdo->prepare(
        "INSERT INTO products (name, slug, category_id, price, stock_qty, description, image, is_active)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$name, $slug, $categoryId, $price, $stockQty, $description, $imageName, $isActive]);
    setFlash('success', 'Product created.');
}

redirect(BASE_URL . '/admin/products.php');
