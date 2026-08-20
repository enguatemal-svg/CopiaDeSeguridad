<?php
require __DIR__ . '/constants/bootstrap.php';

$memberNo = trim($_GET['ref'] ?? '');
$stmt = $conn->prepare("SELECT * FROM tbl_users WHERE member_no = :member_no AND role IN ('employee', 'employer') LIMIT 1");
$stmt->execute([':member_no' => $memberNo]);
$account = $stmt->fetch();

if (!$account) {
    admin_set_flash('warning', 'La cuenta solicitada no existe.');
    admin_redirect('index.php');
}

$isCompany = $account['role'] === 'employer';
$pageTitle = $isCompany ? 'Detalle de empresa' : 'Detalle de postulante';
$activePage = $isCompany ? 'companies' : 'users';

$related = [];
if ($isCompany) {
    $stmt = $conn->prepare(
        "SELECT j.job_id, j.title, j.city, j.country, j.type, j.closing_date, COUNT(a.id) AS application_count
         FROM tbl_jobs j
         LEFT JOIN tbl_job_applications a ON a.job_id = j.job_id
         WHERE j.company = :member_no
         GROUP BY j.job_id, j.title, j.city, j.country, j.type, j.closing_date, j.enc_id
         ORDER BY j.enc_id DESC"
    );
    $stmt->execute([':member_no' => $memberNo]);
    $related = $stmt->fetchAll();
} else {
    $tables = [
        'Estudios' => 'tbl_academic_qualification',
        'Experiencia' => 'tbl_experience',
        'Idiomas' => 'tbl_language',
        'Certificaciones' => 'tbl_professional_qualification',
        'Referencias' => 'tbl_referees',
        'Capacitaciones' => 'tbl_training',
        'Adjuntos' => 'tbl_other_attachments',
        'Postulaciones' => 'tbl_job_applications',
    ];
    foreach ($tables as $label => $table) {
        $countStmt = $conn->prepare("SELECT COUNT(*) FROM {$table} WHERE member_no = :member_no");
        $countStmt->execute([':member_no' => $memberNo]);
        $related[$label] = (int) $countStmt->fetchColumn();
    }
}

include __DIR__ . '/partials/header.php';
?>
<section class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <h2><?php echo admin_h($isCompany ? $account['first_name'] : trim($account['first_name'] . ' ' . $account['last_name'])); ?></h2>
            <p><?php echo admin_h(admin_role_label($account['role'])); ?> · Código <?php echo admin_h($account['member_no']); ?></p>
        </div>
        <div class="admin-actions">
            <a class="admin-btn" target="_blank" href="../<?php echo $isCompany ? 'company.php?ref=' : 'employee-detail.php?empid='; ?><?php echo urlencode($account['member_no']); ?>"><i class="fa fa-external-link"></i> Vista pública</a>
            <form method="post" action="app/<?php echo $isCompany ? 'delete-company.php' : 'delete-user.php'; ?>" data-confirm="¿Eliminar definitivamente esta cuenta y toda su información relacionada?">
                <input type="hidden" name="csrf_token" value="<?php echo admin_h(admin_csrf_token()); ?>">
                <input type="hidden" name="member_no" value="<?php echo admin_h($account['member_no']); ?>">
                <button class="admin-btn danger" type="submit"><i class="fa fa-trash"></i> Eliminar</button>
            </form>
        </div>
    </div>
    <div class="admin-panel-body">
        <div class="admin-detail-grid">
            <div class="admin-detail-item"><label>Correo electrónico</label><p><?php echo admin_h($account['email']); ?></p></div>
            <div class="admin-detail-item"><label>Teléfono</label><p><?php echo admin_h(admin_clean_text($account['phone'])); ?></p></div>
            <div class="admin-detail-item"><label><?php echo $isCompany ? 'Rubro' : 'Profesión'; ?></label><p><?php echo admin_h(admin_clean_text($account['title'])); ?></p></div>
            <div class="admin-detail-item"><label>País</label><p><?php echo admin_h(admin_clean_text($account['country'])); ?></p></div>
            <div class="admin-detail-item"><label>Ciudad</label><p><?php echo admin_h(admin_clean_text($account['city'])); ?></p></div>
            <div class="admin-detail-item"><label>Dirección</label><p><?php echo admin_h(admin_clean_text($account['street'])); ?> · <?php echo admin_h(admin_clean_text($account['zip'])); ?></p></div>
            <?php if ($isCompany) { ?>
                <div class="admin-detail-item"><label>Establecida en</label><p><?php echo admin_h(admin_clean_text($account['byear'])); ?></p></div>
                <div class="admin-detail-item"><label>Número de personas</label><p><?php echo admin_h(admin_clean_text($account['people'])); ?></p></div>
                <div class="admin-detail-item full"><label>Página web</label><p><?php echo admin_h(admin_clean_text($account['website'])); ?></p></div>
                <div class="admin-detail-item full"><label>Servicios</label><p><?php echo nl2br(admin_h(admin_clean_text($account['services']))); ?></p></div>
                <div class="admin-detail-item full"><label>Experiencia / especialidad</label><p><?php echo nl2br(admin_h(admin_clean_text($account['expertise']))); ?></p></div>
            <?php } else { ?>
                <div class="admin-detail-item"><label>Educación</label><p><?php echo admin_h(admin_clean_text($account['education'])); ?></p></div>
                <div class="admin-detail-item"><label>Fecha de nacimiento</label><p><?php echo admin_h(admin_clean_text($account['bdate'] . ' ' . $account['bmonth'] . ' ' . $account['byear'])); ?></p></div>
            <?php } ?>
            <div class="admin-detail-item full"><label>Descripción del perfil</label><p><?php echo nl2br(admin_h(admin_clean_text($account['about']))); ?></p></div>
            <div class="admin-detail-item"><label>Último acceso</label><p><?php echo admin_h(admin_clean_text($account['last_login'])); ?></p></div>
        </div>
    </div>
</section>

<?php if ($isCompany) { ?>
<section class="admin-panel">
    <div class="admin-panel-header"><div><h2>Ofertas de esta empresa</h2><p>Publicaciones asociadas a la cuenta.</p></div></div>
    <div class="admin-panel-body no-padding">
        <?php if (!$related) { ?>
            <div class="admin-empty"><i class="fa fa-briefcase"></i>La empresa todavía no ha publicado ofertas.</div>
        <?php } else { ?>
            <div class="admin-table-wrap"><table class="admin-table">
                <thead><tr><th>Oferta</th><th>Ubicación</th><th>Tipo</th><th>Postulaciones</th><th>Cierre</th><th></th></tr></thead>
                <tbody><?php foreach ($related as $job) { ?><tr>
                    <td class="primary-cell"><strong><?php echo admin_h($job['title']); ?></strong><small><?php echo admin_h($job['job_id']); ?></small></td>
                    <td><?php echo admin_h($job['city']); ?>, <?php echo admin_h($job['country']); ?></td>
                    <td><span class="admin-badge"><?php echo admin_h($job['type']); ?></span></td>
                    <td><?php echo (int) $job['application_count']; ?></td>
                    <td><?php echo admin_h($job['closing_date']); ?></td>
                    <td><a class="admin-btn" href="job-detail.php?jobid=<?php echo urlencode($job['job_id']); ?>">Ver</a></td>
                </tr><?php } ?></tbody>
            </table></div>
        <?php } ?>
    </div>
</section>
<?php } else { ?>
<section class="admin-panel">
    <div class="admin-panel-header"><div><h2>Información asociada</h2><p>Cantidad de registros que componen el perfil profesional.</p></div></div>
    <div class="admin-panel-body">
        <div class="admin-stat-grid">
            <?php foreach ($related as $label => $count) { ?>
                <div class="admin-stat-card"><strong><?php echo (int) $count; ?></strong><span><?php echo admin_h($label); ?></span></div>
            <?php } ?>
        </div>
    </div>
</section>
<?php } ?>

<?php include __DIR__ . '/partials/footer.php'; ?>
