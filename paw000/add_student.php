<?php
require __DIR__.'/db_connect.php';
$pdo=get_pdo();
$ok='';$err='';
if(!$pdo){$err='Database not available';}
else{
  $pdo->exec("CREATE TABLE IF NOT EXISTS students (id INT AUTO_INCREMENT PRIMARY KEY, fullname VARCHAR(255) NOT NULL, matricule VARCHAR(100) NOT NULL UNIQUE, group_id INT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  if($_SERVER['REQUEST_METHOD']==='POST'){
    $fullname=trim($_POST['fullname']??'');
    $matricule=trim($_POST['matricule']??'');
    $group_id=trim($_POST['group_id']??'');
    if($fullname==='')$err='Invalid fullname';
    elseif($matricule==='')$err='Invalid matricule';
    elseif($group_id===''||!preg_match('/^\d+$/',$group_id))$err='Invalid group_id';
    else{
      try{
        $st=$pdo->prepare('INSERT INTO students(fullname,matricule,group_id) VALUES(?,?,?)');
        $st->execute([$fullname,$matricule,(int)$group_id]);
        $ok='Student saved';
      }catch(Exception $e){$err=$e->getMessage();}
    }
  }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Student</title><link href="style.css" rel="stylesheet"></head><body>
<?php if($ok)echo"<p>$ok</p>"; if($err)echo"<p style=color:red>$err</p>"; ?>
<form method="post">
  <label>Fullname <input name="fullname"></label>
  <label>Matricule <input name="matricule"></label>
  <label>Group ID <input name="group_id"></label>
  <button type="submit">Add</button>
  <a href="list_students.php">List Students</a>
  <a href="index.html">Back</a>
</form>
</body></html>
