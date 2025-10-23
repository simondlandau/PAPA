<?php 
	session_start();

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
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA Select Vehicle - "));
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
.photo {
	border-radius: 40px;
	border: 1px solid #ccc;
	width: 100px;
	height: 100px;
	margin-top: 10px;
	margin-left: 10px;
	float: left;
	overflow: hidden;
	position: relative;
}

.photo-name {
	/*margin-top: 245px;*/
	/*padding: 0.5em;*/
  position: absolute;
  width: 100%;
  bottom: 1px;
	text-align: center;
	color: white;
	background-color: black;
	/*background-color: #666666;*/
}
</style>
    </head>
    <body>
<?php
$operator=$_SESSION["id"];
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
<h1>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Please select which Vehicle to check</h1>
<?php
	include('../papa/mysqli_connect.php');

$sql="SELECT veh_id, make, model, reg_no, portrait from vehicles;"; 
		$veh = mysqli_query($db,$sql);

?>
<table>
<fieldset>
	<div class='content'>
	<?php while ($row = mysqli_fetch_array($veh)) { ?>
		<div class='photo'>
	<div class='image'><a href="<?php echo "triber.php?vehicleid=" . $row['veh_id']; ?>" ><img title="<?php echo $row['model'] . ' Checklist';?>" src="<?php echo "/checklists/images/" . $row['portrait'];?>" style="width:200px;height:150px"></a></div>
			<div class='photo-name'><?php echo$row['model'];?></div>
			</div>
	<?php } ?>
</fieldset>
</table>
<a href="joke.php"><img title="BMW" src="images/check.jpg" style="width:125px;height:100px" /></a>

</div>
</div>

<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa All Rights Reserved.</div>
</footer>
</body>

