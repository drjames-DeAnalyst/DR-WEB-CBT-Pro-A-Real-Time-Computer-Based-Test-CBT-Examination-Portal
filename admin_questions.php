<?php require "../db/db.php";
if($_SERVER['REQUEST_METHOD']=="POST"){
  $mysqli->query("
  INSERT INTO questions(exam_id,question,option_a,option_b,option_c,option_d,correct_option,marks)
  VALUES(
  '{$_POST['exam']}',
  '{$_POST['question']}',
  '{$_POST['a']}',
  '{$_POST['b']}',
  '{$_POST['c']}',
  '{$_POST['d']}',
  '{$_POST['correct']}',
  '{$_POST['marks']}')");
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Add Question</h2>
<form method="POST">
<select name="exam">
<?php
$e=$mysqli->query("SELECT * FROM exams");
while($r=$e->fetch_assoc()){
 echo "<option value='{$r['id']}'>{$r['exam_title']}</option>";
}
?>
</select><br>
<textarea name="question" placeholder="Question"></textarea><br>
<input name="a" placeholder="Option A"><br>
<input name="b" placeholder="Option B"><br>
<input name="c" placeholder="Option C"><br>
<input name="d" placeholder="Option D"><br>
<select name="correct">
<option>A</option><option>B</option><option>C</option><option>D</option>
</select><br>
<input name="marks" placeholder="Marks"><br>
<button>Add Question</button>
</form>
</body>
</html>