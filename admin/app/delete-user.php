<?php
require __DIR__ . '/../constants/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    admin_redirect('../users.php');
}
admin_verify_csrf();

$memberNo = trim($_POST['member_no'] ?? '');
$stmt = $conn->prepare("SELECT email FROM tbl_users WHERE member_no = :member_no AND role = 'employee' LIMIT 1");
$stmt->execute([':member_no' => $memberNo]);
$user = $stmt->fetch();

if (!$user) {
    admin_set_flash('warning', 'El postulante no existe o ya fue eliminado.');
    admin_redirect('../users.php');
}

try {
    $conn->beginTransaction();
    $tables = [
        'tbl_academic_qualification',
        'tbl_experience',
        'tbl_language',
        'tbl_other_attachments',
        'tbl_professional_qualification',
        'tbl_referees',
        'tbl_training',
        'tbl_job_applications',
    ];
    foreach ($tables as $table) {
        $delete = $conn->prepare("DELETE FROM {$table} WHERE member_no = :member_no");
        $delete->execute([':member_no' => $memberNo]);
    }
    $delete = $conn->prepare('DELETE FROM tbl_tokens WHERE email = :email');
    $delete->execute([':email' => $user['email']]);
    $delete = $conn->prepare("DELETE FROM tbl_users WHERE member_no = :member_no AND role = 'employee'");
    $delete->execute([':member_no' => $memberNo]);
    $conn->commit();
    admin_set_flash('success', 'El postulante y su información relacionada fueron eliminados.');
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    admin_set_flash('danger', 'No fue posible eliminar el postulante.');
}
admin_redirect('../users.php');
