<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');
	if(isset($_POST['save'])){
    }
	// initialize variables
				$Signature_Staff = $_POST['sigstaff'];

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
			$Accompanied_By = mysqli_real_escape_string($db, $_POST['Accompanied_By']);
			$Intake_Screen = $_POST['Intake_Screen'];
			$Admission_Docs = $_POST['Admission_Docs'];
			$ID_Copied = $_POST['ID_Copied'];
			$Med_Aid_Copied = $_POST['Med_Aid_Copied'];
			$Rights_Explained = $_POST['Rights_Explained'];
			$Treatment_Discussed = $_POST['Treatment_Discussed'];
			$Contact_Discussed = $_POST['Contact_Discussed'];
			$Consent_Form = $_POST['Consent_Form'];
			$Contact_No = $_POST['Contact_No'];
			$MDT_Result = $_POST['MDT_Result'];
			$Bag_Search = $_POST['Bag_Search'];
			$Safekeeping = $_POST['Safekeeping'];
			$Handover = $_POST['Handover'];
			$Doctor_Appointment = $_POST['Doctor_Appointment'];
			$Signature_Name = mysqli_real_escape_string($db, $_POST['Signature_Name']);
			$Signature_Date = mysqli_real_escape_string($db, $_POST['Signature_Date']);

	$sql="UPDATE Enquiry SET ID='$ID',  FirstName='$FirstName', LastName='$LastName' WHERE ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Enquiry Updated!" . "</i>"; 
//		echo $sql; ?><br><?php
		header('location: checklist.php??operator='.$operator.'&edit='.$ID);

	$sql="UPDATE Admission_Checklist SET 
	A_Date = '$A_Date',
	Accompanied_By = '$Accompanied_By', 
	Contact_No = '$Contact_No', 
	Intake_Screen = '$Intake_Screen', 
	Admission_Docs = '$Admission_Docs', 
	ID_Copied = '$ID_Copied', 
	Med_Aid_Copied = '$Med_Aid_Copied', 
	Rights_Explained = '$Rights_Explained', 
	Treatment_Discussed= '$Treatment_Discussed', 
	Contact_Discussed = '$Contact_Discussed', 
	Consent_Form = '$Consent_Form', 
	MDT_Result = '$MDT_Result', 
	Bag_Search = '$Bag_Search',
	Safekeeping = '$Safekeeping',
	Handover = '$Handover',
	Doctor_Appointment = '$Doctor_Appointment',
	Signature_Name = '$Signature_Name',
	Signature_Staff = '$Signature_Staff',
	Signature_Date = '$Signature_Date'
 WHERE Admission_Checklist.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Admission Checklist Updated!" . "</i>"; 
//			echo $sql . "<br> POST " . $_POST['sigstaff'] . "<br> signature " . $Signature_Staff;
		header('location: checklist.php?operator='.$operator.'&edit='.$ID);

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM `papa`.`Admission_Checklist` WHERE `Enq_ID` = $ID");
	$_SESSION['message'] = "<i>" . "Checklist  deleted!" . "</i>"; 
		header('location: checklist.php?operator='.$operator);
}


//	$results = mysqli_query($db, "SELECT * FROM Enquiry");


?>
