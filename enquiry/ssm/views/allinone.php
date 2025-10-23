<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
include("/var/www/html/papa/mysqli_connect.php");
?>

<?php
$edit=$_GET["edit"];
		$sql="SELECT 
				`id`, `signator`, `signature`, created
			from
				`signatures`
			where
				`signatures`.`id` = $edit;";

		$record = mysqli_query($db,$sql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$id = $n['id'];
			$signator = $n['signator'];
			$dbout = $n['signature'];
			$created = $n['created'];
			}
?>


<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<script src="/enquiry/ssm/sign_css/jquery.min.js"></script>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" 🦓 - PAPA Signatures - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<style>
.btn-warning {
  color: white;
  background-color: lightblue;
  border-color: red;
}

.btn-warning:hover {
  color: blue;
  background-color: turquoise;
  border-color: red;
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
  	if (isset($_SESSION['breadcrumb'])):

				unset($_SESSION['breadcrumb']);
				$_SESSION['breadcrumb'] = ' /papa/call_papa_menu.php';

	endif;
include('server.php');
$sql="SELECT `ID`, `Status` from `Counsellors` where `Counsellors`.`ID`  = $operator"; 
		$swstatus = mysqli_query($db,$sql);

		if (count($swstatus) == 1 ) {
			$n = mysqli_fetch_array($swstatus);
			$swstatus = $n['Status'];
	}

	 ?>
  <script src="/sign_css/jquery.signaturepad.min.js"></script>
    <script>
    $(document).ready(function () {
	  // Write out the complete signature from the database to Javascript
      var sig = <?php echo $dbout; ?>;
      $('.sigPad').signaturePad({displayOnly : true}).regenerate(sig);
    });
  </script>

<div id="wrapper">
  <div id="content">
 <div class="bg-img">


<img src="/papa/Images/Banner.jpg" style="width:100%;">
<h1> 🚯 Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Signature Captured Display.</h1>
    <p>
        <a href="/papa/call_papa_menu.php" class="btn btn-warning"> 🏠 Back</a>
    </p>
<div>
<?php
require_once 'signature-to-image.php';

?>
</div>
<div class="sigPad signed">
  <div class="sigWrapper">
  <div class="typed"><?php echo htmlentities($name, ENT_NOQUOTES, 'UTF-8'); ?></div>
    <canvas class="pad" width="120" height="20"></canvas>
  </div>
  <p><?php echo htmlentities($signator, ENT_NOQUOTES, 'UTF-8') . "`s Saved  Signature"; ?><br><?php echo "Captured on " . date('F j, Y', $created) ; ?></p>
</div></div>
</div>
  <script src="/sign_css/assets/json2.min.js"></script>
<footer id="footer">
  <div id="footer-content">© 2020 papa All Rights Reserved.</div>
</footer>
</body>

