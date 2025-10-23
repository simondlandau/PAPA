<?php 
	session_start();
?>
<?php
	include('../papa/mysqli_connect.php');
	if(isset($_POST['save'])){
    }
	// initialize variables
	$update = false;
	if (isset($_POST['save'])) {

	}


	if (isset($_POST['Weekno'])) {
			$Weekno = $_POST['Weekno'];

	$servsql="UPDATE Filter_Case_Management SET 
	Extend = '$Weekno' WHERE Filter_Case_Management.ROW=1";
		mysqli_query($db, $servsql);
		$_SESSION['message'] = "<i>" . "Week Updated!" . "</i>"; 
		echo $servsql;
		header('location: Clr_Res_Allocation.php');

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
//		header('location: index.php);
}


	$results = mysqli_query($db, "SELECT * FROM Filter_Case_Management");


?>
