<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$Res_ID = mysqli_real_escape_string($db, $_POST['Res_ID']);
			$ID_Res_ID = mysqli_real_escape_string($db, $_POST['ID_Res_ID']);
			$AdmName = mysqli_real_escape_string($db, $_POST['AdmName']);
			$Consent_1 = mysqli_real_escape_string($db, $_POST['Consent_1']);
			$Contact_1 = mysqli_real_escape_string($db, $_POST['Contact_1']);
			$Email_1 = mysqli_real_escape_string($db, $_POST['Email_1']);
			$Consent_2 = mysqli_real_escape_string($db, $_POST['Consent_2']);
			$Contact_2 = mysqli_real_escape_string($db, $_POST['Contact_2']);
			$Email_2 = mysqli_real_escape_string($db, $_POST['Email_2']);
			$Consent_3 = mysqli_real_escape_string($db, $_POST['Consent_3']);
			$Contact_3 = mysqli_real_escape_string($db, $_POST['Contact_3']);
			$Email_3 = mysqli_real_escape_string($db, $_POST['Email_3']);
			$Consent_4 = mysqli_real_escape_string($db, $_POST['Consent_4']);
			$Contact_4 = mysqli_real_escape_string($db, $_POST['Contact_4']);
			$Email_4 = mysqli_real_escape_string($db, $_POST['Email_4']);
			$Sign_Date_Clr = mysqli_real_escape_string($db, $_POST['Sign_Date_Clr']);
			$Sign_Date_Res = mysqli_real_escape_string($db, $_POST['Sign_Date_Res']);
			$Signature_Clr = mysqli_real_escape_string($db, $_POST['Signature_Clr']);
			$Notes_Desc = mysqli_real_escape_string($db, $_POST['Notes_Desc']);
			$Notes = $_POST['Notes'];

if ($Notes <> 1){$Notes_Desc = NULL;}

	$sql="UPDATE Consent_Release SET Enq_ID='$ID', Consent_1='$Consent_1',  Contact_1='$Contact_1', Email_1='$Email_1', Consent_2='$Consent_2',  Contact_2='$Contact_2', Email_2='$Email_2', Consent_3='$Consent_3',  Contact_3='$Contact_3', Email_3='$Email_3', Consent_4='$Consent_4',  Contact_4='$Contact_4', Email_4='$Email_4', Notes='$Notes_Desc', Notes_ID='$Notes', Sign_Date_Clr='$Sign_Date_Clr',  Sign_Date_Res='$Sign_Date_Res', Signature_Clr='$Signature_Clr' WHERE Enq_ID='$ID'";
		mysqli_query($db, $sql);
//	echo $sql ?><br><?php
		$_SESSION['message'] = "<i>" . "Consent to Release Information Updated!" . "</i>"; 
		header('location: consent_release.php?edit='.$ID.'&operator='.$operator);
	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM `papa`.`Consent_Release` WHERE `Enq_ID` = $ID");
		$_SESSION['message'] = "<i>" . "Consent to Release Information Deleted!" . "</i>"; 
		echo $sql;
		header('location: consent_release.php?operator='.$operator);
	}


	$results = mysqli_query($db, "SELECT * FROM Consent_Release");


?>
