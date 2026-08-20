<?php
// Envía el enlace para recuperar contraseña.
// Se corrigió la construcción del enlace para evitar 404 cuando el proyecto está dentro de una carpeta.
require __DIR__ . '/../constants/db_config.php';
require __DIR__ . '/../constants/uniques.php';
include __DIR__ . '/../constants/settings.php';
require __DIR__ . '/../mail/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$opt = strtolower(trim($_GET['opt'] ?? ''));
$safe_email = htmlspecialchars($opt, ENT_QUOTES, 'UTF-8');

if (!filter_var($opt, FILTER_VALIDATE_EMAIL)) {
    print '<div class="alert alert-warning">Ingresa un correo electrónico válido.</div>';
    exit;
}

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT * FROM tbl_users WHERE LOWER(TRIM(email)) = :email LIMIT 1");
    $stmt->bindParam(':email', $opt);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        print '<div class="alert alert-warning">No existe una cuenta asociada al correo <strong>' . $safe_email . '</strong>.</div>';
        exit;
    }

    $full_name = trim($row['first_name'] . ' ' . $row['last_name']);
    $token = bin2hex(random_bytes(32));

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $base_dir = preg_replace('#/app$#', '', rtrim($script_dir, '/'));
    if ($base_dir === '.') {
        $base_dir = '';
    }
    $def_link = $scheme . '://' . $_SERVER['HTTP_HOST'] . $base_dir . '/reset.php?token=' . urlencode($token);

    $stmt = $conn->prepare("DELETE FROM tbl_tokens WHERE email = :email");
    $stmt->bindParam(':email', $opt);
    $stmt->execute();

    $stmt = $conn->prepare("INSERT INTO tbl_tokens (email, token) VALUES (:email, :token)");
    $stmt->bindParam(':email', $opt);
    $stmt->bindParam(':token', $token);
    $stmt->execute();

    $message = "Hola <b>" . htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8') . "</b>,<br><br>" .
               "Recibimos una solicitud para restablecer tu contraseña en <b>EmpleaTec</b>.<br>" .
               "Haz clic en el siguiente enlace:<br><br>" .
               "<a href='" . htmlspecialchars($def_link, ENT_QUOTES, 'UTF-8') . "'>Restablecer contraseña</a><br><br>" .
               "Si no solicitaste este cambio, puedes ignorar este mensaje.";

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $smtp_host;
    $mail->SMTPAuth = true;
    $mail->Username = $smtp_user;
    $mail->Password = $smtp_pass;
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom($smtp_user, 'EmpleaTec');
    $mail->addAddress($opt, $full_name);
    $mail->isHTML(true);
    $mail->Subject = 'Restablecer contraseña - EmpleaTec';
    $mail->Body = $message;
    $mail->AltBody = strip_tags(str_replace('<br>', "\n", $message));

    $mail->send();
    print '<div class="alert alert-info">Se envió un enlace de recuperación al correo ' . $safe_email . '.</div>';
} catch (Exception $e) {
    print '<div class="alert alert-danger">No se pudo enviar el correo de recuperación. Revisa la configuración SMTP.</div>';
} catch (PDOException $e) {
    print '<div class="alert alert-danger">No se pudo conectar con la base de datos.</div>';
}
