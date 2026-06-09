<?php
$basePath = '../';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare('SELECT * FROM users WHERE user_id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) redirect('manage-user.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'user';
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($username === '' || $email === '') {
        $error = 'Username and email are required.';
    } else {
        $stmt = $db->prepare('SELECT user_id FROM users WHERE (email = ? OR username = ?) AND user_id != ?');
        $stmt->execute([$email, $username, $id]);
        if ($stmt->fetch()) {
            $error = 'Username or email already taken.';
        } else {
            $stmt = $db->prepare('UPDATE users SET username=?, email=?, role=?, address=?, phone=? WHERE user_id=?');
            $stmt->execute([$username, $email, $role, $address ?: null, $phone ?: null, $id]);
            redirect('manage-user.php');
        }
    }
}

$pageTitle = 'Edit User';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="form-card" style="max-width:560px">
        <h1 class="page-title">Edit User #<?= $id ?></h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required value="<?= e($user['username']) ?>">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="<?= e($user['email']) ?>">
            </div>
            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" value="<?= e($user['address'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" value="<?= e($user['phone'] ?? '') ?>">
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="manage-user.php" class="btn btn-outline" style="margin-left:.5rem">Cancel</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
