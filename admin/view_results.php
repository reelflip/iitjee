<?php
require_once __DIR__ . '/../lib/auth.php';
require_role('admin');
require_once __DIR__ . '/../lib/db.php';
$stmt = $pdo->query('SELECT r.*, u.name as student_name, t.name as test_name FROM results r JOIN students s ON s.id=r.student_id JOIN users u ON u.id = s.user_id JOIN tests t ON t.id = r.test_id ORDER BY r.taken_at DESC');
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Results</title><link rel="stylesheet" href="/assets/style.css"></head><body>
<div class="container">
  <h2>All Results</h2>
  <table border="1" cellpadding="6"><tr><th>Student</th><th>Test</th><th>Marks</th><th>Date</th></tr>
  <?php foreach($rows as $r): ?>
    <tr><td><?php echo htmlspecialchars($r['student_name']); ?></td><td><?php echo htmlspecialchars($r['test_name']); ?></td><td><?php echo htmlspecialchars($r['marks_obtained']); ?></td><td><?php echo htmlspecialchars($r['taken_at']); ?></td></tr>
  <?php endforeach; ?>
  </table>
  <p><a href="/admin/index.php">Back</a></p>
</div></body></html>
