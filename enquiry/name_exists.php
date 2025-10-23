<?php 
	session_start();
	include('mysqli_connect.php');

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
$operator=$_SESSION["id"];
		$existidenqid = $_GET['existname'];
		
$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
	}

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);

		if (count($logby) == 1 ) {
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];
	}

?>
<!DOCTYPE html>
<html>
<head>
<style>
body, html {
  height: 100%;
  color: <?php echo $bgtext ?>;
  background-color: transparent;
  
 /*     padding: 5px; */
}
  
}

* {
  box-sizing: border-box;
}

.bg-img {
  /* The image used */
  background-image: url("<?php echo "/papa/login/uploads/" . $image ?>");
  /*background-image: url("uploads/night.jpg");*/
  background-repeat: no-repeat;
  background-attachment: fixed;
  /*background: rgba(0, 151, 19, 0.3);*/

  /* Control the height of the image */
  min-height: 640px;

  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
}

/* Add styles to the form container */
.container {
  position: absolute;
  right: 0;
  margin: 20px;
  max-width: 300px;
  padding: 16px;
  background-color: grey;
}
.buttonmenu {
  background-color: lightgreen;
  border: none;
  color: blue;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonmenu:hover {
  background-color: lightblue;
 color: green;
}
.buttonstep {
  background-color: lightblue;
  border: none;
  color: grey;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonstep:hover {
  background-color: blue;
 color: white;
}

</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Enquiries, Add & Amend - "));
</script>
	<script src="js/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
    <h1>Enquiries Admissions & Amendments. Attention  <?php echo " " . $cfname . "."; ?></h1><a class="buttonstep" href="/papa/login/login.php" target="_self">Menu</a>
<a class="buttonmenu" value="Return to previous page" onClick="javascript:history.go(-1)">Please Continue</a>
    
<!--    $sql="SELECT ID, FirstName, LastName,
		(select 
			ID_Res_ID
		from
			ID_Res_ID
		where
			ID_Res_ID.Enq_ID = Enquiry.ID) as ID_Res_ID
	 from 
	 	Enquiry
	 where 
	 	Enquiry.ID =  '$existidenqid';";

		$advise = mysqli_query($db,$sql);

		if (count($advise) == 1 ) {
			$n = mysqli_fetch_array($advise);
			$ID_Res_ID = $n['ID_Res_ID'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
}-->
      <div class="table-responsive">  
           <table class="table table-bordered">';  
<tr>
<td></td>
<td width="75%"><?php
echo  $_SESSION['message']
?></td>
</tr>
</table>
</div>

</body>
</html>
