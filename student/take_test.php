<?php
require_once __DIR__ . '/../lib/auth.php';
require_login();
require_once __DIR__ . '/../lib/db.php';
$user = current_user();
// get student's id from students table
$s = $pdo->prepare('SELECT id FROM students WHERE user_id = ?'); $s->execute([$user['id']]); $stu = $s->fetch();
if (!$stu) { echo 'Student record not found.'; exit; }
$student_id = $stu['id'];
$test_id = intval($_GET['test_id'] ?? 0);
$test = $pdo->prepare('SELECT * FROM tests WHERE id = ?'); $test->execute([$test_id]); $test = $test->fetch();
if (!$test) { echo 'Test not found.'; exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // calculate score
    $q = $pdo->prepare('SELECT * FROM questions WHERE test_id = ?');
    $q->execute([$test_id]);
    $questions = $q->fetchAll();
    $score = 0;
    foreach ($questions as $ques) {
        $qid = $ques['id'];
        $ans = $_POST['q_'.$qid] ?? '';
        if ($ans && strtolower($ans) === strtolower($ques['correct_option'])) $score++;
    }
    // Save result
    $ins = $pdo->prepare('INSERT INTO results (student_id,test_id,marks_obtained,taken_at) VALUES (?,?,?,NOW())');
    $ins->execute([$student_id,$test_id,$score]);
    header('Location: /student/results.php?submitted=1');
    exit;
}
$qs = $pdo->prepare('SELECT * FROM questions WHERE test_id = ?');
$qs->execute([$test_id]); $questions = $qs->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Take Test</title><link rel="stylesheet" href="/assets/style.css"></head><body>
<div class="container">
  <h2><?php echo htmlspecialchars($test['name']); ?></h2>
  <form method="post">
    <?php foreach($questions as $idx=>$q): ?>
      <div class="question">
        <p><strong>Q<?php echo $idx+1; ?>.</strong> <?php echo htmlspecialchars($q['text']); ?></p>
        <label><input type="radio" name="q_<?php echo $q['id']; ?>" value="a"> <?php echo htmlspecialchars($q['option_a']); ?></label><br>
        <label><input type="radio" name="q_<?php echo $q['id']; ?>" value="b"> <?php echo htmlspecialchars($q['option_b']); ?></label><br>
        <label><input type="radio" name="q_<?php echo $q['id']; ?>" value="c"> <?php echo htmlspecialchars($q['option_c']); ?></label><br>
        <label><input type="radio" name="q_<?php echo $q['id']; ?>" value="d"> <?php echo htmlspecialchars($q['option_d']); ?></label><br>
      </div>
    <?php endforeach; ?>
    <button type="submit">Submit Test</button>
  </form>
  <p><a href="/student/index.php">Back</a></p>
</div></body></html>
