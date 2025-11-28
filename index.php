<?php
// public index - login page or redirect to dashboard
require_once __DIR__ . '/lib/auth.php';
$user = current_user();
if ($user) {
    if ($user['role'] === 'admin') header('Location: /admin/index.php');
    elseif ($user['role'] === 'parent') header('Location: /parent/index.php');
    else header('Location: /student/index.php');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>IIT JEE Prep Tracker - Login</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<div class="container">
  <h1>IIT JEE Prep Tracker</h1>
  <form method="post" action="/auth.php">
    <label>Email</label><input name="email" type="email" required>
    <label>Password</label><input name="password" type="password" required>
    <button type="submit">Login</button>
  </form>
  <p>New user? <a href="/register.php">Register here</a></p>
  <p>To create seeded admin: upload <code>install_admin.php</code> then visit it once (see README).</p>
</div>
</body>
</html>
