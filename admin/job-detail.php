<?php
require __DIR__ . '/constants/bootstrap.php';

$jobId = trim($_GET['jobid'] ?? '');
$stmt = $conn->prepare(
    "SELECT j.*, u.first_name AS company_name, u.email AS company_email, u.phone AS company_phone
     FROM tbl_jobs j
     LEFT JOIN tbl_users u ON u.member_no = j.company
     WHERE j.job_id = :job_id
     LIMIT 1"
);
$stmt->execute([':job_id' => $jobId]);
$job = $stmt->fetch();

if (!$job) {
    admin_set_flash('warning', 'La oferta solicitada no existe.');
    admin_redirect('jobs.php');
}

$appStmt = $conn->prepare(
    "SELECT a.application_date, u.member_no, u.first_name, u.last_name, u.email, u.title
     FROM tbl_job_applications a
     LEFT JOIN tbl_users u ON u.member_no = a.member_no
     WHERE a.job_id = :job_id
     ORDER BY a.id DESC"
);
$appStmt->execute([':job_id' => $jobId]);
$applications = $appStmt->fetchAll();

$pageTitle = 'Detalle de oferta';
$activePage = 'jobs';
include __DIR__ . '/partials/header.php';
?>
<section class="admin-panel">
    <div class="admin-panel-header">
        <div><h2><?php echo admin_h($job['title']); ?></h2><p><?php echo admin_h($job['job_id']); ?> · <?php echo admin_h(admin_clean_text($job['company_name'], 'Empresa no disponible')); ?></p></div>
        <div class="admin-actions">
            <a class="admin-btn" target="_blank" href="../explore-job.php?jobid=<?php echo urlencode($job['job_id']); ?>"><i class="fa fa-external-link"></i> Vista pública</a>
            <form method="post" action="app/delete-job.php" data-confirm="¿Eliminar definitivamente esta oferta y sus postulaciones?">
                <input type="hidden" name="csrf_token" value="<?php echo admin_h(admin_csrf_token()); ?>">
                <input type="hidden" name="job_id" value="<?php echo admin_h($job['job_id']); ?>">
                <button class="admin-btn danger" type="submit"><i class="fa fa-trash"></i> Eliminar</button>
            </form>
        </div>
    </div>
    <div class="admin-panel-body">
        <div class="admin-detail-grid">
            <div class="admin-detail-item"><label>Empresa</label><p><?php echo admin_h(admin_clean_text($job['company_name'], 'Empresa no disponible')); ?></p></div>
            <div class="admin-detail-item"><label>Contacto</label><p><?php echo admin_h(admin_clean_text($job['company_email'])); ?> · <?php echo admin_h(admin_clean_text($job['company_phone'])); ?></p></div>
            <div class="admin-detail-item"><label>Categoría</label><p><?php echo admin_h($job['category']); ?></p></div>
            <div class="admin-detail-item"><label>Tipo</label><p><?php echo admin_h($job['type']); ?></p></div>
            <div class="admin-detail-item"><label>Ubicación</label><p><?php echo admin_h($job['city']); ?>, <?php echo admin_h($job['country']); ?></p></div>
            <div class="admin-detail-item"><label>Experiencia</label><p><?php echo admin_h(admin_clean_text($job['experience'])); ?></p></div>
            <div class="admin-detail-item"><label>Publicación</label><p><?php echo admin_h($job['date_posted']); ?></p></div>
            <div class="admin-detail-item"><label>Fecha de cierre</label><p><?php echo admin_h($job['closing_date']); ?></p></div>
            <div class="admin-detail-item full"><label>Descripción</label><p><?php echo nl2br(admin_h($job['description'])); ?></p></div>
            <div class="admin-detail-item full"><label>Responsabilidades</label><p><?php echo nl2br(admin_h($job['responsibility'])); ?></p></div>
            <div class="admin-detail-item full"><label>Requisitos</label><p><?php echo nl2br(admin_h($job['requirements'])); ?></p></div>
        </div>
    </div>
</section>

<section class="admin-panel">
    <div class="admin-panel-header"><div><h2>Postulaciones</h2><p><?php echo count($applications); ?> persona(s) se han postulado a esta oferta.</p></div></div>
    <div class="admin-panel-body no-padding">
        <?php if (!$applications) { ?>
            <div class="admin-empty"><i class="fa fa-file-text-o"></i>No existen postulaciones para esta oferta.</div>
        <?php } else { ?>
            <div class="admin-table-wrap"><table class="admin-table">
                <thead><tr><th>Postulante</th><th>Profesión</th><th>Fecha de postulación</th><th></th></tr></thead>
                <tbody><?php foreach ($applications as $application) { ?><tr>
                    <td class="primary-cell"><strong><?php echo admin_h(trim($application['first_name'] . ' ' . $application['last_name'])); ?></strong><small><?php echo admin_h(admin_clean_text($application['email'])); ?></small></td>
                    <td><?php echo admin_h(admin_clean_text($application['title'])); ?></td>
                    <td><?php echo admin_h($application['application_date']); ?></td>
                    <td><?php if (!empty($application['member_no'])) { ?><a class="admin-btn" href="account-detail.php?ref=<?php echo urlencode($application['member_no']); ?>">Ver perfil</a><?php } ?></td>
                </tr><?php } ?></tbody>
            </table></div>
        <?php } ?>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
