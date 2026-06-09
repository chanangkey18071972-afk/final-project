<?php
require_once 'includes/auth.php';
requireLogin();
$db = getDB();
$user = getCurrentUser($db);

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($username === '' || $email === '') {
        $error = 'Username and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } else {
        $stmt = $db->prepare('SELECT user_id FROM users WHERE (email = ? OR username = ?) AND user_id != ?');
        $stmt->execute([$email, $username, $user['user_id']]);
        if ($stmt->fetch()) {
            $error = 'Username or email already taken.';
        } else {
            $stmt = $db->prepare('UPDATE users SET username=?, email=?, address=?, phone=? WHERE user_id=?');
            $stmt->execute([$username, $email, $address ?: null, $phone ?: null, $user['user_id']]);
            $_SESSION['username'] = $username;
            $success = 'Profile updated successfully.';
            $user = getCurrentUser($db);
        }
    }
}

$pageTitle = 'Edit Profile';
require_once 'includes/header.php';
?>

<div class="container">
    <div class="form-card" style="max-width:560px">
        <h1 class="page-title">Edit Profile</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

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
                <label for="address">Address</label>
                <input type="text" id="address" name="address" value="<?= e($user['address'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" value="<?= e($user['phone'] ?? '') ?>">
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="profile.php" class="btn btn-outline" style="margin-left:.5rem">Cancel</a>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
