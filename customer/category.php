<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/settings_functions.php';
require_once __DIR__ . '/../includes/storefront_functions.php';
require_once __DIR__ . '/../includes/category_functions.php';

$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';
if (!$slug) { redirect(BASE_URL . '/'); }

$category = getCategoryBySlug($pdo, $slug);
if (!$category) { redirect(BASE_URL . '/'); }

$products = getProductsByCategory($pdo, $category['id']);

// Get subcategories
$stmt = $pdo->prepare("SELECT * FROM categories WHERE parent_id = ? AND is_active = 1 ORDER BY name ASC");
$stmt->execute([$category['id']]);
$subcategories = $stmt->fetchAll();

// Include subcategory products too
$allSubProducts = [];
foreach ($subcategories as $sub) {
    $subProducts = getProductsByCategory($pdo, $sub['id']);
    $allSubProducts = array_merge($allSubProducts, $subProducts);
}
$allProducts = array_merge($products, $allSubProducts);

require_once __DIR__ . '/../partials/storefront_header.php';
?>

<h1><i class="fa-solid fa-tag"></i> <?= htmlspecialchars($category['name']) ?></h1>

<?php if (!empty($subcategories)): ?>
    <div class="subcategory-section">
        <h3><i class="fa-solid fa-layer-group"></i> Subcategories</h3>
        <div class="subcategory-pills">
            <?php foreach ($subcategories as $sub): ?>
                <a href="<?= BASE_URL ?>/customer/category.php?slug=<?= htmlspecialchars($sub['slug']) ?>">
                    <i class="fa-solid fa-angle-right"></i> <?= htmlspecialchars($sub['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php if (empty($allProducts)): ?>
    <div class="empty-message">
        <i class="fa-solid fa-box-open"></i>
        No products in this category yet.
        <br><br>
        <a href="<?= BASE_URL ?>/" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Browse all products</a>
    </div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($allProducts as $product): ?>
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

<?php require_once __DIR__ . '/../partials/storefront_footer.php'; ?>
