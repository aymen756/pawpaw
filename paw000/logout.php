<?php
session_start();
$_SESSION=[];
if(session_id())session_destroy();
header('Location: index.html');
exit;
