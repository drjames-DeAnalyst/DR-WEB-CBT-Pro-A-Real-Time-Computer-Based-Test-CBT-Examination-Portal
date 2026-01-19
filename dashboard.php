<?php require "../db/db.php"; ?>
<!DOCTYPE html>
<html>
<body style="margin:0;font-family:Arial;">
<div style="display:flex;height:100vh;">

<div style="width:220px;background:#0057b7;color:white;padding:20px;">
<style>
.card{background:white;padding:15px;border-radius:6px;margin-bottom:15px}
.btn{padding:10px;background:#ff8c00;color:white;border:none}
</style>
<h3>Admin Panel</h3>
<p>Dashboard</p>
<p>Subjects</p>
<p>Exams</p>
<p>Results</p>
</div>

<div style="flex:1;padding:20px;">
<h2>Welcome Admin</h2>
<div id="react-root"></div>
</div>

</div>

<script src="../assets/js/react.development.js"></script>
<script src="../react/app.js"></script>
</body>
</html>
