<?php
session_start();

$usermail = $_SESSION['resetmail'] ?? '';
$new_password_plain = $_POST['password'] ?? '';

if ($usermail === '' || $new_password_plain === '') {
    header('Location: ../login.php?r=0346');
    exit;
}

if (strlen($new_password_plain) < 8 || strlen($new_password_plain) > 72) { header('Location: ../login.php?r=0346'); exit; }
$new_password = password_hash($new_password_plain, PASSWORD_DEFAULT);
require __DIR__ . '/../constants/db_config.php';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("UPDATE tbl_users SET login = :newlogin WHERE email = :email");
    $stmt->bindParam(':newlogin', $new_password);
    $stmt->bindParam(':email', $usermail);
    $stmt->execute();

    $stmt = $conn->prepare("DELETE FROM tbl_tokens WHERE email = :email");
    $stmt->bindParam(':email', $usermail);
    $stmt->execute();

    unset($_SESSION['resetmail']);
    header('Location: ../login.php?r=3091');
    exit;
} catch (PDOException $e) {
    header('Location: ../login.php?r=0346');
    exit;
}
