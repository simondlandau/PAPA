<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="/sign_css/jquery.min.js"></script>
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
    </head>
    <body>
<?php
$operator=$_SESSION["id"];
	 ?>
<?php
require_once 'signature-to-image.php';

?>
</div>
<div class="sigPad signed">
  <div class="sigWrapper">
  <div class="typed"><?php echo htmlentities($name, ENT_NOQUOTES, 'UTF-8'); ?></div>
    <canvas class="pad" width="200" height="50"></canvas>
  </div>
</body>

