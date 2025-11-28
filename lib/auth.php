<?php
// lib/auth.php — simple session-based auth helpers
session_start();
require_once __DIR__ . '/db.php';

function current_user() {
    if (!empty($_SESSION['user_id'])) {
        global $pdo;
        $stmt = $pdo->prepare('SELECT id,name,email,role FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }
    return null;
}

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: /index.php');
        exit;
    }
}

function require_role($role) {
    $u = current_user();
    if (!$u || $u['role'] !== $role) {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}
