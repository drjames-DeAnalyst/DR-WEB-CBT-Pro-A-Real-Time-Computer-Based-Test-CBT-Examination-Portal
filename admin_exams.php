<?php require "../db/db.php";
if($_SERVER['REQUEST_METHOD']=="POST"){
  $title=$_POST['title'];
  $subject=$_POST['subject'];
  $duration=$_POST['duration'];
  $marks=$_POST['marks'];
  $mysqli->query("INSERT INTO exams(exam_title,subject_id,duration,total_marks)
  VALUES('$title','$subject','$duration','$marks')");
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Create Exam</h2>
<form method="POST">
<input name="title" placeholder="Exam Title" required><br>
<select name="subject">
<?php
$s=$mysqli->query("SELECT * FROM subjects");
while($r=$s->fetch_assoc()){
 echo "<option value='{$r['id']}'>{$r['subject_name']}</option>";
}
?>
</select><br>
<input name="duration" placeholder="Duration (mins)" required><br>
<input name="marks" placeholder="Total Marks" required><br>
<button>Create Exam</button>
</form>
</body>
</html>