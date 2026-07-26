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
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$password) {
        $errors[] = 'Name, email, and password are required.';
    } elseif ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, phone) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $passwordHash, $phone]);

            $userId = $pdo->lastInsertId();
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;

            setFlash('success', 'Welcome! Your account has been created.');
            redirect(BASE_URL . '/');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - <?= htmlspecialchars($businessName) ?></title>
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
            <i class="fa-solid fa-user-plus"></i>
        <?php endif; ?>
        Create Account
    </h2>

    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full name" value="<?= htmlspecialchars($name ?? '') ?>" required>
        <input type="email" name="email" placeholder="Email address" value="<?= htmlspecialchars($email ?? '') ?>" required>
        <input type="tel" name="phone" placeholder="Phone number (optional)" value="<?= htmlspecialchars($phone ?? '') ?>">
        <input type="password" name="password" placeholder="Password (min 6 characters)" required>
        <input type="password" name="confirm_password" placeholder="Confirm password" required>
        <button type="submit"><i class="fa-solid fa-sparkles"></i> Sign Up</button>
    </form>
    <p>Already have an account? <a href="<?= BASE_URL ?>/auth/login.php">Sign in</a></p>
</div>
</body>
</html>
