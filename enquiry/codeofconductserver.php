<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');
	if(isset($_POST['save'])){
    }
	// initialize variables
	$update = false;
	if (isset($_POST['save'])) {
	}


	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			
			$operator = $_POST['operator'];
			$Signature_Date_CoC = mysqli_real_escape_string($db, $_POST['Signature_Date_CoC']);

	$sql="UPDATE Consent_Release SET 
	Signature_Date_CoC = '$Signature_Date_CoC'
 WHERE Consent_Release.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Code of Conduct Updated!" . "</i>"; 
//		echo $sql ;
		header('location: Code_of_Conduct.php?operator='.$operator.'&edit='.$ID);

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
		$sql="UPDATE Consent_Release SET 
	Signature_Resident_CoC = NULL, 
	Signature_Staff_CoC = NULL, 
	Signature_Date_CoC = NULL, 
 WHERE Consent_Release.Enq_ID='$ID'";

	mysqli_query($db, $sql);
	$_SESSION['message'] = "<i>" . "Code of Conduct Records deleted!" . "</i>"; 
		header('location: Code_of_Conduct.php?operator='.$operator);
}


	$results = mysqli_query($db, "SELECT * FROM Enquiry");


?>
