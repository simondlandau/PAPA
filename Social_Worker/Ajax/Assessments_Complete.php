<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$Assessments_Complete = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `S_Worker_Intake_Assess` SET `Assessments_Complete` = '$Assessments_Complete' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

