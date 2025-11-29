<?php
require __DIR__.'/db_connect.php';
$pdo=get_pdo();
header('Content-Type: text/plain');
if($pdo){echo 'Connection successful';}else{echo 'Connection failed';}
