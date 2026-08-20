<?php
session_start();
require '../constants/db_config.php';

if (empty($_SESSION['logged']) || ($_SESSION['role'] ?? '') !== 'employee') {
    echo '<div class="alert alert-warning system-message-v32"><i class="fa fa-exclamation-triangle"></i><div>Inicia sesión como postulante para aplicar a esta vacante.</div></div>';
    exit;
}

$myid = (string)$_SESSION['myid'];
$jobId = trim((string)($_GET['opt'] ?? ''));
if ($jobId === '') {
    echo '<div class="alert alert-danger system-message-v32"><i class="fa fa-times-circle"></i><div>La vacante no es válida.</div></div>';
    exit;
}

try {
    $conn = new PDO(
        "mysql:host={$servername};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]
    );

    $job = $conn->prepare('SELECT 1 FROM tbl_jobs WHERE job_id=:jobid LIMIT 1');
    $job->execute([':jobid'=>$jobId]);
    if (!$job->fetchColumn()) {
        echo '<div class="alert alert-danger system-message-v32"><i class="fa fa-times-circle"></i><div>La vacante ya no está disponible.</div></div>';
        exit;
    }

    $check = $conn->prepare('SELECT id FROM tbl_job_applications WHERE member_no=:member AND job_id=:jobid LIMIT 1');
    $check->execute([':member'=>$myid,':jobid'=>$jobId]);
    if ($check->fetch()) {
        echo '<div class="alert alert-warning system-message-v32"><i class="fa fa-exclamation-triangle"></i><div>Ya te postulaste a esta vacante. Puedes revisar su estado en <a href="employee/applied-jobs.php">Mis postulaciones</a>.</div></div>';
        exit;
    }

    $hasStatus = (bool)$conn->query("SHOW COLUMNS FROM tbl_job_applications LIKE 'status'")->fetch();
    if ($hasStatus) {
        $stmt = $conn->prepare("INSERT INTO tbl_job_applications (member_no,job_id,application_date,status) VALUES (:member,:jobid,:date,'Enviada')");
    } else {
        $stmt = $conn->prepare('INSERT INTO tbl_job_applications (member_no,job_id,application_date) VALUES (:member,:jobid,:date)');
    }
    $stmt->execute([':member'=>$myid,':jobid'=>$jobId,':date'=>date('m/d/Y')]);

    echo '<div class="alert alert-success system-message-v32"><i class="fa fa-check-circle"></i><div>Tu postulación fue enviada correctamente. <a href="employee/applied-jobs.php">Ver mis postulaciones</a>.</div></div>';
} catch (PDOException $e) {
    echo '<div class="alert alert-danger system-message-v32"><i class="fa fa-times-circle"></i><div>No fue posible registrar la postulación. Inténtalo nuevamente.</div></div>';
}
?>
