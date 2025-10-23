<?php 
	session_start();
include("/var/www/html/papa/mysqli_connect.php");

	// initialize variables
$operator=$_SESSION["id"];
	$update = false;
	if (isset($_POST['save'])) {
			$ID = $_POST['ID'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$Enq_ID = mysqli_real_escape_string($db, $_POST['Enq_ID']);
			$ID_Res_ID = mysqli_real_escape_string($db, $_POST['ID_Res_ID']);
			$AdmName = mysqli_real_escape_string($db, $_POST['AdmName']);
			$Date_Out = mysqli_real_escape_string($db, $_POST['Date_Out']);
			$Date_In = mysqli_real_escape_string($db, $_POST['Date_In']);
			$Time_Out = mysqli_real_escape_string($db, $_POST['Time_Out']);
			$Time_In = mysqli_real_escape_string($db, $_POST['Time_In']);
			$Visitor_Name = mysqli_real_escape_string($db, $_POST['Visitor_Name']);
			$Visitor_Contact = mysqli_real_escape_string($db, $_POST['Visitor_Contact']);
			$Date_Signed = mysqli_real_escape_string($db, $_POST['Date_Signed']);
				$sql = "INSERT INTO Visits 
(Enq_ID, Date_Out, Time_Out, Date_In, Time_In, Visitor_Name, Visitor_Contact, Date_Signed)
VALUES
('$Enq_ID', '$Date_Out', '$Time_Out', '$Date_In', '$Time_In', '$Visitor_Name', '$Visitor_Contact', '$Date_Signed');";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Visit Saved" . "</i>"; 
//		echo $sql; ?></br><?php
		header('location: /enquiry/Visits.php?edit='.$thissig.'&operator='.$operator);

	}


	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$Enq_ID = mysqli_real_escape_string($db, $_POST['Enq_ID']);
			$ID_Res_ID = mysqli_real_escape_string($db, $_POST['ID_Res_ID']);
			$Date_Out = mysqli_real_escape_string($db, $_POST['Date_Out']);
			$Date_In = mysqli_real_escape_string($db, $_POST['Date_In']);
			$Time_Out = mysqli_real_escape_string($db, $_POST['Time_Out']);
			$Time_In = mysqli_real_escape_string($db, $_POST['Time_In']);
			$Visitor_Name = mysqli_real_escape_string($db, $_POST['Visitor_Name']);
			$Visitor_Contact = mysqli_real_escape_string($db, $_POST['Visitor_Contact']);
			$Date_Signed = mysqli_real_escape_string($db, $_POST['Date_Signed']);

	$sql="UPDATE Visits SET 
	Visitor_Name = '$Visitor_Name', 
	Visitor_Contact= '$Visitor_Contact', 
	Date_Out = '$Date_Out',
	Date_In = '$Date_In',
	Time_Out = '$Time_Out',
	Time_In = '$Time_In',
	Date_Signed = '$Date_Signed'
	
 WHERE Visits.ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Vistation Updated!" . "</i>"; 
//		echo $sql;
		header('location: Visits.php?edit='.$thissig.'&operator='.$operator);

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM Visits WHERE ID='$ID'");
	$_SESSION['message'] = "<i>" . "Visitation deleted!" . "</i>"; 
		header('location: Visits.php');
}


	$results = mysqli_query($db, "SELECT * FROM Visits");


?>
