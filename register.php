<!doctype html>
<html lang="es">
<?php
include 'constants/settings.php';
include 'constants/check-login.php';
$position = ($_GET['p'] ?? 'Employee') === 'Employer' ? 'Employer' : 'Employee';
$registrationOld = $_SESSION['registration_old'] ?? [];
$registrationError = $_SESSION['registration_error'] ?? '';
unset($_SESSION['registration_old'], $_SESSION['registration_error']);
?>
<head>
<meta charset="utf-8"><meta http-equiv="X-UA-Compatible" content="IE=edge"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registro | EmpleaTec</title>
<link rel="shortcut icon" href="images/LogoIntGris.png">
<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"><link href="css/main.css" rel="stylesheet"><link href="css/component.css" rel="stylesheet"><link rel="stylesheet" href="icons/font-awesome/css/font-awesome.min.css"><link rel="stylesheet" href="icons/ionicons/css/ionicons.css"><link href="css/style.css" rel="stylesheet">
</head>
<body class="not-transparent-header registration-page-v3"><div class="container-wrapper">
<header id="header"><nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function"><div class="container">
<div class="logo-wrapper"><div class="logo"><a href="./"><img src="images/LogoIntGris.png" alt="Instituto Nelson Torres"></a></div></div>
<div id="navbar" class="navbar-nav-wrapper navbar-arrow"><ul class="nav navbar-nav" id="responsive-menu"><li><a href="./">Inicio</a></li><li><a href="job-list.php">Vacantes</a></li><li><a href="employers.php">Empresas</a></li><li><a href="index.php#como-funciona">Cómo funciona</a></li><li><a href="contact.php">Contacto</a></li></ul></div>
<div class="nav-mini-wrapper"><ul class="nav-mini sign-in"><?php if($user_online){ ?><li><a href="logout.php">Cerrar sesión</a></li><li><a href="<?php echo htmlspecialchars($myrole,ENT_QUOTES,'UTF-8'); ?>/">Mi perfil</a></li><?php } else { ?><li><a class="nav-login-v3" href="login.php">Iniciar sesión</a></li><li><a class="nav-register-v3" href="register.php?p=Employee">Registrarse</a></li><?php } ?></ul></div>
</div><div id="slicknav-mobile"></div></nav></header>
<div class="main-wrapper bg-white"><div class="breadcrumb-wrapper"><div class="container"><ol class="breadcrumb-list"><li><a href="./">Inicio</a></li><li><span>Registrarse</span></li></ol></div></div>
<section class="registration-section-v3"><div class="container"><div class="registration-switch-v3"><a class="<?php echo $position==='Employee'?'active':''; ?>" href="register.php?p=Employee"><i class="fa fa-user"></i> Postulante</a><a class="<?php echo $position==='Employer'?'active':''; ?>" href="register.php?p=Employer"><i class="fa fa-building"></i> Empresa</a></div>
<?php if($registrationError!==''){ ?><div class="alert alert-warning registration-alert-v3"><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($registrationError,ENT_QUOTES,'UTF-8'); ?></div><?php } ?>
<div class="row"><div class="col-md-10 col-md-offset-1"><?php if($position==='Employer'){ include 'constants/draw-employer.php'; } else { include 'constants/draw-employee.php'; } ?></div></div></div></section>
<?php include 'footer.php'; ?></div></div>
<div id="back-to-top"><a href="#"><i class="ion-ios-arrow-up"></i></a></div>
<script src="js/jquery-1.11.3.min.js"></script><script src="js/jquery-migrate-1.2.1.min.js"></script><script src="bootstrap/js/bootstrap.min.js"></script><script src="js/jquery.slicknav.min.js"></script><script src="js/customs.js"></script>
<script>
(function(){
 var form=document.getElementById('registrationForm'), email=document.getElementById('registrationEmail'), msg=document.getElementById('emailAvailability'), submit=document.getElementById('registrationSubmit'), show=document.getElementById('showPasswords');
 if(show){show.addEventListener('change',function(){['password','confirmpassword'].forEach(function(id){var el=document.getElementById(id);if(el)el.type=show.checked?'text':'password';});});}
 function setEmailState(text,ok){ if(!msg)return; msg.textContent=text||''; msg.className='email-validation-message '+(ok===true?'is-ok':ok===false?'is-error':''); }
 function validateEmail(done){
  if(!email){done(true);return;} var value=email.value.trim().toLowerCase(); email.value=value;
  if(!value || !email.checkValidity()){setEmailState('Ingresa un correo electrónico válido.',false); done(false); return;}
  setEmailState('Comprobando correo…',null);
  fetch('app/check-email.php?email='+encodeURIComponent(value),{credentials:'same-origin'}).then(function(r){return r.json();}).then(function(data){setEmailState(data.message,!!data.available);done(!!data.available);}).catch(function(){setEmailState('No fue posible comprobar el correo ahora. El servidor lo validará al registrar.',null);done(true);});
 }
 if(email){email.addEventListener('blur',function(){validateEmail(function(){});});}
 if(form){form.addEventListener('submit',function(e){
  var p=document.getElementById('password'), c=document.getElementById('confirmpassword');
  if(p&&c&&p.value!==c.value){e.preventDefault();alert('Las contraseñas no coinciden.');c.focus();return;}
  e.preventDefault(); if(submit)submit.disabled=true; validateEmail(function(ok){if(!ok){if(submit)submit.disabled=false;email.focus();return;} form.submit();});
 });}
})();
</script>
</body></html>
