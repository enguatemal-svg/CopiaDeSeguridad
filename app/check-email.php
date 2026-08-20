<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../constants/db_config.php';

$email = strtolower(trim($_GET['email'] ?? ''));
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'available' => false, 'message' => 'Ingresa un correo electrónico válido.']);
    exit;
}

try {
    $conn = new PDO(
        "mysql:host={$servername};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
    );
    $stmt = $conn->prepare('SELECT member_no FROM tbl_users WHERE LOWER(TRIM(email)) = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $exists = (bool)$stmt->fetch();
    echo json_encode([
        'ok' => true,
        'available' => !$exists,
        'message' => $exists ? 'Este correo ya fue registrado. Inicia sesión o utiliza otro correo.' : 'Correo disponible.'
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'available' => false, 'message' => 'No fue posible validar el correo en este momento.']);
}
?>
