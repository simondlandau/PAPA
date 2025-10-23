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
$enqid=$_GET['edit'];


    // Database connection
    include("/var/www/html/papa/mysqli_connect.php");

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 40"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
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
}(" - Counsellor Signature - "));
</script>
	<script src="js/jquery.min.js"></script>
 <link rel="stylesheet" href="css/signature-pad.css"> 

</head>
<container>
<!-- <body onselectstart="return false"> -->
<body>
<font face="Arial, sans-serif"><font size="2" style="font-size: 12pt"><font color="green"><?php  echo $uname . "'s Signature"; ?></b></font>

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

         <a href="/enquiry/Clr_signature.php" class="btn-load"> 🏁 Load Signature</a>
           <a href="/papa/login/reset-password.php" class="btn-change"> 🔁 Return</a>
    </div>
  </div>
  </container>
  </div></signature-pad></signature-pad-body>
  <div>
  <?php
		$results = mysqli_query($db,"select 
	`ID`,
	`CFName`, 
    `Signature`, 
    (select
		`Status`
	from
		`Status`
	where
		`Counsellors`.`Status` = `Status`.`ID`) as `Role`
from
	`Counsellors`
where `Counsellors`.`ID` = $operator"); ?>
</p><p></p><table>
	<thead>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
<p></p><br></br><tr></tr>
		<tr>
			<th>Name</th>
			<th>Role</th>
			<th>Signature</th>
			<th>Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['CFName']; ?></td>
			<td><?php echo $row['Role']; ?></td>
			<td><img title="Image - <?php echo $operator;?>" src="<?php echo "/enquiry/Clr_Signatures/" . $row['Signature'];?>" style="width:145px;height:45px" /></td>
			<td>
				<a href="clrsigindexserver.php?signature=<?php echo $row['Signature']; ?>&del=<?php echo  'yes'; ?>" class="delbtn">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</div>
  <script src="js/signature_pad.umd.js"></script>
  <script src="js/app.js"></script>
</body>
</html>
