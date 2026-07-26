<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../includes/category_functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('categories.php');
}

$id       = isset($_POST['id']) ? (int)$_POST['id'] : null;
$name     = sanitize($_POST['name'] ?? '');
$parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
$isActive = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;

if (empty($name)) {
    setFlash('error', 'Category name is required.');
    redirect('categories.php');
}

// Prevent a category from being its own parent or a descendant's parent
// (would create an infinite loop in the tree).
if ($id && $parentId) {
    if ($id === $parentId) {
        setFlash('error', 'A category cannot be its own parent.');
        redirect('categories.php');
    }
    $allCategories = getAllCategories($pdo);
    $descendantIds = getDescendantIds($allCategories, $id);
    if (in_array($parentId, $descendantIds)) {
        setFlash('error', 'You cannot set a subcategory as the parent of its own parent.');
        redirect('categories.php');
    }
}

$baseSlug = generateSlug($name);
$slug     = getUniqueSlug($pdo, $baseSlug, $id);

if ($id) {
    // UPDATE existing category
    $stmt = $pdo->prepare(
        "UPDATE categories SET name = ?, slug = ?, parent_id = ?, is_active = ? WHERE id = ?"
    );
    $stmt->execute([$name, $slug, $parentId, $isActive, $id]);
    setFlash('success', 'Category updated successfully.');
} else {
    // INSERT new category
    $stmt = $pdo->prepare(
        "INSERT INTO categories (name, slug, parent_id, is_active) VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$name, $slug, $parentId, $isActive]);
    setFlash('success', 'Category added successfully.');
}

redirect('categories.php');
