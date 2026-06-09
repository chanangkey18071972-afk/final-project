<?php
$basePath = $basePath ?? '';
$pageTitle = $pageTitle ?? 'Ultraman Cinema Store';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e($basePath) ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= e($basePath) ?>index.php" class="logo">ULTRAMAN STORE</a>
        <nav class="main-nav">
            <a href="<?= e($basePath) ?>index.php">Shop</a>
            <?php if (isLoggedIn()): ?>
                <a href="<?= e($basePath) ?>profile.php">Profile</a>
                <?php if (isAdmin()): ?>
                    <a href="<?= e($basePath) ?>admin/dashboard.php">Admin</a>
                <?php endif; ?>
                <a href="<?= e($basePath) ?>logout.php">Logout (<?= e($_SESSION['username']) ?>)</a>
            <?php else: ?>
                <a href="<?= e($basePath) ?>login-form.php">Login</a>
                <a href="<?= e($basePath) ?>register-form.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main-content">
