<?php
require "../db/db.php";
$exam_id = $_GET['exam_id'];
$res = $mysqli->query("SELECT * FROM questions WHERE exam_id=$exam_id");
$rows=[];
while($r=$res->fetch_assoc()){
  $rows[]=$r;
}
echo json_encode($rows);