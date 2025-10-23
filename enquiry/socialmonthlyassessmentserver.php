<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
	include('/var/www/html/papa/mysqli_connect.php');
 include('var/www/html/papa/database.php'); 
 //include('var/www/html/papa/server.php'); 
	// initialize variables

$operator=$_SESSION["id"];
	$update = false;
	if (isset($_POST['save'])) {
			$Res_ID = mysqli_real_escape_string($db, $_POST['Patient']);
			$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
			$Note_Time = mysqli_real_escape_string($db, $_POST['Note_Time']);
				$sql = "INSERT INTO social_monthly_assessment 
(`Res_ID`, `Enq_ID`, `SW_ID`, `Clr_ID`, `Note_Date`, `Note_Time`)
VALUES
('$Res_ID', 
	(select
		`Enq_ID`
	from
		`Residents`
	where
		`Res_ID` = '$Res_ID'), 
'$operator', 
	(select
		`Clr_ID`
	from
		`Residents`
	where
		`Res_ID` = '$Res_ID'), 
'$Note_Date', '$Note_Time');";

//echo "sql " . $sql . "<br>" . " social worker " . $Social_Worker . " NCM " . $Note_Case_Manager . "<br>";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Interview Saved" . "</i>"; 

$sqlmax="select max(ID)
from `social_monthly_assessment` 
where 
`Res_ID` = '$Res_ID'
and
`SW_ID` = '$operator';";
	
		$headerback = mysqli_query($db,$sqlmax);
			$n = mysqli_fetch_array($headerback);
			$rowid = $n['max(ID)'];

//	 echo " rowid " . $rowid . " <br> sqlmax "  . $sqlmax; ?></br><?php
		header('location: /enquiry/social_monthly_assessment.php?edit='.$rowid.'#Progress_resident');

	}


	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$Res_ID = mysqli_real_escape_string($db, $_POST['Patient']);
			$Social_Worker = mysqli_real_escape_string($db, $_POST['Social_Worker']);
			$Note_Case_Manager = mysqli_real_escape_string($db, $_POST['Note_Case_Manager']);
			$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
			$Note_Time = mysqli_real_escape_string($db, $_POST['Note_Time']);

$Social_Worker = !empty($Social_Worker) ? "'$Social_Worker'" : "NULL";

$sql="UPDATE social_monthly_assessment SET
	Clr_ID = CASE WHEN (select
							Status
						from
							Counsellors
						where
							ID ='$operator') <> 10 THEN '$operator' ELSE '$Note_Case_Manager' END,
	SW_ID = $Social_Worker,
	Note_Date = '$Note_Date', 
	Note_Time = '$Note_Time'
 WHERE social_monthly_assessment.ID='$ID'";
 
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Interview Updated!" . "</i>"; 
//		echo $sql . " legend = " . $legend . "<br> ID = " . $ID . "<br>";
		header('location: /enquiry/social_monthly_assessment.php?edit='.$ID.'#Progress_resident');

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM social_monthly_assessment WHERE ID='$ID'");
	$_SESSION['message'] = "<i>" . "Item deleted!" . "</i>"; 
	header('location: /enquiry/social_monthly_assessment.php');
}


	$results = mysqli_query($db, "SELECT * FROM social_monthly_assessment");


?>
