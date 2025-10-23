<?php 
	session_start();
	include('mysqli_connect.php');

if (isset($_GET['del'])) {
	$signature = $_GET['signature'];
$operator=$_SESSION["id"];

		$sql="UPDATE `papa`.`Counsellors` SET `Signature` = NULL WHERE (`ID` = '$operator');";

	mysqli_query($db, $sql);
	$_SESSION['message'] = "<i>" . "Signature  deleted from database!" . "</i>"; 
//echo $sql;?></br><?php
//echo $_SESSION['message'];?></br><?php
	
	unlink(dirname(__FILE__) . "/Clr_Signatures/" . $signature);


	$_SESSION['message'] = "<i>" . "Signature  deleted from folder!" . "</i>"; 
echo (dirname(__FILE__) . "/Clr_Signatures/" . $signature);
		header('location: clrsigindex.php');
}


	$results = mysqli_query($db, "SELECT * FROM Counsellors");


?>
