
<?php 
	session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
	ob_start();
echo "something";
	include('/var/www/html/papa/mysqli_connect.php');
 include('var/www/html/papa/database.php'); 
 include('var/www/html/papa/server.php'); 
	// initialize variables

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];
	$update = false;
	if (isset($_POST['save'])) {
$Res_ID = mysqli_real_escape_string($db, $_POST['Res_ID']);
$Enq_ID = mysqli_real_escape_string($db, $_POST['Enq_ID']);
$Clr_ID = mysqli_real_escape_string($db, $_POST['Clr_ID']);
$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
$Note_Time = mysqli_real_escape_string($db, $_POST['Note_Time']);
$sql = "INSERT INTO Sponsor_calls_adhoc 
(Res_ID, Enq_ID, Clr_ID, Note_Date, Note_Time)
VALUES
('$Res_ID', '$Enq_ID', '$Clr_ID', '$Note_Date', '$Note_Time');";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Contact Call Saved" . "</i>"; 

$sqlmax="select max(ID)
from `Sponsor_calls_adhoc` 
where 
`Res_ID` = '$Res_ID'
and
`Clr_ID` = '$Clr_ID';";
	
		$headerback = mysqli_query($db,$sqlmax);

		if (count($headerback) == 1 ) {
			$n = mysqli_fetch_array($headerback);
			$rowid = $n['max(ID)'];

}
	}

	 echo $sql; ?>sql </br><?php
	 echo $rowid; ?>rowid </br><?php

ob_end_flush();
ob_end_clean();

		header('location: /enquiry/sponsor_calls.php?resid='.$Res_ID.'&operator='.$operator.'&rowid='.$rowid);

?>
