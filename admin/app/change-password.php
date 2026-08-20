<?php
require __DIR__ . '/../constants/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    admin_redirect('../change-password.php');
}
admin_verify_csrf();

$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if (strlen($new) < 8) {
    admin_set_flash('warning', 'La nueva contraseña debe tener al menos 8 caracteres.');
    admin_redirect('../change-password.php');
}
if ($new !== $confirm) {
    admin_set_flash('warning', 'La confirmación de la contraseña no coincide.');
    admin_redirect('../change-password.php');
}

$stmt = $conn->prepare("SELECT login FROM tbl_users WHERE member_no = :member_no AND role = 'admin' LIMIT 1");
$stmt->execute([':member_no' => $_SESSION['myid']]);
$stored = $stmt->fetchColumn();
if (!$stored) {
    admin_set_flash('danger', 'No se encontró la cuenta administradora.');
    admin_redirect('../change-password.php');
}

$info = password_get_info($stored);
$valid = !empty($info['algo']) ? password_verify($current, $stored) : hash_equals($stored, md5($current));
if (!$valid) {
    admin_set_flash('danger', 'La contraseña actual no es correcta.');
    admin_redirect('../change-password.php');
}

$hash = password_hash($new, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE tbl_users SET login = :login WHERE member_no = :member_no AND role = 'admin'");
$stmt->execute([':login' => $hash, ':member_no' => $_SESSION['myid']]);

admin_set_flash('success', 'La contraseña del administrador fue actualizada correctamente.');
admin_redirect('../change-password.php');
