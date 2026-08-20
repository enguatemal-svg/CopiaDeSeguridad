<?php
require __DIR__ . '/constants/bootstrap.php';

$pageTitle = 'Ofertas laborales';
$activePage = 'jobs';

$q = trim($_GET['q'] ?? '');
$company = trim($_GET['company'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

$where = ['1 = 1'];
$params = [];
if ($q !== '') {
    $where[] = '(j.title LIKE :q OR j.category LIKE :q OR j.city LIKE :q OR j.country LIKE :q OR j.job_id LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}
if ($company !== '') {
    $where[] = 'j.company = :company';
    $params[':company'] = $company;
}
$whereSql = implode(' AND ', $where);

$countStmt = $conn->prepare("SELECT COUNT(*) FROM tbl_jobs j WHERE {$whereSql}");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$listStmt = $conn->prepare(
    "SELECT j.job_id, j.title, j.city, j.country, j.category, j.type, j.date_posted, j.closing_date, j.company,
            u.first_name AS company_name,
            COUNT(a.id) AS application_count
     FROM tbl_jobs j
     LEFT JOIN tbl_users u ON u.member_no = j.company
     LEFT JOIN tbl_job_applications a ON a.job_id = j.job_id
     WHERE {$whereSql}
     GROUP BY j.job_id, j.title, j.city, j.country, j.category, j.type, j.date_posted, j.closing_date, j.company, u.first_name, j.enc_id
     ORDER BY j.enc_id DESC
     LIMIT {$offset}, {$perPage}"
);
$listStmt->execute($params);
$jobs = $listStmt->fetchAll();

$companies = $conn->query("SELECT member_no, first_name FROM tbl_users WHERE role = 'employer' ORDER BY first_name")->fetchAll();

include __DIR__ . '/partials/header.php';
?>
<section class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <h2>Supervisión de ofertas</h2>
            <p><?php echo $total; ?> oferta(s) encontrada(s). El administrador puede visualizar o eliminar, no editar.</p>
        </div>
    </div>
    <div class="admin-panel-body">
        <form class="admin-filter-bar" method="get">
            <input class="form-control" type="search" name="q" value="<?php echo admin_h($q); ?>" placeholder="Buscar por título, categoría, ciudad, país o código">
            <select class="form-control" name="company">
                <option value="">Todas las empresas</option>
                <?php foreach ($companies as $item) { ?>
                    <option value="<?php echo admin_h($item['member_no']); ?>" <?php echo $company === $item['member_no'] ? 'selected' : ''; ?>><?php echo admin_h($item['first_name']); ?></option>
                <?php } ?>
            </select>
            <button class="admin-btn primary" type="submit"><i class="fa fa-search"></i> Buscar</button>
        </form>
    </div>
    <div class="admin-panel-body no-padding">
        <?php if (!$jobs) { ?>
            <div class="admin-empty"><i class="fa fa-briefcase"></i>No se encontraron ofertas con esos filtros.</div>
        <?php } else { ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Oferta</th><th>Empresa</th><th>Ubicación</th><th>Tipo</th><th>Postulaciones</th><th>Cierre</th><th>Acciones</th></tr></thead>
                    <tbody>
                    <?php foreach ($jobs as $job) { ?>
                        <tr>
                            <td class="primary-cell"><strong><?php echo admin_h($job['title']); ?></strong><small><?php echo admin_h($job['category']); ?> · <?php echo admin_h($job['job_id']); ?></small></td>
                            <td><?php echo admin_h(admin_clean_text($job['company_name'], 'Empresa eliminada')); ?></td>
                            <td><?php echo admin_h($job['city']); ?>, <?php echo admin_h($job['country']); ?></td>
                            <td><span class="admin-badge"><?php echo admin_h($job['type']); ?></span></td>
                            <td><span class="admin-badge success"><?php echo (int) $job['application_count']; ?></span></td>
                            <td><?php echo admin_h($job['closing_date']); ?></td>
                            <td>
                                <div class="admin-actions">
                                    <a class="admin-btn" href="job-detail.php?jobid=<?php echo urlencode($job['job_id']); ?>"><i class="fa fa-eye"></i> Ver</a>
                                    <form method="post" action="app/delete-job.php" data-confirm="¿Eliminar definitivamente esta oferta y sus postulaciones?">
                                        <input type="hidden" name="csrf_token" value="<?php echo admin_h(admin_csrf_token()); ?>">
                                        <input type="hidden" name="job_id" value="<?php echo admin_h($job['job_id']); ?>">
                                        <button class="admin-btn danger" type="submit"><i class="fa fa-trash"></i> Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
    <?php if ($totalPages > 1) { ?>
        <div class="admin-pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                <?php if ($i === $page) { ?><span class="current"><?php echo $i; ?></span><?php } else { ?>
                    <a href="?<?php echo http_build_query(['q' => $q, 'company' => $company, 'page' => $i]); ?>"><?php echo $i; ?></a>
                <?php } ?>
            <?php } ?>
        </div>
    <?php } ?>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
