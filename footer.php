<?php
$base_path = '';
$current_script = str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '');
if (strpos($current_script, '/employee/') !== false || strpos($current_script, '/employer/') !== false || strpos($current_script, '/admin/') !== false) {
    $base_path = '../';
}
?>
<footer class="footer-wrapper">
    <div class="main-footer">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-5">
                    <div class="footer-about-us">
                        <h5 class="footer-title text-white">Acerca de EmpleaTec</h5>
                        <p>Bolsa de empleo institucional que conecta postulantes de distintas carreras con empresas y oportunidades laborales registradas.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 mt-30-xs">
                    <h5 class="footer-title text-white">Enlaces rápidos</h5>
                    <ul class="footer-menu clearfix">
                        <li><a href="<?php echo $base_path; ?>index.php">Inicio</a></li>
                        <li><a href="<?php echo $base_path; ?>job-list.php">Vacantes</a></li>
                        <li><a href="<?php echo $base_path; ?>employers.php">Empresas</a></li>
                        <li><a href="<?php echo $base_path; ?>index.php#como-funciona">Cómo funciona</a></li>
                        <li><a href="<?php echo $base_path; ?>contact.php">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-md-3 mt-30-xs">
                    <h5 class="footer-title text-white">Contacto</h5>
                    <p>Cayambe - Ecuador</p>
                    <p><a href="mailto:secretaria@intsuperior.edu.ec">secretaria@intsuperior.edu.ec</a></p>
                    <p>Instituto Superior Tecnológico Nelson Torres</p>
                </div>
            </div>
        </div>
    </div>
    <div class="bottom-footer">
        <div class="container"><div class="row"><div class="col-sm-6"><p class="copy-right">&#169; <?php echo date('Y'); ?> EmpleaTec - Instituto Superior Tecnológico Nelson Torres</p></div><div class="col-sm-6 text-right"><p><strong>Desarrollado por la carrera de Desarrollo de Software</strong></p></div></div></div>
    </div>
</footer>
