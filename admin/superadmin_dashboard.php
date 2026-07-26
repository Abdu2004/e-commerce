<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/settings_functions.php';

requireSuperAdmin();

$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalCustomers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalAdmins = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status != 'cancelled'")->fetchColumn();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<div class="admin-layout">
    <?php require_once __DIR__ . '/partials/sidebar.php'; ?>

    <div class="admin-content">
        <h1><i class="fa-solid fa-crown"></i> Super Admin Dashboard</h1>
        <p style="color: #6b7280; margin-top: -16px; margin-bottom: 20px;">Welcome back, <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong>. Full site overview below.</p>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="card stat-card">
                <i class="fa-solid fa-naira-sign"></i>
                <div>
                    <span class="stat-number"><?= formatPrice($totalRevenue) ?></span>
                    <span class="stat-label">Total Revenue</span>
                </div>
            </div>
            <div class="card stat-card">
                <i class="fa-solid fa-shopping-cart"></i>
                <div>
                    <span class="stat-number"><?= $totalOrders ?></span>
                    <span class="stat-label">Total Orders</span>
                </div>
            </div>
            <div class="card stat-card">
                <i class="fa-solid fa-box-open"></i>
                <div>
                    <span class="stat-number"><?= $totalProducts ?></span>
                    <span class="stat-label">Products</span>
                </div>
            </div>
            <div class="card stat-card">
                <i class="fa-solid fa-tags"></i>
                <div>
                    <span class="stat-number"><?= $totalCategories ?></span>
                    <span class="stat-label">Categories</span>
                </div>
            </div>
            <div class="card stat-card">
                <i class="fa-solid fa-users"></i>
                <div>
                    <span class="stat-number"><?= $totalCustomers ?></span>
                    <span class="stat-label">Customers</span>
                </div>
            </div>
            <div class="card stat-card">
                <i class="fa-solid fa-user-shield"></i>
                <div>
                    <span class="stat-number"><?= $totalAdmins ?></span>
                    <span class="stat-label">Admin Accounts</span>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top: 24px;">
            <h3><i class="fa-solid fa-bolt"></i> Quick Links</h3>
            <p style="font-size: 0.9rem;">
                <a href="<?= BASE_URL ?>/admin/manage_admins.php" style="color: #d6336c; text-decoration: none; font-weight: 500;">
                    <i class="fa-solid fa-user-shield"></i> Manage Admin Accounts
                </a>
                &nbsp;&middot;&nbsp;
                <a href="<?= BASE_URL ?>/admin/settings.php" style="color: #d6336c; text-decoration: none; font-weight: 500;">
                    <i class="fa-solid fa-gear"></i> Site Settings
                </a>
                (Paystack keys, delivery fee, business name, store logo)
            </p>
        </div>
    </div>
</div>
</body>
</html>
