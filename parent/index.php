<?php
require_once __DIR__ . '/../lib/auth.php';
require_login();
require_once __DIR__ . '/../lib/db.php';
$user = current_user();
// find parent id
$p = $pdo->prepare('SELECT id FROM parents WHERE user_id = ?'); $p->execute([$user['id']]); $prow = $p->fetch();
$children = [];
if ($prow) {
    $children = $pdo->prepare('SELECT s.id as sid, u.name, u.email FROM students s JOIN users u ON u.id = s.user_id WHERE s.parent_id = ?');
    $children->execute([$user['id']]);
    $children = $children->fetchAll();
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Parent</title><link rel="stylesheet" href="/assets/style.css"></head><body>
<div class="container">
  <h2>Parent Dashboard</h2>
  <p><a href="/logout.php">Logout</a></p>
  <h3>My Children</h3>
  <ul>
  <?php foreach($children as $c): ?>
    <li><?php echo htmlspecialchars($c['name']); ?> - <a href="/parent/child_results.php?student_id=<?php echo $c['sid']; ?>">View Results</a></li>
  <?php endforeach; ?>
  </ul>
</div></body></html>
