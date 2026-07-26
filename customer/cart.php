<?php
require_once __DIR__ . '/../partials/storefront_header.php';
requireLogin();

$userId = $_SESSION['user_id'];

// Handle remove
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'remove') {
    $itemId = (int)($_POST['item_id'] ?? 0);
    if ($itemId > 0) {
        $del = $pdo->prepare("DELETE FROM cart_items WHERE id = ? AND user_id = ?");
        $del->execute([$itemId, $userId]);
        setFlash('success', 'Item removed from cart.');
    }
    redirect(BASE_URL . '/customer/cart.php');
}

// Handle update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    foreach ($_POST['quantities'] ?? [] as $itemId => $qty) {
        $itemId = (int)$itemId;
        $qty = max(1, (int)$qty);
        $stmt = $pdo->prepare(
            "SELECT ci.id, p.stock_qty
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             WHERE ci.id = ? AND ci.user_id = ?"
        );
        $stmt->execute([$itemId, $userId]);
        $row = $stmt->fetch();
        if ($row) {
            $finalQty = min($qty, (int)$row['stock_qty']);
            $upd = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
            $upd->execute([$finalQty, $itemId]);
        }
    }
    setFlash('success', 'Cart updated.');
    redirect(BASE_URL . '/customer/cart.php');
}

$items = getCartItems($pdo, $userId);
$subtotal = 0;
foreach ($items as $it) {
    $subtotal += (float)$it['price'] * (int)$it['quantity'];
}
$deliveryFee = (float) getSetting($pdo, 'default_delivery_fee', '1500');
$total = $subtotal + ($items ? $deliveryFee : 0);
?>

<h2 class="section-title">Your Cart</h2>

<?php if (empty($items)): ?>
    <div class="empty-state">
        <i class="fa-solid fa-cart-shopping"></i>
        <p>Your cart is empty.</p>
        <a href="<?= BASE_URL ?>/index.php" class="btn-primary">Continue Shopping</a>
    </div>
<?php else: ?>
    <form action="<?= BASE_URL ?>/customer/cart.php" method="POST">
        <input type="hidden" name="action" value="update">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td>
                            <a href="<?= BASE_URL ?>/customer/product.php?slug=<?= urlencode($it['slug']) ?>">
                                <?= htmlspecialchars($it['name']) ?>
                            </a>
                        </td>
                        <td><?= formatPrice($it['price']) ?></td>
                        <td>
                            <input type="number" name="quantities[<?= (int)$it['id'] ?>]"
                                   value="<?= (int)$it['quantity'] ?>" min="1"
                                   max="<?= (int)$it['stock_qty'] ?>" class="qty-input">
                        </td>
                        <td><?= formatPrice($it['price'] * $it['quantity']) ?></td>
                        <td>
                            <form action="<?= BASE_URL ?>/customer/cart.php" method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                                <button type="submit" class="btn-icon" title="Remove">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button type="submit" class="btn-secondary">Update Cart</button>
    </form>

    <div class="cart-summary">
        <div class="summary-row">
            <span>Subtotal:</span>
            <strong><?= formatPrice($subtotal) ?></strong>
        </div>
        <div class="summary-row">
            <span>Delivery Fee:</span>
            <strong><?= formatPrice($deliveryFee) ?></strong>
        </div>
        <div class="summary-row total">
            <span>Total:</span>
            <strong><?= formatPrice($total) ?></strong>
        </div>
        <a href="<?= BASE_URL ?>/customer/checkout.php" class="btn-primary btn-block">
            Proceed to Checkout <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/storefront_footer.php'; ?>
