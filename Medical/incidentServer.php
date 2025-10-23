<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

	// initialize variables
	$operator=$_SESSION["id"];
			$Res_ID = $_POST['Res_ID'];
			
	$update = false;
	if (isset($_POST['save'])) {
			$Res_ID = $_POST['Res_ID'];
			$Incident_Date = mysqli_real_escape_string($db, $_POST['Incident_Date']);
			$Incident = mysqli_real_escape_string($db, $_POST['Incident']);
			$Staff_ID = mysqli_real_escape_string($db, $_POST['Staff_ID']);
			$Staff_Name = mysqli_real_escape_string($db, $_POST['Staff_Name']);
			$Staff_Signature = mysqli_real_escape_string($db, $_POST['Staff_Signature']);

				$sql = "INSERT INTO Incident 
(Res_ID, Incident_Date, Incident, Staff_ID, is_Medical) 
VALUES
('$Res_ID', '$Incident_Date', '$Incident', '$operator', 1);";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Medical Incident Saved" . "</i>"; 
//		echo $sql; ?></br><?php
		header('location: Medical_Incident_Report.php');


			
	}


	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$Res_ID = $_POST['Res_ID'];
			$Incident_Date = mysqli_real_escape_string($db, $_POST['Incident_Date']);
			$Incident = mysqli_real_escape_string($db, $_POST['Incident']);
			$Staff_ID = mysqli_real_escape_string($db, $_POST['Staff_ID']);
			$Staff_Name = mysqli_real_escape_string($db, $_POST['Staff_Name']);
			$Staff_Signature = mysqli_real_escape_string($db, $_POST['Staff_Signature']);

	$sql="UPDATE Incident SET 
	Incident_Date = '$Incident_Date', 
	Incident= '$Incident',
	is_Medical = 1
 WHERE Incident.ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Incident Updated!" . "</i>"; 
//		echo $sql;
		header('location: Medical_Incident_Report.php');

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM Incident WHERE ID='$ID'");
	$_SESSION['message'] = "<i>" . "Incident deleted!" . "</i>"; 
//	echo $sql;
		header('location: Medical_Incident_Report.php');
}


	$results = mysqli_query($db, "SELECT * FROM Incident");


?>
