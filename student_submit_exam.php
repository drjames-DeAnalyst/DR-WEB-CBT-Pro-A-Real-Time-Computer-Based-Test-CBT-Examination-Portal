<?php
require "../db/db.php";
$data = json_decode(file_get_contents("php://input"),true);
$exam_id = $data['exam_id'];
$student_id = $_SESSION['uid'];
$answers = $data['answers'];

$score = 0;
$total = 0;
$check = $mysqli->query("SELECT id FROM results WHERE student_id='$student_id' AND exam_id='$exam_id'");
if($check->num_rows > 0){
  exit;
}
$q = $mysqli->query("SELECT * FROM questions WHERE exam_id=$exam_id");
while($row=$q->fetch_assoc()){
  $total += $row['marks'];
  if(isset($answers[$row['id']]) && $answers[$row['id']] == $row['correct_option']){
    $score += $row['marks'];
  }
}

$mysqli->query("INSERT INTO results(student_id,exam_id,score,total_marks)
VALUES('$student_id','$exam_id','$score','$total')");
