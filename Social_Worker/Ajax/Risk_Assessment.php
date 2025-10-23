<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$Risk_Assessment = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `S_Worker_Intake_Assess` SET `Risk_Assessment` = '$Risk_Assessment' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

