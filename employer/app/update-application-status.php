<?php
require '../../constants/db_config.php';
require_once '../../constants/ui_helpers.php';
require '../constants/check-login.php';

if (!$user_online || $myrole !== 'employer' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../');
    exit;
}

$applicationId = (int)($_POST['application_id'] ?? 0);
$jobId = trim((string)($_POST['jobid'] ?? ''));
$status = trim((string)($_POST['status'] ?? ''));
$page = max(1, (int)($_POST['page'] ?? 1));
$allowed = et_application_status_options();

$redirect = '../view-applicants.php?jobid=' . urlencode($jobId) . '&page=' . $page;

if ($applicationId <= 0 || $jobId === '' || !in_array($status, $allowed, true)) {
    header('Location: ' . $redirect . '&r=appstatuserror');
    exit;
}

try {
    $conn = new PDO(
        "mysql:host={$servername};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $column = $conn->query("SHOW COLUMNS FROM tbl_job_applications LIKE 'status'")->fetch();
    if (!$column) {
        header('Location: ' . $redirect . '&r=appstatuserror');
        exit;
    }

    $check = $conn->prepare(
        'SELECT a.id
         FROM tbl_job_applications a
         INNER JOIN tbl_jobs j ON j.job_id=a.job_id
         WHERE a.id=:application AND a.job_id=:jobid AND j.company=:company
         LIMIT 1'
    );
    $check->execute([
        ':application' => $applicationId,
        ':jobid' => $jobId,
        ':company' => $myid,
    ]);

    if (!$check->fetch()) {
        header('Location: ' . $redirect . '&r=appstatuserror');
        exit;
    }

    $updatedColumn = $conn->query("SHOW COLUMNS FROM tbl_job_applications LIKE 'status_updated_at'")->fetch();
    if ($updatedColumn) {
        $stmt = $conn->prepare('UPDATE tbl_job_applications SET status=:status,status_updated_at=NOW() WHERE id=:id');
    } else {
        $stmt = $conn->prepare('UPDATE tbl_job_applications SET status=:status WHERE id=:id');
    }
    $stmt->execute([':status' => $status, ':id' => $applicationId]);

    header('Location: ' . $redirect . '&r=appstatus');
    exit;
} catch (PDOException $e) {
    header('Location: ' . $redirect . '&r=appstatuserror');
    exit;
}
?>
