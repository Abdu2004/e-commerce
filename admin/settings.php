<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../includes/settings_functions.php';

requireSuperAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    updateSetting($pdo, 'business_name', sanitize($_POST['business_name'] ?? ''));
    updateSetting($pdo, 'paystack_public_key', trim($_POST['paystack_public_key'] ?? ''));
    updateSetting($pdo, 'paystack_secret_key', trim($_POST['paystack_secret_key'] ?? ''));
    updateSetting($pdo, 'default_delivery_fee', (string)(float)($_POST['default_delivery_fee'] ?? 0));
    updateSetting($pdo, 'currency_symbol', sanitize($_POST['currency_symbol'] ?? '₦'));

    setFlash('success', 'Settings updated successfully.');
    redirect('settings.php');
}

$settings = getAllSettings($pdo);
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Site Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <?php include 'partials/sidebar.php'; ?>

    <main class="admin-content">
        <h1><i class="fa-solid fa-gear"></i> Site Settings</h1>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div class="card" style="max-width:520px;">
            <h3>Business Info</h3>
            <form method="POST" action="settings.php">
                <label>Business Name</label>
                <input type="text" name="business_name" value="<?= htmlspecialchars($settings['business_name'] ?? '') ?>">

                <label>Currency Symbol</label>
                <input type="text" name="currency_symbol" value="<?= htmlspecialchars($settings['currency_symbol'] ?? '₦') ?>" style="max-width:80px;">

                <label>Default Delivery Fee (₦)</label>
                <input type="number" step="0.01" name="default_delivery_fee" value="<?= htmlspecialchars($settings['default_delivery_fee'] ?? '0') ?>">

                <h3 style="margin-top:24px;">Paystack Payment Gateway</h3>
                <p style="font-size:0.8rem;color:var(--muted-foreground);margin:0 0 8px;">
                    Get your keys from
                    <a href="https://dashboard.paystack.com/#/settings/developer" target="_blank">dashboard.paystack.com → Settings → API Keys & Webhooks</a>.
                    Use <strong>Test</strong> keys while developing, switch to <strong>Live</strong> keys before going public.
                </p>

                <label>Paystack Public Key</label>
                <input type="text" name="paystack_public_key" placeholder="pk_test_xxxxxxxx" value="<?= htmlspecialchars($settings['paystack_public_key'] ?? '') ?>">

                <label>Paystack Secret Key</label>
                <input type="password" name="paystack_secret_key" placeholder="sk_test_xxxxxxxx" value="<?= htmlspecialchars($settings['paystack_secret_key'] ?? '') ?>">

                <button type="submit"><i class="fa-solid fa-floppy-disk"></i> Save Settings</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>
