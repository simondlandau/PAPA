<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
$ID=$_SESSION["id"];

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = $ID"; 
		$photo = mysqli_query($link,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
}
?>
<!DOCTYPE html>
<html lang="en">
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
}(" - PAPA Upload Image- "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
     <link rel="stylesheet" href="/papa/login/css/bootstrap.css">
<!--     <style type="text/css">
        body{ font: 14px sans-serif; }
        .wrapper{ width: 350px; padding: 20px; }
    </style> -->
</head>
<body>
    <div class="wrapper">
   <div id="content">
 <div class="bg-img">
<img src="/papa/Images/Banner.jpg" style="width:100%;">
 <font face="Arial, sans-serif">
			<font size="4" color="silver" style="font-size: 36pt">
       Paperless Patient Administration - Settings</font>
 <font face="Arial, sans-serif">
			<font size="4" color="silver" style="font-size: 18pt">
        <p>Please use this form to load an image for  <?php echo htmlspecialchars($_SESSION["username"])  ; ?> </p>
  <form method="POST" action="upload.php" enctype="multipart/form-data">
<container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
      		<td><label for="file"><strong>Select an Image:</strong></label></td>
<td>     <input type="file" name="uploadedFile" /></td>
      		<td><label for="newname"><strong>Image Name:</strong></label></td>
		<td><input type="text" id="newname" name="newname" required value="<?php echo $newname; ?>"></td>
</tr>
</fieldset></table>

 
    <input type="submit" name="uploadBtn" value="Upload" />
  </form>

  <div>
</div></div>                  <a class="btn btn-warning" href="/papa/login/reset-password.php">Cancel</a></div>
</div><footer id="footer">
  <div id="footer-content">© 2021 papa All Rights Reserved.</div>
  </div>
</footer>
</body>
</html>
