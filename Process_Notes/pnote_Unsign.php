<?php 
	session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
	include('../papa/mysqli_connect.php');
    
	// initialize variables
$operator=$_SESSION["id"];
	if (isset($_GET['edit'])) {
			$rowid = $_GET['edit'];

	$sql = "UPDATE monthly_progress_clr
	 set SW_ID=NULL
	  WHERE ID='$rowid';";
//		echo $sql . " sql </br>"; ?><br><?php
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Note Unsigned!" . "</i>"; 
}
		header('location: Progress_assessment_all.php');
?>
<input type="button" value="Continue" class="homebutton" id="btnHome" 
onClick="document.location.href='/Process_Notes/Progress_assessment_all.php'"/>
