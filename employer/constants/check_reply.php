<?php
require_once __DIR__ . '/../../constants/db_config.php';
require_once __DIR__ . '/../../constants/ui_helpers.php';

if (isset($_GET['r'])) {
    $error_code = trim((string)$_GET['r']);
    $description = '';
    $type = 'info';

    $typeMap = [
        '1123'=>'success','9837'=>'success','9564'=>'success','2305'=>'success','0521'=>'success','9367'=>'success',
        '0591'=>'success','8763'=>'success','6734'=>'success','9843'=>'success','1964'=>'success','9210'=>'success',
        '9215'=>'success','0593'=>'success','9522'=>'success','2303'=>'success','1521'=>'success','3214'=>'success',
        '2380'=>'success','7642'=>'success','0173'=>'success','0369'=>'success','5634'=>'success','3091'=>'success',
        '5790'=>'success','6789'=>'success','6784'=>'success','7764'=>'success','9517'=>'success','appstatus'=>'success',
        '0927'=>'warning','2290'=>'warning','2490'=>'warning','3478'=>'warning',
        '4568'=>'danger','0346'=>'danger','2974'=>'danger','3591'=>'danger','appstatuserror'=>'danger',
    ];
    $type = $typeMap[$error_code] ?? 'info';

    try {
        $conn = new PDO(
            "mysql:host=$servername;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]
        );
        $stmt = $conn->prepare('SELECT description,type FROM tbl_alerts WHERE code=:errorcode LIMIT 1');
        $stmt->execute([':errorcode'=>$error_code]);
        if ($row = $stmt->fetch()) {
            $description = (string)$row['description'];
            if (!isset($typeMap[$error_code]) && !empty($row['type'])) $type = (string)$row['type'];
        }
    } catch (PDOException $e) {
        // El mensaje local sigue disponible aunque la tabla de alertas no responda.
    }

    $message = et_alert_message($error_code, strip_tags($description));
    $icons = ['success'=>'fa-check-circle','warning'=>'fa-exclamation-triangle','danger'=>'fa-times-circle','info'=>'fa-info-circle'];
    $icon = $icons[$type] ?? $icons['info'];
    echo '<div class="alert alert-'.et_h($type).' system-message-v32" role="alert"><i class="fa '.et_h($icon).'" aria-hidden="true"></i><div>'.et_h($message).'</div></div>';
}
?>
