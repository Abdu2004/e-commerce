<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireSuperAdmin();

$totalProducts   = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalOrders     = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalCustomers  = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalAdmins     = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
$totalRevenue    = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status != 'cancelled'")->fetchColumn();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Super Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <?php include 'partials/sidebar.php'; ?>

    <main class="admin-content">
        <h1><i class="fa-solid fa-user-shield"></i> Super Admin Dashboard</h1>
        <p>Welcome back, <?= htmlspecialchars($_SESSION['admin_name']) ?>. Full site overview below.</p>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="card stat-card">
                <i class="fa-solid fa-sack-dollar"></i>
                <div><span class="stat-number"><?= formatPrice($totalRevenue) ?></span><span class="stat-label">Total Revenue</span></div>
            </div>
            <div class="card stat-card">
                <i class="fa-solid fa-receipt"></i>
                <div><span class="stat-number"><?= $totalOrders ?></span><span class="stat-label">Total Orders</span></div>
            </div>
            <div class="card stat-card">
                <i class="fa-solid fa-box"></i>
                <div><span class="stat-number"><?= $totalProducts ?></span><span class="stat-label">Products</span></div>
            </div>
            <div class="card stat-card">
                <i class="fa-solid fa-sitemap"></i>
                <div><span class="stat-number"><?= $totalCategories ?></span><span class="stat-label">Categories</span></div>
            </div>
            <div class="card stat-card">
                <i class="fa-solid fa-users"></i>
                <div><span class="stat-number"><?= $totalCustomers ?></span><span class="stat-label">Customers</span></div>
            </div>
            <div class="card stat-card">
                <i class="fa-solid fa-user-shield"></i>
                <div><span class="stat-number"><?= $totalAdmins ?></span><span class="stat-label">Admin Accounts</span></div>
            </div>
        </div>

        <div class="card" style="margin-top:24px;">
            <h3>Quick Links</h3>
            <p><a href="manage_admins.php">Manage Admin Accounts</a> &middot; <a href="settings.php">Site Settings (Paystack keys, delivery fee, business name)</a></p>
        </div>
    </main>
</div>
</body>
</html>
