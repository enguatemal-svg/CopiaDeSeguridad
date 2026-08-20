<?php
require __DIR__ . '/constants/bootstrap.php';

$pageTitle = 'Resumen general';
$activePage = 'dashboard';

$stats = [
    'employees' => 0,
    'companies' => 0,
    'jobs' => 0,
    'applications' => 0,
];

$stats['employees'] = (int) $conn->query("SELECT COUNT(*) FROM tbl_users WHERE role = 'employee'")->fetchColumn();
$stats['companies'] = (int) $conn->query("SELECT COUNT(*) FROM tbl_users WHERE role = 'employer'")->fetchColumn();
$stats['jobs'] = (int) $conn->query('SELECT COUNT(*) FROM tbl_jobs')->fetchColumn();
$stats['applications'] = (int) $conn->query('SELECT COUNT(*) FROM tbl_job_applications')->fetchColumn();

$recentUsers = $conn->query(
    "SELECT member_no, first_name, last_name, email, role, last_login
     FROM tbl_users
     WHERE role IN ('employee', 'employer')
     ORDER BY member_no DESC
     LIMIT 6"
)->fetchAll();

$recentJobs = $conn->query(
    "SELECT j.job_id, j.title, j.city, j.country, j.date_posted, j.closing_date,
            u.first_name AS company_name
     FROM tbl_jobs j
     LEFT JOIN tbl_users u ON u.member_no = j.company
     ORDER BY j.enc_id DESC
     LIMIT 6"
)->fetchAll();

include __DIR__ . '/partials/header.php';
?>

<div class="admin-stat-grid">
    <a class="admin-stat-card" href="users.php">
        <div class="stat-icon"><i class="fa fa-users"></i></div>
        <strong><?php echo $stats['employees']; ?></strong>
        <span>Postulantes registrados</span>
    </a>
    <a class="admin-stat-card" href="companies.php">
        <div class="stat-icon"><i class="fa fa-building"></i></div>
        <strong><?php echo $stats['companies']; ?></strong>
        <span>Empresas registradas</span>
    </a>
    <a class="admin-stat-card" href="jobs.php">
        <div class="stat-icon"><i class="fa fa-briefcase"></i></div>
        <strong><?php echo $stats['jobs']; ?></strong>
        <span>Ofertas laborales</span>
    </a>
    <div class="admin-stat-card">
        <div class="stat-icon"><i class="fa fa-file-text-o"></i></div>
        <strong><?php echo $stats['applications']; ?></strong>
        <span>Postulaciones realizadas</span>
    </div>
</div>

<div class="admin-two-column">
    <section class="admin-panel">
        <div class="admin-panel-header">
            <div>
                <h2>Registros recientes</h2>
                <p>Últimas cuentas visibles dentro del sistema.</p>
            </div>
            <a class="admin-btn" href="users.php"><i class="fa fa-list"></i> Ver postulantes</a>
        </div>
        <div class="admin-panel-body">
            <?php if (!$recentUsers) { ?>
                <div class="admin-empty"><i class="fa fa-users"></i>No existen cuentas registradas.</div>
            <?php } else { ?>
                <ul class="admin-recent-list">
                    <?php foreach ($recentUsers as $user) { ?>
                        <li>
                            <div>
                                <strong><?php echo admin_h(trim($user['first_name'] . ' ' . $user['last_name'])); ?></strong>
                                <small><?php echo admin_h($user['email']); ?></small>
                            </div>
                            <span class="admin-badge <?php echo $user['role'] === 'employer' ? 'warning' : 'success'; ?>">
                                <?php echo admin_h(admin_role_label($user['role'])); ?>
                            </span>
                        </li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </div>
    </section>

    <section class="admin-panel">
        <div class="admin-panel-header">
            <div>
                <h2>Ofertas recientes</h2>
                <p>Publicaciones agregadas por las empresas.</p>
            </div>
            <a class="admin-btn" href="jobs.php"><i class="fa fa-list"></i> Ver todas</a>
        </div>
        <div class="admin-panel-body">
            <?php if (!$recentJobs) { ?>
                <div class="admin-empty"><i class="fa fa-briefcase"></i>No existen ofertas publicadas.</div>
            <?php } else { ?>
                <ul class="admin-recent-list">
                    <?php foreach ($recentJobs as $job) { ?>
                        <li>
                            <div>
                                <strong><?php echo admin_h($job['title']); ?></strong>
                                <small><?php echo admin_h(admin_clean_text($job['company_name'], 'Empresa no disponible')); ?> · <?php echo admin_h($job['city']); ?></small>
                            </div>
                            <a class="admin-btn" href="job-detail.php?jobid=<?php echo urlencode($job['job_id']); ?>">Ver</a>
                        </li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </div>
    </section>
</div>

<section class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <h2>Alcance del rol administrador</h2>
            <p>El módulo separa la supervisión del contenido de la edición de datos personales.</p>
        </div>
    </div>
    <div class="admin-panel-body">
        <div class="admin-detail-grid">
            <div class="admin-detail-item"><label>Puede hacer</label><p>Consultar postulantes, empresas, ofertas y postulaciones; eliminar registros cuando sea necesario.</p></div>
            <div class="admin-detail-item"><label>No puede hacer</label><p>Editar perfiles, cambiar información de empresas o alterar el contenido de las ofertas.</p></div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
