<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$flash = getFlash();

// Status filter
$statusFilter = $_GET['status'] ?? '';
$validStatuses = ['pending', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'];

$sql = "SELECT o.*, u.name AS customer_name, u.email AS customer_email
        FROM orders o
        JOIN users u ON o.user_id = u.id";
$params = [];

if (in_array($statusFilter, $validStatuses, true)) {
    $sql .= " WHERE o.status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $newStatus = $_POST['status'] ?? '';
    if ($orderId > 0 && in_array($newStatus, $validStatuses, true)) {
        $upd = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $upd->execute([$newStatus, $orderId]);
        setFlash('success', 'Order status updated.');
    }
    redirect(BASE_URL . '/admin/orders.php' . ($statusFilter ? "?status=$statusFilter" : ''));
}

// View single order
$viewOrder = null;
$viewItems = [];
if (isset($_GET['view'])) {
    $oid = (int)$_GET['view'];
    $stmt = $pdo->prepare(
        "SELECT o.*, u.name AS customer_name, u.email AS customer_email, u.phone AS customer_phone
         FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?"
    );
    $stmt->execute([$oid]);
    $viewOrder = $stmt->fetch();
    if ($viewOrder) {
        $itStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $itStmt->execute([$oid]);
        $viewItems = $itStmt->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
<?php include __DIR__ . '/partials/sidebar.php'; ?>

<main class="admin-content">
    <h1><i class="fa-solid fa-receipt"></i> Manage Orders</h1>

    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>

    <?php if ($viewOrder): ?>
        <div class="card">
            <h2>Order #<?= (int)$viewOrder['id'] ?></h2>
            <a href="<?= BASE_URL ?>/admin/orders.php<?= $statusFilter ? "?status=$statusFilter" : '' ?>" class="btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Back to orders
            </a>

            <div class="order-details">
                <p><strong>Customer:</strong> <?= htmlspecialchars($viewOrder['customer_name']) ?> (<?= htmlspecialchars($viewOrder['customer_email']) ?>)</p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($viewOrder['delivery_phone']) ?></p>
                <p><strong>Address:</strong> <?= nl2br(htmlspecialchars($viewOrder['delivery_address'])) ?></p>
                <p><strong>Status:</strong> <span class="badge badge-<?= htmlspecialchars($viewOrder['status']) ?>"><?= htmlspecialchars($viewOrder['status']) ?></span></p>
                <p><strong>Paystack Ref:</strong> <?= htmlspecialchars($viewOrder['paystack_reference'] ?? '—') ?></p>
                <p><strong>Placed:</strong> <?= htmlspecialchars($viewOrder['created_at']) ?></p>

                <h3>Items</h3>
                <table class="admin-table">
                    <thead>
                        <tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($viewItems as $it): ?>
                            <tr>
                                <td><?= htmlspecialchars($it['product_name']) ?></td>
                                <td><?= (int)$it['quantity'] ?></td>
                                <td><?= formatPrice($it['price_at_purchase']) ?></td>
                                <td><?= formatPrice($it['price_at_purchase'] * $it['quantity']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="order-totals">
                    <p>Subtotal: <strong><?= formatPrice($viewOrder['subtotal']) ?></strong></p>
                    <p>Delivery: <strong><?= formatPrice($viewOrder['delivery_fee']) ?></strong></p>
                    <p>Total: <strong><?= formatPrice($viewOrder['total_amount']) ?></strong></p>
                </div>

                <form action="<?= BASE_URL ?>/admin/orders.php" method="POST" class="status-form">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="order_id" value="<?= (int)$viewOrder['id'] ?>">
                    <label>
                        Update Status:
                        <select name="status">
                            <?php foreach ($validStatuses as $s): ?>
                                <option value="<?= $s ?>" <?= $viewOrder['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <button type="submit" class="btn-primary">Update</button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="filter-bar">
                <a href="<?= BASE_URL ?>/admin/orders.php" class="<?= $statusFilter === '' ? 'active' : '' ?>">All</a>
                <?php foreach ($validStatuses as $s): ?>
                    <a href="<?= BASE_URL ?>/admin/orders.php?status=<?= $s ?>" class="<?= $statusFilter === $s ? 'active' : '' ?>"><?= ucfirst($s) ?></a>
                <?php endforeach; ?>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="6" class="empty">No orders found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td>#<?= (int)$o['id'] ?></td>
                                <td><?= htmlspecialchars($o['customer_name']) ?></td>
                                <td><?= formatPrice($o['total_amount']) ?></td>
                                <td><span class="badge badge-<?= htmlspecialchars($o['status']) ?>"><?= htmlspecialchars($o['status']) ?></span></td>
                                <td><?= htmlspecialchars($o['created_at']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>/admin/orders.php?view=<?= (int)$o['id'] ?><?= $statusFilter ? "&status=$statusFilter" : '' ?>" class="btn-icon" title="View">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
</div>
</body>
</html>
