<?php require "../db/db.php";
if($_SERVER['REQUEST_METHOD']=="POST"){
  $name=$_POST['class_name'];
  $mysqli->query("INSERT INTO classes(class_name) VALUES('$name')");
}
?>
<!DOCTYPE html>
<html>
<body style="font-family:Arial;">
<h2>Create Class</h2>
<form method="POST">
<input name="class_name" placeholder="Class Name" required>
<button>Add Class</button>
</form>

<h3>Available Classes</h3>
<?php
$res=$mysqli->query("SELECT * FROM classes");
while($r=$res->fetch_assoc()){
  echo "<p>".$r['class_name']."</p>";
}
?>
</body>
</html>