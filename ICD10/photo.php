<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

	// initialize variables
	$Name = "";
	$IP_Address = "";
	$Router = "";
	$OS = "";
	$Device = "";
	$ID = 0;
	$update = false;
	if (isset($_POST['save'])) {
		$Name = $_POST['Name'];
		$IP_Address = $_POST['IP_Address'];
		$Router = $_POST['Router'];
		$OS = $_POST['OS'];
		$Device = $_POST['Device'];

		mysqli_query($db, "INSERT INTO IP_Addresses (Name, IP_Address, Router, OS, Device) VALUES ('$Name', '$IP_Address', '$Router', '$OS', '$Device')"); 
		$_SESSION['message'] = "Address saved"; 
		header('location: index.php');
	}


	if (isset($_POST['update'])) {
		$ID = $_POST['ID'];
		$Name = $_POST['Name'];
		$IP_Address = $_POST['IP_Address'];
		$Router = $_POST['Router'];
		$OS = $_POST['OS'];
		$Device = $_POST['Device'];

		mysqli_query($db, "UPDATE IP_Addresses SET Name='$Name', IP_Address='$IP_Address', Router='$Router', OS='$OS', Device='$Device' WHERE ID=$ID");
		$_SESSION['message'] = "Address updated!"; 
		header('location: index.php');
	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM IP_Addresses WHERE ID=$ID");
	$_SESSION['message'] = "Address deleted!"; 
	header('location: index.php');
}

if (isset($_POST['photosave'])) {
		$Res_ID = $_POST['Res_ID'];
		$stdlog = $_POST['stdlog'];
		$Log_Entry = $_POST['Log_Entry'];
		$operator = $_POST['operator'];
		$userimage = $_POST['userimage'];
echo $userimage . " Photo";

	$sql = "INSERT IGNORE INTO Image_BLOBS (Image_Blob) VALUES ('$userimage')";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Image Added" . "</i>"; 
		echo $sql;
		header('location: Times.php');
}

	$results = mysqli_query($db, "SELECT * FROM Image_Blobs");


?>

