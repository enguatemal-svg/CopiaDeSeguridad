<?php
require __DIR__ . '/constants/bootstrap.php';
$pageTitle = 'Cambiar contraseña';
$activePage = 'password';
include __DIR__ . '/partials/header.php';
?>
<section class="admin-panel" style="max-width:720px;">
    <div class="admin-panel-header">
        <div><h2>Seguridad de la cuenta</h2><p>Cambie la contraseña provisional del administrador antes de entregar el sistema.</p></div>
    </div>
    <div class="admin-panel-body">
        <form method="post" action="app/change-password.php" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?php echo admin_h(admin_csrf_token()); ?>">
            <div class="form-group">
                <label>Contraseña actual</label>
                <input class="form-control" type="password" name="current_password" required>
            </div>
            <div class="form-group">
                <label>Nueva contraseña</label>
                <input class="form-control" type="password" name="new_password" minlength="8" required>
                <small class="text-muted">Use al menos 8 caracteres.</small>
            </div>
            <div class="form-group">
                <label>Confirmar nueva contraseña</label>
                <input class="form-control" type="password" name="confirm_password" minlength="8" required>
            </div>
            <button class="admin-btn primary" type="submit"><i class="fa fa-save"></i> Guardar contraseña</button>
        </form>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
