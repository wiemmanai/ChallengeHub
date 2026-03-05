<?php
require_once __DIR__ . '/config/database.php';
try {
    $pdo = Database::getInstance()->getConnection();
    $pdo->exec("ALTER TABLE users ADD COLUMN role ENUM('user', 'admin') DEFAULT 'user' AFTER password");
    $pdo->exec("UPDATE users SET role = 'admin' WHERE id = 1");
    echo 'Migration successful.';
}
catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
