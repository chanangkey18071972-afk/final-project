<?php
$basePath = '../';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $db->prepare('DELETE FROM products WHERE product_id = ?');
    $stmt->execute([$id]);
    redirect('manage-product.php');
}

$products = $db->query('
    SELECT p.*, COALESCE(SUM(ps.stock), 0) AS total_stock 
    FROM products p LEFT JOIN product_size ps ON p.product_id = ps.product_id 
    GROUP BY p.product_id ORDER BY p.product_id
')->fetchAll();

$pageTitle = 'Manage Products';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
        <h1 class="page-title" style="margin:0">Manage Products</h1>
        <div>
            <a href="manage-product-add.php" class="btn btn-primary">Add New Product</a>
            <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Era</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $p['product_id'] ?></td>
                    <td><img src="../<?= e($p['image']) ?>" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:4px" onerror="this.src='../image/productImage/placeholder.svg'"></td>
                    <td><?= e($p['product_name']) ?></td>
                    <td><?= e($p['brand'] ?? '-') ?></td>
                    <td><?= e($p['eras']) ?></td>
                    <td><?= e($p['category']) ?></td>
                    <td><?= formatPrice((float)$p['price']) ?></td>
                    <td><?= $p['total_stock'] ?></td>
                    <td class="table-actions">
                        <a href="manage-product-edit.php?id=<?= $p['product_id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <a href="?delete=<?= $p['product_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
