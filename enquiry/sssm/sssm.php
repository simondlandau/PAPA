<?php

// To keep the code as clean as possible, separation of concerns and all that,
//  put the main logic for this application in a file separate from the HTML
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
require_once 'lib/save-signature.php';

?><!DOCTYPE html>
<head>
  <meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
  <link rel="stylesheet" href="/sign_css/assets/jquery.signaturepad.css">
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" 🦓 - PAPA Signatures - "));
</script>
<script src="/sign_css/jquery.min.js"></script>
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
</style>
</head>
<body>
<?php
$operator=$_SESSION["id"];
$edit=$_GET["edit"];


include("/var/www/html/papa/mysqli_connect.php");

$sql="SELECT `ID`, `Status` from `Counsellors` where `Counsellors`.`ID`  = $operator"; 
		$swstatus = mysqli_query($db,$sql);

		if (count($swstatus) == 1 ) {
			$n = mysqli_fetch_array($swstatus);
			$swstatus = $n['Status'];
	}


$sql="SELECT 
	`ID`,
	`FirstName`,
	`LastName`
		from
	`papa`.`Enquiry`
		where
	`papa`.`Enquiry`.`ID` = $edit";

		$enqsig = mysqli_query($db,$sql);

		if (count($enqsig) == 1 ) {
			$n = mysqli_fetch_array($enqsig);
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
	}

	 ?>
<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<h1> 🚯 Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Welcome to the Paperless Signature Capture Page.</h1>
<?php echo " Capturing Signatures for " . $FirstName . " " . $LastName . " - " ; ?><a class="btn btn-warning" href="/enquiry/sig_ssm.php" target="_self"> ⏪ Select Another</a>

  <?php
    // A small trigger to flip between showing the signature form and the regeneration screen
    if ($show_form) {
      require_once 'views/accept.php';
    } else {
      require_once 'views/regenerate.php';
    }
  ?>
  <script src="/sign_css/jquery.signaturepad.min.js"></script>
  <?php
    // Another trigger to write the appropriate Javascript to the page:
    //  If we are showing the form, write the initialization code
    //  If we are showing the final signature, write the regeneration code
    if ($show_form) :
  ?>
  <script>
    $(document).ready(function () {
      $('.sigPad').signaturePad({drawOnly : true});
    });
  </script>
  <?php else : ?>
  <script>
    $(document).ready(function () {
	  // Write out the complete signature from the database to Javascript
      var sig = <?php echo $output; ?>;
      $('.sigPad').signaturePad({displayOnly : true}).regenerate(sig);
    });
  </script>
  <?php  $_SESSION['json'] = $output;?>

  <?php endif; ?>
  <script src="/sign_css/assets/json2.min.js"></script>
</body>
