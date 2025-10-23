<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->

<link rel="stylesheet" href="/usr/share/javascript/bootstrap4/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <link href="css/bootstrap.css" rel='stylesheet' type='text/css' /> 
 <link rel="stylesheet" href="/menucss/imagename.css" type='text/css' /> 
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" 🦓 - papa PAPA Menu - "));
</script>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<link rel="shortcut icon" href="Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="Images/papaicon.ico" type="image/x-icon">
<style>
body, html {
  font-family: Carlito, Helvetica, sans-serif;
  margin: 0px;
  padding: 0px;
  min-height: 100%;
  height: 100%;
  color: cyan;
  background-color: transparent;
}
.bg-img {
  /* The image used */
   background-image: url("/menu/uploads/June_2022.png"); 
/*   background-image: url("/menu/uploads/novembercoffee.jpg");  */
/*   background-image: url("/menu/uploads/novemberbethankful.jpg"); */
/*   background-image: url("/menu/uploads/novembermaketime.jpg"); */
/*   background-image: url("/menu/uploads/halloween-gif-animated-17.gif"); */
/*  background-image: url("/menu/uploads/FPYwsr1.webp"); */
/*  background-image: url("/menu/uploads/nov.jpg)"; */
/*  background-image: url("/menu/uploads/Namibia - 225.jpeg"); */
  background-repeat: no-repeat;
  background-attachment: fixed;
  /*background: rgba(0, 151, 19, 0.3);*/

  /* Control the height of the image */
  min-height: 489px;

  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
}
#footer {
  height: 50px; /* the footer's total height */
}

#footer-content {
    background:#CCB76C;
    padding: 1em 0;
    text-align: center;
    color: blue;
}

  .btn {
    transition: none;
  }
}
.btn:hover {
  color: #212529;
}
.btn-check:focus + .btn, .btn:focus {
  outline: 0;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
.btn:disabled, .btn.disabled, fieldset:disabled .btn {
  pointer-events: none;
  opacity: 0.65;
}

.btn-primary {
  color: #fff;
  background-color: #0d6efd;
  border-color: #0d6efd;
}
.btn-primary:hover {
  color: #fff;
  background-color: #0b5ed7;
  border-color: #0a58ca;
}
.btn-check:focus + .btn-primary, .btn-primary:focus {
  color: #fff;
  background-color: #0b5ed7;
  border-color: #0a58ca;
  box-shadow: 0 0 0 0.25rem rgba(49, 132, 253, 0.5);
}
.btn-check:checked + .btn-primary, .btn-check:active + .btn-primary, .btn-primary:active, .btn-primary.active, .show > .btn-primary.dropdown-toggle {
  color: #fff;
  background-color: #0a58ca;
  border-color: #0a53be;
}
.btn-check:checked + .btn-primary:focus, .btn-check:active + .btn-primary:focus, .btn-primary:active:focus, .btn-primary.active:focus, .show > .btn-primary.dropdown-toggle:focus {
  box-shadow: 0 0 0 0.25rem rgba(49, 132, 253, 0.5);
}
.btn-primary:disabled, .btn-primary.disabled {
  color: #fff;
  background-color: #0d6efd;
  border-color: #0d6efd;
}

.btn-secondary {
  color: #fff;
  background-color: #6c757d;
  border-color: #6c757d;
}
.btn-secondary:hover {
  color: #fff;
  background-color: #5c636a;
  border-color: #565e64;
}
.btn-check:focus + .btn-secondary, .btn-secondary:focus {
  color: #fff;
  background-color: #5c636a;
  border-color: #565e64;
  box-shadow: 0 0 0 0.25rem rgba(130, 138, 145, 0.5);
}
.btn-check:checked + .btn-secondary, .btn-check:active + .btn-secondary, .btn-secondary:active, .btn-secondary.active, .show > .btn-secondary.dropdown-toggle {
  color: #fff;
  background-color: #565e64;
  border-color: #51585e;
}
.btn-check:checked + .btn-secondary:focus, .btn-check:active + .btn-secondary:focus, .btn-secondary:active:focus, .btn-secondary.active:focus, .show > .btn-secondary.dropdown-toggle:focus {
  box-shadow: 0 0 0 0.25rem rgba(130, 138, 145, 0.5);
}
.btn-secondary:disabled, .btn-secondary.disabled {
  color: #fff;
  background-color: #6c757d;
  border-color: #6c757d;
}

.btn-success {
  color: #fff;
  background-color: #198754;
  border-color: #198754;
}
.btn-success:hover {
  color: #fff;
  background-color: #157347;
  border-color: #146c43;
}
.btn-check:focus + .btn-success, .btn-success:focus {
  color: #fff;
  background-color: #157347;
  border-color: #146c43;
  box-shadow: 0 0 0 0.25rem rgba(60, 153, 110, 0.5);
}
.btn-check:checked + .btn-success, .btn-check:active + .btn-success, .btn-success:active, .btn-success.active, .show > .btn-success.dropdown-toggle {
  color: #fff;
  background-color: #146c43;
  border-color: #13653f;
}
.btn-check:checked + .btn-success:focus, .btn-check:active + .btn-success:focus, .btn-success:active:focus, .btn-success.active:focus, .show > .btn-success.dropdown-toggle:focus {
  box-shadow: 0 0 0 0.25rem rgba(60, 153, 110, 0.5);
}
.btn-success:disabled, .btn-success.disabled {
  color: #fff;
  background-color: #198754;
  border-color: #198754;
}

.btn-info {
  color: #000;
  background-color: #0dcaf0;
  border-color: #0dcaf0;
}
.btn-info:hover {
  color: #000;
  background-color: #31d2f2;
  border-color: #25cff2;
}
.btn-check:focus + .btn-info, .btn-info:focus {
  color: #000;
  background-color: #31d2f2;
  border-color: #25cff2;
  box-shadow: 0 0 0 0.25rem rgba(11, 172, 204, 0.5);
}
.btn-check:checked + .btn-info, .btn-check:active + .btn-info, .btn-info:active, .btn-info.active, .show > .btn-info.dropdown-toggle {
  color: #000;
  background-color: #3dd5f3;
  border-color: #25cff2;
}
.btn-check:checked + .btn-info:focus, .btn-check:active + .btn-info:focus, .btn-info:active:focus, .btn-info.active:focus, .show > .btn-info.dropdown-toggle:focus {
  box-shadow: 0 0 0 0.25rem rgba(11, 172, 204, 0.5);
}
.btn-info:disabled, .btn-info.disabled {
  color: #000;
  background-color: #0dcaf0;
  border-color: #0dcaf0;
}

.btn-warning {
  color: #000;
  background-color: #ffc107;
  border-color: #ffc107;
}
.btn-warning:hover {
  color: #000;
  background-color: #ffca2c;
  border-color: #ffc720;
}
.btn-check:focus + .btn-warning, .btn-warning:focus {
  color: #000;
  background-color: #ffca2c;
  border-color: #ffc720;
  box-shadow: 0 0 0 0.25rem rgba(217, 164, 6, 0.5);
}
.btn-check:checked + .btn-warning, .btn-check:active + .btn-warning, .btn-warning:active, .btn-warning.active, .show > .btn-warning.dropdown-toggle {
  color: #000;
  background-color: #ffcd39;
  border-color: #ffc720;
}
.btn-check:checked + .btn-warning:focus, .btn-check:active + .btn-warning:focus, .btn-warning:active:focus, .btn-warning.active:focus, .show > .btn-warning.dropdown-toggle:focus {
  box-shadow: 0 0 0 0.25rem rgba(217, 164, 6, 0.5);
}
.btn-warning:disabled, .btn-warning.disabled {
  color: #000;
  background-color: #ffc107;
  border-color: #ffc107;
}

.btn-danger {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}
.btn-danger:hover {
  color: #fff;
  background-color: #bb2d3b;
  border-color: #b02a37;
}
.btn-check:focus + .btn-danger, .btn-danger:focus {
  color: #fff;
  background-color: #bb2d3b;
  border-color: #b02a37;
  box-shadow: 0 0 0 0.25rem rgba(225, 83, 97, 0.5);
}
.btn-check:checked + .btn-danger, .btn-check:active + .btn-danger, .btn-danger:active, .btn-danger.active, .show > .btn-danger.dropdown-toggle {
  color: #fff;
  background-color: #b02a37;
  border-color: #a52834;
}
.btn-check:checked + .btn-danger:focus, .btn-check:active + .btn-danger:focus, .btn-danger:active:focus, .btn-danger.active:focus, .show > .btn-danger.dropdown-toggle:focus {
  box-shadow: 0 0 0 0.25rem rgba(225, 83, 97, 0.5);
}
.btn-danger:disabled, .btn-danger.disabled {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}

.btn-light {
  color: #000;
  background-color: #f8f9fa;
  border-color: #f8f9fa;
}
.btn-light:hover {
  color: #000;
  background-color: #f9fafb;
  border-color: #f9fafb;
}
.btn-check:focus + .btn-light, .btn-light:focus {
  color: #000;
  background-color: #f9fafb;
  border-color: #f9fafb;
  box-shadow: 0 0 0 0.25rem rgba(211, 212, 213, 0.5);
}
.btn-check:checked + .btn-light, .btn-check:active + .btn-light, .btn-light:active, .btn-light.active, .show > .btn-light.dropdown-toggle {
  color: #000;
  background-color: #f9fafb;
  border-color: #f9fafb;
}
.btn-check:checked + .btn-light:focus, .btn-check:active + .btn-light:focus, .btn-light:active:focus, .btn-light.active:focus, .show > .btn-light.dropdown-toggle:focus {
  box-shadow: 0 0 0 0.25rem rgba(211, 212, 213, 0.5);
}
.btn-light:disabled, .btn-light.disabled {
  color: #000;
  background-color: #f8f9fa;
  border-color: #f8f9fa;
}

.btn-dark {
  color: #fff;
  background-color: #212529;
  border-color: #212529;
}
.btn-dark:hover {
  color: #fff;
  background-color: #1c1f23;
  border-color: #1a1e21;
}
.btn-check:focus + .btn-dark, .btn-dark:focus {
  color: #fff;
  background-color: #1c1f23;
  border-color: #1a1e21;
  box-shadow: 0 0 0 0.25rem rgba(66, 70, 73, 0.5);
}
.btn-check:checked + .btn-dark, .btn-check:active + .btn-dark, .btn-dark:active, .btn-dark.active, .show > .btn-dark.dropdown-toggle {
  color: #fff;
  background-color: #1a1e21;
  border-color: #191c1f;
}
.btn-check:checked + .btn-dark:focus, .btn-check:active + .btn-dark:focus, .btn-dark:active:focus, .btn-dark.active:focus, .show > .btn-dark.dropdown-toggle:focus {
  box-shadow: 0 0 0 0.25rem rgba(66, 70, 73, 0.5);
}
.btn-dark:disabled, .btn-dark.disabled {
  color: #fff;
  background-color: #212529;
  border-color: #212529;
}

.btn-outline-primary {
  color: #0d6efd;
  border-color: #0d6efd;
}
.btn-outline-primary:hover {
  color: #fff;
  background-color: #0d6efd;
  border-color: #0d6efd;
}
.btn-check:focus + .btn-outline-primary, .btn-outline-primary:focus {
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.5);
}
.btn-check:checked + .btn-outline-primary, .btn-check:active + .btn-outline-primary, .btn-outline-primary:active, .btn-outline-primary.active, .btn-outline-primary.dropdown-toggle.show {
  color: #fff;
  background-color: #0d6efd;
  border-color: #0d6efd;
}
.btn-check:checked + .btn-outline-primary:focus, .btn-check:active + .btn-outline-primary:focus, .btn-outline-primary:active:focus, .btn-outline-primary.active:focus, .btn-outline-primary.dropdown-toggle.show:focus {
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.5);
}
.btn-outline-primary:disabled, .btn-outline-primary.disabled {
  color: #0d6efd;
  background-color: transparent;
}

.btn-outline-secondary {
  color: #6c757d;
  border-color: #6c757d;
}
.btn-outline-secondary:hover {
  color: #fff;
  background-color: #6c757d;
  border-color: #6c757d;
}
.btn-check:focus + .btn-outline-secondary, .btn-outline-secondary:focus {
  box-shadow: 0 0 0 0.25rem rgba(108, 117, 125, 0.5);
}
.btn-check:checked + .btn-outline-secondary, .btn-check:active + .btn-outline-secondary, .btn-outline-secondary:active, .btn-outline-secondary.active, .btn-outline-secondary.dropdown-toggle.show {
  color: #fff;
  background-color: #6c757d;
  border-color: #6c757d;
}
.btn-check:checked + .btn-outline-secondary:focus, .btn-check:active + .btn-outline-secondary:focus, .btn-outline-secondary:active:focus, .btn-outline-secondary.active:focus, .btn-outline-secondary.dropdown-toggle.show:focus {
  box-shadow: 0 0 0 0.25rem rgba(108, 117, 125, 0.5);
}
.btn-outline-secondary:disabled, .btn-outline-secondary.disabled {
  color: #6c757d;
  background-color: transparent;
}

.btn-outline-success {
  color: #198754;
  border-color: #198754;
}
.btn-outline-success:hover {
  color: #fff;
  background-color: #198754;
  border-color: #198754;
}
.btn-check:focus + .btn-outline-success, .btn-outline-success:focus {
  box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.5);
}
.btn-check:checked + .btn-outline-success, .btn-check:active + .btn-outline-success, .btn-outline-success:active, .btn-outline-success.active, .btn-outline-success.dropdown-toggle.show {
  color: #fff;
  background-color: #198754;
  border-color: #198754;
}
.btn-check:checked + .btn-outline-success:focus, .btn-check:active + .btn-outline-success:focus, .btn-outline-success:active:focus, .btn-outline-success.active:focus, .btn-outline-success.dropdown-toggle.show:focus {
  box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.5);
}
.btn-outline-success:disabled, .btn-outline-success.disabled {
  color: #198754;
  background-color: transparent;
}

.btn-outline-info {
  color: #0dcaf0;
  border-color: #0dcaf0;
}
.btn-outline-info:hover {
  color: #000;
  background-color: #0dcaf0;
  border-color: #0dcaf0;
}
.btn-check:focus + .btn-outline-info, .btn-outline-info:focus {
  box-shadow: 0 0 0 0.25rem rgba(13, 202, 240, 0.5);
}
.btn-check:checked + .btn-outline-info, .btn-check:active + .btn-outline-info, .btn-outline-info:active, .btn-outline-info.active, .btn-outline-info.dropdown-toggle.show {
  color: #000;
  background-color: #0dcaf0;
  border-color: #0dcaf0;
}
.btn-check:checked + .btn-outline-info:focus, .btn-check:active + .btn-outline-info:focus, .btn-outline-info:active:focus, .btn-outline-info.active:focus, .btn-outline-info.dropdown-toggle.show:focus {
  box-shadow: 0 0 0 0.25rem rgba(13, 202, 240, 0.5);
}
.btn-outline-info:disabled, .btn-outline-info.disabled {
  color: #0dcaf0;
  background-color: transparent;
}

.btn-outline-warning {
  color: #ffc107;
  border-color: #ffc107;
}
.btn-outline-warning:hover {
  color: #000;
  background-color: #ffc107;
  border-color: #ffc107;
}
.btn-check:focus + .btn-outline-warning, .btn-outline-warning:focus {
  box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.5);
}
.btn-check:checked + .btn-outline-warning, .btn-check:active + .btn-outline-warning, .btn-outline-warning:active, .btn-outline-warning.active, .btn-outline-warning.dropdown-toggle.show {
  color: #000;
  background-color: #ffc107;
  border-color: #ffc107;
}
.btn-check:checked + .btn-outline-warning:focus, .btn-check:active + .btn-outline-warning:focus, .btn-outline-warning:active:focus, .btn-outline-warning.active:focus, .btn-outline-warning.dropdown-toggle.show:focus {
  box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.5);
}
.btn-outline-warning:disabled, .btn-outline-warning.disabled {
  color: #ffc107;
  background-color: transparent;
}

.btn-outline-danger {
  color: #dc3545;
  border-color: #dc3545;
}
.btn-outline-danger:hover {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}
.btn-check:focus + .btn-outline-danger, .btn-outline-danger:focus {
  box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.5);
}
.btn-check:checked + .btn-outline-danger, .btn-check:active + .btn-outline-danger, .btn-outline-danger:active, .btn-outline-danger.active, .btn-outline-danger.dropdown-toggle.show {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}
.btn-check:checked + .btn-outline-danger:focus, .btn-check:active + .btn-outline-danger:focus, .btn-outline-danger:active:focus, .btn-outline-danger.active:focus, .btn-outline-danger.dropdown-toggle.show:focus {
  box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.5);
}
.btn-outline-danger:disabled, .btn-outline-danger.disabled {
  color: #dc3545;
  background-color: transparent;
}

.btn-outline-light {
  color: #f8f9fa;
  border-color: #f8f9fa;
}
.btn-outline-light:hover {
  color: #000;
  background-color: #f8f9fa;
  border-color: #f8f9fa;
}
.btn-check:focus + .btn-outline-light, .btn-outline-light:focus {
  box-shadow: 0 0 0 0.25rem rgba(248, 249, 250, 0.5);
}
.btn-check:checked + .btn-outline-light, .btn-check:active + .btn-outline-light, .btn-outline-light:active, .btn-outline-light.active, .btn-outline-light.dropdown-toggle.show {
  color: #000;
  background-color: #f8f9fa;
  border-color: #f8f9fa;
}
.btn-check:checked + .btn-outline-light:focus, .btn-check:active + .btn-outline-light:focus, .btn-outline-light:active:focus, .btn-outline-light.active:focus, .btn-outline-light.dropdown-toggle.show:focus {
  box-shadow: 0 0 0 0.25rem rgba(248, 249, 250, 0.5);
}
.btn-outline-light:disabled, .btn-outline-light.disabled {
  color: #f8f9fa;
  background-color: transparent;
}

.btn-outline-dark {
  color: #212529;
  border-color: #212529;
}
.btn-outline-dark:hover {
  color: #fff;
  background-color: #212529;
  border-color: #212529;
}
.btn-check:focus + .btn-outline-dark, .btn-outline-dark:focus {
  box-shadow: 0 0 0 0.25rem rgba(33, 37, 41, 0.5);
}
.btn-check:checked + .btn-outline-dark, .btn-check:active + .btn-outline-dark, .btn-outline-dark:active, .btn-outline-dark.active, .btn-outline-dark.dropdown-toggle.show {
  color: #fff;
  background-color: #212529;
  border-color: #212529;
}
.btn-check:checked + .btn-outline-dark:focus, .btn-check:active + .btn-outline-dark:focus, .btn-outline-dark:active:focus, .btn-outline-dark.active:focus, .btn-outline-dark.dropdown-toggle.show:focus {
  box-shadow: 0 0 0 0.25rem rgba(33, 37, 41, 0.5);
}
.btn-outline-dark:disabled, .btn-outline-dark.disabled {
  color: #212529;
  background-color: transparent;
}

.btn-link {
  font-weight: 400;
  color: #0d6efd;
  text-decoration: underline;
}
.btn-link:hover {
  color: #0a58ca;
}
.btn-link:disabled, .btn-link.disabled {
  color: #6c757d;
}

.btn-lg, .btn-group-lg > .btn {
  padding: 0.5rem 1rem;
  font-size: 1.25rem;
  border-radius: 0.3rem;
}

.btn-sm, .btn-group-sm > .btn {
  padding: 0.25rem 0.5rem;
  font-size: 0.875rem;
  border-radius: 0.2rem;
}

.fade {
  transition: opacity 0.15s linear;
}
</style>

</head>
<body>
<?php
$operator=$_SESSION["id"];
  	if (isset($_SESSION['breadcrumb'])):

				unset($_SESSION['breadcrumb']);
				$_SESSION['breadcrumb'] = ' /papa/call_papa_menu.php';

	endif;
 include('mysqli_connect.php');
$sql="SELECT `ID`, `Status` from `Counsellors` where `Counsellors`.`ID`  = $operator"; 
		$result = mysqli_query($db,$sql);
$swstatus = $result->fetch_array()['Status'] ?? '';
//echo $swstatus;

$sql="SELECT count(Res_ID) as letter FROM papa.Residents
where isnull(D_Date)
and Clr_ID = $operator"; 
		$result = mysqli_query($db,$sql);
$letter = $result->fetch_array()['letter'] ?? '';
//echo $letter;
	 ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#">Menu</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="#"><b>Home </b><span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarPrinting" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Printing <i class="fas fa-print"  aria-hidden="true" style="color:lightblue;"></i>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarPrinting">
          <a class="dropdown-item" href="/papa/Clr_Res_sheet.php">Counsellor List  <i class="fas fa-columns" style="color:black;"></i></a>
          <a class="dropdown-item" href="/papa/Stepwork_list.php">Stepwork Ad-Hoc <i>(on your own head)</i>  📝 </a>
          <a class="dropdown-item" href="/papa/php_pages/evacuationplans.php">Evacuation Plans 🧟<i aria-hidden="true" style="color:red;"></i></a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarITP" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          ITP <i class="fas fa-barcode"  aria-hidden="true" style="color:white;"></i>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarITP">
    		<?php if ($swstatus == 10 or $operator == 1 or $operator == 11): ?> 
          <a class="dropdown-item"
           href="/Social_Worker/Social_Worker_Intake_Assess.php"><b>Social Worker Intake Assessment </b> 🆕 </i></a>
       		<?php endif ?>
          <a class="dropdown-item"
       	href="/enquiry/process_notes_weekly.php">Process Notes <i>(Counsellor)</i>  <i class="fas fa-book" style="color:brown;"></i>
          <a class="dropdown-item" href="/enquiry/timeframe.php?clr=<?php echo $operator?>">Resident Timeframe 📅 </a>
 	<?php if ($operator == 1 or $operator == 2 or $operator == 5 or $operator == 10 or $operator == 22):?>
 	  <a class="dropdown-item" href="/enquiry/monthly_progress_sw.php"><b>Monthly Progress Assessment</b>  <i>(SW) </i><i class="fas fa-calendar" style="color:yellow;"></i></a>
       		<?php endif ?>
          <a class="dropdown-item" href="/enquiry/monthly_progress_clr.php">Monthly Progress Assessment  <i>(Counsellor) </i><i class="fas fa-calendar" style="color:yellow;"></i></a>
          <a class="dropdown-item" href="/Goals/Goals.php">Treatment Goals 🥅 </a>
	<?php if ($operator == 1 or $operator == 2 or $operator == 5 or $operator == 10 or $operator == 22):?>
          <a class="dropdown-item" href="/Goals/Overview.php"><b>Monthly Overview</b> 🔍 </a>
       		<?php endif ?>
          <a class="dropdown-item" href="/enquiry/res_sponsor_calls.php">Sponsor Calls 📞 </a>
          </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarCase" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Case Management <i class="fas fa-suitcase" style="color:blue;"></i>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarCase">
          <a class="dropdown-item"
           href="/Clr_Res/Clr_Res_Allocation.php">Counsellor Allocation <i class="fas fa-magnet" style="color:orange;"></i></a>
          <a class="dropdown-item" href="/Stepwork/call_Stepwork.php">Stepwork  <i class="fas fa-book" style="color:brown;"></i></a>
 	<?php if ($swstatus == 10 or $operator == 1):?>
 	  <a class="dropdown-item" href="/enquiry/pnote_header.php"><b>Process Notes Status</b> <i>(Social Worker) 🌀</i></a>
 	  <a class="dropdown-item" href="/enquiry/social_monthly_assessment.php"><b>Social Monthly Assessment Interview</b> <i class="fas fa-info-circle" style="color:brown;"></i></a>
 	  <a class="dropdown-item" href="/enquiry/process_notes_sw.php"><b>Monthly Assessment</b> <i>(Social Worker)</i>  <i class="fas fa-book" style="color:brown;"></i></a>
 	  <a class="dropdown-item" href="/enquiry/passessment_header.php"><b>Monthly Progress Assessment</b> <i>(Social Worker) 🌀</i></a>
       		<?php endif ?>
          <a class="dropdown-item" href="/Rooms/index_mainhouse.php">Room Allocation 📍</a>
	<?php if ($swstatus == 10 or $swstatus == 12 or $operator == 1):?>
          <a class="dropdown-item" href="/CaseFiling/Amend_Res_Details.php"><b>Patient Data Modification</b> <i class="fas fa-exchange-alt"  aria-hidden="true" style="color:red;"></i></a>
       		<?php endif ?>
          <a class="dropdown-item" href="http://192.168.0.27/Clr_Res/case_adjust/index.php">File Reviews <i class="fas fa-eye"  aria-hidden="true" style="color:blue;"></i></a>
          </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarEnq" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Enquiries & Admissions
      <i class="fas fa-qquestion" style="color:lightgreen;"></i>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarEnq">
          <a class="dropdown-item"
           href="/enquiry/index.php">Enquiries  <i class="fas fa-question" style="color:blue;"></i></a>
          <a class="dropdown-item" href="/enquiry/sig_ssm.php">Signatures  <i class="fas fa-signature" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/enquiry/get_photo.php">Images  📸 </a>
 	  <a class="dropdown-item" href="/enquiry/application.php">Applications  <i class="fas fa-couch" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/enquiry/agreement.php">Admission Agreement  <i class="fas fa-handshake" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/enquiry/checklist.php">Checklist  <i class="fas fa-user-check" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/enquiry/contact.php">Contact Information  <i class="fas fa-address-book" style="color:coral;"></i></a>
 	  <a class="dropdown-item" href="/enquiry/Code_of_Conduct.php">Code of Conduct  <i class="fas fa-book-reader" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/Enqadd/Select_Enquiry.php">Admissions - Conversion  <i class="fas fa-magic" style="color:green;"></i></a>
 	  <a class="dropdown-item" href="/enquiry/safekeeping.php">Safekeeping Register  <i class="fas fa-user-lock" style="color:green;"></i></a>
          <div class="dropdown-divider"></div>
	<?php if ($swstatus == 12 or $operator == 1):?>
          <a class="dropdown-item" href="/Res_D_Date/dd3/Depart_Select_Res.php"><b>Medical Departures</b> 🚑 </a>
       		<?php endif ?>

	<?php if ($swstatus == 9 or $operator == 1):?>
          <a class="dropdown-item" href="/Res_D_Date/Counsellor_Depart_Res.php"><b>Counsellor Departures</b> 🏁 </a>
       		<?php endif ?>

	<?php if ($swstatus == 10 or $operator == 1):?>
          <a class="dropdown-item" href="/Res_D_Date/Counsellor_Depart_Res.php"><b>Counsellor Departures</b> 🏁 </a>
          <a class="dropdown-item" href="/Res_D_Date/Depart_Record_Res.php"><b>Social Worker Departures</b> 🌀 </a>
       		<?php endif ?>
      </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarConsent" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Consent Forms
      <i class="fas fa-check-double" style="color:salmon;"></i>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarConsent">
          <a class="dropdown-item"
           href="/enquiry/consent_release.php">Consent to Release  <i class="fas fa-bullhorn" style="color:green;"></i></a>
          <a class="dropdown-item" href="/enquiry/consent_fb.php">Consent - <i>Facebook</i>  <i class="fab fa-facebook-f" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/enquiry/activity.php">Consent - <i>Activities</i>  <i class="fas fa-mountain" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/enquiry/Visits.php">Visitation Contract  <i class="fas fa-luggage-cart" style="color:blue;"></i></a>
          </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarMedical" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Medical
      <i class="fas fa-ambulance" style="color:red;"></i>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarMedical">
          <a class="dropdown-item"
           href="/Medical/Med_Comp_Intake_Assess.php">Comprehensive Intake Assessment 📊 </a>
          <a class="dropdown-item" href="/Medical/Medical_Daily_Nurse.php">Daily Nurse Interaction <i class="fas fa-user-nurse" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/Medical/Weekly_Medical_Assess.php">Weekly Medical Assessment 💊 </a>
 	  <a class="dropdown-item" href="/Medical/Weekly_Chronic_Medication.php">Weekly Chronic Med Issues <i class="fas fa-prescription" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/Medical/Monthly_Medical_PRN.php">Monthly PRN Issues <i class="fas fa-clinic-medical" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/Medical/Monthly_Medical_Assess.php">Monthly Medical Assessment <i class="fas fa-balance-scale" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/Medical/Medical_Intervention.php">Medical Intervention Record 🛑 </a>
 	  <a class="dropdown-item" href="/Medical/Medical_Incident_Report.php">Medical Incident Report 🆘 </a>
 	  <a class="dropdown-item" href="/Medical/Resident_Consumables.php">Resident Consumables 📦 </a>
          <div class="dropdown-divider"></div>
 	  <a class="dropdown-item" href="/ICD10/index.php">ICD10 - Codings <i class="fas fa-code" style="color:purple;"></i></a>
          </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarLogistics" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Logistics
      <i class="fas fa-tools" style="color:green;"></i>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarLogistics">
          <a class="dropdown-item"
           href="/checklists/checkchoose.php">Vehicle Checklists <i class="fas fa-truck"  aria-hidden="true" style="color:blue;"></i></a>
          <a class="dropdown-item" href="/Evacuation/regeslect.php">Fire Drills 🔥 </a>
 	  <a class="dropdown-item" href="http://192.168.0.47:8069">Inventory 💰 </a>
          </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarLogs" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Logs
      <i class="fas fa-scroll" style="color:brown;"></i>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarLogs">
          <a class="dropdown-item"
           href="/papa/php_pages/Res_A_Date.php">Residents by Admission  📑 </a>
          <a class="dropdown-item" href="/enquiry/sort.php">Sponsor/Resident List  📑 </a>
 	  <a class="dropdown-item" href="/papa/php_pages/ContactList.php">Resident Contact List  📑 </a>
 	  <a class="dropdown-item" href="/Night_Log/nightRegselect.php">House Check   💤 </a>
 	  <a class="dropdown-item" href="/Night_Log/night_report.php">Night Log  💡 </a>
 	  <a class="dropdown-item" href="/enquiry/incident.php">Incident Report  <i class="fas fa-band-aid" style="color:salmon;"></i></a>
          </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarMedia" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Media 📸
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarMedia">
          <a class="dropdown-item"
           href="/gallery/index.php">Photo & Video Gallery  <i class="fas fa-video" style="color:blue;"></i></a>
          <a class="dropdown-item" href="/Player/index.html">Music Player <i class="fas fa-music" style="color:blue;"></i></a>
 	  <a class="dropdown-item" href="/enquiry/telegram_ad_hoc.php">Send Telegram Message 📡 </a>
          </div>
      </li>
    </ul>
  </div>
</nav>
 <div class="bg-img">
 
 
<img src="Images/Banner.jpg" style="width:100%;">
<h1>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Welcome to the Paperless 🚯 Patient Administration Menu.</h1>
    <p>
      		<?php if ($operator == 1): ?>
        <a href="/papa/client.php?function=edit" class="btn btn-primary"> 🔐 System Settings</a>
      			<?php endif ?>

        <a href="/papa/login/reset-password.php" class="btn btn-info"> 🔐 Your Account Settings</a>
        <a href="/papa/login/logout.php" class="btn btn-danger"> 🏁 Sign Out of Your Account</a>
    </p>
<container>
 <table>
<div class='content'>
		<div class='photo'>
			<div class='image'><a href="/papa/call_Resident_cabinet.php"><img title="Filing Cabinets" src="/papa/Images/cabinet.gif" alt="Filing Cabinets" width='125' height='75'></a></div>
			<div class='photo-name'>Filing Cabinets</div>
		</div>
</div>
		</table>

<!--		<hr  id="dash"> -->
		<h3 class="animated wow fadeInDown animated" data-wow-duration="1200ms" data-wow-delay="500ms" style="color:brown;"><u>DASHBOARD</u></h3>
		<div class="team-info">
					<div class="col-md-6 team-grids wow fadeInLeft animated" data-wow-delay=".5s">


<iframe src="http://192.168.0.27/papa/resbargraph.html" title="Resident Count" width="650" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>
<!-- </div> -->

</div>

<iframe src="http://192.168.0.27/papa/clrbargraph.html" title="Resident Count" width="650" height="350" frameborder="0" style="border:0" allowfullscreen></iframe></div>
<!-- </div> -->

<!--</div>

</div>

</div>-->
<footer id="footer">
<?php include('footer.php'); ?>
</footer>
</body>

