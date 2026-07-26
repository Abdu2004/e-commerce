<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireSuperAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/admin/manage_admins.php');
}

$id    = (int)($_POST['id'] ?? 0);
$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role  = $_POST['role'] ?? 'admin';
$isActive = isset($_POST['is_active']) ? 1 : 0;

$errors = [];
if ($name === '') $errors[] = 'Name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if (!in_array($role, ['admin', 'superadmin'], true)) $errors[] = 'Invalid role.';
if ($id === 0 && $password === '') $errors[] = 'Password is required for new admins.';

if (!empty($errors)) {
    setFlash('error', implode(' ', $errors));
    redirect(BASE_URL . '/admin/manage_admins.php' . ($id ? "?edit=$id" : ''));
}

// Check email uniqueness
if ($id > 0) {
    $chk = $pdo->prepare("SELECT id FROM admins WHERE email = ? AND id != ?");
    $chk->execute([$email, $id]);
} else {
    $chk = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
    $chk->execute([$email]);
}
if ($chk->fetch()) {
    setFlash('error', 'Email already in use.');
    redirect(BASE_URL . '/admin/manage_admins.php' . ($id ? "?edit=$id" : ''));
}

if ($id > 0) {
    if ($password !== '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admins SET name=?, email=?, password_hash=?, role=?, is_active=? WHERE id=?");
        $stmt->execute([$name, $email, $hash, $role, $isActive, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE admins SET name=?, email=?, role=?, is_active=? WHERE id=?");
        $stmt->execute([$name, $email, $role, $isActive, $id]);
    }
    setFlash('success', 'Admin updated.');
} else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO admins (name, email, password_hash, role, is_active) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $hash, $role, $isActive]);
    setFlash('success', 'Admin created.');
}

redirect(BASE_URL . '/admin/manage_admins.php');
