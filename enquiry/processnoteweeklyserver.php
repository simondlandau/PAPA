<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');
 include('var/www/html/papa/database.php'); 
 include('var/www/html/papa/server.php'); 
	// initialize variables

$operator=$_SESSION["id"];
	$update = false;
	if (isset($_POST['save'])) {
			$Res_ID = mysqli_real_escape_string($db, $_POST['Patient']);
			$Social_Worker = mysqli_real_escape_string($db, $_POST['Social_Worker']);
			$Note_Case_Manager = mysqli_real_escape_string($db, $_POST['Note_Case_Manager']);
			$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
			$Note_Time = mysqli_real_escape_string($db, $_POST['Note_Time']);
				$sql = "INSERT INTO Process_Notes_weekly 
(Res_ID, Enq_ID, Clr_ID, Note_Date, Note_Time, Publish)
VALUES
('$Res_ID', '$Res_ID', '$operator', '$Note_Date', '$Note_Time', '1');";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Process Note Saved" . "</i>"; 

$sqlmax="select max(ID)
from `Process_Notes_weekly` 
where 
`Res_ID` = '$Res_ID'
and
`Clr_ID` = '$operator';";
	
		$headerback = mysqli_query($db,$sqlmax);
$rowid = $headerback->fetch_array()['max(ID)'] ?? '';
//if (count($headerback) == 1 ) {
//			$n = mysqli_fetch_array($headerback);
//			$rowid = $n['max(ID)'];
//	}

	// echo $sql; ?></br><?php
		header('location: /enquiry/process_notes_weekly.php?edit='.$rowid.'#Individual_Session');

	}


	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$Res_ID = mysqli_real_escape_string($db, $_POST['Patient']);
			$Social_Worker = mysqli_real_escape_string($db, $_POST['Social_Worker']);
			$Note_Case_Manager = mysqli_real_escape_string($db, $_POST['Note_Case_Manager']);
			$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
			$Note_Time = mysqli_real_escape_string($db, $_POST['Note_Time']);

$Social_Worker = !empty($Social_Worker) ? "'$Social_Worker'" : "NULL";

$sql="UPDATE Process_Notes_weekly SET
	Clr_ID = CASE WHEN (select
							Status
						from
							Counsellors
						where
							ID ='$operator') <> 10 THEN '$operator' ELSE '$Note_Case_Manager' END,
	SW_ID = $Social_Worker,
	Note_Date = '$Note_Date', 
	Note_Time = '$Note_Time'
 WHERE Process_Notes_weekly.ID='$ID'";
 
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Process Note Updated!" . "</i>"; 
//		echo $sql . " legend = " . $legend . "<br> ID = " . $ID . "<br>";
		header('location: /enquiry/process_notes_weekly.php?edit='.$ID.'#Individual_Session');

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM Process_Notes_weekly WHERE ID='$ID'");
	$_SESSION['message'] = "<i>" . "Item deleted!" . "</i>"; 
	header('location: /enquiry/process_notes_weekly.php');
}


	$results = mysqli_query($db, "SELECT * FROM Process_Notes_weekly");


?>
