<?php require "../db/db.php"; ?>
<!DOCTYPE html>
<html>
<head><title>My Results</title></head>
<body style="font-family:Arial;background:#eef;">

<h2>My Exam Results</h2>

<table border="1" cellpadding="8" cellspacing="0" style="background:white;">
<tr style="background:#0057b7;color:white;">
<th>Exam</th>
<th>Score</th>
<th>Total</th>
<th>Date</th>
</tr>

<?php
$uid = $_SESSION['uid'];
$q = $mysqli->query("
SELECT e.exam_title, r.score, r.total_marks, r.taken_at
FROM results r
JOIN exams e ON r.exam_id = e.id
WHERE r.student_id = $uid
");

while($r = $q->fetch_assoc()){
 echo "<tr>
 <td>{$r['exam_title']}</td>
 <td>{$r['score']}</td>
 <td>{$r['total_marks']}</td>
 <td>{$r['taken_at']}</td>
 </tr>";
}
?>
</table>

</body>
</html>