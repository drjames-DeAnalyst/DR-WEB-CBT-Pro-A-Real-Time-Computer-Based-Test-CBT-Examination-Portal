<?php require "../db/db.php";
if($_SERVER['REQUEST_METHOD']=="POST"){
  $name=$_POST['subject_name'];
  $class=$_POST['class_id'];
  $mysqli->query("INSERT INTO subjects(subject_name,class_id) VALUES('$name','$class')");
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Create Subject</h2>
<form method="POST">
<input name="subject_name" placeholder="Subject Name" required>
<select name="class_id">
<?php
$c=$mysqli->query("SELECT * FROM classes");
while($r=$c->fetch_assoc()){
  echo "<option value='{$r['id']}'>{$r['class_name']}</option>";
}
?>
</select>
<button>Create</button>
</form>
</body>
</html>