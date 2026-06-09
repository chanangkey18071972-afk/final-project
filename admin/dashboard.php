<?php
$basePath = '../';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();

$userCount = (int)$db->query('SELECT COUNT(*) FROM users')->fetchColumn();
$productCount = (int)$db->query('SELECT COUNT(*) FROM products')->fetchColumn();
$orderCount = (int)$db->query('SELECT COUNT(*) FROM orders')->fetchColumn();

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Admin Dashboard</h1>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="number"><?= $userCount ?></div>
            <div class="label">Users</div>
        </div>
        <div class="stat-card">
            <div class="number"><?= $productCount ?></div>
            <div class="label">Products</div>
        </div>
        <div class="stat-card">
            <div class="number"><?= $orderCount ?></div>
            <div class="label">Orders</div>
        </div>
    </div>

    <div class="admin-actions">
        <a href="manage-user.php" class="btn btn-primary">Manage Users</a>
        <a href="manage-product.php" class="btn btn-primary">Manage Products</a>
        <a href="manage-order.php" class="btn btn-primary">Manage Orders</a>
        <a href="../index.php" class="btn btn-outline">Back to Shop</a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
