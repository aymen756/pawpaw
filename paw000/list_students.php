<?php
require __DIR__.'/db_connect.php';
$pdo=get_pdo();
if(!$pdo){echo 'Database not available';exit;}
$pdo->exec("CREATE TABLE IF NOT EXISTS students (id INT AUTO_INCREMENT PRIMARY KEY, fullname VARCHAR(255) NOT NULL, matricule VARCHAR(100) NOT NULL UNIQUE, group_id INT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$rows=$pdo->query('SELECT id,fullname,matricule,group_id FROM students ORDER BY id DESC')->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Students</title><link href="style.css" rel="stylesheet"></head><body>
<p><a href="add_student.php">Add Student</a> <a href="index.html">Back</a></p>
<table border="1" cellpadding="6">
  <tr><th>ID</th><th>Fullname</th><th>Matricule</th><th>Group</th><th>Actions</th></tr>
  <?php foreach($rows as $r): ?>
  <tr>
    <td><?=htmlspecialchars($r['id'])?></td>
    <td><?=htmlspecialchars($r['fullname'])?></td>
    <td><?=htmlspecialchars($r['matricule'])?></td>
    <td><?=htmlspecialchars($r['group_id'])?></td>
    <td>
      <a href="update_student.php?id=<?=htmlspecialchars($r['id'])?>">Update</a>
      <a href="delete_student.php?id=<?=htmlspecialchars($r['id'])?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</body></html>
