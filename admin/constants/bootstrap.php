<?php
date_default_timezone_set('America/Guayaquil');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['logged']) || ($_SESSION['role'] ?? '') !== 'admin') {
    $currentScript = str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '');
    $loginPath = strpos($currentScript, '/admin/app/') !== false ? '../../login.php' : '../login.php';
    header('Location: ' . $loginPath);
    exit;
}

require __DIR__ . '/../../constants/db_config.php';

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
} catch (PDOException $e) {
    http_response_code(500);
    exit('No fue posible conectar con la base de datos. Revise constants/db_config.php.');
}

if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

function admin_h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function admin_csrf_token()
{
    return $_SESSION['admin_csrf'];
}

function admin_verify_csrf()
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['admin_csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('La solicitud expiró o no es válida. Regrese al panel e inténtelo nuevamente.');
    }
}

function admin_set_flash($type, $message)
{
    $_SESSION['admin_flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function admin_get_flash()
{
    if (empty($_SESSION['admin_flash'])) {
        return null;
    }

    $flash = $_SESSION['admin_flash'];
    unset($_SESSION['admin_flash']);
    return $flash;
}

function admin_redirect($path)
{
    header('Location: ' . $path);
    exit;
}

function admin_role_label($role)
{
    $labels = [
        'employee' => 'Postulante',
        'employer' => 'Empresa',
        'admin' => 'Administrador',
    ];
    return $labels[$role] ?? ucfirst((string) $role);
}

function admin_clean_text($value, $fallback = 'No registrado')
{
    $value = trim((string) $value);
    if ($value === '' || $value === '-') {
        return $fallback;
    }
    return $value;
}
