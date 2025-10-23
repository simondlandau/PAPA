<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
	<?php
    
$operator=$_SESSION["id"];
$uname=$_SESSION["username"];
	if (isset($_GET['edit'])) {
$saferow=$_GET['edit'];
}
	if (isset($_GET['update'])) {
$saferow=$_GET['update'];
$outsig=$saferow;
}
include("/var/www/html/papa/mysqli_connect.php");

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 40"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
}

$sql="select ID, Enq_ID,
(select
	FirstName
    from
    Enquiry
    where
    Enquiry.ID = Safekeeping.Enq_ID) as FirstName,
(select
	LastName
    from
    Enquiry
    where
    Enquiry.ID = Safekeeping.Enq_ID) as LastName
    from Safekeeping
    where
    Safekeeping.ID = $saferow;"; 
		$enq = mysqli_query($db,$sql);

		if (count($enq) == 1 ) {
			$n = mysqli_fetch_array($enq);
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$enqid = $n['Enq_ID'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="/papa/Images/papaicon.ico?" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico?" type="image/x-icon">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Safekeeping - Upload Signatures - "));
</script>
	<script src="js/jquery.min.js"></script>
 <link rel="stylesheet" href="css/signature-pad.css"> 

</head>
<container>
<!-- <body onselectstart="return false"> -->
<body>
<?php 
	if ($outsig == $saferow):
?>
<font face="Arial, sans-serif"><font size="2" style="font-size: 12pt"><font color="green"></br><b><?php echo $FirstName ." " . $LastName . "</b> 's Receipt signature"; ?></font>
		<?php else: ?>
<font face="Arial, sans-serif"><font size="2" style="font-size: 12pt"><font color="green"></br><b><?php echo $FirstName ." " . $LastName . "</b> 's Deposit signature"; ?></font>
		<?php endif  ?>

  <div id="signature-pad" class="signature-pad">
    <div class="signature-pad--body">
      <canvas></canvas>
    </div>
    <div class="signature-pad--footer">
      <div class="description">Please Sign above</div>

      <div class="signature-pad--actions">
        <div>
          <button type="button" class="button clear" data-action="clear">Clear All</button>
          <button type="button" class="button" data-action="change-color">Change color</button>
          <button type="button" class="button" data-action="undo">Undo Last</button>

        </div>
        <div>
          <button type="button" class="button save" data-action="save-png">Save</button>
</div>  
      </div>

         <a href="/enquiry/safe_signature.php?edit=<?php echo $saferow; ?>&outsig=<?php echo $outsig; ?>" class="btn-load"> 🏁 Load Signature</a>
           <a href="/enquiry/safekeeping.php" class="btn-change"> 🔁 Return</a>
    </div>
  </div>
  </container>
  </div></signature-pad></signature-pad-body>
  </div>
  </container>
  </div></signature-pad></signature-pad-body>
  

  <script src="js/signature_pad.umd.js"></script>
  <script src="js/app.js"></script>
</body>
</html>
