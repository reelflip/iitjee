<?php
// register.php - simple registration for student or parent
require_once __DIR__ . '/lib/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = ($_POST['role'] === 'parent') ? 'parent' : 'student';
    if (!$name || !$email || !$password) { $err = 'All fields required'; }
    else {
        // check existing
        $s = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $s->execute([$email]);
        if ($s->fetch()) { $err = 'Email already registered'; }
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
            $ins->execute([$name, $email, $hash, $role]);
            $user_id = $pdo->lastInsertId();
            if ($role === 'student') {
                $pemail = trim($_POST['parent_email'] ?? '');
                $parent_id = null;
                if ($pemail) {
                    $ps = $pdo->prepare('SELECT id FROM users WHERE email = ?');
                    $ps->execute([$pemail]);
                    $prow = $ps->fetch();
                    if ($prow) $parent_id = $prow['id'];
                }
                $i = $pdo->prepare('INSERT INTO students (user_id,parent_id) VALUES (?,?)');
                $i->execute([$user_id, $parent_id]);
            } else {
                $i = $pdo->prepare('INSERT INTO parents (user_id) VALUES (?)');
                $i->execute([$user_id]);
            }
            header('Location: /index.php?registered=1');
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<div class="container">
  <h2>Register</h2>
  <?php if (!empty($err)) echo '<p class="error">'.htmlspecialchars($err).'</p>'; ?>
  <form method="post">
    <label>Name</label><input name="name" required>
    <label>Email</label><input name="email" type="email" required>
    <label>Password</label><input name="password" type="password" required>
    <label>Role</label>
    <select name="role"><option value="student">Student</option><option value="parent">Parent</option></select>
    <label>Parent Email (optional, for students)</label><input name="parent_email" type="email">
    <button type="submit">Register</button>
  </form>
</div>
</body>
</html>
