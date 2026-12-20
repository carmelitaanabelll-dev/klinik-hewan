<?php // php tools/create_user.php nama_pengguna kata_sandi
[$_,$u,$p]=$argv+[null,null,null]; if(!$u||strlen($p)<8) exit("Pakai: php create_user.php user sandi(min 8)\n");
$c=require __DIR__.'/../config.php';$d=$c['db'];
$pdo=new PDO("mysql:host=$d[host];dbname=$d[name];charset=utf8mb4",$d['user'],$d['pass']);
$pdo->prepare('INSERT INTO users(username,password_hash) VALUES(?,?)')->execute([$u,password_hash($p,PASSWORD_DEFAULT)]);echo "OK\n";
