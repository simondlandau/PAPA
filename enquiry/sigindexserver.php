<?php 
	session_start();
include("/var/www/html/papa/mysqli_connect.php");

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	$signature = $_GET['signature'];
	$edit = $_GET['edit'];

		$sql="delete from
	`signatures`
WHERE 
	`signatures`.`id` = '$ID'";

	mysqli_query($db, $sql);
	$_SESSION['message'] = "<i>" . "Signature  deleted from database!" . "</i>"; 
//echo $sql;?></br><?php
//echo $_SESSION['message'];?></br><?php
	
	unlink(dirname(__FILE__) . "/" . $signature);

	$_SESSION['message'] = "<i>" . "Signature  deleted from folder!" . "</i>"; 
//echo "sig - " . $signature . " edit - " . $edit;?></br><?php
		header('location: sigindex.php?edit='.$edit);
}


	$results = mysqli_query($db, "SELECT * FROM signatures");


?>
