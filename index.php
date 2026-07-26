<?php
require_once __DIR__ . '/partials/storefront_header.php';

$search = trim($_GET['q'] ?? '');

if ($search !== '') {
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

<section class="hero">
    <h1>Welcome to <?= htmlspecialchars($businessName) ?></h1>
    <p>Discover quality products at great prices.</p>
</section>

<h2 class="section-title"><?= $pageTitle ?></h2>

<?php if (empty($products)): ?>
    <div class="empty-state">
        <i class="fa-solid fa-box-open"></i>
        <p>No products found.</p>
        <?php if ($search !== ''): ?>
            <a href="<?= BASE_URL ?>/index.php" class="btn-primary">Browse all products</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $p): ?>
            <a href="<?= BASE_URL ?>/customer/product.php?slug=<?= urlencode($p['slug']) ?>" class="product-card">
                <div class="product-image">
                    <?php if (!empty($p['image']) && file_exists(__DIR__ . '/uploads/' . $p['image'])): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                    <?php else: ?>
                        <div class="placeholder-image"><i class="fa-solid fa-image"></i></div>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <span class="product-category"><?= htmlspecialchars($p['category_name']) ?></span>
                    <div class="product-price"><?= formatPrice($p['price']) ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/storefront_footer.php'; ?>
