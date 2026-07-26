<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../includes/category_functions.php';

requireAdmin();

$allCategories = getAllCategories($pdo);
$tree = buildCategoryTree($allCategories);

$editCategory = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editCategory = $stmt->fetch();
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <?php include 'partials/sidebar.php'; ?>

    <main class="admin-content">
        <h1><i class="fa-solid fa-sitemap"></i> Manage Categories</h1>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div class="admin-grid">
            <!-- Category tree -->
            <div class="card">
                <h3>All Categories</h3>
                <?php if (empty($tree)): ?>
                    <p class="empty-state">No categories yet. Add your first one using the form.</p>
                <?php else: ?>
                    <?php renderCategoryList($tree); ?>
                <?php endif; ?>
            </div>

            <!-- Add / Edit form -->
            <div class="card">
                <h3><?= $editCategory ? 'Edit Category' : 'Add New Category' ?></h3>
                <form method="POST" action="category_save.php">
                    <?php if ($editCategory): ?>
                        <input type="hidden" name="id" value="<?= $editCategory['id'] ?>">
                    <?php endif; ?>

                    <label>Category Name</label>
                    <input type="text" name="name" required
                           value="<?= $editCategory ? htmlspecialchars($editCategory['name']) : '' ?>"
                           placeholder="e.g. Electronics, Beverages, Fashion">

                    <label>Parent Category (leave blank for a top-level category)</label>
                    <select name="parent_id">
                        <option value="">— None (top-level) —</option>
                        <?= renderCategoryOptions($tree, $editCategory['id'] ?? null) ?>
                    </select>

                    <label>Status</label>
                    <select name="is_active">
                        <option value="1" <?= (!$editCategory || $editCategory['is_active']) ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= ($editCategory && !$editCategory['is_active']) ? 'selected' : '' ?>>Hidden</option>
                    </select>

                    <button type="submit">
                        <i class="fa-solid fa-<?= $editCategory ? 'floppy-disk' : 'plus' ?>"></i>
                        <?= $editCategory ? 'Update Category' : 'Add Category' ?>
                    </button>
                    <?php if ($editCategory): ?>
                        <a href="categories.php" class="btn-cancel">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>
