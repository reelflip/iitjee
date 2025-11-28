<?php
require_once __DIR__ . '/../lib/auth.php';
require_login();
require_once __DIR__ . '/../lib/db.php';
$user = current_user();
// fetch available tests
$tests = $pdo->query('SELECT id,name,total_marks FROM tests ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Student</title><link rel="stylesheet" href="/assets/style.css"></head><body>
<div class="container">
  <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?></h2>
  <p><a href="/logout.php">Logout</a></p>
  <h3>Available Tests</h3>
  <ul>
  <?php foreach($tests as $t): ?>
    <li><?php echo htmlspecialchars($t['name']); ?> - <a href="/student/take_test.php?test_id=<?php echo $t['id']; ?>">Take Test</a></li>
  <?php endforeach; ?>
  </ul>
  <p><a href="/student/results.php">View My Results</a></p>
</div></body></html>
