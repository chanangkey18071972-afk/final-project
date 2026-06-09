<?php
$basePath = '../';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== $_SESSION['user_id']) {
        $stmt = $db->prepare('DELETE FROM users WHERE user_id = ? AND role != "admin"');
        $stmt->execute([$id]);
    }
    redirect('manage-user.php');
}

$users = $db->query('SELECT * FROM users ORDER BY user_id')->fetchAll();

$pageTitle = 'Manage Users';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
        <h1 class="page-title" style="margin:0">Manage Users</h1>
        <div>
            <a href="manage-user-add.php" class="btn btn-primary">Add New User</a>
            <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['user_id'] ?></td>
                    <td><?= e($u['username']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="badge badge-<?= $u['role'] ?>"><?= e($u['role']) ?></span></td>
                    <td><?= e($u['address'] ?? '-') ?></td>
                    <td><?= e($u['phone'] ?? '-') ?></td>
                    <td class="table-actions">
                        <a href="manage-user-edit.php?id=<?= $u['user_id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <a href="manage-user-changepwd.php?id=<?= $u['user_id'] ?>" class="btn btn-outline btn-sm">Reset Pwd</a>
                        <?php if ($u['user_id'] != $_SESSION['user_id'] && $u['role'] !== 'admin'): ?>
                        <a href="?delete=<?= $u['user_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')">Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
