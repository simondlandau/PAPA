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

include("/var/www/html/papa/mysqli_connect.php");

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 40"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
}

$sql="SELECT FirstName, LastName from Enquiry where ID = $enqid"; 
		$enq = mysqli_query($db,$sql);

		if (count($enq) == 1 ) {
			$n = mysqli_fetch_array($enq);
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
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
}(" - Adminstration - Upload Signatures - "));
</script>
	<script src="js/jquery.min.js"></script>
 <link rel="stylesheet" href="css/signature-pad.css"> 

</head>
<container>
<!-- <body onselectstart="return false"> -->
<body>
<font face="Arial, sans-serif"><font size="2" style="font-size: 12pt"><font color="green"><?php  echo "Signatures for:"?></br><b><?php echo $FirstName ." " . $LastName; ?></b></font>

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

         <a href="/enquiry/signature.php?edit=<?php echo $enqid; ?>" class="btn-load"> 🏁 Load Signature</a>
           <a href="/enquiry/sig_ssm.php" class="btn-change"> 🔁 Change Patient</a>
    </div>
  </div>
  </container>
  </div></signature-pad></signature-pad-body>
  <div>
  <?php
		$results = mysqli_query($db,"select 
	`id`,
    `Enq_ID`,
	`signator`, 
    `signature`, 
    (select
		`sigtype`
	from
		`YNU`
	where
		`signatures`.`is_res_sig` = `YNU`.`ID`) as `Type`
from
	`signatures`
where `signatures`.`Enq_ID` = $enqid"); ?>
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
			<th>Signator</th>
			<th>Status</th>
			<th>Signature</th>
			<th>Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['signator']; ?></td>
			<td><?php echo $row['Type']; ?></td>
			<td><img title="Image - <?php echo $Type;?>" src="<?php echo "/enquiry/" . $row['signature'];?>" style="width:145px;height:45px" /></td>
			<td>
				<a href="sigindexserver.php?del=<?php echo $row['id']; ?>&signature=<?php echo $row['signature']; ?>&edit=<?php echo  $enqid; ?>" class="delbtn">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</div>
  <script src="js/signature_pad.umd.js"></script>
  <script src="js/app.js"></script>
</body>
</html>
