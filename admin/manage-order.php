<?php
$basePath = '../';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $status = $_POST['status'] ?? '';
    if (in_array($status, ['Pending', 'Processing', 'Shipped', 'Completed'])) {
        $stmt = $db->prepare('UPDATE orders SET status = ? WHERE order_id = ?');
        $stmt->execute([$status, $orderId]);
    }
    redirect('manage-order.php');
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $db->prepare('DELETE FROM orders WHERE order_id = ?');
    $stmt->execute([$id]);
    redirect('manage-order.php');
}

$orders = $db->query('
    SELECT o.*, u.username, u.email,
        (SELECT GROUP_CONCAT(CONCAT(p.product_name, " x", op.quantity) SEPARATOR ", ")
         FROM order_product op JOIN products p ON op.product_id = p.product_id WHERE op.order_id = o.order_id) AS items,
        (SELECT GROUP_CONCAT(CONCAT(r.rating, ": ", COALESCE(r.comment, "(no comment)")) SEPARATOR " | ")
         FROM reviews r 
         JOIN order_product op2 ON r.product_id = op2.product_id AND op2.order_id = o.order_id
         WHERE r.user_id = o.user_id LIMIT 3) AS reviews_info
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    ORDER BY o.purchase_date DESC
')->fetchAll();

$pageTitle = 'Manage Orders';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
        <h1 class="page-title" style="margin:0">Manage Orders</h1>
        <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Reviews</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= $o['order_id'] ?></td>
                    <td><?= e($o['username']) ?><br><small><?= e($o['email']) ?></small></td>
                    <td><?= date('M j, Y H:i', strtotime($o['purchase_date'])) ?></td>
                    <td><?= e($o['items'] ?? '-') ?></td>
                    <td><?= formatPrice((float)$o['total_price']) ?></td>
                    <td><span class="badge <?= statusBadgeClass($o['status']) ?>"><?= e($o['status']) ?></span></td>
                    <td style="font-size:.85rem"><?= e($o['reviews_info'] ?? 'No review') ?></td>
                    <td>
                        <form method="POST" style="display:flex;gap:.35rem;align-items:center;flex-wrap:wrap">
                            <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                            <select name="status" style="padding:.3rem;font-size:.85rem">
                                <?php foreach (['Pending','Processing','Shipped','Completed'] as $s): ?>
                                <option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-secondary btn-sm">Update</button>
                        </form>
                        <a href="?delete=<?= $o['order_id'] ?>" class="btn btn-danger btn-sm" style="margin-top:.35rem" onclick="return confirm('Delete this order?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
