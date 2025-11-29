<?php
require __DIR__.'/db_connect.php';
$pdo=get_pdo();
if(!$pdo){echo 'Database not available';exit;}
$pdo->exec("CREATE TABLE IF NOT EXISTS attendance_sessions (id INT AUTO_INCREMENT PRIMARY KEY, course_id INT NOT NULL, group_id INT NOT NULL, date DATE NOT NULL, opened_by INT NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'open') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$rows=$pdo->query('SELECT id,course_id,group_id,date,opened_by,status FROM attendance_sessions ORDER BY date DESC, id DESC')->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Attendance List</title><link href="style.css" rel="stylesheet"></head><body>
<div class="app">
<div class="card"><h2>Sessions</h2>
<p><a class="btn primary" href="create_session.php">Open Session</a> <a class="btn light" href="close_session.php">Close Session</a></p>
<div class="table-scroll">
<table>
  <thead>
    <tr><th>ID</th><th>Course</th><th>Group</th><th>Date</th><th>Opened By</th><th>Status</th></tr>
  </thead>
  <tbody>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?=htmlspecialchars($r['id'])?></td>
      <td><?=htmlspecialchars($r['course_id'])?></td>
      <td><?=htmlspecialchars($r['group_id'])?></td>
      <td><?=htmlspecialchars($r['date'])?></td>
      <td><?=htmlspecialchars($r['opened_by'])?></td>
      <td><?=htmlspecialchars($r['status'])?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
</div>
</div>
</body></html>
