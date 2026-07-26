<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/settings_functions.php';

requireSuperAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $businessName   = sanitize($_POST['business_name'] ?? '');
    $currency       = sanitize($_POST['currency_symbol'] ?? '₦');
    $deliveryFee    = sanitize($_POST['default_delivery_fee'] ?? '0');
    $paystackPublic = sanitize($_POST['paystack_public_key'] ?? '');
    $paystackSecret = sanitize($_POST['paystack_secret_key'] ?? '');

    updateSetting($pdo, 'business_name', $businessName);
    updateSetting($pdo, 'currency_symbol', $currency);
    updateSetting($pdo, 'default_delivery_fee', $deliveryFee);
    updateSetting($pdo, 'paystack_public_key', $paystackPublic);
    updateSetting($pdo, 'paystack_secret_key', $paystackSecret);

    // Handle store logo upload
    if (isset($_FILES['store_logo']) && $_FILES['store_logo']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        $fileType = $_FILES['store_logo']['type'];
        
        if (in_array($fileType, $allowedTypes)) {
            $uploadDir = __DIR__ . '/../uploads/logo/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $oldLogo = getSetting($pdo, 'store_logo', '');
            if ($oldLogo && file_exists(__DIR__ . '/../' . $oldLogo)) {
                unlink(__DIR__ . '/../' . $oldLogo);
            }
            
            $ext = pathinfo($_FILES['store_logo']['name'], PATHINFO_EXTENSION);
            $filename = 'store_logo_' . time() . '.' . $ext;
            $destination = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['store_logo']['tmp_name'], $destination)) {
                updateSetting($pdo, 'store_logo', 'uploads/logo/' . $filename);
            }
        } else {
            setFlash('error', 'Invalid logo file type. Use JPG, PNG, GIF, WebP, or SVG.');
            redirect(BASE_URL . '/admin/settings.php');
        }
    }

    if (isset($_POST['remove_logo']) && $_POST['remove_logo'] === '1') {
        $oldLogo = getSetting($pdo, 'store_logo', '');
        if ($oldLogo && file_exists(__DIR__ . '/../' . $oldLogo)) {
            unlink(__DIR__ . '/../' . $oldLogo);
        }
        updateSetting($pdo, 'store_logo', '');
    }

    setFlash('success', 'Settings saved successfully!');
    redirect(BASE_URL . '/admin/settings.php');
}

$settings = getAllSettings($pdo);
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<div class="admin-layout">
    <?php require_once __DIR__ . '/partials/sidebar.php'; ?>

    <div class="admin-content">
        <h1><i class="fa-solid fa-gear"></i> Site Settings</h1>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
        <?php endif; ?>

        <form method="POST" class="admin-form" enctype="multipart/form-data">
            
            <h3 style="margin-top:0; font-family: 'Playfair Display', serif; color: #d6336c;">
                <i class="fa-solid fa-store"></i> Store Branding
            </h3>

            <label>Store Logo / Icon</label>
            <?php $currentLogo = $settings['store_logo'] ?? ''; ?>
            <?php if ($currentLogo): ?>
                <div class="logo-preview">
                    <img src="<?= BASE_URL . '/' . htmlspecialchars($currentLogo) ?>" alt="Store Logo">
                </div>
                <div>
                    <label class="checkbox-label" style="margin-top: 4px;">
                        <input type="checkbox" name="remove_logo" value="1">
                        Remove current logo
                    </label>
                </div>
            <?php endif; ?>
            <input type="file" name="store_logo" accept="image/*">
            <p class="logo-upload-note">
                <i class="fa-solid fa-circle-info"></i>
                Upload your store icon/logo. Recommended: square image, at least 200x200px. Supports JPG, PNG, GIF, WebP, SVG.
            </p>

            <label>Business Name</label>
            <input type="text" name="business_name" value="<?= htmlspecialchars($settings['business_name'] ?? '') ?>" placeholder="Your Store Name">

            <label>Currency Symbol</label>
            <input type="text" name="currency_symbol" value="<?= htmlspecialchars($settings['currency_symbol'] ?? '₦') ?>" placeholder="₦">

            <label>Default Delivery Fee (₦)</label>
            <input type="number" name="default_delivery_fee" value="<?= htmlspecialchars($settings['default_delivery_fee'] ?? '0') ?>" step="0.01">

            <h3 style="margin-top: 24px; font-family: 'Playfair Display', serif; color: #d6336c;">
                <i class="fa-solid fa-credit-card"></i> Paystack Payment Gateway
            </h3>
            <p style="font-size: 0.82rem; color: #6b7280; margin-top: -8px;">
                <i class="fa-solid fa-info-circle"></i>
                Get your keys from <a href="https://dashboard.paystack.com" target="_blank" style="color: #d6336c;">dashboard.paystack.com</a>
                &rarr; Settings &rarr; API Keys & Webhooks.
            </p>

            <label>Paystack Public Key</label>
            <input type="text" name="paystack_public_key" value="<?= htmlspecialchars($settings['paystack_public_key'] ?? '') ?>" placeholder="pk_test_...">

            <label>Paystack Secret Key</label>
            <input type="text" name="paystack_secret_key" value="<?= htmlspecialchars($settings['paystack_secret_key'] ?? '') ?>" placeholder="sk_test_...">

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
