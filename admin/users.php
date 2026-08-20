<?php
require __DIR__ . '/constants/bootstrap.php';

$pageTitle = 'Postulantes registrados';
$activePage = 'users';

$q = trim($_GET['q'] ?? '');
$country = trim($_GET['country'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

$where = ["role = 'employee'"];
$params = [];
if ($q !== '') {
    $where[] = '(first_name LIKE :q OR last_name LIKE :q OR email LIKE :q OR member_no LIKE :q OR title LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}
if ($country !== '') {
    $where[] = 'country = :country';
    $params[':country'] = $country;
}
$whereSql = implode(' AND ', $where);

$countStmt = $conn->prepare("SELECT COUNT(*) FROM tbl_users WHERE {$whereSql}");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$listStmt = $conn->prepare(
    "SELECT member_no, first_name, last_name, email, phone, title, city, country, last_login, avatar
     FROM tbl_users
     WHERE {$whereSql}
     ORDER BY first_name, last_name
     LIMIT {$offset}, {$perPage}"
);
$listStmt->execute($params);
$users = $listStmt->fetchAll();

$countries = $conn->query("SELECT DISTINCT country FROM tbl_users WHERE role = 'employee' AND country <> '-' AND country <> '' ORDER BY country")->fetchAll(PDO::FETCH_COLUMN);

include __DIR__ . '/partials/header.php';
?>
<section class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <h2>Directorio de postulantes</h2>
            <p><?php echo $total; ?> cuenta(s) encontrada(s). La información es de solo lectura.</p>
        </div>
    </div>
    <div class="admin-panel-body">
        <form class="admin-filter-bar" method="get">
            <input class="form-control" type="search" name="q" value="<?php echo admin_h($q); ?>" placeholder="Buscar por nombre, correo, código o profesión">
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
        <?php if (!$users) { ?>
            <div class="admin-empty"><i class="fa fa-user-o"></i>No se encontraron postulantes con esos filtros.</div>
        <?php } else { ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Postulante</th><th>Profesión</th><th>Ubicación</th><th>Teléfono</th><th>Último acceso</th><th>Acciones</th></tr></thead>
                    <tbody>
                    <?php foreach ($users as $user) { ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span class="admin-avatar">
                                        <?php if (!empty($user['avatar'])) { ?><img src="data:image/jpeg;base64,<?php echo base64_encode($user['avatar']); ?>" alt=""><?php } else { ?><?php echo admin_h(strtoupper(substr($user['first_name'], 0, 1))); ?><?php } ?>
                                    </span>
                                    <div class="primary-cell">
                                        <strong><?php echo admin_h(trim($user['first_name'] . ' ' . $user['last_name'])); ?></strong>
                                        <small><?php echo admin_h($user['email']); ?> · <?php echo admin_h($user['member_no']); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo admin_h(admin_clean_text($user['title'])); ?></td>
                            <td><?php echo admin_h(admin_clean_text($user['city'])); ?>, <?php echo admin_h(admin_clean_text($user['country'])); ?></td>
                            <td><?php echo admin_h(admin_clean_text($user['phone'])); ?></td>
                            <td><?php echo admin_h(admin_clean_text($user['last_login'])); ?></td>
                            <td>
                                <div class="admin-actions">
                                    <a class="admin-btn" href="account-detail.php?ref=<?php echo urlencode($user['member_no']); ?>"><i class="fa fa-eye"></i> Ver</a>
                                    <form method="post" action="app/delete-user.php" data-confirm="¿Eliminar definitivamente este postulante y toda su información relacionada?">
                                        <input type="hidden" name="csrf_token" value="<?php echo admin_h(admin_csrf_token()); ?>">
                                        <input type="hidden" name="member_no" value="<?php echo admin_h($user['member_no']); ?>">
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
