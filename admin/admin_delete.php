<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireSuperAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/admin/manage_admins.php');
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    setFlash('error', 'Invalid admin ID.');
    redirect(BASE_URL . '/admin/manage_admins.php');
}

if ($id === (int)$_SESSION['admin_id']) {
    setFlash('error', 'You cannot delete your own account.');
    redirect(BASE_URL . '/admin/manage_admins.php');
}

// Don't allow deleting the last superadmin
$stmt = $pdo->prepare("SELECT role FROM admins WHERE id = ?");
$stmt->execute([$id]);
$target = $stmt->fetch();

if ($target && $target['role'] === 'superadmin') {
    $count = (int)$pdo->query("SELECT COUNT(*) FROM admins WHERE role = 'superadmin' AND is_active = 1")->fetchColumn();
    if ($count <= 1) {
        setFlash('error', 'Cannot delete the last active super admin.');
        redirect(BASE_URL . '/admin/manage_admins.php');
    }
}

$del = $pdo->prepare("DELETE FROM admins WHERE id = ?");
$del->execute([$id]);

setFlash('success', 'Admin deleted.');
redirect(BASE_URL . '/admin/manage_admins.php');
