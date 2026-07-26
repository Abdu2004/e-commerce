<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/settings_functions.php';

requireAdmin();

$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

$recentOrders = $pdo->query(
    "SELECT o.id, o.total_amount, o.status, o.created_at, u.name AS customer_name
     FROM orders o JOIN users u ON o.user_id = u.id
     ORDER BY o.created_at DESC LIMIT 5"
)->fetchAll();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<div class="admin-layout">
    <?php require_once __DIR__ . '/partials/sidebar.php'; ?>

    <div class="admin-content">
        <h1><i class="fa-solid fa-chart-pie"></i> Dashboard</h1>
        <p style="color: #6b7280; margin-top: -16px; margin-bottom: 20px;">Welcome back, <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong>.</p>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
        <?php endif; ?>

        <div class="stats-grid">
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
                <i class="fa-solid fa-shopping-cart"></i>
                <div>
                    <span class="stat-number"><?= $totalOrders ?></span>
                    <span class="stat-label">Total Orders</span>
                </div>
            </div>
            <div class="card stat-card">
                <i class="fa-solid fa-clock"></i>
                <div>
                    <span class="stat-number"><?= $pendingOrders ?></span>
                    <span class="stat-label">Pending Orders</span>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top: 24px;">
            <h3><i class="fa-solid fa-receipt"></i> Recent Orders</h3>
            <?php if (empty($recentOrders)): ?>
                <p class="empty-state"><i class="fa-solid fa-inbox"></i> No orders yet.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><strong>#<?= $order['id'] ?></strong></td>
                                <td><?= htmlspecialchars($order['customer_name']) ?></td>
                                <td><?= formatPrice($order['total_amount']) ?></td>
                                <td><span class="badge <?= $order['status'] ?>"><?= $order['status'] ?></span></td>
                                <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
