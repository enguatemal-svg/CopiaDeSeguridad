<?php
require 'constants/settings.php';
require 'constants/check-login.php';
require 'constants/db_config.php';
require_once 'constants/ui_helpers.php';
if (!$user_online) { header('Location: login.php'); exit; }
$viewerId=(string)($_SESSION['myid']??''); $target=trim($_GET['empid']??'');
if($target===''){header('Location: ./');exit;}
try{
 $conn=new PDO("mysql:host={$servername};dbname={$dbname};charset=utf8mb4",$username,$password,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
 $allowed=false;
 if($myrole==='admin'){$allowed=true;}
 elseif($myrole==='employee'){$allowed=hash_equals($viewerId,$target);}
 elseif($myrole==='employer'){
  $auth=$conn->prepare("SELECT 1 FROM tbl_job_applications a INNER JOIN tbl_jobs j ON j.job_id=a.job_id WHERE a.member_no=:employee AND j.company=:company LIMIT 1");
  $auth->execute([':employee'=>$target,':company'=>$viewerId]); $allowed=(bool)$auth->fetchColumn();
 }
 if(!$allowed){http_response_code(403);$denied=true;}else{$denied=false;}
 $person=null;$studies=[];$experience=[];$languages=[];
 if(!$denied){
  $s=$conn->prepare("SELECT * FROM tbl_users WHERE member_no=:id AND role='employee' LIMIT 1");$s->execute([':id'=>$target]);$person=$s->fetch();
  if(!$person){http_response_code(404);$denied=true;}
  else{
   $s=$conn->prepare('SELECT * FROM tbl_academic_qualification WHERE member_no=:id ORDER BY id DESC');$s->execute([':id'=>$target]);$studies=$s->fetchAll();
   $s=$conn->prepare('SELECT * FROM tbl_experience WHERE member_no=:id ORDER BY id DESC');$s->execute([':id'=>$target]);$experience=$s->fetchAll();
   $s=$conn->prepare('SELECT * FROM tbl_language WHERE member_no=:id ORDER BY id DESC');$s->execute([':id'=>$target]);$languages=$s->fetchAll();
  }
 }
}catch(PDOException $e){$denied=true;$person=null;}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta http-equiv="X-UA-Compatible" content="IE=edge"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Perfil de postulante | EmpleaTec</title><link rel="shortcut icon" href="images/LogoIntGris.png"><link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"><link rel="stylesheet" href="css/main.css"><link rel="stylesheet" href="css/component.css"><link rel="stylesheet" href="icons/font-awesome/css/font-awesome.min.css"><link rel="stylesheet" href="icons/ionicons/css/ionicons.css"><link rel="stylesheet" href="css/style.css"></head><body class="not-transparent-header"><div class="container-wrapper"><header id="header"><nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function"><div class="container"><div class="logo-wrapper"><div class="logo"><a href="./"><img src="images/LogoIntGris.png" alt="Instituto Nelson Torres"></a></div></div><div id="navbar" class="navbar-nav-wrapper navbar-arrow"><ul class="nav navbar-nav" id="responsive-menu"><li><a href="./">Inicio</a></li><li><a href="job-list.php">Vacantes</a></li><li><a href="employers.php">Empresas</a></li><li><a href="index.php#como-funciona">Cómo funciona</a></li><li><a href="contact.php">Contacto</a></li></ul></div><div class="nav-mini-wrapper"><ul class="nav-mini sign-in"><li><a href="logout.php">Cerrar sesión</a></li><li><a class="nav-register-v3" href="<?php echo et_h($myrole); ?>/"><?php echo $myrole==='admin'?'Administración':'Mi perfil'; ?></a></li></ul></div></div><div id="slicknav-mobile"></div></nav></header><div class="main-wrapper bg-white"><section class="profile-public-v3"><div class="container">
<?php if($denied){?><div class="access-denied-v3"><i class="fa fa-lock"></i><h1>Información restringida</h1><p>Este perfil solo puede ser consultado por el propio postulante, por el administrador o por una empresa cuando la persona se haya postulado a una de sus ofertas.</p><a class="btn btn-primary" href="<?php echo $myrole==='employer'?'employer/my-jobs.php':'employers.php'; ?>">Volver</a></div><?php }else{?>
<div class="profile-public-header-v3"><div class="profile-public-avatar-v3"><?php if(!empty($person['avatar'])){?><img src="data:image/jpeg;base64,<?php echo base64_encode($person['avatar']);?>" alt=""><?php }else{?><i class="fa fa-user"></i><?php }?></div><div><span>Postulante</span><h1><?php echo et_h(trim($person['first_name'].' '.$person['last_name']));?></h1><h3><?php echo et_h($person['title']&&$person['title']!=='-'?$person['title']:'Carrera no registrada');?></h3><p><i class="fa fa-map-marker"></i> <?php echo et_h(($person['city']&&$person['city']!=='-')?$person['city']:'Ubicación no registrada');?><?php if($person['country']&&$person['country']!=='-'){echo ', '.et_h($person['country']);}?></p></div></div>
<div class="row"><div class="col-md-8"><section class="profile-section-v3"><h2>Perfil profesional</h2><p><?php echo et_h(($person['about']&&trim($person['about'])!=='')?strip_tags($person['about']):'El postulante todavía no agregó una presentación.');?></p></section><section class="profile-section-v3"><h2>Educación</h2><?php if(!$studies){?><p>No hay estudios adicionales registrados.</p><?php }foreach($studies as $r){?><article class="profile-record-v3"><h3><?php echo et_h($r['course']);?></h3><strong><?php echo et_h($r['institution']);?></strong><p><?php echo et_h($r['level']);?> · <?php echo et_h($r['timeframe']);?></p></article><?php }?></section><section class="profile-section-v3"><h2>Experiencia laboral</h2><?php if(!$experience){?><p>No hay experiencia adicional registrada.</p><?php }foreach($experience as $r){?><article class="profile-record-v3"><h3><?php echo et_h($r['title']);?></h3><strong><?php echo et_h($r['institution']);?></strong><p><?php echo et_h($r['start_date'].' - '.$r['end_date']);?></p></article><?php }?></section></div><div class="col-md-4"><aside class="profile-contact-v3"><h2>Información principal</h2><dl><dt>Carrera / título</dt><dd><?php echo et_h($person['title']);?></dd><dt>Situación académica</dt><dd><?php echo et_h($person['education']);?></dd><dt>Correo</dt><dd><?php echo et_h($person['email']);?></dd><dt>Teléfono</dt><dd><?php echo et_h($person['phone']);?></dd></dl><h3>Idiomas</h3><?php if(!$languages){?><p>Sin idiomas registrados.</p><?php }foreach($languages as $r){?><p><strong><?php echo et_h($r['language']);?></strong></p><?php }?></aside></div></div>
<?php }?></div></section><?php include 'footer.php';?></div></div><script src="js/jquery-1.11.3.min.js"></script><script src="bootstrap/js/bootstrap.min.js"></script><script src="js/jquery.slicknav.min.js"></script><script src="js/customs.js"></script></body></html>
