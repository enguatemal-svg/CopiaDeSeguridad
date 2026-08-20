<?php
require __DIR__ . '/constants/bootstrap.php';

$pageTitle = 'Empresas registradas';
$activePage = 'companies';

$q = trim($_GET['q'] ?? '');
$country = trim($_GET['country'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

$where = ["u.role = 'employer'"];
$params = [];
if ($q !== '') {
    $where[] = '(u.first_name LIKE :q OR u.email LIKE :q OR u.member_no LIKE :q OR u.title LIKE :q OR u.city LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}
if ($country !== '') {
    $where[] = 'u.country = :country';
    $params[':country'] = $country;
}
$whereSql = implode(' AND ', $where);

$countStmt = $conn->prepare("SELECT COUNT(*) FROM tbl_users u WHERE {$whereSql}");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$listStmt = $conn->prepare(
    "SELECT u.member_no, u.first_name, u.email, u.phone, u.title, u.city, u.country, u.website, u.last_login, u.avatar,
            (SELECT COUNT(*) FROM tbl_jobs j WHERE j.company = u.member_no) AS job_count
     FROM tbl_users u
     WHERE {$whereSql}
     ORDER BY u.first_name
     LIMIT {$offset}, {$perPage}"
);
$listStmt->execute($params);
$companies = $listStmt->fetchAll();

$countries = $conn->query("SELECT DISTINCT country FROM tbl_users WHERE role = 'employer' AND country <> '-' AND country <> '' ORDER BY country")->fetchAll(PDO::FETCH_COLUMN);

include __DIR__ . '/partials/header.php';
?>
<section class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <h2>Directorio de empresas</h2>
            <p><?php echo $total; ?> empresa(s) encontrada(s). No se permite alterar sus perfiles.</p>
        </div>
    </div>
    <div class="admin-panel-body">
        <form class="admin-filter-bar" method="get">
            <input class="form-control" type="search" name="q" value="<?php echo admin_h($q); ?>" placeholder="Buscar por empresa, rubro, correo, ciudad o código">
            <select class="form-control" name="country">
                <option value="">Todos los países</option>
                <?php foreach ($countries as $item) { ?>
                    <option value="<?php echo admin_h($item); ?>" <?php echo $country === $item ? 'selected' : ''; ?>><?php echo admin_h($item); ?></option>
                <?php } ?>
            </select>
            <button class="admin-btn primary" type="submit"><i class="fa fa-search"></i> Buscar</button>
        </form>
    </div>
    <div class="admin-panel-body no-padding">
        <?php if (!$companies) { ?>
            <div class="admin-empty"><i class="fa fa-building-o"></i>No se encontraron empresas con esos filtros.</div>
        <?php } else { ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Empresa</th><th>Rubro</th><th>Ubicación</th><th>Vacantes</th><th>Contacto</th><th>Acciones</th></tr></thead>
                    <tbody>
                    <?php foreach ($companies as $company) { ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span class="admin-avatar">
                                        <?php if (!empty($company['avatar'])) { ?><img src="data:image/jpeg;base64,<?php echo base64_encode($company['avatar']); ?>" alt=""><?php } else { ?><?php echo admin_h(strtoupper(substr($company['first_name'], 0, 1))); ?><?php } ?>
                                    </span>
                                    <div class="primary-cell"><strong><?php echo admin_h($company['first_name']); ?></strong><small><?php echo admin_h($company['email']); ?> · <?php echo admin_h($company['member_no']); ?></small></div>
                                </div>
                            </td>
                            <td><?php echo admin_h(admin_clean_text($company['title'])); ?></td>
                            <td><?php echo admin_h(admin_clean_text($company['city'])); ?>, <?php echo admin_h(admin_clean_text($company['country'])); ?></td>
                            <td><span class="admin-badge warning"><?php echo (int) $company['job_count']; ?> oferta(s)</span></td>
                            <td><?php echo admin_h(admin_clean_text($company['phone'])); ?></td>
                            <td>
                                <div class="admin-actions">
                                    <a class="admin-btn" href="account-detail.php?ref=<?php echo urlencode($company['member_no']); ?>"><i class="fa fa-eye"></i> Ver</a>
                                    <form method="post" action="app/delete-company.php" data-confirm="¿Eliminar definitivamente esta empresa, sus ofertas y las postulaciones asociadas?">
                                        <input type="hidden" name="csrf_token" value="<?php echo admin_h(admin_csrf_token()); ?>">
                                        <input type="hidden" name="member_no" value="<?php echo admin_h($company['member_no']); ?>">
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
                    <a href="?<?php echo http_build_query(['q' => $q, 'country' => $country, 'page' => $i]); ?>"><?php echo $i; ?></a>
                <?php } ?>
            <?php } ?>
        </div>
    <?php } ?>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
