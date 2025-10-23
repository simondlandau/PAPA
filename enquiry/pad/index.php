<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
include("../../papa/server.php");
$operator=$_SESSION["id"];
$thisname=$_SESSION["username"];
	
	$thissig = $_GET['edit'];
	$returnto = $_GET['pageno'];
	$firstname = $_GET['firstname'];
	
	$sql="SELECT sig_hash from signatures where ID = $thissig;"; 
		$sig = mysqli_query($db,$sql);

		if (count($sig) == 1 ) {
			$n = mysqli_fetch_array($sig);
			$stored_sig = $n['sig_hash'];
	}

$sql1="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql1);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$photo = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
	}


	?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="description" content="Signature Pad - HTML5 canvas based smooth signature drawing using variable width spline interpolation.">

  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">

  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black">

  <link rel="stylesheet" href="css/signature-pad.css">
<style type="text/css">
    .m-signature-pad--body canvas {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        height: 150px;
        background-color: lightblue;
        border: 1px solid #CCCCCC;
    }
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Signature Capture) - "));
</script>
</head>
<body>
  <a id="github" style="position: absolute; top: 0; right: 0; border: 0" href="http://jahara.hopto.org">
    <img src="/papa/Images/Banner.jpg" alt="JTC">
  </a>
   		<?php include("../../papa/database.php"); ?>

<form class="w3-container" action="process.php" method="POST" 
name="DAFORM" onSubmit="submitForm();" enctype="multipart/form-data" target="_self">

<div id="signature-pad" class="m-signature-pad">
    <div class="m-signature-pad--body">
        <canvas></canvas>
        <input type="hidden" name="thissig" id="thissig" value="<?php echo $thissig; ?>">
        <input type="hidden" name="returnto" id="returnto" value="<?php echo $returnto; ?>">
        <input type="hidden" name="firstname" id="firstname" value="<?php echo $firstname; ?>">
        <input type="hidden" name="signature" id="signature" value="">
    </div>
</div>
<button class="btn" type="submit" id="save" name="save" >Submit</button> 
</form>

<script> var wrapper = document.getElementById("signature-pad"),
    canvas = wrapper.querySelector("canvas"),
    signaturePad;

var signaturePad = new SignaturePad(canvas);
signaturePad.minWidth = 1; 
signaturePad.maxWidth = 5;
signaturePad.penColor = "black";
signaturePad.backgroundColor = "lightgrey"; </script>
  <script src="js/signature_pad.umd.js"></script>
  <script src="js/app.js"></script>
  <script> function resizeCanvas() {
    var oldContent = signaturePad.toData();
    var ratio = Math.max(window.devicePixelRatio || 1, 1);
    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = canvas.offsetHeight * ratio;
    canvas.getContext("2d").scale(ratio, ratio);
    signaturePad.clear();
    signaturePad.fromData(oldContent);
}</script>
<script> window.onresize = resizeCanvas;
resizeCanvas();
</script>
<script> function submitForm() {
    document.getElementById('signature').value = signaturePad.toDataURL();
}</script>
</body>
</html>
