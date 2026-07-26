<aside class="admin-sidebar">
    <div class="brand"><i class="fa-solid fa-store"></i> Store Admin</div>
    <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
    <a href="categories.php" class="active"><i class="fa-solid fa-sitemap"></i> Categories</a>
    <a href="products.php"><i class="fa-solid fa-box"></i> Products</a>
    <a href="orders.php"><i class="fa-solid fa-receipt"></i> Orders</a>
    <a href="customers.php"><i class="fa-solid fa-users"></i> Customers</a>
    <?php if (isSuperAdmin()): ?>
        <a href="manage_admins.php"><i class="fa-solid fa-user-shield"></i> Manage Admins</a>
        <a href="settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
    <?php endif; ?>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</aside>
