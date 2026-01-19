<?php require "../db/db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Results</title>
</head>
<body style="margin:0;font-family:Arial;background:#f4f6f8;">

<div style="background:#0057b7;color:white;padding:15px;">
DR WEB CBT PRO – Results Dashboard
</div>

<div style="padding:20px;">
<h2>Exam Results</h2>

<table border="1" cellpadding="8" cellspacing="0" style="background:white;width:100%;">
<tr style="background:#ff8c00;color:white;">
  <th>Student</th>
  <th>Email</th>
  <th>Exam</th>
  <th>Score</th>
  <th>Total</th>
  <th>Date</th>
</tr>

<?php
$q = $mysqli->query("
SELECT r.*, u.fullname, u.email, e.exam_title 
FROM results r
JOIN users u ON r.student_id = u.id
JOIN exams e ON r.exam_id = e.id
ORDER BY r.taken_at DESC
");

while($row = $q->fetch_assoc()){
 echo "<tr>
 <td>{$row['fullname']}</td>
 <td>{$row['email']}</td>
 <td>{$row['exam_title']}</td>
 <td>{$row['score']}</td>
 <td>{$row['total_marks']}</td>
 <td>{$row['taken_at']}</td>
 </tr>";
}
?>
</table>

<br>
<a href="export_results.php" style="padding:10px;background:#0057b7;color:white;text-decoration:none;">
Export Results (CSV)
</a>

</div>
</body>
</html>