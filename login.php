<?php
require "../db/db.php";
if($_SERVER['REQUEST_METHOD']=="POST"){
  $email=$_POST['email'];
  $pass=$_POST['password'];

  $stmt=$mysqli->prepare("SELECT id,password_hash,role FROM users WHERE email=?");
  $stmt->bind_param("s",$email);
  $stmt->execute();
  $stmt->bind_result($id,$hash,$role);
  if($stmt->fetch() && password_verify($pass,$hash)){
    $_SESSION['uid']=$id;
    $_SESSION['role']=$role;
    header("Location: ../".$role."/dashboard.php");
  }
}
?>
<!DOCTYPE html>
<html>
<body style="background:#fff;font-family:Arial;">
<h2>Login</h2>
<form method="POST">
<input name="email" placeholder="Email"><br><br>
<input name="password" type="password" placeholder="Password"><br><br>
<button style="background:#0057b7;color:white;">Login</button>
</form>
</body>
</html>