<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/settings_functions.php';
require_once __DIR__ . '/../includes/storefront_functions.php';

$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';
if (!$slug) { redirect(BASE_URL . '/'); }

$product = getProductBySlug($pdo, $slug);
if (!$product) { redirect(BASE_URL . '/'); }

$productImages = getProductImages($pdo, $product['id']);
$flash = getFlash();

require_once __DIR__ . '/../partials/storefront_header.php';
?>

<?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
<?php endif; ?>

<div class="product-detail">
    <div class="thumb">
        <?php if ($product['image']): ?>
            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        <?php else: ?>
            <i class="fa-solid fa-image"></i>
        <?php endif; ?>
    </div>

    <div>
        <p style="font-size: 0.82rem; color: var(--muted-foreground); margin: 0 0 6px;">
            <a href="<?= BASE_URL ?>/customer/category.php?slug=<?= htmlspecialchars($product['category_slug']) ?>" style="color: var(--primary); text-decoration: none;">
                <i class="fa-solid fa-tag"></i> <?= htmlspecialchars($product['category_name']) ?>
            </a>
        </p>
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <p class="product-price large"><?= formatPrice($product['price']) ?></p>

        <?php if ($product['stock_qty'] > 0): ?>
            <p style="color: #16a34a; font-size: 0.88rem; font-weight: 500;">
                <i class="fa-solid fa-check-circle"></i> In stock (<?= $product['stock_qty'] ?> available)
            </p>
        <?php else: ?>
            <p style="color: #dc2626; font-size: 0.88rem; font-weight: 500;">
                <i class="fa-solid fa-times-circle"></i> Out of stock
            </p>
        <?php endif; ?>

        <?php if ($product['description']): ?>
            <div class="description">
                <h3 style="font-size: 0.9rem; margin: 16px 0 6px; color: var(--foreground);"><i class="fa-solid fa-info-circle"></i> Description</h3>
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </div>
        <?php endif; ?>

        <?php if ($product['stock_qty'] > 0): ?>
            <?php if (isLoggedIn()): ?>
                <form method="POST" action="<?= BASE_URL ?>/customer/add_to_cart.php">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <label style="font-size: 0.85rem; color: var(--muted-foreground); font-weight: 500;">Quantity</label>
                    <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock_qty'] ?>">
                    <button type="submit" class="btn">
                        <i class="fa-solid fa-bag-shopping"></i> Add to Cart
                    </button>
                </form>
            <?php else: ?>
                <p style="margin-top: 16px;">
                    <a href="<?= BASE_URL ?>/auth/login.php" class="btn">
                        <i class="fa-solid fa-user"></i> Login to purchase
                    </a>
                </p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($productImages)): ?>
    <h2><i class="fa-solid fa-images"></i> More Images</h2>
    <div class="product-grid" style="grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));">
        <?php foreach ($productImages as $img): ?>
            <div style="border-radius: var(--radius); overflow: hidden; border: 1px solid var(--border);">
                <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($img['image_path']) ?>" alt="Product image" style="width:100%; height: 150px; object-fit: cover;">
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/storefront_footer.php'; ?>
