<?php
require_once __DIR__ . '/../lib/auth.php';
require_role('admin');
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<div class="container">
  <h2>Admin Dashboard</h2>
  <p><a href="/admin/add_test.php">Add Test</a> | <a href="/admin/view_results.php">View Results</a> | <a href="/logout.php">Logout</a></p>
</div>
</body></html>
