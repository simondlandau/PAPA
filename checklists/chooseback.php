<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
	include('../papa/mysqli_connect.php');

$operator=$_SESSION["id"];
$lastid=$_GET['lastid'];
$vehicleid=$_GET['vehicleid'];
?>
<!doctype html>
<html lang="en">

<head>
<body>
<a class="buttonstep" href="back.php?lastid=<?php echo $lastid; ?>" target="_self">Create Chart</a></br>
<a class="delbtn" href="triber.php?vehicleid=<?php echo $vehicleid; ?>" target="_self">Return</a>
</body>
