<?php
require __DIR__.'/db_connect.php';
$pdo=get_pdo();
if(!$pdo){echo 'Database not available';exit;}
$pdo->exec("CREATE TABLE IF NOT EXISTS students (id INT AUTO_INCREMENT PRIMARY KEY, fullname VARCHAR(255) NOT NULL, matricule VARCHAR(100) NOT NULL UNIQUE, group_id INT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$id=isset($_GET['id'])?(int)$_GET['id']:(int)($_POST['id']??0);
$ok='';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $fullname=trim($_POST['fullname']??'');
  $matricule=trim($_POST['matricule']??'');
  $group_id=trim($_POST['group_id']??'');
  if(!$id)$err='Invalid id';
  elseif($fullname==='')$err='Invalid fullname';
  elseif($matricule==='')$err='Invalid matricule';
  elseif($group_id===''||!preg_match('/^\d+$/',$group_id))$err='Invalid group_id';
  else{
    try{
      $st=$pdo->prepare('UPDATE students SET fullname=?, matricule=?, group_id=? WHERE id=?');
      $st->execute([$fullname,$matricule,(int)$group_id,$id]);
      $ok='Updated';
    }catch(Exception $e){$err=$e->getMessage();}
  }
}
$row=null;
if($id){
  $st=$pdo->prepare('SELECT id,fullname,matricule,group_id FROM students WHERE id=?');
  $st->execute([$id]);
  $row=$st->fetch();
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Update Student</title><link href="style.css" rel="stylesheet"></head><body>
<p><a href="list_students.php">Back to list</a></p>
<?php if($ok)echo"<p>$ok</p>"; if($err)echo"<p style=color:red>$err</p>"; ?>
<?php if($row): ?>
<form method="post">
  <input type="hidden" name="id" value="<?=htmlspecialchars($row['id'])?>">
  <label>Fullname <input name="fullname" value="<?=htmlspecialchars($row['fullname'])?>"></label>
  <label>Matricule <input name="matricule" value="<?=htmlspecialchars($row['matricule'])?>"></label>
  <label>Group ID <input name="group_id" value="<?=htmlspecialchars($row['group_id'])?>"></label>
  <button type="submit">Update</button>
</form>
<?php else: ?>
<p>Not found</p>
<?php endif; ?>
</body></html>
