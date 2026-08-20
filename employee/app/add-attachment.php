<?php
require '../../constants/db_config.php'; require '../constants/check-login.php';
if(!$user_online || $myrole!=='employee' || $_SERVER['REQUEST_METHOD']!=='POST'){header('Location: ../../login.php');exit;}
$title=trim($_POST['title']??'');$issuer=trim($_POST['issuer']??'');if($title===''||$issuer===''||!isset($_FILES['certificate'])||$_FILES['certificate']['error']!==UPLOAD_ERR_OK){header('Location: ../attachments.php?r=4568');exit;}
if($_FILES['certificate']['size']>2000000||strtolower(pathinfo($_FILES['certificate']['name'],PATHINFO_EXTENSION))!=='pdf'){header('Location: ../attachments.php?r=2290');exit;}$attachment=file_get_contents($_FILES['certificate']['tmp_name']);
try{$conn=new PDO("mysql:host={$servername};dbname={$dbname};charset=utf8mb4",$username,$password,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);$stmt=$conn->prepare('INSERT INTO tbl_other_attachments (member_no,title,issuer,attachment) VALUES (:member,:title,:issuer,:attachment)');$stmt->bindValue(':member',$myid);$stmt->bindValue(':title',ucwords($title));$stmt->bindValue(':issuer',ucwords($issuer));$stmt->bindValue(':attachment',$attachment,PDO::PARAM_LOB);$stmt->execute();header('Location: ../attachments.php?r=6789');exit;}catch(PDOException $e){header('Location: ../attachments.php?r=4568');exit;}
?>
