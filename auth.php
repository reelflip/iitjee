<?php
// auth.php - handle login
require_once __DIR__ . '/lib/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /index.php'); exit; }
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$stmt = $pdo->prepare('SELECT id, password_hash, role FROM users WHERE email = ?');
$stmt->execute([$email]);
$u = $stmt->fetch();
if ($u && password_verify($password, $u['password_hash'])) {
    $_SESSION['user_id'] = $u['id'];
    // redirect based on role
    if ($u['role']==='admin') header('Location: /admin/index.php');
    elseif ($u['role']==='parent') header('Location: /parent/index.php');
    else header('Location: /student/index.php');
    exit;
} else {
    header('Location: /index.php?error=1');
    exit;
}
