<?php
require_once __DIR__ . '/config/database.php';
$pdo = Database::getInstance()->getConnection();
$hash = password_hash('admin123', PASSWORD_DEFAULT);
try {
    $pdo->exec("INSERT INTO users (username, email, password, role) VALUES ('Admin', 'admin@example.com', '$hash', 'admin')");
    echo "Admin created\n";
}
catch (Exception $e) {
    echo "Already exists or error\n";
}
