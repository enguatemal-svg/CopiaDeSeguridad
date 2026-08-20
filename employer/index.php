<!doctype html>
<html lang="es_ES">
<?php 
include '../constants/settings.php'; 
include 'constants/check-login.php';

if ($user_online == "true") {
if ($myrole == "employer") {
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

	<title>EmpleaTec - Perfil Empresa</title>
	<meta name="description" content="Bolsa de empleo institucional EmpleaTec" />
	<meta name="keywords" content="job, work, resume, applicants, application, employee, employer, hire, hiring, human resource management, hr, online job management, company, worker, career, recruiting, recruitment" />
	<meta name="author" content="DieDay Soft.">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<meta property="og:image" content="http://<?php echo "$actual_link"; ?>/images/banner.jpg" />
    <meta property="og:image:secure_url" content="https://<?php echo "$actual_link"; ?>/images/banner.jpg" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="og:image:width" content="500" />
    <meta property="og:image:height" content="300" />
    <meta property="og:image:alt" content="Empleos" />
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
							
								<a href="../" style="text-transform: uppercase;">Inicio</a>
								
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
							<li><a href="../logout.php">Cerrar sesión</a></li>
							<li><a href="./">Perfil</a></li>
						</ul>
					</div>
				
				</div>
				
				<div id="slicknav-mobile"></div>
				
			</nav>

			
		</header>

		<div class="main-wrapper">
		
			<div class="breadcrumb-wrapper">
			
				<div class="container">
				
					<ol class="breadcrumb-list booking-step">
						<li><a href="../">Empleos</a></li>
						<li><span>Perfil de empresa</span></li>
					</ol>
					
				</div>
				
			</div>

			
			<div class="admin-container-wrapper">

				<div class="container">
				
					<div class="GridLex-gap-15-wrappper">
					
						<div class="GridLex-grid-noGutter-equalHeight">
						
							<div class="GridLex-col-3_sm-4_xs-12">
							
								<div class="admin-sidebar">
										
										
									<div class="admin-user-item for-employer">
										
										<div class="image">
										<?php 
										if ($logo == null) {
										print '<center>Logo de la empresa</center>';
										}else{
										echo '<center><img alt="image" title="'.$compname.'" width="180" height="100" src="data:image/jpeg;base64,'.base64_encode($logo).'"/></center>';	
										}
										?><br>
										</div>
										
										<h4><?php echo et_h($compname); ?></h4>
										<div class="profile-progress-v3"><span>Perfil empresarial <?php echo (int)$employerDashboard['profile_pct']; ?>%</span><div><i style="width:<?php echo (int)$employerDashboard['profile_pct']; ?>%"></i></div></div>
										
									</div>
									
									<div class="admin-user-action text-center">
									
										<a href="post-job.php" class="btn btn-primary btn-sm btn-inverse">Publicar Empleo</a>
										
									</div>
									
									<ul class="admin-user-menu clearfix">
										<li  class="active">
											<a href="./"><i class="fa fa-user"></i> Perfil</a>
										</li>
										<li class="">
										<a href="change-password.php"><i class="fa fa-key"></i> Cambiar Contraseña</a>
										</li>
			
										<li>
											<a href="../company.php?ref=<?php echo "$myid"; ?>"><i class="fa fa-briefcase"></i> Descripción Empresa</a>
										</li>
										<li>
											<a href="my-jobs.php"><i class="fa fa-bookmark"></i> Mis vacantes</a>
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
                                        <?php if ($employerDashboard['error'] !== '') { ?>
                                            <div class="alert alert-warning system-message-v32"><i class="fa fa-exclamation-circle"></i><div><?php echo et_h($employerDashboard['error']); ?></div></div>
                                        <?php } ?>
                                        <div class="role-dashboard-heading-v32">
                                            <div>
                                                <span>Panel de empresa</span>
                                                <h2><?php echo et_h($compname); ?></h2>
                                                <p>Consulta tus vacantes, las postulaciones recibidas y el estado de tu perfil empresarial.</p>
                                            </div>
                                            <a class="btn btn-primary" href="post-job.php"><i class="fa fa-plus"></i> Publicar vacante</a>
                                        </div>

                                        <div class="role-stat-grid-v32">
                                            <article><i class="fa fa-building"></i><div><strong><?php echo (int)$employerDashboard['profile_pct']; ?>%</strong><span>Perfil completado</span></div></article>
                                            <article><i class="fa fa-briefcase"></i><div><strong><?php echo (int)$employerDashboard['jobs']; ?></strong><span>Vacantes publicadas</span></div></article>
                                            <article><i class="fa fa-inbox"></i><div><strong><?php echo (int)$employerDashboard['applications']; ?></strong><span>Postulaciones recibidas</span></div></article>
                                            <article><i class="fa fa-users"></i><div><strong><?php echo (int)$employerDashboard['unique_applicants']; ?></strong><span>Postulantes únicos</span></div></article>
                                        </div>

                                        <div class="row role-dashboard-columns-v32">
                                            <div class="col-md-7">
                                                <div class="dashboard-panel-v32">
                                                    <div class="dashboard-panel-title-v32"><div><span>Actividad reciente</span><h3>Últimos postulantes</h3></div><a href="my-jobs.php">Ver vacantes</a></div>
                                                    <?php if (!$employerDashboard['recent_applicants']) { ?>
                                                        <div class="empty-state-v32 compact"><i class="fa fa-users"></i><h4>Aún no recibes postulaciones</h4><p>Cuando una persona se postule a una de tus vacantes aparecerá aquí.</p><a class="btn btn-primary btn-sm" href="post-job.php">Publicar una vacante</a></div>
                                                    <?php } else { ?>
                                                        <div class="recent-applicants-v32">
                                                            <?php foreach ($employerDashboard['recent_applicants'] as $app) { $statusLabel=et_application_status_label($app['application_status']); ?>
                                                                <a href="view-applicants.php?jobid=<?php echo urlencode($app['job_id']); ?>">
                                                                    <div class="recent-applicant-avatar-v32"><?php if (!empty($app['avatar'])) { ?><img src="data:image/jpeg;base64,<?php echo base64_encode($app['avatar']); ?>" alt=""><?php } else { ?><i class="fa fa-user"></i><?php } ?></div>
                                                                    <div><strong><?php echo et_h(trim($app['first_name'].' '.$app['last_name'])); ?></strong><span><?php echo et_h(et_clean_value($app['career']) ?: 'Carrera no registrada'); ?></span><small><?php echo et_h($app['job_title']); ?> · <?php echo et_h(et_format_date($app['application_date'])); ?></small></div>
                                                                    <em class="application-status-v32 <?php echo et_h(et_application_status_class($statusLabel)); ?>"><?php echo et_h($statusLabel); ?></em>
                                                                </a>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="dashboard-panel-v32">
                                                    <div class="dashboard-panel-title-v32"><div><span>Perfil</span><h3>Información empresarial</h3></div><strong><?php echo (int)$employerDashboard['profile_pct']; ?>%</strong></div>
                                                    <div class="profile-big-progress-v32"><i style="width:<?php echo (int)$employerDashboard['profile_pct']; ?>%"></i></div>
                                                    <div class="profile-checklist-v32">
                                                        <?php foreach ($employerDashboard['profile_items'] as $item) { ?>
                                                            <a class="<?php echo $item['done'] ? 'done' : ''; ?>" href="<?php echo et_h($item['url']); ?>"><i class="fa <?php echo $item['done'] ? 'fa-check-circle' : 'fa-circle-o'; ?>"></i><span><?php echo et_h($item['label']); ?></span><?php if (!$item['done']) { ?><em>Completar</em><?php } ?></a>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="dashboard-panel-v32 dashboard-panel-wide-v32">
                                            <div class="dashboard-panel-title-v32"><div><span>Vacantes</span><h3>Mis publicaciones recientes</h3></div><a href="my-jobs.php">Administrar todas</a></div>
                                            <?php if (!$employerDashboard['recent_jobs']) { ?>
                                                <div class="empty-state-v32 compact horizontal"><i class="fa fa-briefcase"></i><div><h4>No has publicado vacantes</h4><p>Crea tu primera oferta laboral para comenzar a recibir postulaciones.</p></div><a class="btn btn-primary btn-sm" href="post-job.php">Publicar vacante</a></div>
                                            <?php } else { ?>
                                                <div class="company-jobs-summary-v32">
                                                    <?php foreach ($employerDashboard['recent_jobs'] as $job) { ?>
                                                        <a href="view-applicants.php?jobid=<?php echo urlencode($job['job_id']); ?>"><div><strong><?php echo et_h($job['title']); ?></strong><span><?php echo et_h(et_job_type_label($job['type'])); ?> · <?php echo et_h($job['city']); ?> · Cierre <?php echo et_h(et_format_date($job['closing_date'])); ?></span></div><em><b><?php echo (int)$job['applicant_count']; ?></b> postulante(s)</em></a>
                                                    <?php } ?>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </section>

                                    <div class="admin-section-title profile-editor-title-v32">
                                        <h2>Editar perfil de empresa</h2>
										
										
									</div>
									
									<form class="post-form-wrapper" action="app/update-profile.php" method="POST" autocomplete="off">
								
											<div class="row gap-20">
												<?php include 'constants/check_reply.php'; ?>
												<div class="clear"></div>
												
												<div class="col-sm-12 col-md-8">
												
													<div class="form-group">
														<label>Nombre de la empresa</label>
														<input name="company" placeholder="Ingresa el nombre de la empresa" type="text" class="form-control" value="<?php echo "$compname"; ?>" required>
													</div>
													
												</div>
												<div class="clear"></div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Año de establecimiento</label>
                                                    <input name="year" placeholder="Ej.: 2015" type="text" class="form-control" value="<?php echo "$esta"; ?>" required>
													</div>
													
												</div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Rubro</label>
                                                    <input class="form-control" placeholder="Ej.: Comercio, servicios, tecnología" name="type" required type="text" value="<?php echo "$mytitle"; ?>" required> 
													</div>
													
												</div>
												
												<div class="clear"></div>

												<div class="form-group">
													
													<div class="col-sm-6 col-md-4">
														<label>Número de colaboradores</label>
														<select name="people" required class="selectpicker show-tick form-control mb-15" data-live-search="false">
															<option <?php if ($mypeople == "1-10") { print ' selected '; } ?> value="1-10">1-10</option>
															<option <?php if ($mypeople == "11-100") { print ' selected '; } ?> value="11-100">11-100</option>
															<option <?php if ($mypeople == "200+") { print ' selected '; } ?> value="200+" >200+</option>
															<option <?php if ($mypeople == "300+") { print ' selected '; } ?> value="300+">300+</option>
															<option <?php if ($mypeople == "1000+") { print ' selected '; } ?>value="1000+">1000+ </option>
														</select>
													</div>

													<div class="col-sm-6 col-md-4">
														<label>Sitio web</label>
														<input type="text" class="form-control" value="<?php echo "$myweb"; ?>" name="web" placeholder="Ej.: www.empresa.com">
													</div>
														
												</div>
												
												<div class="clear"></div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Ciudad</label>
														<input name="city" required type="text" class="form-control" value="<?php echo "$city"; ?>" placeholder="Ingresa la ciudad">
													</div>
													
												</div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Calle</label>
														<input name="street" required type="text" class="form-control" value="<?php echo "$street"; ?>" placeholder="Ingresa la calle o dirección">
													</div>
													
												</div>
												
												<div class="clear"></div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Código Postal</label>
														<input name="zip" required type="text" class="form-control" value="<?php echo "$zip"; ?>" placeholder="Ingresa el código postal">
													</div>
													
												</div>
												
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
		                                                    ?> <option <?php if ($country == $row['country_name']) { print ' selected '; } ?> value="<?php echo $row['country_name']; ?>"><?php echo $row['country_name']; ?></option> <?php
	 
	                                                        }

					  
	                                                       }catch(PDOException $e)
                                                           {

                                                           }
	
														   ?>
														</select>
													</div>
													
												</div>

												<div class="clear"></div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Teléfono</label>
														<input type="text" name="phone" required class="form-control" value="<?php echo "$myphone"; ?>" placeholder="Ingresa tu phone">
													</div>
													
												</div>
												
												<div class="col-sm-6 col-md-4">
												
													<div class="form-group">
														<label>Correo Electrónico</label>
														<input type="email" name="email" required class="form-control" value="<?php echo "$mymail"; ?>" placeholder="Ingresa tu email">
													</div>
													
												</div>
												


												<div class="clear"></div>
												


												<div class="clear"></div>
												
												<div class="col-sm-12 col-md-12">
												
													<div class="form-group bootstrap3-wysihtml5-wrapper">
														<label>Historia de la empresa</label>
														<textarea name="background" class="bootstrap3-wysihtml5 form-control" placeholder="Ingresa historia de la empresa ..." style="height: 200px;"><?php echo "$desc"; ?></textarea>
													</div>
													
												</div>
												
												<div class="clear"></div>
												
												<div class="col-sm-12 col-md-12">
												
													<div class="form-group bootstrap3-wysihtml5-wrapper">
														<label>Servicios</label>
														<textarea name="services" class="bootstrap3-wysihtml5 form-control" placeholder="Ingresa servicios de la empresa ..." style="height: 200px;"><?php echo "$myserv"; ?></textarea>
													</div>
													
												</div>
												
												<div class="clear"></div>
												
												<div class="col-sm-12 col-md-12">
												
													<div class="form-group bootstrap3-wysihtml5-wrapper">
														<label>Experiencia</label>
														<textarea name="expertise" class="bootstrap3-wysihtml5 form-control" placeholder="Ingresa experiencia de la empresa ..." style="height: 200px;"><?php echo "$myex"; ?></textarea>
													</div>
													
												</div>
												
												<div class="clear"></div>

												<div class="col-sm-12 mt-10">
													<button type="submit" class="btn btn-primary">Guardar</button>
													<button type="reset" class="btn btn-warning">Cancelar</button>
												</div>

											</div>
											
										</form><br>
										
										<form action="app/new-dp.php" method="POST" enctype="multipart/form-data">
										<div class="row gap-20">
										<div class="col-sm-12 col-md-12">
												
										<div class="form-group bootstrap3-wysihtml5-wrapper">
										<label>Logo Empresa</label>
										<input accept="image/*" type="file" name="image"  required >
										</div>
													
										</div>
												
										<div class="clear"></div>

										<div class="col-sm-12 mt-10">
										<button type="submit" class="btn btn-primary">Actualizar</button>
										<?php 
										if ($logo == null) {

										}else{
										?><a onclick = "return confirm('¿Seguro que deseas eliminar el logo?')" class="btn btn-primary btn-inverse" href="app/drop-dp.php">Eliminar</a> <?php
										}
										?>
										</div>
										</div>
										</form>
									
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