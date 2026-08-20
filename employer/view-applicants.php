<?php
require '../constants/settings.php';
require 'constants/check-login.php';
require '../constants/db_config.php';
require_once '../constants/ui_helpers.php';

if (!$user_online || $myrole !== 'employer') {
    header('Location: ../login.php');
    exit;
}

$jobId = trim((string)($_GET['jobid'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;
$applicants = [];
$total = 0;
$pages = 1;
$statusColumn = false;
$dbError = '';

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

    $job = $conn->prepare('SELECT job_id,title FROM tbl_jobs WHERE job_id=:jobid AND company=:company LIMIT 1');
    $job->execute([':jobid'=>$jobId, ':company'=>$myid]);
    $jobRow = $job->fetch();
    if (!$jobRow) {
        http_response_code(403);
        header('Location: my-jobs.php');
        exit;
    }

    $statusColumn = (bool)$conn->query("SHOW COLUMNS FROM tbl_job_applications LIKE 'status'")->fetch();
    $statusSql = $statusColumn ? "COALESCE(NULLIF(a.status,''),'Enviada') AS application_status" : "'Enviada' AS application_status";

    $count = $conn->prepare('SELECT COUNT(*) FROM tbl_job_applications WHERE job_id=:jobid');
    $count->execute([':jobid'=>$jobId]);
    $total = (int)$count->fetchColumn();
    $pages = max(1, (int)ceil($total / $perPage));
    if ($page > $pages) {
        $page = $pages;
        $offset = ($page - 1) * $perPage;
    }

    $stmt = $conn->prepare(
        "SELECT a.id AS application_id,a.application_date,{$statusSql},
                u.member_no,u.first_name,u.last_name,u.title,u.education,u.city,u.country,u.avatar
         FROM tbl_job_applications a
         INNER JOIN tbl_users u ON u.member_no=a.member_no AND u.role='employee'
         WHERE a.job_id=:jobid
         ORDER BY a.id DESC
         LIMIT {$offset},{$perPage}"
    );
    $stmt->execute([':jobid'=>$jobId]);
    $applicants = $stmt->fetchAll();
} catch (PDOException $e) {
    $jobRow = ['title'=>'Oferta'];
    $dbError = 'No fue posible cargar los postulantes de esta vacante.';
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Postulantes | EmpleaTec</title>
    <link rel="shortcut icon" href="../images/LogoIntGris.png">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/component.css">
    <link rel="stylesheet" href="../icons/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../icons/ionicons/css/ionicons.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="not-transparent-header">
<div class="container-wrapper">
<header id="header">
    <nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function">
        <div class="container">
            <div class="logo-wrapper"><div class="logo"><a href="../"><img src="../images/LogoIntGris.png" alt="Instituto Nelson Torres"></a></div></div>
            <div id="navbar" class="navbar-nav-wrapper navbar-arrow">
                <ul class="nav navbar-nav" id="responsive-menu">
                    <li><a href="../">Inicio</a></li>
                    <li><a href="../job-list.php">Vacantes</a></li>
                    <li><a href="../employers.php">Empresas</a></li>
                    <li><a href="../contact.php">Contacto</a></li>
                </ul>
            </div>
            <div class="nav-mini-wrapper"><ul class="nav-mini sign-in"><li><a href="../logout.php">Cerrar sesión</a></li><li><a class="nav-register-v3" href="./">Mi empresa</a></li></ul></div>
        </div>
        <div id="slicknav-mobile"></div>
    </nav>
</header>
<div class="main-wrapper bg-white">
    <section class="directory-hero-v3"><div class="container"><span>Postulaciones recibidas</span><h1><?php echo et_h($jobRow['title']); ?></h1></div></section>
    <section class="applicants-section-v3"><div class="container">
        <div class="directory-heading-v3"><div><h2><?php echo $total; ?> postulante(s)</h2><p>Solo se muestran personas que se postularon a esta oferta de tu empresa.</p></div><a class="btn btn-default" href="my-jobs.php">Volver a mis vacantes</a></div>
        <?php require 'constants/check_reply.php'; ?>
        <?php if ($dbError !== '') { ?><div class="alert alert-warning system-message-v32"><i class="fa fa-exclamation-circle"></i><div><?php echo et_h($dbError); ?></div></div><?php } ?>
        <?php if (!$statusColumn && $dbError === '') { ?><div class="alert alert-info system-message-v32"><i class="fa fa-info-circle"></i><div>Los estados de postulación estarán disponibles después de importar <strong>database/actualizacion_v3_2.sql</strong>.</div></div><?php } ?>

        <div class="row">
            <?php if (!$applicants && $dbError === '') { ?>
                <div class="col-sm-12"><div class="empty-state-v32"><i class="fa fa-users"></i><h3>Esta vacante todavía no tiene postulaciones</h3><p>Cuando un postulante envíe su solicitud aparecerá aquí y podrás revisar únicamente su perfil autorizado.</p><a class="btn btn-default" href="my-jobs.php">Revisar mis vacantes</a></div></div>
            <?php } ?>
            <?php foreach ($applicants as $person) { $statusLabel=et_application_status_label($person['application_status']); ?>
                <div class="col-sm-6 col-md-4">
                    <article class="applicant-card-v3 applicant-card-status-v32">
                        <div class="applicant-avatar-v3"><?php if (!empty($person['avatar'])) { ?><img src="data:image/jpeg;base64,<?php echo base64_encode($person['avatar']); ?>" alt="Foto de <?php echo et_h($person['first_name']); ?>"><?php } else { ?><i class="fa fa-user"></i><?php } ?></div>
                        <div class="applicant-card-top-v32"><span class="application-status-v32 <?php echo et_h(et_application_status_class($statusLabel)); ?>"><?php echo et_h($statusLabel); ?></span></div>
                        <h3><?php echo et_h(trim($person['first_name'].' '.$person['last_name'])); ?></h3>
                        <p><?php echo et_h(et_clean_value($person['title']) ?: 'Carrera no registrada'); ?></p>
                        <small><i class="fa fa-map-marker"></i> <?php echo et_h(et_clean_value($person['city']) ?: 'Ubicación no registrada'); ?></small>
                        <span class="applicant-date-v32">Postulación: <?php echo et_h(et_format_date($person['application_date'])); ?></span>
                        <a class="btn btn-primary btn-block" href="../employee-detail.php?empid=<?php echo urlencode($person['member_no']); ?>">Ver perfil autorizado</a>

                        <?php if ($statusColumn) { ?>
                            <form class="application-status-form-v32" action="app/update-application-status.php" method="post">
                                <input type="hidden" name="application_id" value="<?php echo (int)$person['application_id']; ?>">
                                <input type="hidden" name="jobid" value="<?php echo et_h($jobId); ?>">
                                <input type="hidden" name="page" value="<?php echo (int)$page; ?>">
                                <label for="status-<?php echo (int)$person['application_id']; ?>">Actualizar estado</label>
                                <div><select class="form-control" id="status-<?php echo (int)$person['application_id']; ?>" name="status">
                                    <?php foreach (et_application_status_options() as $option) { ?><option value="<?php echo et_h($option); ?>" <?php echo $statusLabel===$option?'selected':''; ?>><?php echo et_h($option); ?></option><?php } ?>
                                </select><button class="btn btn-default" type="submit" title="Guardar estado"><i class="fa fa-check"></i></button></div>
                            </form>
                        <?php } ?>
                    </article>
                </div>
            <?php } ?>
        </div>

        <?php if ($pages > 1) { ?><nav class="directory-pagination-v3"><?php for ($i=1;$i<=$pages;$i++) { if ($i===$page) { ?><span><?php echo $i; ?></span><?php } else { ?><a href="?jobid=<?php echo urlencode($jobId); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a><?php } } ?></nav><?php } ?>
    </div></section>
    <?php include '../footer.php'; ?>
</div>
</div>
<script src="../js/jquery-1.11.3.min.js"></script><script src="../bootstrap/js/bootstrap.min.js"></script><script src="../js/jquery.slicknav.min.js"></script><script src="../js/customs.js"></script>
</body></html>
