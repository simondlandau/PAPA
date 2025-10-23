<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
?>
<?php
	include('../../papa/mysqli_connect.php');
	// initialize variables
	$update = false;
	if (isset($_POST['save'])) {
	}

	if (isset($_POST['update'])) {
			$Res_ID = $_POST['Res_ID'];
			$Prev_Clr = $_POST['Prev_Clr'];
			$Prev_Clr_ID = $_POST['changeclr'];
			$Prev_Clr_File_ID = $_POST['Prev_Clr_File_ID'];
			$filed = $_POST['filed'];
			$cfiled = $_POST['cfiled'];
			$complete = $_POST['complete'];
			$returnto = $_POST['returnto'];	
			
$nfiled = date("Y-m-d", strtotime($filed));
$cfiled = date("Y-m-d", strtotime($cfiled));
$filed = !empty($filed) ? "'$nfiled'" : "'$cfiled'";

$complete = !empty($complete) ? "'$complete'" : "NULL";

	$servsql="UPDATE Clr_Res_Snapshot SET 
	Clr_ID = '$Prev_Clr_ID' WHERE Clr_Res_Snapshot.ID='$Prev_Clr_File_ID'";
//	echo "snapshot " . $servsql . " cf " . $cfiled . " f " . $filed ."<br>";
		mysqli_query($db, $servsql);
		$_SESSION['message'] = "<i>" . "Counsellor Updated!" . "</i>"; 
//		echo $servsql;
//		header('location: index.php');
//		Case_Filed = " . ($filed==NULL ? " . ($cfiled==NULL ? "NULL" : "'$cfiled'") . " : "'$filed'") . ",Complete_Date= " . ($complete==NULL ? "NULL" : "'$complete'") . "


	$filesql="UPDATE Residents SET 
	Case_Filed = $filed, Complete_Date= $complete
	WHERE Residents.Res_ID='$Res_ID'";
		echo $filesql . " return to page_no " . $page_no . " - cfiled - " . $cfiled . " filed - " . $filed . " complete - " . $complete;
//	echo "res " . $filesql . " cf " . $cfiled . " f " . $filed ."<br>";
		mysqli_query($db, $filesql);
		$_SESSION['message'] = "<i>" . "File Reviewed!" . "</i>"; 
		echo $filesql . " return to page_no " . $page_no . " - cfiled - " . $cfiled . " filed - " . $filed . " complete - " . $complete;
		header('location: index.php?page_no=' . $returnto);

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


	$results = mysqli_query($db, "SELECT * FROM Clr_Res_Snapshot");


?>
