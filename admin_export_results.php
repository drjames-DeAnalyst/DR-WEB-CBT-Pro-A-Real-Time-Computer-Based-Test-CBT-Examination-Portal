<?php
require "../db/db.php";

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=cbt_results.csv");

$output = fopen("php://output", "w");
fputcsv($output, ["Student","Email","Exam","Score","Total","Date"]);

$q = $mysqli->query("
SELECT u.fullname, u.email, e.exam_title, r.score, r.total_marks, r.taken_at
FROM results r
JOIN users u ON r.student_id = u.id
JOIN exams e ON r.exam_id = e.id
");

while($row = $q->fetch_assoc()){
 fputcsv($output, $row);
}
fclose($output);