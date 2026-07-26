<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireSuperAdmin();

$flash = getFlash();

$stmt = $pdo->query("SELECT * FROM admins ORDER BY created_at DESC");
$admins = $stmt->fetchAll();

$editAdmin = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editAdmin = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Admins - Super Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
<?php include __DIR__ . '/partials/sidebar.php'; ?>

<main class="admin-content">
    <h1><i class="fa-solid fa-user-shield"></i> Manage Admins</h1>

    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2><?= $editAdmin ? 'Edit Admin' : 'Add New Admin' ?></h2>
        <form action="<?= BASE_URL ?>/admin/admin_save.php" method="POST" class="admin-form">
            <?php if ($editAdmin): ?>
                <input type="hidden" name="id" value="<?= (int)$editAdmin['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <label>
                    Name *
                    <input type="text" name="name" required value="<?= htmlspecialchars($editAdmin['name'] ?? '') ?>">
                </label>
            </div>

            <div class="form-row">
                <label>
                    Email *
                    <input type="email" name="email" required value="<?= htmlspecialchars($editAdmin['email'] ?? '') ?>">
                </label>
            </div>

            <div class="form-row">
                <label>
                    Password <?= $editAdmin ? '(leave blank to keep current)' : '*' ?>
                    <input type="password" name="password" <?= $editAdmin ? '' : 'required' ?>>
                </label>
            </div>

            <div class="form-row">
                <label>
                    Role *
                    <select name="role" required>
                        <option value="admin" <?= ($editAdmin && $editAdmin['role'] === 'admin') ? 'selected' : '' ?>>Admin</option>
                        <option value="superadmin" <?= ($editAdmin && $editAdmin['role'] === 'superadmin') ? 'selected' : '' ?>>Super Admin</option>
                    </select>
                </label>
            </div>

            <div class="form-row">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_active" value="1" <?= (!$editAdmin || $editAdmin['is_active']) ? 'checked' : '' ?>>
                    Active
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-save"></i> <?= $editAdmin ? 'Update' : 'Create' ?> Admin
                </button>
                <?php if ($editAdmin): ?>
                    <a href="<?= BASE_URL ?>/admin/manage_admins.php" class="btn-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>All Admins (<?= count($admins) ?>)</h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($admins as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a['name']) ?></td>
                        <td><?= htmlspecialchars($a['email']) ?></td>
                        <td><span class="badge badge-<?= htmlspecialchars($a['role']) ?>"><?= htmlspecialchars($a['role']) ?></span></td>
                        <td>
                            <span class="badge badge-<?= $a['is_active'] ? 'active' : 'inactive' ?>">
                                <?= $a['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($a['created_at']) ?></td>
                        <td class="actions">
                            <a href="<?= BASE_URL ?>/admin/manage_admins.php?edit=<?= (int)$a['id'] ?>" class="btn-icon" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <?php if ((int)$a['id'] !== (int)$_SESSION['admin_id']): ?>
                                <form action="<?= BASE_URL ?>/admin/admin_delete.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this admin?');">
                                    <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                                    <button type="submit" class="btn-icon danger" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</div>
</body>
</html>
