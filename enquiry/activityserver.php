<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');
$operator=$_SESSION["id"];
	if(isset($_POST['sponsoractivity'])){
	$websig='Sponsoractivity';
    }
	if(isset($_POST['residentactivity'])){
	$websig='Residentactivity';
    }

			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$ID_Res_ID = mysqli_real_escape_string($db, $_POST['ID_Res_ID']);
			$AdmName = mysqli_real_escape_string($db, $_POST['AdmName']);
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$Signature_Resident_Activity = mysqli_real_escape_string($db, $_POST['Signature_Resident_Activity']);
			$Date_Resident_Activity = mysqli_real_escape_string($db, $_POST['Date_Resident_Activity']);
			$Place_Resident_Activity = mysqli_real_escape_string($db, $_POST['Place_Resident_Activity']);
			$Signature_Sponsor_Activity = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Activity']);
			$Date_Sponsor_Activity = mysqli_real_escape_string($db, $_POST['Date_Sponsor_Activity']);
			$Place_Sponsor_Activity = mysqli_real_escape_string($db, $_POST['Place_Sponsor_Activity']);
			$Signature_Staff_Activity = mysqli_real_escape_string($db, $_POST['Signature_Staff_Activity']);
			$Date_Staff_Activity = mysqli_real_escape_string($db, $_POST['Date_Staff_Activity']);
			$Place_Staff_Activity = mysqli_real_escape_string($db, $_POST['Place_Staff_Activity']);

	$sql="UPDATE Consent_Release SET 
	Date_Resident_Activity= '$Date_Resident_Activity', 
	Place_Resident_Activity = '$Place_Resident_Activity',
	Date_Sponsor_Activity= '$Date_Sponsor_Activity', 
	Place_Sponsor_Activity = '$Place_Sponsor_Activity'
 WHERE Consent_Release.Enq_ID='$ID'";
		mysqli_query($db, $sql);


	if (isset($_POST['update'])) {
		$_SESSION['message'] = "<i>" . "Code of Conduct Updated!" . "</i>"; 
//		echo $sql;
		header('location: activity.php?edit='.$ID.'&operator='.$operator.'&#Signature_Sponsor_Activity');
	}

	if(isset($_POST['sponsoractivity'])){
//echo $sql;
		header('location: /enquiry/pad/application_'.$websig.'_index.php?edit='.$ID.'&firstname='.$FirstName);
}
	if(isset($_POST['residentactivity'])){
		header('location: /enquiry/pad/application_'.$websig.'_index.php?edit='.$ID.'&firstname='.$FirstName);
}


if (isset($_GET['del'])) {
	$ID = $_GET['del'];
		$sql="UPDATE Consent_Release SET 
	Signature_Resident_Activity = NULL, 
	Date_Resident_Activity = NULL, 
	Place_Resident_Activity = NULL, 
	Signature_Sponsor_Activity = NULL, 
	Date_Sponsor_Activity = NULL, 
	Place_Sponsor_Activity = NULL, 
	Signature_Staff_Activity = NULL, 
	Date_Staff_Activity = NULL, 
	Place_Staff_Activity = NULL
 WHERE Consent_Release.Enq_ID='$ID'";

	mysqli_query($db, $sql);
	$_SESSION['message'] = "<i>" . "Code of Conduct Records deleted!" . "</i>"; 
		header('location: activity.php?operator='.$operator);
}


	$results = mysqli_query($db, "SELECT * FROM Enquiry");


?>
