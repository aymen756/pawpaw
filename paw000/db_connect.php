<?php
function get_pdo(){
  $cfg=require __DIR__.'/config.php';
  $dsnDb='mysql:host='.$cfg['host'].';dbname='.$cfg['name'].';charset='.$cfg['charset'];
  $dsnHost='mysql:host='.$cfg['host'].';charset='.$cfg['charset'];
  try{
    $pdo=new PDO($dsnDb,$cfg['user'],$cfg['pass'],[
      PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES=>false
    ]);
    return $pdo;
  }catch(Exception $e){
    $msg=$e->getMessage();
    if(stripos($msg,'Unknown database')!==false || preg_match('/SQLSTATE\[HY000\]\s*\[1049\]/',$msg)){
      try{
        $pdo=new PDO($dsnHost,$cfg['user'],$cfg['pass'],[
          PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
          PDO::ATTR_EMULATE_PREPARES=>false
        ]);
        $pdo->exec('CREATE DATABASE IF NOT EXISTS `'.$cfg['name'].'` CHARACTER SET '.$cfg['charset']);
        $pdo=new PDO($dsnDb,$cfg['user'],$cfg['pass'],[
          PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
          PDO::ATTR_EMULATE_PREPARES=>false
        ]);
        return $pdo;
      }catch(Exception $e2){
        $dir=__DIR__.'/logs';
        if(!is_dir($dir))@mkdir($dir,0777,true);
        @file_put_contents($dir.'/db_errors.log',date('c').' '.$e2->getMessage()."\n",FILE_APPEND);
        return null;
      }
    }
    $dir=__DIR__.'/logs';
    if(!is_dir($dir))@mkdir($dir,0777,true);
    @file_put_contents($dir.'/db_errors.log',date('c').' '.$msg."\n",FILE_APPEND);
    return null;
  }
}
