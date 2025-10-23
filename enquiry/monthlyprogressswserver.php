<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

	// initialize variables
$operator=$_SESSION["id"];
	$update = false;
	if (isset($_POST['save'])) {
			$Res_ID = mysqli_real_escape_string($db, $_POST['Patient']);
			$Social_Worker = mysqli_real_escape_string($db, $_POST['Social_Worker']);
			$Note_Case_Manager = mysqli_real_escape_string($db, $_POST['Note_Case_Manager']);
			$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
				$sql = "INSERT INTO monthly_progress_clr 
(Res_ID, Enq_ID, Clr_ID, Note_Date, Publish)
VALUES
('$Res_ID', (select
		`ID`
	from
		`Enquiry`
	where
		`Enquiry`.`Resident_Number` = '$Res_ID'),
'$operator', '$Note_Date', '1');";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "ProgressNote Saved" . "</i>"; 
$sqlmax="select max(ID)
from `monthly_progress_clr`
where 
`Res_ID` = '$Res_ID'
and
`Clr_ID` = '$operator';";

		$headerback = mysqli_query($db,$sqlmax);

		if (count($headerback) == 1 ) {
			$n = mysqli_fetch_array($headerback);
			$rowid = $n['max(ID)'];
	}



	// echo $sql; ?></br><?php
		header('location: /enquiry/monthly_progress_sw.php?edit='.$rowid.'#Strengths');

	}


	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$Res_ID = mysqli_real_escape_string($db, $_POST['Patient']);
			$Social_Worker = mysqli_real_escape_string($db, $_POST['Social_Worker']);
			$Note_Case_Manager = mysqli_real_escape_string($db, $_POST['Note_Case_Manager']);
			$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
			$Publish = $_POST['Publish'];

$Social_Worker = !empty($Social_Worker) ? "'$Social_Worker'" : "NULL";

$sql="UPDATE `papa`.`monthly_progress_clr` SET
	`Clr_ID` = (CASE WHEN (select
							`Status`
						from
							`Counsellors`
						where
							`ID` ='$operator') <> 10 THEN '$operator' ELSE `Clr_ID` END),
	`SW_ID` = $Social_Worker,
	`Note_Date` = '$Note_Date', 
	`Publish` = '$Publish'
 WHERE (`papa`.`monthly_progress_clr`.`ID`='$ID');";
 
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Progress Note Updated!" . "</i>"; 
//		echo $sql;
		header('location: /enquiry/monthly_progress_sw.php?edit='.$ID.'#Strengths');

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM monthly_progress_clr WHERE ID='$ID'");
	$_SESSION['message'] = "<i>" . "Item deleted!" . "</i>"; 
	header('location: /enquiry/monthly_progress_sw.php');
//		echo $sql;
}


	$results = mysqli_query($db, "SELECT * FROM monthly_progress_clr");


?>
