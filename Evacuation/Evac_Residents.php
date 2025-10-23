<?php 
	session_start();
	include('../papa/database.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('../papa/mysqli_connect.php');
$operator=$_SESSION["id"];

$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

?>
<!DOCTYPE html>
<head>
<style>
.button {
  background-color: #ddd;
  border: none;
  color: black;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.button:hover {
  background-color: #f1f1f1;
}
.buttonhome {
  background-color: blue;
  border: none;
  color: black;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.buttonhome:hover {
  background-color: cyan;
}
.buttonred {
  background-color: red;
  border: none;
  color: yellow;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonred:hover {
  background-color: yellow;
  color: red
} 
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA Staff Evacuation - "));
</script>
	<script src="../enquiryjs/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<body>
<img src="../papa/Images/Banner.jpg" style="width:100%;">


<a class="buttonred" href="../jasperstarter/Residents.pdf" target="_self">View or Print 🏠 Residents Fire Drill</a>
<a class="buttonhome" href="Evacuation.php" target="_self">View or Print Reports 🔍 , Select Other Report</a>
</body>
    <?php
    include("../papa/conn.php");
$result = mysqli_query($conn,"call papa.`Jasperstarter_Evacresidents`();");
      $maxsize = 262144000; // 250MB
if ($result){
echo    "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> 
        Residents Fire Drill file created, you may now print. </div>"; 
}

else {
    echo "The query failed because of: " . mysqli_error($conn); 
}
?>
