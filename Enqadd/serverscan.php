<?php 
	session_start();
	include('../papa/mysqli_connect.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
	// initialize variables
	
			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$letter = mysqli_real_escape_string($db, $_POST['letter']);

$sql="SELECT 
`Res_ID`, `FirstName`, 
concat(`FirstName`, '_', `LastName`, '_', DATE_FORMAT(NOW(), '%d_%b_%Y_%k:%i:%s'), '.jpeg') as `filename`  
from `Residents` where `Residents`.`Res_ID`  = $letter;"; 
		$let = mysqli_query($db,$sql);
echo $sql;
		if (count($let) == 1 ) {
			$n = mysqli_fetch_array($let);
			$filename = $n['filename'];
	}
	echo "filepath " . $filename;?><br><?php
			$_SESSION['scansession'] = $filename; 
	echo "scansession " . $_SESSION['scansession'];?><br><?php


$old_path = getcwd();
//chdir('/var/www/html/');
//shell_exec=('scanimage -p --format jpeg -o/var/www/html/papa/Res_Letters/".$filename;');
$shellexec="php savescantemp.php";

shell_exec($shellexec);
//chdir($old_path);

$scansql="shell_exec('$shellexec');";
	echo "scansql " . $scansql;?><br><?php	echo " oldpath " . $old_path;?><br><?php	echo " shellexec " . $shellexec;?><br><?php

	$sql = "INSERT INTO letters (Res_ID, name) VALUES 
	('$letter', '$filename')";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Scanned" . "</i>"; 
		echo $sql; ?></br><?php
//		header('location: scan.php');



	$results = mysqli_query($db, "SELECT * FROM letters");


?>
