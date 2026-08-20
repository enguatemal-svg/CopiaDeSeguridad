<?php
date_default_timezone_set('America/Guayaquil');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['reg_mode'])) {
    header('Location: ../');
    exit;
}

require __DIR__ . '/../constants/db_config.php';
require_once __DIR__ . '/../constants/uniques.php';

function reg_redirect($url) { header('Location: ' . $url); exit; }
function reg_value($key) { return trim((string)($_POST[$key] ?? '')); }
function reg_email() { return strtolower(trim((string)($_POST['email'] ?? ''))); }
function reg_save_old() {
    $allowed = ['fname','lname','career','education','phone','city','country','about','company','type','people','year','web'];
    $_SESSION['registration_old'] = [];
    foreach ($allowed as $key) $_SESSION['registration_old'][$key] = reg_value($key);
    $_SESSION['registration_old']['email'] = reg_email();
}
function reg_fail($role, $message, $code='') {
    reg_save_old();
    $_SESSION['registration_error'] = $message;
    $suffix = $code !== '' ? '&r=' . urlencode($code) : '';
    reg_redirect('../register.php?p=' . urlencode($role) . $suffix);
}
function reg_conn($servername,$dbname,$username,$password) {
    return new PDO("mysql:host={$servername};dbname={$dbname};charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

$accountType = reg_value('acctype');
$uiRole = $accountType === '101' ? 'Employee' : 'Employer';
$email = reg_email();
$passwordPlain = (string)($_POST['password'] ?? '');
$confirm = (string)($_POST['confirmpassword'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) reg_fail($uiRole, 'Ingresa un correo electrónico válido.');
if (strlen($passwordPlain) < 8 || strlen($passwordPlain) > 72) reg_fail($uiRole, 'La contraseña debe tener entre 8 y 72 caracteres.');
if (!hash_equals($passwordPlain, $confirm)) reg_fail($uiRole, 'Las contraseñas no coinciden.');

try {
    $conn = reg_conn($servername,$dbname,$username,$password);
    $check = $conn->prepare('SELECT member_no FROM tbl_users WHERE LOWER(TRIM(email)) = :email LIMIT 1');
    $check->execute([':email' => $email]);
    if ($check->fetch()) reg_fail($uiRole, 'Este correo ya fue registrado. Inicia sesión o utiliza otro correo.', '0927');

    $lastLogin = date('d-m-Y h:i A [T P]');
    $secureHash = password_hash($passwordPlain, PASSWORD_DEFAULT);

    if ($accountType === '101') {
        $fname = reg_value('fname'); $lname = reg_value('lname');
        $career = reg_value('career'); $education = reg_value('education');
        $phone = reg_value('phone'); $city = reg_value('city'); $country = reg_value('country');
        $about = reg_value('about');
        if ($fname==='' || $lname==='' || $career==='' || $education==='' || $phone==='' || $city==='' || $country==='') {
            reg_fail('Employee', 'Completa los datos principales antes de continuar.');
        }
        $memberNo = 'EM' . get_rand_numbers(9);
        $stmt = $conn->prepare('INSERT INTO tbl_users (first_name,last_name,email,education,title,city,country,phone,about,last_login,login,role,member_no) VALUES (:fname,:lname,:email,:education,:title,:city,:country,:phone,:about,:last_login,:login,\'employee\',:member_no)');
        $stmt->execute([
            ':fname'=>ucwords($fname), ':lname'=>ucwords($lname), ':email'=>$email,
            ':education'=>$education, ':title'=>$career, ':city'=>ucwords($city), ':country'=>$country,
            ':phone'=>$phone, ':about'=>$about, ':last_login'=>$lastLogin, ':login'=>$secureHash, ':member_no'=>$memberNo,
        ]);
        unset($_SESSION['registration_old'], $_SESSION['registration_error']);
        reg_redirect('../index.php?p=Employee&r=1123');
    }

    $company = reg_value('company'); $type = reg_value('type'); $phone = reg_value('phone');
    $city = reg_value('city'); $country = reg_value('country'); $people = reg_value('people');
    $year = reg_value('year'); $web = reg_value('web'); $about = reg_value('about');
    if ($company==='' || $type==='' || $phone==='' || $city==='' || $country==='' || $people==='' || $year==='') {
        reg_fail('Employer', 'Completa los datos principales de la empresa antes de continuar.');
    }
    $companyNo = 'CM' . get_rand_numbers(9);
    $stmt = $conn->prepare('INSERT INTO tbl_users (first_name,last_name,title,email,byear,city,country,phone,people,website,about,last_login,login,role,member_no) VALUES (:company,\'-\',:title,:email,:year,:city,:country,:phone,:people,:website,:about,:last_login,:login,\'employer\',:member_no)');
    $stmt->execute([
        ':company'=>ucwords($company), ':title'=>ucwords($type), ':email'=>$email, ':year'=>$year,
        ':city'=>ucwords($city), ':country'=>$country, ':phone'=>$phone, ':people'=>$people,
        ':website'=>$web !== '' ? $web : '-', ':about'=>$about, ':last_login'=>$lastLogin,
        ':login'=>$secureHash, ':member_no'=>$companyNo,
    ]);
    unset($_SESSION['registration_old'], $_SESSION['registration_error']);
    reg_redirect('../index.php?p=Employer&r=1123');
} catch (PDOException $e) {
    if (($e->errorInfo[0] ?? '') === '23000') reg_fail($uiRole, 'Este correo ya fue registrado. Inicia sesión o utiliza otro correo.', '0927');
    reg_fail($uiRole, 'No fue posible completar el registro. Verifica los datos e inténtalo nuevamente.', '4568');
}
?>
