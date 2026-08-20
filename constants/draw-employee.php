<?php
$old = $registrationOld ?? [];
function reg_h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
require_once __DIR__ . '/db_config.php';
$countriesReg = [];
try {
    $c = new PDO("mysql:host={$servername};dbname={$dbname};charset=utf8mb4", $username, $password, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $countriesReg = $c->query('SELECT country_name FROM tbl_countries ORDER BY country_name')->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {}
?>
<form id="registrationForm" name="frm" action="app/create-account.php" method="POST" autocomplete="off" data-role="Employee">
<div class="login-box-wrapper registration-card-v3">
    <div class="modal-header"><h4 class="modal-title text-center text-white">Registro de Postulante</h4><p class="registration-subtitle">Completa tus datos principales. Después podrás ampliar estudios, experiencia y documentos desde tu perfil.</p></div>
    <div class="modal-body"><div class="row gap-20">
        <div class="col-sm-12"><div class="registration-section-title-v3"><span>1</span><div><strong>Información personal</strong><small>Datos básicos para identificar tu perfil.</small></div></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Nombres *</label><input class="form-control" name="fname" required type="text" value="<?php echo reg_h($old['fname'] ?? ''); ?>" placeholder="Ej.: Andrea"></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Apellidos *</label><input class="form-control" name="lname" required type="text" value="<?php echo reg_h($old['lname'] ?? ''); ?>" placeholder="Ej.: Pérez"></div></div>
        <div class="col-sm-12"><div class="registration-section-title-v3"><span>2</span><div><strong>Formación principal</strong><small>Información que aparecerá desde el primer ingreso a tu perfil.</small></div></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Carrera / Título profesional *</label><input class="form-control" name="career" list="careersList" required type="text" value="<?php echo reg_h($old['career'] ?? ''); ?>" placeholder="Ej.: Tecnología Superior en Administración"><datalist id="careersList"><option value="Tecnología Superior en Desarrollo de Software"><option value="Administración"><option value="Diseño"><option value="Otra carrera del Instituto"></datalist></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Situación académica *</label><select class="form-control" name="education" required><option value="">Seleccionar</option><?php foreach(['Estudiante','Egresado/a','Graduado/a','Otro'] as $v){ ?><option value="<?php echo reg_h($v); ?>" <?php echo (($old['education'] ?? '')===$v)?'selected':''; ?>><?php echo reg_h($v); ?></option><?php } ?></select></div></div>
        <div class="col-sm-12"><div class="registration-section-title-v3"><span>3</span><div><strong>Contacto y ubicación</strong><small>Datos necesarios para completar tu información principal.</small></div></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Ciudad *</label><input class="form-control" name="city" required type="text" value="<?php echo reg_h($old['city'] ?? ''); ?>" placeholder="Ej.: Cayambe"></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">País *</label><select class="form-control" name="country" required><option value="">Seleccionar</option><?php foreach($countriesReg as $v){ ?><option value="<?php echo reg_h($v); ?>" <?php echo (($old['country'] ?? '')===$v)?'selected':''; ?>><?php echo reg_h($v); ?></option><?php } ?></select></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Teléfono *</label><input class="form-control" name="phone" required type="tel" value="<?php echo reg_h($old['phone'] ?? ''); ?>" placeholder="Ej.: 0999999999"></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Correo electrónico *</label><input id="registrationEmail" class="form-control" name="email" required type="email" value="<?php echo reg_h($old['email'] ?? ''); ?>" placeholder="nombre@correo.com"><small id="emailAvailability" class="email-validation-message" aria-live="polite"></small></div></div>
        <div class="col-sm-12"><div class="form-group"><label class="text-white">Presentación breve <span class="optional-label">(opcional)</span></label><textarea class="form-control" name="about" rows="3" placeholder="Resume tus intereses, perfil o área profesional."><?php echo reg_h($old['about'] ?? ''); ?></textarea></div></div>
        <div class="col-sm-12"><div class="registration-section-title-v3"><span>4</span><div><strong>Acceso a la cuenta</strong><small>Crea una contraseña segura para proteger tu perfil.</small></div></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Contraseña *</label><input class="form-control" name="password" required type="password" id="password" minlength="8" maxlength="72" placeholder="Mínimo 8 caracteres"></div></div>
        <div class="col-sm-6"><div class="form-group"><label class="text-white">Confirmar contraseña *</label><input class="form-control" name="confirmpassword" required type="password" id="confirmpassword" minlength="8" maxlength="72" placeholder="Repite la contraseña"></div></div>
        <div class="col-sm-12"><label class="registration-check"><input type="checkbox" id="showPasswords"> Mostrar contraseñas</label></div>
        <input type="hidden" name="acctype" value="101"><input type="hidden" name="reg_mode" value="1">
    </div></div>
    <div class="modal-footer text-center"><button id="registrationSubmit" type="submit" class="btn btn-primary">Crear cuenta de postulante</button></div>
</div>
</form>
