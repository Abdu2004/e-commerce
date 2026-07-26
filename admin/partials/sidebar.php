<?php
require_once __DIR__ . '/../../includes/settings_functions.php';
$sidebarBusinessName = getSetting($pdo, 'business_name', 'Store Admin');
$sidebarLogo = getSetting($pdo, 'store_logo', '');
?>
<aside class="admin-sidebar">
    <div class="brand">
        <?php if ($sidebarLogo): ?>
            <img src="<?= BASE_URL . '/' . htmlspecialchars($sidebarLogo) ?>" alt="Logo" class="sidebar-logo">
        <?php else: ?>
            <i class="fa-solid fa-gem"></i>
        <?php endif; ?>
        <?= htmlspecialchars($sidebarBusinessName) ?>
    </div>

    <div class="sidebar-section-label">Main</div>
    <a href="<?= BASE_URL ?>/admin/dashboard.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
    <a href="<?= BASE_URL ?>/admin/categories.php"><i class="fa-solid fa-tags"></i> Categories</a>
    <a href="<?= BASE_URL ?>/admin/products.php"><i class="fa-solid fa-box-open"></i> Products</a>
    <a href="<?= BASE_URL ?>/admin/orders.php"><i class="fa-solid fa-truck"></i> Orders</a>
    <a href="<?= BASE_URL ?>/admin/customers.php"><i class="fa-solid fa-users"></i> Customers</a>

    <?php if (isSuperAdmin()): ?>
        <div class="sidebar-section-label">Super Admin</div>
        <a href="<?= BASE_URL ?>/admin/manage_admins.php"><i class="fa-solid fa-user-shield"></i> Manage Admins</a>
        <a href="<?= BASE_URL ?>/admin/settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
    <?php endif; ?>

    <div class="sidebar-section-label">Account</div>
    <a href="<?= BASE_URL ?>/admin/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</aside>
