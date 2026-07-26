<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/settings_functions.php';
require_once __DIR__ . '/../includes/storefront_functions.php';

$businessName = getSetting($pdo, 'business_name', 'My Store');
$cartCount = isLoggedIn() ? getCartCount($pdo, $_SESSION['user_id']) : 0;
$categories = getActiveCategories($pdo);
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($businessName) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="store-header">
    <div class="container header-inner">
        <a href="<?= BASE_URL ?>/index.php" class="brand">
            <i class="fa-solid fa-store"></i> <?= htmlspecialchars($businessName) ?>
        </a>

        <form action="<?= BASE_URL ?>/index.php" method="GET" class="search-form">
            <input type="text" name="q" placeholder="Search products..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>

        <nav class="header-nav">
            <a href="<?= BASE_URL ?>/index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a>

            <?php if (isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>/customer/cart.php" class="cart-link <?= $currentPage === 'cart.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-badge"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>
                <span class="user-greeting">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <a href="<?= BASE_URL ?>/auth/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/login.php">Login</a>
                <a href="<?= BASE_URL ?>/auth/register.php" class="btn-primary">Sign Up</a>
            <?php endif; ?>
        </nav>
    </div>

    <nav class="category-nav">
        <div class="container">
            <a href="<?= BASE_URL ?>/index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">All Products</a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= BASE_URL ?>/customer/category.php?slug=<?= urlencode($cat['slug']) ?>"
                   class="<?= ($_GET['slug'] ?? '') === $cat['slug'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>
</header>

<main class="container" style="padding:24px 0;">
