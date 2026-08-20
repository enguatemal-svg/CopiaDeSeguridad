<?php
require __DIR__ . '/../constants/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    admin_redirect('../jobs.php');
}
admin_verify_csrf();

$jobId = trim($_POST['job_id'] ?? '');
$stmt = $conn->prepare('SELECT job_id FROM tbl_jobs WHERE job_id = :job_id LIMIT 1');
$stmt->execute([':job_id' => $jobId]);
if (!$stmt->fetchColumn()) {
    admin_set_flash('warning', 'La oferta no existe o ya fue eliminada.');
    admin_redirect('../jobs.php');
}

try {
    $conn->beginTransaction();
    $stmt = $conn->prepare('DELETE FROM tbl_job_applications WHERE job_id = :job_id');
    $stmt->execute([':job_id' => $jobId]);
    $stmt = $conn->prepare('DELETE FROM tbl_jobs WHERE job_id = :job_id');
    $stmt->execute([':job_id' => $jobId]);
    $conn->commit();
    admin_set_flash('success', 'La oferta y sus postulaciones fueron eliminadas.');
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    admin_set_flash('danger', 'No fue posible eliminar la oferta.');
}
admin_redirect('../jobs.php');
