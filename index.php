<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/settings_functions.php';
require_once __DIR__ . '/includes/storefront_functions.php';
require_once __DIR__ . '/includes/category_functions.php';

$businessName = getSetting($pdo, 'business_name', 'My Store');

$search = isset($_GET['q']) ? sanitize($_GET['q']) : '';

if ($search) {
    $stmt = $pdo->prepare(
        "SELECT p.*, c.name AS category_name
         FROM products p
         JOIN categories c ON p.category_id = c.id
         WHERE p.is_active = 1 AND c.is_active = 1
         AND (p.name LIKE ? OR p.description LIKE ?)
         ORDER BY p.created_at DESC"
    );
    $like = '%' . $search . '%';
    $stmt->execute([$like, $like]);
    $products = $stmt->fetchAll();
    $pageTitle = 'Search results for "' . htmlspecialchars($search) . '"';
} else {
    $products = getFeaturedProducts($pdo, 24);
    $pageTitle = 'Featured Products';
}
?>
<?php require_once __DIR__ . '/partials/storefront_header.php'; ?>

<?php if (!$search): ?>
<div class="hero-banner">
    <h1><i class="fa-solid fa-sparkles"></i> Welcome to <?= htmlspecialchars($businessName) ?></h1>
    <p>Discover premium beauty, cosmetics & fashion products curated just for you.</p>
</div>
<?php endif; ?>

<form method="GET" class="search-bar">
    <input type="text" name="q" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
</form>

<h2><?= $pageTitle ?></h2>

<?php if (empty($products)): ?>
    <div class="empty-message">
        <i class="fa-solid fa-box-open"></i>
        No products found.
        <br><br>
        <a href="<?= BASE_URL ?>/" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Browse all products</a>
    </div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <a href="<?= BASE_URL ?>/customer/product.php?slug=<?= htmlspecialchars($product['slug']) ?>" class="product-card">
                <div class="thumb">
                    <?php if ($product['image']): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    <?php else: ?>
                        <i class="fa-solid fa-image"></i>
                    <?php endif; ?>
                </div>
                <div class="info">
                    <p class="name"><?= htmlspecialchars($product['name']) ?></p>
                    <p class="price"><?= formatPrice($product['price']) ?></p>
                    <?php if ($product['stock_qty'] > 0): ?>
                        <p class="stock"><i class="fa-solid fa-check-circle"></i> In stock</p>
                    <?php else: ?>
                        <p class="stock" style="color: #dc2626;"><i class="fa-solid fa-times-circle"></i> Out of stock</p>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/storefront_footer.php'; ?>
