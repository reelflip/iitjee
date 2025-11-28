<?php
require_once __DIR__ . '/../lib/auth.php';
require_login();
require_once __DIR__ . '/../lib/db.php';
$user = current_user();
$s = $pdo->prepare('SELECT id FROM students WHERE user_id = ?'); $s->execute([$user['id']]); $stu = $s->fetch();
if (!$stu) { echo 'Student record not found.'; exit; }
$stmt = $pdo->prepare('SELECT r.*, t.name as test_name FROM results r JOIN tests t ON t.id = r.test_id WHERE r.student_id = ? ORDER BY r.taken_at DESC');
$stmt->execute([$stu['id']]);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>My Results</title><link rel="stylesheet" href="/assets/style.css"></head><body>
<div class="container">
  <h2>My Results</h2>
  <?php if (!empty($_GET['submitted'])) echo '<p class="success">Test submitted.</p>'; ?>
  <table border="1" cellpadding="6"><tr><th>Test</th><th>Marks</th><th>Date</th></tr>
  <?php foreach($rows as $r): ?>
    <tr><td><?php echo htmlspecialchars($r['test_name']); ?></td><td><?php echo htmlspecialchars($r['marks_obtained']); ?></td><td><?php echo htmlspecialchars($r['taken_at']); ?></td></tr>
  <?php endforeach; ?>
  </table>
  <p><a href="/student/index.php">Back</a></p>
</div></body></html>
