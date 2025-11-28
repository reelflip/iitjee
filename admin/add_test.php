<?php
require_once __DIR__ . '/../lib/auth.php';
require_role('admin');
require_once __DIR__ . '/../lib/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $tm = intval($_POST['total_marks'] ?? 0);
    if ($name) {
        $s = $pdo->prepare('INSERT INTO tests (name,description,total_marks,created_at) VALUES (?,?,?,NOW())');
        $s->execute([$name,$desc,$tm]);
        $test_id = $pdo->lastInsertId();
        // insert questions if provided
        for ($i=0;$i<10;$i++){
          if (!empty($_POST['q'.$i])) {
            $q = $_POST['q'.$i];
            $a = $_POST['q'.$i.'_a']; $b = $_POST['q'.$i.'_b']; $c = $_POST['q'.$i.'_c']; $d = $_POST['q'.$i.'_d'];
            $corr = $_POST['q'.$i.'_corr'];
            $ins = $pdo->prepare('INSERT INTO questions (test_id,text,option_a,option_b,option_c,option_d,correct_option) VALUES (?,?,?,?,?,?,?)');
            $ins->execute([$test_id,$q,$a,$b,$c,$d,$corr]);
          }
        }
        $msg = 'Test created';
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Add Test</title><link rel="stylesheet" href="/assets/style.css"></head><body>
<div class="container">
  <h2>Add Test</h2>
  <?php if (!empty($msg)) echo '<p class="success">'.htmlspecialchars($msg).'</p>'; ?>
  <form method="post">
    <label>Name</label><input name="name" required>
    <label>Description</label><textarea name="description"></textarea>
    <label>Total Marks</label><input name="total_marks" type="number" value="100">
    <h3>Questions (up to 10)</h3>
    <?php for ($i=0;$i<6;$i++): ?>
      <div class="qblock">
        <label>Question #<?php echo $i+1; ?></label>
        <input name="q<?php echo $i; ?>" placeholder="Question text">
        <input name="q<?php echo $i; ?>_a" placeholder="Option A">
        <input name="q<?php echo $i; ?>_b" placeholder="Option B">
        <input name="q<?php echo $i; ?>_c" placeholder="Option C">
        <input name="q<?php echo $i; ?>_d" placeholder="Option D">
        <label>Correct (a/b/c/d)</label><input name="q<?php echo $i; ?>_corr" maxlength="1">
      </div>
    <?php endfor; ?>
    <button type="submit">Create Test</button>
  </form>
  <p><a href="/admin/index.php">Back</a></p>
</div></body></html>
