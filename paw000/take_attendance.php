<?php
$students=json_decode(@file_get_contents('students.json'),true)?:[];$date=date('Y-m-d');$file="attendance_$date.json";$ok='';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(file_exists($file))$err='Attendance for today has already been taken.';
  else{
    $rows=[];foreach($students as $s){$id=$s['student_id'];$st=$_POST['st'][$id]??'absent';$rows[]=['student_id'=>$id,'status'=>$st];}
    file_put_contents($file,json_encode($rows));$ok='Attendance saved';
  }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Take Attendance</title><link href="style.css" rel="stylesheet"></head><body>
<?php if($ok)echo"<p>$ok</p>"; if($err)echo"<p style=color:red>$err</p>"; ?>
<form method="post">
<?php foreach($students as $s): $id=$s['student_id']; ?>
  <div>
    <?=htmlspecialchars($s['name'])?> (<?=htmlspecialchars($id)?>)
    <label><input type="radio" name="st[<?=htmlspecialchars($id)?>]" value="present">Present</label>
    <label><input type="radio" name="st[<?=htmlspecialchars($id)?>]" value="absent" checked>Absent</label>
  </div>
<?php endforeach; ?>
  <button type="submit">Save Today</button>
  <a href="add_student.php">Go to Add Student</a>
  <a href="index.html">Back</a>
</form>
</body></html>
