<!doctype html>
<html lang="es_ES">
<?php 
require '../constants/settings.php'; 
require 'constants/check-login.php';

if ($user_online == "true") {
if ($myrole == "employee") {
}else{
header("location:../");	
}
}else{
header("location:../");	
}
require_once '../constants/ui_helpers.php';
require 'constants/dashboard-data.php';
?>
<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>EmpleaTec - Perfil de Vacantes</title>
	<meta name="description" content="Bolsa de empleo institucional EmpleaTec" />
	<meta name="keywords" content="job, work, resume, applicants, application, employee, employer, hire, hiring, human resource management, hr, online job management, company, worker, career, recruiting, recruitment" />
	<meta name="author" content="BwireSoft">
	<meta name="viewport" content="width=device-width, initial-proscale=1, maximum-scale=1">
	<meta property="og:image" content="http://<?php echo "$actual_link"; ?>/images/banner.jpg" />
    <meta property="og:image:secure_url" content="https://<?php echo "$actual_link"; ?>/images/banner.jpg" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="og:image:width" content="500" />
    <meta property="og:image:height" content="300" />
    <meta property="og:image:alt" content="EmpleaTec" />
    <meta property="og:description" content="Bolsa de empleo institucional EmpleaTec" />

	<link rel="shortcut icon" href="../images/ico/favicon.png">

	<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.min.css" media="screen">	
	<link href="../css/animate.css" rel="stylesheet">
	<link href="../css/main.css" rel="stylesheet">
	<link href="../css/component.css" rel="stylesheet">
	
	<link rel="stylesheet" href="../icons/linearicons/style.css">
	<link rel="stylesheet" href="../icons/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="../icons/simple-line-icons/css/simple-line-icons.css">
	<link rel="stylesheet" href="../icons/ionicons/css/ionicons.css">
	<link rel="stylesheet" href="../icons/pe-icon-7-stroke/css/pe-icon-7-stroke.css">
	<link rel="stylesheet" href="../icons/rivolicons/style.css">
	<link rel="stylesheet" href="../icons/flaticon-line-icon-set/flaticon-line-icon-set.css">
	<link rel="stylesheet" href="../icons/flaticon-streamline-outline/flaticon-streamline-outline.css">
	<link rel="stylesheet" href="../icons/flaticon-thick-icons/flaticon-thick.css">
	<link rel="stylesheet" href="../icons/flaticon-ventures/flaticon-ventures.css">

	<link href="../css/style.css" rel="stylesheet">
	
</head>
  <style>
  
    .autofit2 {
	height:80px;
	width:100px;
    object-fit:cover; 
  }
  
  </style>

<body class="not-transparent-header">

	<div class="container-wrapper">

	<header id="header">

			<nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function">

				<div class="container">
					
					<div class="logo-wrapper">
						<div class="logo">
						<a href="../"><img src="../images/logo.png" alt="Logo" /></a>
						</div>
					</div>
					
					<div id="navbar" class="navbar-nav-wrapper navbar-arrow">
					
						<ul class="nav navbar-nav" id="responsive-menu">
						
							<li>							
								<a  href="../" style="text-transform: uppercase;">Inicio</a>
							</li>
							
							<li>
								<a href="../job-list.php" style="text-transform: uppercase;">Vacantes</a>

							</li>
							
							<li>
								<a href="../employers.php" style="text-transform: uppercase;">Empresas</a>
							</li>
							
							
							<li>
								<a href="../contact.php" style="text-transform: uppercase;">Contacto</a>
							</li>

						</ul>
				
					</div>

					<div class="nav-mini-wrapper">
						<ul class="nav-mini sign-in">
						<?php
						if ($user_online == true) {
						print '
						    <li><a href="../logout.php">Cerrar sesión</a></li>
							<li><a href="./">Perfil</a></li>';
						}else{
						print '
							<li><a href="../login.php">Iniciar sesión</a></li>
							<li><a data-toggle="modal" href="#registerModal">Registrarse</a></li>';						
						}
						
						?>

						</ul>
					</div>
				
				</div>
				
				<div id="slicknav-mobile"></div>
				
			</nav>

			
			<div id="registerModal" class="modal fade login-box-wrapper" tabindex="-1" style="display: none;" data-backdrop="static" data-keyboard="false" data-replace="true">
			
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title text-center">Regístrate</h4>
				</div>
				
				<div class="modal-body">
				
					<div class="row gap-20">
					
						<div class="col-sm-6 col-md-6">
							<a href="../register.php?p=Employer" class="btn btn-facebook btn-block mb-5-xs">Registro Empresas</a>
						</div>
						<div class="col-sm-6 col-md-6">
							<a href="../register.php?p=Employee" class="btn btn-facebook btn-block mb-5-xs">Registro Vacantes</a>
						</div>

					</div>
				
				</div>
				
				<div class="modal-footer text-center">
					<button type="button" data-dismiss="modal" class="btn btn-primary btn-inverse">Cerrar</button>
				</div>
				
			</div>

			
		</header>

		<div class="main-wrapper">
		
			<div class="breadcrumb-wrapper">
			
				<div class="container">
				
					<ol class="breadcrumb-list booking-step">
						<li><a href="../">Vacantes</a></li>
						<li><span>Perfil</span></li>
					</ol>
					
				</div>
				
			</div>

			
			<div class="admin-container-wrapper">

				<div class="container">
				
					<div class="GridLex-gap-15-wrappper">
					
						<div class="GridLex-grid-noGutter-equalHeight">
						
							<div class="GridLex-col-3_sm-4_xs-12">
							
								<div class="admin-sidebar">
										
									<div class="admin-user-item">
									<div class="image">	
									
										<?php 
										if ($myavatar == null) {
										print '<center><img class="img-circle autofit2" src="../images/default.jpg" title="'.$myfname.'" alt="image"  /></center>';
										}else{
										echo '<center><img class="img-circle autofit2" alt="image" title="'.$myfname.'"  src="data:image/jpeg;base64,'.base64_encode($myavatar).'"/></center>';	
										}
										?>
										</div>
										<br>
										
										
										<h4><?php echo "$myfname"; ?> <?php echo "$mylname"; ?></h4>
										<?php
$displayTitle = trim((string)$mytitle);
if ($displayTitle === '' || $displayTitle === '-' || in_array(strtolower($displayTitle), ['your professional','your profession'], true)) {
    $displayTitle = 'Carrera no registrada';
}
?>
<p class="user-role"><?php echo htmlspecialchars($displayTitle, ENT_QUOTES, 'UTF-8'); ?></p>
                                        <div class="profile-progress-v3"><span>Progreso del perfil <?php echo (int)$employeeDashboard['profile_pct']; ?>%</span><div><i style="width:<?php echo (int)$employeeDashboard['profile_pct']; ?>%"></i></div></div>
										
									</div>
									
									<div class="admin-user-action text-center">
									
										<a target="_blank" href="my_cv/index.php" class="btn btn-primary btn-sm btn-inverse">VER MI CV</a>
										
									</div>

									<div class="admin-user-action text-center">
									
										<a target="_blank" href="cert/index.php" class="btn btn-primary btn-sm btn-inverse">CERTIFICADO DE REGISTRO</a>
										
									</div>
									
									<ul class="admin-user-menu clearfix">
										<li  class="active">
											<a href="./"><i class="fa fa-user"></i> Perfil</a>
										</li>
										<li class="">
										<a href="change-password.php"><i class="fa fa-key"></i> Cambiar Contraseña</a>
										</li>
										<li>
											<a href="qualifications.php"><i class="fa fa-trophy"></i> Certificaciones</a>
										</li>
										<li>
											<a href="language.php"><i class="fa fa-language"></i> Dominio del Idioma</a>
										</li>
										<li>
											<a href="training.php"><i class="fa fa-gears"></i> Cursos y Talleres</a>
										</li>

										<li>
											<a href="referees.php"><i class="fa fa-users"></i> Referencias</a>
										</li>
										<li>
											<a href="#educationMenu" data-toggle="collapse" aria-expanded="false"><i class="fa fa-graduation-cap"></i> Educación <i class="fa fa-angle-down pull-right"></i></a>
									<ul id="educationMenu" class="collapse profile-submenu-v3"><li><a href="academic.php">Estudios registrados</a></li></ul>
										</li>
										<li>
											<a href="experience.php"><i class="fa fa-briefcase"></i> Experiencia Laboral</a>
										</li>
										<li>
											<a href="attachments.php"><i class="fa fa-folder-open"></i> Otros Documentos Adjuntos</a>
										</li>
										<li>
											<a href="../logout.php"><i class="fa fa-sign-out"></i> Cerrar sesión</a>
										</li>
									</ul>
									
								</div>

							</div>
							
							<div class="GridLex-col-9_sm-8_xs-12">
							
								<div class="admin-content-wrapper">


                                    <section class="role-dashboard-v32">
                                        <?php if ($employeeDashboard['error'] !== '') { ?>
                                            <div class="alert alert-warning system-message-v32"><i class="fa fa-exclamation-circle"></i><div><?php echo et_h($employeeDashboard['error']); ?></div></div>
                                        <?php } ?>
                                        <div class="role-dashboard-heading-v32">
                                            <div>
                                                <span>Mi espacio en EmpleaTec</span>
                                                <h2>Hola, <?php echo et_h($myfname); ?></h2>
                                                <p>Revisa tu perfil, tus postulaciones y las oportunidades relacionadas con tu carrera.</p>
                                            </div>
                                            <a class="btn btn-primary" href="../job-list.php"><i class="fa fa-search"></i> Explorar vacantes</a>
                                        </div>

                                        <div class="role-stat-grid-v32">
                                            <article><i class="fa fa-user"></i><div><strong><?php echo (int)$employeeDashboard['profile_pct']; ?>%</strong><span>Perfil completado</span></div></article>
                                            <article><i class="fa fa-paper-plane"></i><div><strong><?php echo (int)$employeeDashboard['applications']; ?></strong><span>Postulaciones</span></div></article>
                                            <article><i class="fa fa-briefcase"></i><div><strong><?php echo (int)$employeeDashboard['recommended_count']; ?></strong><span>Vacantes para ti</span></div></article>
                                            <article><i class="fa fa-building"></i><div><strong><?php echo (int)$employeeDashboard['companies']; ?></strong><span>Empresas</span></div></article>
                                        </div>

                                        <div class="row role-dashboard-columns-v32">
                                            <div class="col-md-7">
                                                <div class="dashboard-panel-v32">
                                                    <div class="dashboard-panel-title-v32">
                                                        <div><span>Recomendaciones</span><h3><?php echo $employeeDashboard['recommendation_mode'] === 'career' ? 'Ofertas según tu carrera' : 'Otras vacantes disponibles'; ?></h3></div>
                                                        <a href="../job-list.php">Ver todas</a>
                                                    </div>
                                                    <?php if (!$employeeDashboard['recommended_jobs']) { ?>
                                                        <div class="empty-state-v32 compact"><i class="fa fa-briefcase"></i><h4>No hay recomendaciones todavía</h4><p>Cuando existan nuevas vacantes disponibles aparecerán aquí.</p><a class="btn btn-default btn-sm" href="../job-list.php">Explorar vacantes</a></div>
                                                    <?php } else { ?>
                                                        <div class="dashboard-job-list-v32">
                                                            <?php foreach ($employeeDashboard['recommended_jobs'] as $job) { ?>
                                                                <a href="../explore-job.php?jobid=<?php echo urlencode($job['job_id']); ?>">
                                                                    <div class="dashboard-job-icon-v32"><?php if (!empty($job['company_logo'])) { ?><img src="data:image/jpeg;base64,<?php echo base64_encode($job['company_logo']); ?>" alt=""><?php } else { ?><i class="fa fa-building-o"></i><?php } ?></div>
                                                                    <div class="dashboard-job-copy-v32"><strong><?php echo et_h($job['title']); ?></strong><span><?php echo et_h($job['company_name'] ?: 'Empresa no disponible'); ?> · <?php echo et_h(trim($job['category'])); ?></span><small><i class="fa fa-map-marker"></i> <?php echo et_h($job['city']); ?> <b><?php echo et_h(et_job_type_label($job['type'])); ?></b></small></div>
                                                                    <i class="fa fa-angle-right"></i>
                                                                </a>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="dashboard-panel-v32">
                                                    <div class="dashboard-panel-title-v32"><div><span>Perfil</span><h3>Completa tu información</h3></div><strong><?php echo (int)$employeeDashboard['profile_pct']; ?>%</strong></div>
                                                    <div class="profile-big-progress-v32"><i style="width:<?php echo (int)$employeeDashboard['profile_pct']; ?>%"></i></div>
                                                    <div class="profile-checklist-v32">
                                                        <?php foreach ($employeeDashboard['profile_items'] as $item) { ?>
                                                            <a class="<?php echo $item['done'] ? 'done' : ''; ?>" href="<?php echo et_h($item['url']); ?>"><i class="fa <?php echo $item['done'] ? 'fa-check-circle' : 'fa-circle-o'; ?>"></i><span><?php echo et_h($item['label']); ?></span><?php if (!$item['done']) { ?><em>Completar</em><?php } ?></a>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="dashboard-panel-v32 dashboard-panel-wide-v32">
                                            <div class="dashboard-panel-title-v32"><div><span>Seguimiento</span><h3>Vacantes Recientes</h3></div><a href="applied-jobs.php">Ver historial</a></div>
                                            <?php if (!$employeeDashboard['recent_applications']) { ?>
                                                <div class="empty-state-v32 compact horizontal"><i class="fa fa-paper-plane-o"></i><div><h4>Aún no te has postulado</h4><p>Explora las vacantes y envía tu primera postulación.</p></div><a class="btn btn-primary btn-sm" href="../job-list.php">Buscar oportunidades</a></div>
                                            <?php } else { ?>
                                                <div class="application-summary-list-v32">
                                                    <?php foreach ($employeeDashboard['recent_applications'] as $app) { $statusLabel=et_application_status_label($app['application_status']); ?>
                                                        <a href="../explore-job.php?jobid=<?php echo urlencode($app['job_id']); ?>"><div><strong><?php echo et_h($app['title']); ?></strong><span><?php echo et_h($app['company_name'] ?: 'Empresa no disponible'); ?> · <?php echo et_h(et_format_date($app['application_date'])); ?></span></div><em class="application-status-v32 <?php echo et_h(et_application_status_class($statusLabel)); ?>"><?php echo et_h($statusLabel); ?></em></a>
                                                    <?php } ?>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </section>

                                    <div class="admin-section-title profile-editor-title-v32">
                                        <h2>Editar perfil</h2>
										
										
									</div>
									
									<form class="post-form-wrapper" action="app/update-profile.php" method="POST" autocomplete="off">
								
											<div class="row gap-20">
											<?php require 'constants/check_reply.php'; ?>

                                                <div class="col-sm-12 profile-form-section-title-v3"><h3>Datos personales</h3><p>Información principal de tu perfil.</p></div>
												<div class="clear"></div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Nombres</label>
														<input name="fname" required type="text" class="form-control" value="<?php echo "$myfname"; ?>" placeholder="Ingresa tus nombres">
													</div>
													
												</div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Apellidos</label>
														<input name="lname" required type="text" class="form-control" value="<?php echo "$mylname"; ?>" placeholder="Ingresa tus apellidos">
													</div>
													
												</div>
												
												<div class="clear"></div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Fecha de nacimiento</label>
														<div class="row gap-5">
															<div class="col-xs-3 col-sm-3">
																<select name="date" required class="selectpicker form-control" data-live-search="false">
																	<option disabled value="">Día</option>
                                                                     <?php 
                                                                      $x = 1; 

                                                                      while($x <= 31) {
                                         
												                      if ($x < 10) {
														              $x = "0$x";
													                  print '<option '; if ($mydate == $x ) { print ' selected '; } print ' value="'.$x.'">'.$x.'</option>';
													                  }else{
													                  print '<option '; if ($mydate == $x ) { print ' selected '; } print ' value="'.$x.'">'.$x.'</option>';
													                  }
                                                                      $x++;
                                                                       } 
                                                                     ?>
																</select>
															</div>
															<div class="col-xs-5 col-sm-5">
																<select name="month" required class="selectpicker form-control" data-live-search="false">
                                                                     <?php 
                                                                      $x = 1; 

                                                                      while($x <= 12) {
                                         
												                      if ($x < 10) {
														              $x = "0$x";
													                  print '<option '; if ($mymonth == $x ) { print ' selected '; } print ' value="'.$x.'">'.$x.'</option>';
													                  }else{
													                  print '<option '; if ($mymonth == $x ) { print ' selected '; } print ' value="'.$x.'">'.$x.'</option>';
													                  }
                                                                      $x++;
                                                                       } 
                                                                     ?>
																</select>
															</div>
															<div class="col-xs-4 col-sm-4">
																<select name="year" class="selectpicker form-control" data-live-search="false">
													            <?php 
                                                                 $x = date('Y'); 
                                                                 $yr = 60;
													             $y2 = $x - $yr;
                                                                 while($x > $y2) {
                                         
													             print '<option '; if ($myyear == $x ) { print ' selected '; } print ' value="'.$x.'">'.$x.'</option>';
                                                                 $x = $x - 1;
                                                                  } 
                                                                  ?>
																</select>
															</div>
														</div>
													</div>
													
												</div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Correo electrónico</label>
														<input type="email" name="email" required class="form-control" value="<?php echo "$myemail"; ?>" placeholder="nombre@correo.com">
													</div>
													
												</div>
												
												<div class="clear"></div>

												<div class="col-sm-12 profile-form-section-title-v3"><h3>Formación y carrera</h3><p>Estos datos se muestran como resumen profesional.</p></div>
                                                <div class="form-group">
												
													<div class="col-sm-12">
														<label>Situación académica</label>
													</div>
													
													<div class="col-sm-6 col-md-4">
                                                    <input value="<?php echo "$myedu"; ?>" name="education" type="text" required class="form-control" placeholder="Ej.: Egresado/a, Graduado/a">
													</div>
													
													<div class="col-sm-6 col-md-4">
                                                        <label>Carrera / Título profesional</label>
														<input value="<?php echo "$mytitle"; ?>" name="title" required type="text" class="form-control mb-15" placeholder="Carrera o título profesional">
													</div>
														
												</div>
												
												<div class="clear"></div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Género</label>
														<select name="gender" required class="selectpicker show-tick form-control" data-live-search="false">
															<option disabled value="">Seleccionar</option>
															<option <?php if ($mygender == "Male") { print ' selected '; } ?> value="Male">Masculino</option>
															<option <?php if ($mygender == "Female") { print ' selected '; } ?>value="Female">Femenino</option>
														</select>
													</div>
													
												</div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Ciudad</label>
														<input name="city" required type="text" class="form-control" value="<?php echo "$mycity"; ?>">
													</div>
													
												</div>
												
												<div class="clear"></div>
												
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Calle</label>
														<input name="street" required type="text" class="form-control" value="<?php echo "$mystreet"; ?>">
													</div>
													
												</div>
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Código Postal</label>
														<input name="zip" required type="text" class="form-control" value="<?php echo "$myzip"; ?>">
													</div>
													
												</div>

												<div class="clear"></div>
												

												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>País</label>
														<select name="country" required class="selectpicker show-tick form-control" data-live-search="true">
															<option disabled value="">Seleccionar</option>
						                                   <?php
														   require '../constants/db_config.php';
														   try {
                                                           $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                                                           $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	
                                                           $stmt = $conn->prepare("SELECT * FROM tbl_countries ORDER BY country_name");
                                                           $stmt->execute();
                                                           $result = $stmt->fetchAll();
  
                                                           foreach($result as $row)
                                                           {
		                                                    ?> <option <?php if ($mycountry == $row['country_name']) { print ' selected '; } ?> value="<?php echo $row['country_name']; ?>"><?php echo $row['country_name']; ?></option> <?php
	 
	                                                        }

					  
	                                                       }catch(PDOException $e)
                                                           {

                                                           }
	
														   ?>
														</select>
													</div>
													
												</div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Teléfono</label>
														<input type="text" name="phone" required class="form-control" value="<?php echo "$myphone"; ?>">
													</div>
													
												</div>
												


												<div class="clear"></div>
												
												<div class="col-sm-12 col-md-12">
												
													<div class="form-group bootstrap3-wysihtml5-wrapper">
														<label>Sobre mí</label>
														<textarea name="about" class="bootstrap3-wysihtml5 form-control" placeholder="Ingresa tu descripción..." style="height: 200px;"><?php echo "$mydesc"; ?></textarea>
													</div>
													
												</div>
												
												<div class="clear"></div>

												<div class="col-sm-12 mt-10">
													<button type="submit" class="btn btn-primary">Guardar cambios</button>
													<button type="reset" class="btn btn-primary btn-inverse">Cancelar</button>
												</div>

											</div>
											
										</form><br>
										
										<form action="app/new-dp.php" method="POST" enctype="multipart/form-data">
										<div class="row gap-20">
										<div class="col-sm-12 col-md-12">
												
										<div class="form-group bootstrap3-wysihtml5-wrapper">
										<label>Mostrar Imagen</label>
										<input accept="image/*" type="file" name="image"  required >
										</div>		
										</div>
												
										<div class="clear"></div>

										<div class="col-sm-12 mt-10">
										<button type="submit" class="btn btn-primary">Actualizar</button>
										<?php 
										if ($myavatar == null) {

										}else{
										?><a onclick = "return confirm('¿Seguro que deseas eliminar la foto de perfil?')" class="btn btn-primary btn-inverse" href="app/drop-dp.php">Eliminar</a> <?php
										}
										?>
										</div>
										</div>
										</form>

										<br>
										<br>
									
								</div>

							</div>
							
						</div>

					</div>

				</div>
			
			</div>

			<?php include '../footer.php'; ?>
			
		</div>


	</div>

 
 
<div id="back-to-top">
   <a href="#"><i class="ion-ios-arrow-up"></i></a>
</div>


<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
<script type="text/javascript" src="../js/jquery-migrate-1.2.1.min.js"></script>
<script type="text/javascript" src="../bootstrap/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../js/bootstrap-modalmanager.js"></script>
<script type="text/javascript" src="../js/bootstrap-modal.js"></script>
<script type="text/javascript" src="../js/smoothscroll.js"></script>
<script type="text/javascript" src="../js/jquery.easing.1.3.js"></script>
<script type="text/javascript" src="../js/jquery.waypoints.min.js"></script>
<script type="text/javascript" src="../js/wow.min.js"></script>
<script type="text/javascript" src="../js/jquery.slicknav.min.js"></script>
<script type="text/javascript" src="../js/jquery.placeholder.min.js"></script>
<script type="text/javascript" src="../js/bootstrap-tokenfield.js"></script>
<script type="text/javascript" src="../js/typeahead.bundle.min.js"></script>
<script type="text/javascript" src="../js/bootstrap3-wysihtml5.min.js"></script>
<script type="text/javascript" src="../js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="../js/jquery-filestyle.min.js"></script>
<script type="text/javascript" src="../js/bootstrap-select.js"></script>
<script type="text/javascript" src="../js/ion.rangeSlider.min.js"></script>
<script type="text/javascript" src="../js/handlebars.min.js"></script>
<script type="text/javascript" src="../js/jquery.countimator.js"></script>
<script type="text/javascript" src="../js/jquery.countimator.wheel.js"></script>
<script type="text/javascript" src="../js/slick.min.js"></script>
<script type="text/javascript" src="../js/easy-ticker.js"></script>
<script type="text/javascript" src="../js/jquery.introLoader.min.js"></script>
<script type="text/javascript" src="../js/jquery.responsivegrid.js"></script>
<script type="text/javascript" src="../js/customs.js"></script>


</body>



</html>