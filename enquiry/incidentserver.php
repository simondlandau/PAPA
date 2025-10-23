<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

	// initialize variables
	$operator=$_SESSION["id"];
			$Enq_ID = $_POST['Enq_ID'];
			
	$update = false;
	if (isset($_POST['save'])) {
			$Enq_ID = $_POST['Enq_ID'];
			$Incident_Date = mysqli_real_escape_string($db, $_POST['Incident_Date']);
			$Incident = mysqli_real_escape_string($db, $_POST['Incident']);
			$Staff_ID = mysqli_real_escape_string($db, $_POST['Staff_ID']);
			$Staff_Name = mysqli_real_escape_string($db, $_POST['Staff_Name']);
			$Staff_Signature = mysqli_real_escape_string($db, $_POST['Staff_Signature']);

				$sql = "INSERT INTO Incident 
(Res_ID, Enq_ID, Incident_Date, Incident, Staff_ID) 
VALUES
((select Res_ID from Residents where Enq_ID = '$Enq_ID'),'$Enq_ID', '$Incident_Date', '$Incident', '$operator');";
//		echo $sql; ?></br><?php
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Incident Saved" . "</i>"; 
		header('location: /enquiry/incident.php');


			
	}


	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$Enq_ID = $_POST['Enq_ID'];
			$Incident_Date = mysqli_real_escape_string($db, $_POST['Incident_Date']);
			$Incident = mysqli_real_escape_string($db, $_POST['Incident']);
			$Staff_ID = mysqli_real_escape_string($db, $_POST['Staff_ID']);
			$Staff_Name = mysqli_real_escape_string($db, $_POST['Staff_Name']);
			$Staff_Signature = mysqli_real_escape_string($db, $_POST['Staff_Signature']);

	$sql="UPDATE Incident SET 
	Incident_Date = '$Incident_Date', 
	Incident= '$Incident'
 WHERE Incident.ID='$ID'";
//		echo $sql;
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Incident Updated!" . "</i>"; 
		header('location: /enquiry/incident.php');

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	echo $sql;
	mysqli_query($db, "DELETE FROM Incident WHERE ID='$ID'");
	$_SESSION['message'] = "<i>" . "Incident deleted!" . "</i>"; 
		header('location: /enquiry/incident.php');
}


	$results = mysqli_query($db, "SELECT * FROM Incident");


?>
