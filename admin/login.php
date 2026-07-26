<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/settings_functions.php';

if (isAdminLoggedIn()) {
    redirect(BASE_URL . (isSuperAdmin() ? '/admin/superadmin_dashboard.php' : '/admin/dashboard.php'));
}

$errors = [];
$businessName = getSetting($pdo, 'business_name', 'Store Admin');
$storeLogo = getSetting($pdo, 'store_logo', '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errors[] = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_role'] = $admin['role'];

            redirect(BASE_URL . ($admin['role'] === 'superadmin'
                ? '/admin/superadmin_dashboard.php'
                : '/admin/dashboard.php'));
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?= htmlspecialchars($businessName) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 50%, #fff1f2 100%); min-height: 100vh;">
<div class="auth-container">
    <h2>
        <?php if ($storeLogo): ?>
            <img src="<?= BASE_URL . '/' . htmlspecialchars($storeLogo) ?>" alt="Logo" style="height:32px; width:32px; object-fit:contain; border-radius:50%;">
        <?php else: ?>
            <i class="fa-solid fa-lock"></i>
        <?php endif; ?>
        Admin Login
    </h2>

    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email address" value="<?= htmlspecialchars($email ?? '') ?>" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
    </form>
</div>
</body>
</html>
