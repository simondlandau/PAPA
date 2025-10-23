<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
$rowid = $_SESSION['rowid'];

include ("./mysqli.php");

$Psychiatric_Medication_Abuse = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Clr_Intake_Assess` SET `Psychiatric_Medication_Abuse` = '$Psychiatric_Medication_Abuse' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

