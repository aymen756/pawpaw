<?php
require __DIR__.'/db_connect.php';
$pdo=get_pdo();
if(!$pdo){echo 'Database not available';exit;}
$pdo->exec("CREATE TABLE IF NOT EXISTS attendance_sessions (id INT AUTO_INCREMENT PRIMARY KEY, course_id INT NOT NULL, group_id INT NOT NULL, date DATE NOT NULL, opened_by INT NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'open') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$ok='';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $session_id=trim($_POST['session_id']??'');
  if($session_id===''||!preg_match('/^\d+$/',$session_id))$err='Invalid session_id';
  else{
    try{
      $st=$pdo->prepare('UPDATE attendance_sessions SET status=? WHERE id=?');
      $st->execute(['closed',(int)$session_id]);
      $ok='Session closed';
    }catch(Exception $e){$err=$e->getMessage();}
  }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Close Session</title><link href="style.css" rel="stylesheet"></head><body>
<?php if($ok)echo"<p>$ok</p>"; if($err)echo"<p style=color:red>$err</p>"; ?>
<form method="post">
  <label>Session ID <input name="session_id"></label>
  <button type="submit">Close</button>
</form>
<p><a href="index.html">Back</a></p>
</body></html>
