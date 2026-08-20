<?php
// Inicio de sesión central para postulantes, empresas y administradores.
date_default_timezone_set('America/Guayaquil');
require __DIR__ . '/../constants/db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

$email = strtolower(trim($_POST['email'] ?? ''));
$plainPassword = $_POST['password'] ?? '';

if ($email === '' || $plainPassword === '') {
    header('Location: ../login.php?r=0346');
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

    $stmt = $conn->prepare('SELECT * FROM tbl_users WHERE LOWER(TRIM(email)) = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $row = $stmt->fetch();

    if (!$row) {
        header('Location: ../login.php?r=0346');
        exit;
    }

    $storedPassword = (string) $row['login'];
    $passwordInfo = password_get_info($storedPassword);
    $usesModernHash = !empty($passwordInfo['algo']);

    if ($usesModernHash) {
        $validPassword = password_verify($plainPassword, $storedPassword);
    } else {
        // Compatibilidad con las cuentas antiguas que fueron guardadas con MD5.
        $validPassword = hash_equals($storedPassword, md5($plainPassword));
    }

    if (!$validPassword) {
        header('Location: ../login.php?r=0346');
        exit;
    }

    $role = strtolower(trim((string) $row['role']));
    $allowedRoles = ['employee', 'employer', 'admin'];
    if (!in_array($role, $allowedRoles, true)) {
        header('Location: ../login.php?r=0346');
        exit;
    }

    // Al iniciar sesión correctamente, las contraseñas antiguas pasan a un hash seguro.
    if (!$usesModernHash) {
        $newHash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $upgrade = $conn->prepare('UPDATE tbl_users SET login = :login WHERE member_no = :member_no');
        $upgrade->execute([
            ':login' => $newHash,
            ':member_no' => $row['member_no'],
        ]);
    }

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    session_regenerate_id(true);

    $_SESSION['logged'] = true;
    $_SESSION['myid'] = $row['member_no'];
    $_SESSION['myemail'] = $row['email'];
    $_SESSION['myphone'] = $row['phone'];
    $_SESSION['mycity'] = $row['city'];
    $_SESSION['mystreet'] = $row['street'];
    $_SESSION['myzip'] = $row['zip'];
    $_SESSION['mycountry'] = $row['country'];
    $_SESSION['mydesc'] = $row['about'];
    $_SESSION['avatar'] = $row['avatar'];
    $_SESSION['lastlogin'] = $row['last_login'];
    $_SESSION['role'] = $role;

    if ($role === 'employee') {
        $_SESSION['myfname'] = $row['first_name'];
        $_SESSION['mylname'] = $row['last_name'];
        $_SESSION['mydate'] = $row['bdate'];
        $_SESSION['mymonth'] = $row['bmonth'];
        $_SESSION['myyear'] = $row['byear'];
        $_SESSION['myedu'] = $row['education'];
        $_SESSION['mytitle'] = $row['title'];
        $_SESSION['gender'] = $row['gender'];
    } elseif ($role === 'employer') {
        $_SESSION['compname'] = $row['first_name'];
        $_SESSION['established'] = $row['byear'];
        $_SESSION['comptype'] = $row['title'];
        $_SESSION['myserv'] = $row['services'];
        $_SESSION['myexp'] = $row['expertise'];
        $_SESSION['website'] = $row['website'];
        $_SESSION['people'] = $row['people'];
    } else {
        $_SESSION['admin_name'] = trim($row['first_name'] . ' ' . $row['last_name']);
    }

    $lastLogin = date('d-m-Y h:i A [T P]');
    $stmt = $conn->prepare('UPDATE tbl_users SET last_login = :last_login WHERE member_no = :member_no');
    $stmt->execute([
        ':last_login' => $lastLogin,
        ':member_no' => $row['member_no'],
    ]);

    $destinations = [
        'employee' => '../employee/',
        'employer' => '../employer/',
        'admin' => '../admin/',
    ];

    header('Location: ' . $destinations[$role]);
    exit;
} catch (PDOException $e) {
    header('Location: ../login.php?r=0346');
    exit;
}
