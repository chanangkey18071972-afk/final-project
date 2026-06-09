<?php
require_once 'includes/auth.php';
requireLogin();
$db = getDB();
$user = getCurrentUser($db);

$stmt = $db->prepare('
    SELECT o.*, 
        (SELECT GROUP_CONCAT(p.product_name SEPARATOR ", ") 
         FROM order_product op JOIN products p ON op.product_id = p.product_id 
         WHERE op.order_id = o.order_id) AS items
    FROM orders o WHERE o.user_id = ? ORDER BY o.purchase_date DESC
');
$stmt->execute([$user['user_id']]);
$orders = $stmt->fetchAll();

$ordered = isset($_GET['ordered']);
$pageTitle = 'My Profile';
require_once 'includes/header.php';
?>

<div class="container">
    <h1 class="page-title">My Profile</h1>
    <?php if ($ordered): ?><div class="alert alert-success">Order placed successfully!</div><?php endif; ?>

    <div class="profile-grid">
        <div class="profile-card">
            <h2>Profile</h2>
            <div class="info-row"><span>Username</span><strong><?= e($user['username']) ?></strong></div>
            <div class="info-row"><span>Email</span><strong><?= e($user['email']) ?></strong></div>
            <div class="info-row"><span>Address</span><strong><?= e($user['address'] ?? 'Not set') ?></strong></div>
            <div class="info-row"><span>Phone</span><strong><?= e($user['phone'] ?? 'Not set') ?></strong></div>
            <div style="margin-top:1.25rem;display:flex;gap:.5rem;flex-wrap:wrap">
                <a href="profile-edit.php" class="btn btn-secondary btn-sm">Edit Profile</a>
                <a href="change-password.php" class="btn btn-outline btn-sm">Change Password</a>
            </div>
        </div>

        <div class="order-card">
            <h2>My Orders</h2>
            <?php if (empty($orders)): ?>
                <p style="color:var(--muted);padding:1rem 0">No Order Yet</p>
            <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                        <tr>
                            <td>#<?= $o['order_id'] ?></td>
                            <td><?= date('M j, Y', strtotime($o['purchase_date'])) ?></td>
                            <td><?= e($o['items'] ?? 'N/A') ?></td>
                            <td><?= formatPrice((float)$o['total_price']) ?></td>
                            <td><span class="badge <?= statusBadgeClass($o['status']) ?>"><?= e($o['status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
