<?php
$pageTitle = $pageTitle ?? 'Panel administrativo';
$activePage = $activePage ?? 'dashboard';
$adminName = trim((string) ($_SESSION['admin_name'] ?? 'Administrador'));
if ($adminName === '') {
    $adminName = 'Administrador';
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo admin_h($pageTitle); ?> | EmpleaTec</title>
    <link rel="shortcut icon" href="../images/LogoIntGris.png">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../icons/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body class="empleatec-admin-body">
<div class="admin-app-shell">
    <header class="admin-topbar">
        <div class="admin-topbar-brand">
            <a href="./"><img src="../images/LogoIntGris.png" alt="Instituto Nelson Torres"></a>
            <div>
                <strong>EmpleaTec</strong>
                <span>Administración</span>
            </div>
        </div>
        <div class="admin-topbar-actions">
            <a href="../" target="_blank"><i class="fa fa-external-link"></i> Ver sitio</a>
            <span class="admin-user-name"><i class="fa fa-user-circle"></i> <?php echo admin_h($adminName); ?></span>
            <a href="../logout.php"><i class="fa fa-sign-out"></i> Salir</a>
        </div>
    </header>

    <div class="admin-layout">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <main class="admin-main-content">
            <div class="admin-page-heading">
                <div>
                    <span class="admin-eyebrow">Panel de control</span>
                    <h1><?php echo admin_h($pageTitle); ?></h1>
                </div>
            </div>
            <?php $flash = admin_get_flash(); ?>
            <?php if ($flash) { ?>
                <div class="alert alert-<?php echo admin_h($flash['type']); ?> admin-alert">
                    <?php echo admin_h($flash['message']); ?>
                </div>
            <?php } ?>
