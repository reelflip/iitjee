<?php
// install_admin.php - Run once in browser to create admin account.
require_once __DIR__ . '/lib/db.php';
$email = 'admin@iit.com';
$pwd = 'admin123';
$s = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$s->execute([$email]);
if ($s->fetch()) { echo 'Admin already exists.'; exit; }
$hash = password_hash($pwd, PASSWORD_DEFAULT);
$ins = $pdo->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
$ins->execute(['Admin', $email, $hash, 'admin']);
echo 'Admin created: ' . htmlspecialchars($email) . ' / ' . htmlspecialchars($pwd) . '<br>Delete this file after use.'; 
