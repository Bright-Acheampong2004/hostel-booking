<?php
// Run this once in your browser, then DELETE this file for security.
require 'config/database.php';
$email = 'admin@example.com';
$password = 'Admin@12345';
$name = 'System Administrator';
$stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    exit('Admin account already exists. Delete setup_admin.php now.');
}
$stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, "admin")');
$stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
echo 'Admin created. Email: admin@example.com | Password: Admin@12345. DELETE setup_admin.php now and change this password after first login.';
