<?php
require "../db/db.php";
$exam_id = $_GET['exam_id'];
$exam = $mysqli->query("SELECT * FROM exams WHERE id=$exam_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $exam['exam_title']; ?></title>
</head>
<body style="margin:0;font-family:Arial;background:#eef;">

<div style="background:#0057b7;color:white;padding:15px;">
<?php echo $exam['exam_title']; ?>
<span id="timer" style="float:right;"></span>
</div>

<div id="exam-root" style="padding:20px;"></div>

<script>
const EXAM_ID = <?php echo $exam_id; ?>;
const DURATION = <?php echo $exam['duration']; ?> * 60;
</script>

<script src="../assets/js/react.development.js"></script>
<script src="../react/exam.js"></script>
</body>
</html>