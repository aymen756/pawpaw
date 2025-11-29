<?php
return [
  'host'=>getenv('DB_HOST')?:'localhost',
  'user'=>getenv('DB_USER')?:'root',
  'pass'=>getenv('DB_PASS')?:'',
  'name'=>getenv('DB_NAME')?:'attendance_app',
  'charset'=>'utf8mb4'
];
