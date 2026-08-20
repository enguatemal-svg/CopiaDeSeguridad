<aside class="admin-sidebar-v2">
    <nav>
        <a class="<?php echo $activePage === 'dashboard' ? 'active' : ''; ?>" href="index.php">
            <i class="fa fa-dashboard"></i><span>Resumen</span>
        </a>
        <a class="<?php echo $activePage === 'users' ? 'active' : ''; ?>" href="users.php">
            <i class="fa fa-users"></i><span>Postulantes</span>
        </a>
        <a class="<?php echo $activePage === 'companies' ? 'active' : ''; ?>" href="companies.php">
            <i class="fa fa-building"></i><span>Empresas</span>
        </a>
        <a class="<?php echo $activePage === 'jobs' ? 'active' : ''; ?>" href="jobs.php">
            <i class="fa fa-briefcase"></i><span>Ofertas laborales</span>
        </a>
        <a class="<?php echo $activePage === 'password' ? 'active' : ''; ?>" href="change-password.php">
            <i class="fa fa-key"></i><span>Contraseña</span>
        </a>
    </nav>
    <div class="admin-sidebar-note">
        <strong>Acceso de solo control</strong>
        <p>El administrador puede consultar y eliminar registros, pero no modificar la información privada de postulantes o empresas.</p>
    </div>
</aside>
