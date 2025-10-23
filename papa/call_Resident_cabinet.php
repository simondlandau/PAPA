<?php 
	session_start();
include('../papa/mysqli_connect.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<link rel="stylesheet" href="/menucss/imagename.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA Select Resident Cabinet - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="Images/papaicon.ico" type="image/x-icon">
<style>
.btn-warning {
  color: #212529;
  background-color: #ffc107;
  border-color: #ffc107;
}

.btn-warning:hover {
  color: #212529;
  background-color: #e0a800;
  border-color: #d39e00;
}

.btn-warning:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);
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

</style>
    </head>
    <body>
<?php
$operator=$_SESSION["id"];

$sql="SELECT CFName, CLName, Status, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$swstatus = $n['Status'];

  	if (isset($_SESSION['breadcrumb'])):
			
				$backmenu=$_SESSION['breadcrumb'];
				unset($_SESSION['breadcrumb']);
				$_SESSION['breadcrumb'] = "/papa/call_Resident_cabinet.php";
	endif

?>
<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<h1>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Please select which Cabinet to open</h1>
    <p>
       <a href="/papa/call_papa_menu.php" class="btn btn-warning">Main Menu</a> 
<!--       <a href="<?php echo $backmenu;?>" class="btn btn-warning">Main Menu</a> -->
            </p>
 <!--		<?php include('database.php'); ?> -->
<container>
 <table>
<fieldset>
	<div class='content'>
		<div class='photo'>
			<div class='image'><a href="/enquiry/cabinet_index.php"><img src="/papa/Images/admin_cabinet.gif" alt="Administration Documents" width='90' height='90'></a></div>
			<div class='photo-name'>Administration Documents</div>
		</div>

		<div class='photo'>
			<div class='image'><a href="/enquiry/cabinet_itp.php"><img src="/papa/Images/itp_cabinet.gif" alt="ITP Documents" width='90' height='90'></a></div>
			<div class='photo-name'>ITP Documents</div>
		</div>

		<div class='photo'>
			<div class='image'><a href="/enquiry/cabinet_stepwork.php"><img src="/papa/Images/stepwork_cabinet.gif" alt="Stepwork" width='90' height='90'></a></div>
			<div class='photo-name'>Stepwork</div>
		</div>

</div>
	</fieldset>
		</table>

 <table>
<fieldset>
	<div class='content'>
		<div class='photo'>
			<div class='image'><a href="/Process_Notes/Clr_weekly_all.php"><img src="/papa/Images/allnotes1.gif" alt="Process Notes Counsellor" width='90' height='90'></a></div>
			<div class='photo-name'>Process Notes Counsellor</div>
		</div>

		<div class='photo'>
			<div class='image'><a href="/Process_Notes/SW_weekly_all.php"><img src="/papa/Images/allnotes.gif" alt="Process Notes Soc. Worker" width='90' height='90'></a></div>
			<div class='photo-name'>Process Notes Soc Worker</div>
		</div>

		<div class='photo'>
			<div class='image'><a href="/Process_Notes/Progress_assessment_all.php"><img src="/papa/Images/wip.gif" alt="Progress Assessment" width='90' height='90'></a></div>
			<div class='photo-name'>Progress Assessment</div>
		</div>

       		<?php if ($swstatus == 10 or $operator == 1): ?> 
		<div class='photo'>
			<div class='image'><a href="/Process_Notes/SW_Monthly_Ass_Int.php"><img src="/papa/Images/assessment.jpeg" alt="Monthly Assessment" width='90' height='90'></a></div>
			<div class='photo-name'>Monthy Ass. Int.</div>
		</div>
      		<?php endif ?>
</div>
	</fieldset>
		</table>
</container>

</div>
</div>

<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa All Rights Reserved.</div>
</footer>
</body>

