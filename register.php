<?php
require "../db/db.php";

if($_SERVER['REQUEST_METHOD']=="POST"){
  $name=$_POST['fullname'];
  $email=$_POST['email'];
  $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

  $stmt=$mysqli->prepare("INSERT INTO users(fullname,email,password_hash,role) VALUES(?,?,?,?)");
  $role="student";
  $stmt->bind_param("ssss",$name,$email,$pass,$role);
  $stmt->execute();

  header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<body style="font-family:Arial;background:#eef;">
<h2>Student Registration</h2>
<form method="POST">
<input name="fullname" placeholder="Full Name" required><br><br>
<input name="email" type="email" placeholder="Email" required><br><br>
<input name="password" type="password" placeholder="Password" required><br><br>
<button style="background:#ff8c00;color:white;">Register</button>
</form>
</body>
</html>