<?php 
	session_start();
$rowid = $_SESSION['rowid'];

include ("./mysqli.php");

$Job_Enjoy = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Clr_Intake_Assess` SET `Job_Enjoy` = '$Job_Enjoy' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

