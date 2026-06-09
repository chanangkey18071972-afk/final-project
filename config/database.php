<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ultraman_store');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );
        } catch (PDOException $e) {
            $msg = $e->getMessage();
            $hint = str_contains($msg, 'Unknown database')
                ? 'Database not set up yet. Open <a href="install.php">install.php</a> first.'
                : 'Check that MySQL is running in XAMPP, then open <a href="install.php">install.php</a>.';
            http_response_code(500);
            exit('<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Database Error</title>
            <style>body{font-family:sans-serif;max-width:600px;margin:3rem auto;padding:1rem}
            .box{background:#f8d7da;color:#842029;padding:1.5rem;border-radius:8px}</style></head><body>
            <div class="box"><h2>Cannot connect to database</h2><p>' . htmlspecialchars($msg) . '</p><p>' . $hint . '</p></div></body></html>');
        }
    }
    return $pdo;
}
