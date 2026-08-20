<?php
require __DIR__ . '/../constants/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    admin_redirect('../companies.php');
}
admin_verify_csrf();

$memberNo = trim($_POST['member_no'] ?? '');
$stmt = $conn->prepare("SELECT email FROM tbl_users WHERE member_no = :member_no AND role = 'employer' LIMIT 1");
$stmt->execute([':member_no' => $memberNo]);
$company = $stmt->fetch();

if (!$company) {
    admin_set_flash('warning', 'La empresa no existe o ya fue eliminada.');
    admin_redirect('../companies.php');
}

try {
    $conn->beginTransaction();

    $jobStmt = $conn->prepare('SELECT job_id FROM tbl_jobs WHERE company = :member_no');
    $jobStmt->execute([':member_no' => $memberNo]);
    $jobIds = $jobStmt->fetchAll(PDO::FETCH_COLUMN);

    if ($jobIds) {
        $placeholders = implode(',', array_fill(0, count($jobIds), '?'));
        $deleteApplications = $conn->prepare("DELETE FROM tbl_job_applications WHERE job_id IN ({$placeholders})");
        $deleteApplications->execute($jobIds);
    }

    $deleteJobs = $conn->prepare('DELETE FROM tbl_jobs WHERE company = :member_no');
    $deleteJobs->execute([':member_no' => $memberNo]);

    $deleteTokens = $conn->prepare('DELETE FROM tbl_tokens WHERE email = :email');
    $deleteTokens->execute([':email' => $company['email']]);

    $deleteCompany = $conn->prepare("DELETE FROM tbl_users WHERE member_no = :member_no AND role = 'employer'");
    $deleteCompany->execute([':member_no' => $memberNo]);

    $conn->commit();
    admin_set_flash('success', 'La empresa, sus ofertas y las postulaciones relacionadas fueron eliminadas.');
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    admin_set_flash('danger', 'No fue posible eliminar la empresa.');
}
admin_redirect('../companies.php');
