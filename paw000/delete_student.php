<?php
require __DIR__.'/db_connect.php';
$pdo=get_pdo();
if(!$pdo){echo 'Database not available';exit;}
$pdo->exec("CREATE TABLE IF NOT EXISTS students (id INT AUTO_INCREMENT PRIMARY KEY, fullname VARCHAR(255) NOT NULL, matricule VARCHAR(100) NOT NULL UNIQUE, group_id INT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$id=isset($_GET['id'])?(int)$_GET['id']:(int)($_POST['id']??0);
$ok='';$err='';
if($id){
  try{
    $st=$pdo->prepare('DELETE FROM students WHERE id=?');
    $st->execute([$id]);
    $ok='Deleted';
  }catch(Exception $e){$err=$e->getMessage();}
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Delete Student</title><link href="style.css" rel="stylesheet"></head><body>
<p><a href="list_students.php">Back to list</a></p>
<?php if($ok)echo"<p>$ok</p>"; if($err)echo"<p style=color:red>$err</p>"; ?>
</body></html>
