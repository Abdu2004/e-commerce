<?php
require_once __DIR__ . '/../partials/storefront_header.php';

$slug = trim($_GET['slug'] ?? '');
$product = $slug ? getProductBySlug($pdo, $slug) : null;

if (!$product) {
    setFlash('error', 'Product not found.');
    redirect(BASE_URL . '/index.php');
}

$gallery = getProductImages($pdo, $product['id']);
?>

<div class="product-detail">
    <div class="product-gallery">
        <?php if (!empty($product['image']) && file_exists(__DIR__ . '/../uploads/' . $product['image'])): ?>
            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="main-image">
        <?php else: ?>
            <div class="placeholder-image large"><i class="fa-solid fa-image"></i></div>
        <?php endif; ?>

        <?php if (!empty($gallery)): ?>
            <div class="gallery-thumbs">
                <?php foreach ($gallery as $img): ?>
                    <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($img['image_path']) ?>" alt="">
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="product-detail-info">
        <span class="product-category"><?= htmlspecialchars($product['category_name']) ?></span>
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <div class="product-price large"><?= formatPrice($product['price']) ?></div>

        <p class="stock-info">
            <?php if ((int)$product['stock_qty'] > 0): ?>
                <span class="in-stock"><i class="fa-solid fa-check-circle"></i> In stock (<?= (int)$product['stock_qty'] ?> available)</span>
            <?php else: ?>
                <span class="out-of-stock"><i class="fa-solid fa-times-circle"></i> Out of stock</span>
            <?php endif; ?>
        </p>

        <?php if (!empty($product['description'])): ?>
            <div class="product-description">
                <h3>Description</h3>
                <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            </div>
        <?php endif; ?>

        <?php if ((int)$product['stock_qty'] > 0): ?>
            <?php if (isLoggedIn()): ?>
                <form action="<?= BASE_URL ?>/customer/add_to_cart.php" method="POST" class="add-to-cart-form">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    <label>
                        Quantity
                        <input type="number" name="quantity" value="1" min="1" max="<?= (int)$product['stock_qty'] ?>" required>
                    </label>
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-cart-plus"></i> Add to Cart
                    </button>
                </form>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/login.php" class="btn-primary">
                    <i class="fa-solid fa-right-to-bracket"></i> Login to purchase
                </a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/storefront_footer.php'; ?>
