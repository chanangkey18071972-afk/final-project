<?php
/**
 * One-time setup: run via browser after starting XAMPP.
 * Creates database tables and admin account (admin@admin.com / admin123)
 * DELETE this file after setup for security.
 */
$host = 'localhost';
$user = 'root';
$pass = '';
$dbName = 'ultraman_store';

$messages = [];
$errors = [];

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $sql = file_get_contents(__DIR__ . '/sql/schema.sql');
    $pdo->exec($sql);
    $messages[] = 'Database and tables created successfully.';

    $pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE email = ?');
    $stmt->execute([$hash, 'admin@admin.com']);
    $messages[] = 'Admin password set to: admin123';
    $messages[] = 'Login: admin@admin.com / admin123';
    $messages[] = 'Delete install.php after setup!';
} catch (PDOException $e) {
    $errors[] = $e->getMessage();
}
?>
<!DOCTYPE html>
<html><head><title>Install - Ultraman Store</title>
<style>body{font-family:sans-serif;max-width:600px;margin:3rem auto;padding:1rem}
.ok{color:#0f5132;background:#d1e7dd;padding:1rem;border-radius:8px;margin:.5rem 0}
.err{color:#842029;background:#f8d7da;padding:1rem;border-radius:8px}</style>
</head><body>
<h1>Ultraman Store Setup</h1>
<?php foreach ($errors as $e): ?><div class="err"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
<?php foreach ($messages as $m): ?><div class="ok"><?= htmlspecialchars($m) ?></div><?php endforeach; ?>
<?php if (empty($errors)): ?><p><a href="index.php">Go to Shop</a> | <a href="login-form.php">Login</a></p><?php endif; ?>
</body></html>
