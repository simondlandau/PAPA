<?php 
	session_start();
	include('mysqli_connect.php');
	if(isset($_POST['save'])){
    }
	// initialize variables
	$update = false;
	if (isset($_POST['save'])) {
		$Res_ID = $_POST['Res_ID'];
		$stdlog = $_POST['stdlog'];
		$Log_Entry = $_POST['Log_Entry'];
		$operator = $_POST['operator'];


	$sql = "INSERT INTO Night_Log (Log_By, resident_Res_ID, standard_ID, Log_Entry) VALUES ('$operator', if('$Res_ID' < 1,null,'$Res_ID'), if('$stdlog' < 1,null,'$stdlog'), '$Log_Entry')";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Incident Saved" . "</i>"; 
		echo $sql;
		header('location: newindex.php');
	}


	if (isset($_POST['update'])) {
		$ID = $_POST['ID'];
		$Res_ID = $_POST['Res_ID'];
		$stdlog = $_POST['stdlog'];
		$Log_Entry = $_POST['Log_Entry'];
		$Res_IDid = $_POST['residid'];
		$stdlogid = $_POST['stdlogid'];

	$sql="UPDATE Night_Log SET resident_Res_ID=	if('$Res_ID' < 1,if('$Res_IDid' < 1,null,'$Res_IDid'),'$Res_ID'),
standard_ID=	if('$stdlog' < 1,if('$stdlogid' < 1,null,'$stdlogid'),'$stdlog'),
Log_Entry='$Log_Entry' WHERE ID=$ID";
//	echo $sql . "<br><br>";
//	echo "ID-" . $ID . "<br><br>";
//	echo "Res_ID-" . $Res_ID . "<br><br>";
//	echo "stdlog-" . $stdlog . "<br><br>";
//	echo "Log_Entry-" . $Log_Entry . "<br><br>";
//	echo "Res_IDid-" . $Res_IDid . "<br><br>";
//	echo "stdlogid-" . $stdlogid . "<br><br>";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Incident Updated!" . "</i>"; 
		header('location: newindex.php');
	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM Night_Log WHERE ID=$ID");
	$_SESSION['message'] = "<i>" . "Incident  deleted!" . "</i>"; 
	header('location: newindex.php');
}


	$results = mysqli_query($db, "SELECT * FROM Night_Log");


?>
