<?php require "../db/db.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Available Exams</title></head>
<body style="font-family:Arial;background:#f5f7fa;">
<h2>Available Exams</h2>

<?php
$exams = $mysqli->query("SELECT * FROM exams");
while($e = $exams->fetch_assoc()){
  echo "
  <div style='background:white;padding:15px;margin:10px;border-left:5px solid orange;'>
    <b>{$e['exam_title']}</b><br>
    Duration: {$e['duration']} minutes<br>
    <a href='take_exam.php?exam_id={$e['id']}'>Start Exam</a>
  </div>";
}
?>
</body>
</html>
