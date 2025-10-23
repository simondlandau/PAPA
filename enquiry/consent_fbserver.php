<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');
	if(isset($_POST['save'])){
    }
	// initialize variables
	$update = false;
	if (isset($_POST['save'])) {
			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$ID_No = mysqli_real_escape_string($db, $_POST['ID_No']);
			$Res_EMail = mysqli_real_escape_string($db, $_POST['Res_EMail']);
			$Res_Contact_No = mysqli_real_escape_string($db, $_POST['Res_Contact_No']);
			$Signature_Resident_Agree = mysqli_real_escape_string($db, $_POST['Signature_Resident_Agree']);
			$Signature_Resident_Agree_Date = mysqli_real_escape_string($db, $_POST['Signature_Resident_Agree_Date']);
			$Signature_Resident_Agree_Place = mysqli_real_escape_string($db, $_POST['Signature_Resident_Agree_Place']);
			$Over_18 = mysqli_real_escape_string($db, $_POST['Over_18']);
			$SName = mysqli_real_escape_string($db, $_POST['SName']);
			$S_ID_No = mysqli_real_escape_string($db, $_POST['S_ID_No']);
			$SEmail = mysqli_real_escape_string($db, $_POST['SEmail']);
			$SMobile = mysqli_real_escape_string($db, $_POST['SMobile']);
			$SNumber = mysqli_real_escape_string($db, $_POST['SNumber']);
			$Signature_Sponsor_Agree = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Agree']);
			$Signature_Sponsor_Agree_Date = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Agree_Date']);
			$Signature_Sponsor_Agree_Place = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Agree_Place']);
			$Signature_Clr_Agree = mysqli_real_escape_string($db, $_POST['Signature_Clr_Agree']);
			$Signature_Clr_Agree_Date = mysqli_real_escape_string($db, $_POST['Signature_Clr_Agree_Date']);
			$Signature_Clr_Agree_Place = mysqli_real_escape_string($db, $_POST['Signature_Clr_Agree_Place']);



	}


	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$ID_Res_ID = mysqli_real_escape_string($db, $_POST['ID_Res_ID']);
			$A_Date = mysqli_real_escape_string($db, $_POST['A_Date']);
			$AdmName = mysqli_real_escape_string($db, $_POST['AdmName']);
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$Consent_1_FB = $_POST['Consent_1_FB'];
			$Consent_2_FB = $_POST['Consent_2_FB'];
			$Consent_3_FB = $_POST['Consent_3_FB'];
			$Consent_4_FB = $_POST['Consent_4_FB'];
			$Date_Sponsor_FB = mysqli_real_escape_string($db, $_POST['Date_Sponsor_FB']);
			$Date_Resident_FB = mysqli_real_escape_string($db, $_POST['Date_Resident_FB']);
			$Date_Staff_FB = mysqli_real_escape_string($db, $_POST['Date_Staff_FB']);

	$sql="UPDATE Consent_Release SET 
	Consent_1_FB = '$Consent_1_FB', 
	Consent_2_FB = '$Consent_2_FB', 
	Consent_3_FB = '$Consent_3_FB', 
	Consent_4_FB = '$Consent_4_FB', 
	Date_Sponsor_FB= '$Date_Sponsor_FB', 
	Date_Resident_FB = '$Date_Resident_FB', 
	Date_Staff_FB = '$Date_Staff_FB'
 WHERE Consent_Release.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Facebook Consent Updated!" . "</i>"; 
//		echo $sql;
		header('location: consent_fb.php?operator='.$operator.'&edit='.$ID);

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
		$sql="UPDATE Consent_Release SET 
	Consent_1_FB = NULL, 
	Consent_2_FB = NULL, 
	Consent_3_FB = NULL, 
	Consent_4_FB = NULL, 
	Signature_Sponsor_FB = NULL, 
	Date_Sponsor_FB= NULL, 
	Signature_Resident_FB = NULL, 
	Date_Resident_FB = NULL, 
	Signature_Staff_FB = NULL, 
	Date_Staff_FB = NULL
 WHERE Consent_Release.Enq_ID='$ID'";

	mysqli_query($db, $sql);
	$_SESSION['message'] = "<i>" . "Consent Records deleted!" . "</i>"; 
		header('location: consent_fb.php?operator='.$operator);
}


	$results = mysqli_query($db, "SELECT * FROM Enquiry");


?>
