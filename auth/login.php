<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/settings_functions.php';

if (isLoggedIn()) {
    redirect(BASE_URL . '/');
}

$businessName = getSetting($pdo, 'business_name', 'My Store');
$storeLogo = getSetting($pdo, 'store_logo', '');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errors[] = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            redirect(BASE_URL . '/');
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
    <title>Login - <?= htmlspecialchars($businessName) ?></title>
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
            <i class="fa-solid fa-heart"></i>
        <?php endif; ?>
        Welcome Back
    </h2>

    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email address" value="<?= htmlspecialchars($email ?? '') ?>" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit"><i class="fa-solid fa-right-to-bracket"></i> Sign In</button>
    </form>
    <p>Don't have an account? <a href="<?= BASE_URL ?>/auth/register.php">Create one</a></p>
</div>
</body>
</html>
