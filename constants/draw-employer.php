<?php
$old = $registrationOld ?? [];
if (!function_exists('reg_h')) { function reg_h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }
require_once __DIR__ . '/db_config.php';
$countriesReg = [];
try {
    $c = new PDO("mysql:host={$servername};dbname={$dbname};charset=utf8mb4", $username, $password, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $countriesReg = $c->query('SELECT country_name FROM tbl_countries ORDER BY country_name')->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {}
?>
<form id="registrationForm" name="frm" action="app/create-account.php" method="POST" autocomplete="off" data-role="Employer">
<div class="login-box-wrapper registration-card-v3">
    <div class="modal-header"><h4 class="modal-title text-center text-white">Registro de Empresa</h4><p class="registration-subtitle">Registra los datos esenciales para que postulantes puedan identificar la organización y sus oportunidades.</p></div>
    <div class="modal-body"><div class="row gap-20">
        <div class="col-sm-12"><div class="registration-section-title-v3"><span>1</span><div><strong>Información institucional</strong><small>Datos principales para presentar la empresa a los postulantes.</small></div></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Nombre de la empresa *</label><input class="form-control" name="company" required type="text" value="<?php echo reg_h($old['company'] ?? ''); ?>" placeholder="Ej.: Empresa Cayambe"></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Rubro / actividad *</label><input class="form-control" name="type" required type="text" value="<?php echo reg_h($old['type'] ?? ''); ?>" placeholder="Ej.: Comercio, servicios, diseño"></div></div>
        <div class="col-sm-12"><div class="registration-section-title-v3"><span>2</span><div><strong>Ubicación y contacto</strong><small>Información básica para identificar y contactar a la organización.</small></div></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Ciudad *</label><input class="form-control" name="city" required type="text" value="<?php echo reg_h($old['city'] ?? ''); ?>" placeholder="Ej.: Cayambe"></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">País *</label><select class="form-control" name="country" required><option value="">Seleccionar</option><?php foreach($countriesReg as $v){ ?><option value="<?php echo reg_h($v); ?>" <?php echo (($old['country'] ?? '')===$v)?'selected':''; ?>><?php echo reg_h($v); ?></option><?php } ?></select></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Teléfono *</label><input class="form-control" name="phone" required type="tel" value="<?php echo reg_h($old['phone'] ?? ''); ?>" placeholder="Ej.: 022000000"></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Número de colaboradores *</label><select class="form-control" name="people" required><option value="">Seleccionar</option><?php foreach(['1-10','11-100','101-200','200+','1000+'] as $v){ ?><option value="<?php echo reg_h($v); ?>" <?php echo (($old['people'] ?? '')===$v)?'selected':''; ?>><?php echo reg_h($v); ?></option><?php } ?></select></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Año de establecimiento *</label><input class="form-control" name="year" required type="number" min="1800" max="2100" value="<?php echo reg_h($old['year'] ?? ''); ?>" placeholder="Ej.: 2015"></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Página web <span class="optional-label">(opcional)</span></label><input class="form-control" name="web" type="text" value="<?php echo reg_h($old['web'] ?? ''); ?>" placeholder="www.empresa.com"></div></div>
        <div class="col-sm-12"><div class="registration-section-title-v3"><span>3</span><div><strong>Presentación de la empresa</strong><small>Información adicional que ayuda a comprender su actividad.</small></div></div></div>
        <div class="col-sm-12"><div class="form-group"><label class="text-white">Descripción breve <span class="optional-label">(opcional)</span></label><textarea class="form-control" name="about" rows="3" placeholder="Describe brevemente la actividad de la empresa."><?php echo reg_h($old['about'] ?? ''); ?></textarea></div></div>
        <div class="col-sm-12"><div class="registration-section-title-v3"><span>4</span><div><strong>Acceso a la cuenta</strong><small>Correo de acceso y contraseña de la empresa.</small></div></div></div>
        <div class="col-sm-12"><div class="form-group"><label class="text-white">Correo electrónico *</label><input id="registrationEmail" class="form-control" name="email" required type="email" value="<?php echo reg_h($old['email'] ?? ''); ?>" placeholder="empresa@correo.com"><small id="emailAvailability" class="email-validation-message" aria-live="polite"></small></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Contraseña *</label><input class="form-control" name="password" required type="password" id="password" minlength="8" maxlength="72" placeholder="Mínimo 8 caracteres"></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Confirmar contraseña *</label><input class="form-control" name="confirmpassword" required type="password" id="confirmpassword" minlength="8" maxlength="72" placeholder="Repite la contraseña"></div></div>
        <div class="col-sm-12"><label class="registration-check"><input type="checkbox" id="showPasswords"> Mostrar contraseñas</label></div>
        <input type="hidden" name="acctype" value="102"><input type="hidden" name="reg_mode" value="1">
    </div></div>
    <div class="modal-footer text-center"><button id="registrationSubmit" type="submit" class="btn btn-primary">Crear cuenta de empresa</button></div>
</div>
</form>
