<?php
require_once __DIR__ . '/../partials/storefront_header.php';

$slug = trim($_GET['slug'] ?? '');
$category = $slug ? getCategoryBySlug($pdo, $slug) : null;

if (!$category) {
    setFlash('error', 'Category not found.');
    redirect(BASE_URL . '/index.php');
}

$products = getProductsByCategory($pdo, $category['id']);
?>

<h2 class="section-title"><?= htmlspecialchars($category['name']) ?></h2>

<?php if (empty($products)): ?>
    <div class="empty-state">
        <i class="fa-solid fa-box-open"></i>
        <p>No products in this category yet.</p>
        <a href="<?= BASE_URL ?>/index.php" class="btn-primary">Browse all products</a>
    </div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $p): ?>
            <a href="<?= BASE_URL ?>/customer/product.php?slug=<?= urlencode($p['slug']) ?>" class="product-card">
                <div class="product-image">
                    <?php if (!empty($p['image']) && file_exists(__DIR__ . '/../uploads/' . $p['image'])): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                    <?php else: ?>
                        <div class="placeholder-image"><i class="fa-solid fa-image"></i></div>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <div class="product-price"><?= formatPrice($p['price']) ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/storefront_footer.php'; ?>
