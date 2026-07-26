<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/category_functions.php';

requireAdmin();

$flash = getFlash();

// Fetch all products with category name
$stmt = $pdo->query(
    "SELECT p.*, c.name AS category_name
     FROM products p
     JOIN categories c ON p.category_id = c.id
     ORDER BY p.created_at DESC"
);
$products = $stmt->fetchAll();

// For edit form
$editProduct = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editProduct = $stmt->fetch();
}

$categories = getAllCategories($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
<?php include __DIR__ . '/partials/sidebar.php'; ?>

<main class="admin-content">
    <h1><i class="fa-solid fa-box"></i> Manage Products</h1>

    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2><?= $editProduct ? 'Edit Product' : 'Add New Product' ?></h2>
        <form action="<?= BASE_URL ?>/admin/product_save.php" method="POST" enctype="multipart/form-data" class="admin-form">
            <?php if ($editProduct): ?>
                <input type="hidden" name="id" value="<?= (int)$editProduct['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <label>
                    Product Name *
                    <input type="text" name="name" required value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>">
                </label>
            </div>

            <div class="form-row">
                <label>
                    Category *
                    <select name="category_id" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>"
                                <?= ($editProduct && (int)$editProduct['category_id'] === (int)$cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>

            <div class="form-row two-col">
                <label>
                    Price *
                    <input type="number" name="price" step="0.01" min="0" required value="<?= htmlspecialchars($editProduct['price'] ?? '') ?>">
                </label>
                <label>
                    Stock Quantity *
                    <input type="number" name="stock_qty" min="0" required value="<?= htmlspecialchars($editProduct['stock_qty'] ?? '0') ?>">
                </label>
            </div>

            <div class="form-row">
                <label>
                    Description
                    <textarea name="description" rows="4"><?= htmlspecialchars($editProduct['description'] ?? '') ?></textarea>
                </label>
            </div>

            <div class="form-row">
                <label>
                    Product Image
                    <input type="file" name="image" accept="image/*">
                    <?php if (!empty($editProduct['image'])): ?>
                        <small>Current: <?= htmlspecialchars($editProduct['image']) ?></small>
                    <?php endif; ?>
                </label>
            </div>

            <div class="form-row">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_active" value="1" <?= (!$editProduct || $editProduct['is_active']) ? 'checked' : '' ?>>
                    Active (visible on storefront)
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-save"></i> <?= $editProduct ? 'Update' : 'Create' ?> Product
                </button>
                <?php if ($editProduct): ?>
                    <a href="<?= BASE_URL ?>/admin/products.php" class="btn-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>All Products (<?= count($products) ?>)</h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['image']) && file_exists(__DIR__ . '/../uploads/' . $p['image'])): ?>
                                <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($p['image']) ?>" alt="" class="thumb">
                            <?php else: ?>
                                <div class="thumb-placeholder"><i class="fa-solid fa-image"></i></div>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= htmlspecialchars($p['category_name']) ?></td>
                        <td><?= formatPrice($p['price']) ?></td>
                        <td><?= (int)$p['stock_qty'] ?></td>
                        <td>
                            <span class="badge badge-<?= $p['is_active'] ? 'active' : 'inactive' ?>">
                                <?= $p['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a href="<?= BASE_URL ?>/admin/products.php?edit=<?= (int)$p['id'] ?>" class="btn-icon" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="<?= BASE_URL ?>/admin/product_delete.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button type="submit" class="btn-icon danger" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</div>
</body>
</html>
