<?php
require __DIR__.'/db_connect.php';
$health=isset($_GET['health']);
if($health){
  $pdo=get_pdo();
  header('Content-Type: text/plain');
  if($pdo){
    try{ $pdo->query('SELECT 1'); echo 'DB_OK'; }catch(Exception $e){ echo 'DB_FAIL'; }
  } else {
    echo 'DB_FAIL';
  }
  exit;
}
$pdo=get_pdo();
$studentsTotal=0;$sessionsTotal=0;$open=0;$closed=0;$present=0;$absent=0;$latestFile='';
if($pdo){
  $pdo->exec("CREATE TABLE IF NOT EXISTS attendance_sessions (id INT AUTO_INCREMENT PRIMARY KEY, course_id INT NOT NULL, group_id INT NOT NULL, date DATE NOT NULL, opened_by INT NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'open') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  $studentsTotal=(int)$pdo->query('SELECT COUNT(*) AS c FROM students')->fetch()['c'];
  $sessionsTotal=(int)$pdo->query('SELECT COUNT(*) AS c FROM attendance_sessions')->fetch()['c'];
  $st=$pdo->query("SELECT status,COUNT(*) AS c FROM attendance_sessions GROUP BY status")->fetchAll();
  foreach($st as $row){if($row['status']==='open')$open=(int)$row['c'];elseif($row['status']==='closed')$closed=(int)$row['c'];}
}
$files=glob(__DIR__.DIRECTORY_SEPARATOR.'attendance_*.json');
if($files){
  sort($files);
  $latestFile=end($files);
  $data=json_decode(@file_get_contents($latestFile),true)?:[];
  foreach($data as $r){if(($r['status']??'')==='present')$present++;else $absent++;}
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Reports</title><link href="style.css" rel="stylesheet"></head><body>
<div class="app">
  <div class="card"><h2>Rapports</h2>
    <div class="report-grid">
      <div class="metric"><div class="label">Total Students</div><div class="value"><?=htmlspecialchars($studentsTotal)?></div></div>
      <div class="metric"><div class="label">Sessions</div><div class="value"><?=htmlspecialchars($sessionsTotal)?></div></div>
      <div class="metric"><div class="label">Open</div><div class="value"><?=htmlspecialchars($open)?></div></div>
      <div class="metric"><div class="label">Closed</div><div class="value"><?=htmlspecialchars($closed)?></div></div>
      <div class="metric"><div class="label">Latest Present</div><div class="value"><?=htmlspecialchars($present)?></div></div>
      <div class="metric"><div class="label">Latest Absent</div><div class="value"><?=htmlspecialchars($absent)?></div></div>
    </div>
    <?php if($latestFile): ?>
    <p class="hint">Latest file: <?=htmlspecialchars(basename($latestFile))?></p>
    <?php endif; ?>
</div>
</div>
</body></html>
