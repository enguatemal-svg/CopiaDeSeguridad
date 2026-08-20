<?php
require '../../constants/db_config.php'; require '../constants/check-login.php';
if(!$user_online || $myrole!=='employer'){header('Location: ../../login.php');exit;}
$jobId=trim($_POST['id']??($_GET['id']??'')); if($jobId===''){header('Location: ../my-jobs.php');exit;}
try{$conn=new PDO("mysql:host={$servername};dbname={$dbname};charset=utf8mb4",$username,$password,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);$conn->beginTransaction();$owner=$conn->prepare('SELECT 1 FROM tbl_jobs WHERE job_id=:jobid AND company=:company FOR UPDATE');$owner->execute([':jobid'=>$jobId,':company'=>$myid]);if(!$owner->fetchColumn()){$conn->rollBack();http_response_code(403);header('Location: ../my-jobs.php');exit;}$stmt=$conn->prepare('DELETE FROM tbl_job_applications WHERE job_id=:jobid');$stmt->execute([':jobid'=>$jobId]);$stmt=$conn->prepare('DELETE FROM tbl_jobs WHERE job_id=:jobid AND company=:company');$stmt->execute([':jobid'=>$jobId,':company'=>$myid]);$conn->commit();header('Location: ../my-jobs.php?r=0173');exit;}catch(PDOException $e){if(isset($conn)&&$conn->inTransaction())$conn->rollBack();header('Location: ../my-jobs.php?r=4568');exit;}
?>
