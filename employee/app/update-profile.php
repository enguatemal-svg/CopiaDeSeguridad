<?php
require '../../constants/db_config.php';
require '../constants/check-login.php';
if (!$user_online || $myrole !== 'employee' || $_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../../login.php'); exit; }

$fname=ucwords(trim($_POST['fname']??'')); $lname=ucwords(trim($_POST['lname']??''));
$date=trim($_POST['date']??'-'); $month=trim($_POST['month']??'-'); $year=trim($_POST['year']??'-');
$email=strtolower(trim($_POST['email']??'')); $education=trim($_POST['education']??'-'); $title=trim($_POST['title']??'-');
$gender=trim($_POST['gender']??'-'); $city=ucwords(trim($_POST['city']??'-')); $street=ucwords(trim($_POST['street']??'-'));
$zip=trim($_POST['zip']??'-'); $country=trim($_POST['country']??'-'); $phone=trim($_POST['phone']??'-'); $about=trim($_POST['about']??'');
if ($fname==='' || $lname==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) { header('Location: ../?r=4568'); exit; }
try {
 $conn=new PDO("mysql:host={$servername};dbname={$dbname};charset=utf8mb4",$username,$password,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
 $check=$conn->prepare('SELECT member_no FROM tbl_users WHERE LOWER(TRIM(email))=:email AND member_no<>:id LIMIT 1');
 $check->execute([':email'=>$email,':id'=>$myid]);
 if($check->fetch()){header('Location: ../?r=0927');exit;}
 $stmt=$conn->prepare('UPDATE tbl_users SET first_name=:fname,last_name=:lname,gender=:gender,bdate=:bdate,bmonth=:bmonth,byear=:byear,email=:email,education=:education,title=:title,city=:city,street=:street,zip=:zip,country=:country,phone=:phone,about=:about WHERE member_no=:id AND role=\'employee\'');
 $stmt->execute([':fname'=>$fname,':lname'=>$lname,':gender'=>$gender,':bdate'=>$date,':bmonth'=>$month,':byear'=>$year,':email'=>$email,':education'=>$education,':title'=>$title,':city'=>$city,':street'=>$street,':zip'=>$zip,':country'=>$country,':phone'=>$phone,':about'=>$about,':id'=>$myid]);
 $_SESSION['myfname']=$fname;$_SESSION['mylname']=$lname;$_SESSION['myemail']=$email;$_SESSION['mydate']=$date;$_SESSION['mymonth']=$month;$_SESSION['myyear']=$year;$_SESSION['myphone']=$phone;$_SESSION['myedu']=$education;$_SESSION['mytitle']=$title;$_SESSION['mycity']=$city;$_SESSION['mystreet']=$street;$_SESSION['myzip']=$zip;$_SESSION['mycountry']=$country;$_SESSION['mydesc']=$about;$_SESSION['gender']=$gender;
 header('Location: ../?r=9837');exit;
} catch(PDOException $e){header('Location: ../?r=4568');exit;}
?>
