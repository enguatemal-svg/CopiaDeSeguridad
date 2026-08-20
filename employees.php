<?php
require 'constants/check-login.php';
// El directorio general de postulantes dejó de ser público por privacidad.
if ($user_online && $myrole === 'admin') { header('Location: admin/users.php'); exit; }
if ($user_online && $myrole === 'employer') { header('Location: employer/my-jobs.php'); exit; }
header('Location: employers.php');
exit;
?>
