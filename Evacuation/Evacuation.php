<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
	include('/var/www/html/papa/database.php');
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" 🏃 - PAPA Evacuation - "));
</script>
	<script src="/enquiryjs/jquery.min.js"></script>
<link rel="shortcut icon" href="/papa//Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<style>
.buttonmenu {
  float: left;
  background-color: lightblue;
  border: none;
  color: blue;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.buttonmenu:hover {
  background-color: lightgrey;
  color: blue;
}

.buttonhome {
  float: left;
  background-color: #026E83;
  border: none;
  color: white;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.buttonhome:hover {
  background-color: cyan;
  color: #026E83;
}

.btn-danger {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}

.btn-danger:hover {
  color: #fff;
  background-color: #c82333;
  border-color: #bd2130;
}

.btn-danger:focus, .btn-danger.focus {
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.5);
}
.fset {
  color: white;
  background-color: blue;
  border-color: purple;
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);

}


</style>
    </head>
    <body>
<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<h1><b>Evacuation 🏃 Checklists.</h1>
<container>
<a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>
<br></br>
<br></br>
<table>
<tr>
<a class="fset" ><b>Refresh Reports </b><i> 📑 (System Automatically Updates at 04:00)</i>.</a></br>
<td><a id="campus" href="Evac_Halfway.php"  class="buttonhome"> 🎪 Halfway Fire Drill</a></td>
<td><a id="residents" href="Evac_Residents.php"  class="buttonhome"> 🏠 Residents Fire Drill</a></td>
<td><a id="staff" href="Evac_Staff.php"  class="buttonhome"> 🏪 Staff Fire Drill</a></td>
</tr>
</table>

<table>
<tr>
<a class="fset" ><b>Open Reports for Viewing or Printing. 🔍 </b></a></br>
<td><a id="campus" href="../jasperstarter/Halfway.pdf"  class="buttonhome"> 🎪 Halfway Fire Drill</a></td>
<td><a id="residents" href="../jasperstarter/Residents.pdf"  class="buttonhome"> 🏠 Residents Fire Drill</a></td>
<td><a id="staff" href=../jasperstarter/Staff.pdf  class="buttonhome"> 🏪 Staff Fire Drill</a></td>
</tr><tr>
</tr><tr>
</table>
</container>



</div></div>
<footer id="footer">
<?php include('../papa/footer.php'); ?>
</footer>
</body>

