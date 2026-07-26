<?php
require_once __DIR__ . '/../includes/settings_functions.php';
require_once __DIR__ . '/../includes/storefront_functions.php';

$businessName = getSetting($pdo, 'business_name', 'My Store');
$storeLogo = getSetting($pdo, 'store_logo', '');
$categories = getActiveCategories($pdo);
$cartCount = 0;
if (isLoggedIn()) {
    $cartCount = getCartCount($pdo, $_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($businessName) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="storefront-header">
    <a href="<?= BASE_URL ?>/" class="brand">
        <?php if ($storeLogo): ?>
            <img src="<?= BASE_URL . '/' . htmlspecialchars($storeLogo) ?>" alt="<?= htmlspecialchars($businessName) ?>" class="store-logo">
        <?php else: ?>
            <i class="fa-solid fa-gem"></i>
        <?php endif; ?>
        <?= htmlspecialchars($businessName) ?>
    </a>

    <nav class="storefront-nav">
        <a href="<?= BASE_URL ?>/"><i class="fa-solid fa-house"></i> Home</a>

        <?php if (isLoggedIn()): ?>
            <a href="<?= BASE_URL ?>/customer/cart.php" class="cart-link">
                <i class="fa-solid fa-bag-shopping"></i> Cart
                <?php if ($cartCount > 0): ?>
                    <span class="cart-count"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>
            <a href="#"><i class="fa-solid fa-heart"></i> Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></a>
            <a href="<?= BASE_URL ?>/auth/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/auth/login.php"><i class="fa-solid fa-user"></i> Login</a>
            <a href="<?= BASE_URL ?>/auth/register.php"><i class="fa-solid fa-user-plus"></i> Sign Up</a>
        <?php endif; ?>
    </nav>
</header>

<div class="storefront-main" style="margin-top: 0; padding-top: 16px;">
    <div class="category-bar">
        <a href="<?= BASE_URL ?>/"><i class="fa-solid fa-sparkles"></i> All Products</a>
        <?php foreach ($categories as $cat): ?>
            <?php if ($cat['parent_id'] === null): ?>
                <a href="<?= BASE_URL ?>/customer/category.php?slug=<?= htmlspecialchars($cat['slug']) ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

<main class="storefront-main">
