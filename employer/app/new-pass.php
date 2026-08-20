<?php
require '../../constants/db_config.php'; require '../constants/check-login.php';
if(!$user_online || $myrole!=='employer' || $_SERVER['REQUEST_METHOD']!=='POST'){header('Location: ../../login.php');exit;}
$plain=(string)($_POST['password']??''); if(strlen($plain)<8 || strlen($plain)>72){header('Location: ../change-password.php?r=4568');exit;}
$hash=password_hash($plain,PASSWORD_DEFAULT);
try{$conn=new PDO("mysql:host={$servername};dbname={$dbname};charset=utf8mb4",$username,$password,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);$stmt=$conn->prepare('UPDATE tbl_users SET login=:login WHERE member_no=:id AND role=\'employer\'');$stmt->execute([':login'=>$hash,':id'=>$myid]);header('Location: ../change-password.php?r=9564');exit;}catch(PDOException $e){header('Location: ../change-password.php?r=4568');exit;}
?>
