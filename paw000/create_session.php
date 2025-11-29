<?php
require __DIR__.'/db_connect.php';
$pdo=get_pdo();
if(!$pdo){echo 'Database not available';exit;}
$pdo->exec("CREATE TABLE IF NOT EXISTS attendance_sessions (id INT AUTO_INCREMENT PRIMARY KEY, course_id INT NOT NULL, group_id INT NOT NULL, date DATE NOT NULL, opened_by INT NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'open') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$ok='';$err='';$sessionId=0;
if($_SERVER['REQUEST_METHOD']==='POST'){
  $course_id=trim($_POST['course_id']??'');
  $group_id=trim($_POST['group_id']??'');
  $professor_id=trim($_POST['professor_id']??'');
  if($course_id===''||!preg_match('/^\d+$/',$course_id))$err='Invalid course_id';
  elseif($group_id===''||!preg_match('/^\d+$/',$group_id))$err='Invalid group_id';
  elseif($professor_id===''||!preg_match('/^\d+$/',$professor_id))$err='Invalid professor_id';
  else{
    try{
      $st=$pdo->prepare('INSERT INTO attendance_sessions(course_id,group_id,date,opened_by,status) VALUES(?,?,?,?,?)');
      $st->execute([(int)$course_id,(int)$group_id,date('Y-m-d'),(int)$professor_id,'open']);
      $sessionId=(int)$pdo->lastInsertId();
      $ok='Session created';
    }catch(Exception $e){$err=$e->getMessage();}
  }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Create Session</title><link href="style.css" rel="stylesheet"></head><body>
<?php if($ok)echo"<p>$ok</p>"; if($err)echo"<p style=color:red>$err</p>"; ?>
<form method="post">
  <label>Course ID <input name="course_id"></label>
  <label>Group ID <input name="group_id"></label>
  <label>Professor ID <input name="professor_id"></label>
  <button type="submit">Create</button>
</form>
<?php if($sessionId)echo"<p>Session ID: $sessionId</p>"; ?>
<p><a href="index.html">Back</a></p>
</body></html>
