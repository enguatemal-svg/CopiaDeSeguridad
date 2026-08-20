<?php
require '../constants/settings.php';
require 'constants/check-login.php';
require '../constants/db_config.php';
require_once '../constants/ui_helpers.php';

if (!$user_online || $myrole !== 'employee') {
    header('Location: ../login.php');
    exit;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$applications = [];
$total = 0;
$pages = 1;
$statusColumn = false;
$dbError = '';

try {
    $conn = new PDO(
        "mysql:host={$servername};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]
    );
    $statusColumn = (bool)$conn->query("SHOW COLUMNS FROM tbl_job_applications LIKE 'status'")->fetch();
    $statusSql = $statusColumn ? "COALESCE(NULLIF(a.status,''),'Enviada') AS application_status" : "'Enviada' AS application_status";

    $count = $conn->prepare('SELECT COUNT(*) FROM tbl_job_applications WHERE member_no=:member');
    $count->execute([':member'=>$myid]);
    $total = (int)$count->fetchColumn();
    $pages = max(1, (int)ceil($total/$perPage));
    if ($page > $pages) { $page=$pages; $offset=($page-1)*$perPage; }

    $stmt = $conn->prepare(
        "SELECT a.id,a.job_id,a.application_date,{$statusSql},
                j.title,j.city,j.country,j.category,j.type,j.closing_date,
                u.first_name AS company_name,u.avatar AS company_logo
         FROM tbl_job_applications a
         INNER JOIN tbl_jobs j ON j.job_id=a.job_id
         LEFT JOIN tbl_users u ON u.member_no=j.company
         WHERE a.member_no=:member
         ORDER BY a.id DESC
         LIMIT {$offset},{$perPage}"
    );
    $stmt->execute([':member'=>$myid]);
    $applications = $stmt->fetchAll();
} catch (PDOException $e) {
    $dbError = 'No fue posible cargar tus postulaciones. Verifica la conexión con la base de datos.';
}

$displayTitle = et_clean_value($mytitle) ?: 'Carrera no registrada';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta http-equiv="X-UA-Compatible" content="IE=edge"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Mis postulaciones | EmpleaTec</title>
    <link rel="shortcut icon" href="../images/ico/favicon.png">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css"><link rel="stylesheet" href="../css/animate.css"><link rel="stylesheet" href="../css/main.css"><link rel="stylesheet" href="../css/component.css">
    <link rel="stylesheet" href="../icons/font-awesome/css/font-awesome.min.css"><link rel="stylesheet" href="../icons/ionicons/css/ionicons.css"><link href="../css/style.css" rel="stylesheet">
</head>
<body class="not-transparent-header">
<div class="container-wrapper">
<header id="header"><nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function"><div class="container">
    <div class="logo-wrapper"><div class="logo"><a href="../"><img src="../images/logo.png" alt="Logo"></a></div></div>
    <div id="navbar" class="navbar-nav-wrapper navbar-arrow"><ul class="nav navbar-nav" id="responsive-menu"><li><a href="../">Inicio</a></li><li><a href="../job-list.php">Vacantes</a></li><li><a href="../employers.php">Empresas</a></li><li><a href="../contact.php">Contacto</a></li></ul></div>
    <div class="nav-mini-wrapper"><ul class="nav-mini sign-in"><li><a href="../logout.php">Cerrar sesión</a></li><li><a href="./">Perfil</a></li></ul></div>
</div><div id="slicknav-mobile"></div></nav></header>
<div class="main-wrapper">
    <div class="breadcrumb-wrapper"><div class="container"><ol class="breadcrumb-list booking-step"><li><a href="../">EmpleaTec</a></li><li><span>Mis postulaciones</span></li></ol></div></div>
    <div class="admin-container-wrapper"><div class="container"><div class="GridLex-gap-15-wrappper"><div class="GridLex-grid-noGutter-equalHeight">
        <div class="GridLex-col-3_sm-4_xs-12"><div class="admin-sidebar">
            <div class="admin-user-item"><div class="image"><?php if ($myavatar==null) { ?><center><img class="img-circle autofit2" src="../images/default.jpg" alt="Foto de perfil"></center><?php } else { ?><center><img class="img-circle autofit2" alt="Foto de perfil" src="data:image/jpeg;base64,<?php echo base64_encode($myavatar); ?>"></center><?php } ?></div><br><h4><?php echo et_h(trim($myfname.' '.$mylname)); ?></h4><p class="user-role"><?php echo et_h($displayTitle); ?></p></div>
            <div class="admin-user-action text-center"><a target="_blank" href="my_cv" class="btn btn-primary btn-sm btn-inverse">Ver mi CV</a></div>
            <ul class="admin-user-menu clearfix">
                <li><a href="./"><i class="fa fa-user"></i> Perfil</a></li><li><a href="change-password.php"><i class="fa fa-key"></i> Cambiar contraseña</a></li><li><a href="qualifications.php"><i class="fa fa-trophy"></i> Certificaciones</a></li><li><a href="language.php"><i class="fa fa-language"></i> Idiomas</a></li><li><a href="training.php"><i class="fa fa-gears"></i> Cursos y talleres</a></li><li><a href="referees.php"><i class="fa fa-users"></i> Referencias</a></li><li><a href="academic.php"><i class="fa fa-graduation-cap"></i> Educación</a></li><li><a href="experience.php"><i class="fa fa-briefcase"></i> Experiencia laboral</a></li><li><a href="attachments.php"><i class="fa fa-folder-open"></i> Documentos adjuntos</a></li><li class="active"><a href="applied-jobs.php"><i class="fa fa-paper-plane"></i> Mis postulaciones</a></li><li><a href="../logout.php"><i class="fa fa-sign-out"></i> Cerrar sesión</a></li>
            </ul>
        </div></div>
        <div class="GridLex-col-9_sm-8_xs-12"><div class="admin-content-wrapper">
            <div class="admin-section-title"><h2>Mis postulaciones</h2><p class="section-helper-v32">Consulta las ofertas a las que aplicaste y revisa su estado actual.</p></div>
            <?php require 'constants/check_reply.php'; ?>
            <?php if ($dbError!=='') { ?><div class="alert alert-warning system-message-v32"><i class="fa fa-exclamation-circle"></i><div><?php echo et_h($dbError); ?></div></div><?php } ?>
            <?php if (!$statusColumn && $dbError==='') { ?><div class="alert alert-info system-message-v32"><i class="fa fa-info-circle"></i><div>Los estados detallados estarán disponibles después de importar <strong>database/actualizacion_v3_2.sql</strong>. Mientras tanto, las postulaciones se muestran como “Enviada”.</div></div><?php } ?>

            <?php if (!$applications && $dbError==='') { ?>
                <div class="empty-state-v32"><i class="fa fa-paper-plane-o"></i><h3>Todavía no tienes postulaciones</h3><p>Explora las vacantes disponibles y encuentra una oportunidad relacionada con tu carrera.</p><a class="btn btn-primary" href="../job-list.php">Explorar vacantes</a></div>
            <?php } else { ?>
                <div class="applications-page-list-v32">
                    <?php foreach ($applications as $app) { $statusLabel=et_application_status_label($app['application_status']); ?>
                        <article class="application-row-v32">
                            <div class="application-company-logo-v32"><?php if (!empty($app['company_logo'])) { ?><img src="data:image/jpeg;base64,<?php echo base64_encode($app['company_logo']); ?>" alt=""><?php } else { ?><i class="fa fa-building-o"></i><?php } ?></div>
                            <div class="application-row-main-v32"><div class="application-row-top-v32"><span><?php echo et_h(trim($app['category'])); ?></span><em><?php echo et_h(et_job_type_label($app['type'])); ?></em></div><h3><a href="../explore-job.php?jobid=<?php echo urlencode($app['job_id']); ?>"><?php echo et_h($app['title']); ?></a></h3><p><?php echo et_h($app['company_name'] ?: 'Empresa no disponible'); ?></p><div class="application-row-meta-v32"><span><i class="fa fa-map-marker"></i> <?php echo et_h($app['city']); ?></span><span><i class="fa fa-calendar"></i> Postulación: <?php echo et_h(et_format_date($app['application_date'])); ?></span><span><i class="fa fa-clock-o"></i> Cierre: <?php echo et_h(et_format_date($app['closing_date'])); ?></span></div></div>
                            <div class="application-row-state-v32"><span class="application-status-v32 <?php echo et_h(et_application_status_class($statusLabel)); ?>"><?php echo et_h($statusLabel); ?></span><a class="btn btn-default btn-sm" href="../explore-job.php?jobid=<?php echo urlencode($app['job_id']); ?>">Ver vacante</a></div>
                        </article>
                    <?php } ?>
                </div>
            <?php } ?>

            <?php if ($pages>1) { ?><nav class="directory-pagination-v3"><?php for($i=1;$i<=$pages;$i++){ if($i===$page){ ?><span><?php echo $i; ?></span><?php } else { ?><a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a><?php } } ?></nav><?php } ?>
        </div></div>
    </div></div></div></div>
    <?php include '../footer.php'; ?>
</div></div>
<div id="back-to-top"><a href="#"><i class="ion-ios-arrow-up"></i></a></div>
<script src="../js/jquery-1.11.3.min.js"></script><script src="../js/jquery-migrate-1.2.1.min.js"></script><script src="../bootstrap/js/bootstrap.min.js"></script><script src="../js/jquery.slicknav.min.js"></script><script src="../js/customs.js"></script>
</body></html>
