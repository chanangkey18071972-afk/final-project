<?php
require_once 'includes/auth.php';
requireLogin();
$db = getDB();
$user = getCurrentUser($db);

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!password_verify($current, $user['password'])) {
        $error = 'Current password is incorrect.';
    } elseif (strlen($new) < 6) {
        $error = 'New password must be at least 6 characters.';
    } elseif ($new !== $confirm) {
        $error = 'New passwords do not match.';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $db->prepare('UPDATE users SET password = ? WHERE user_id = ?');
        $stmt->execute([$hash, $user['user_id']]);
        $success = 'Password changed successfully.';
    }
}

$pageTitle = 'Change Password';
require_once 'includes/header.php';
?>

<div class="container">
    <div class="form-card">
        <h1 class="page-title">Change Password</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?> <a href="profile.php">Back to profile</a></div><?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" required minlength="6">
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Password</button>
            <a href="profile.php" class="btn btn-outline" style="margin-left:.5rem">Cancel</a>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
