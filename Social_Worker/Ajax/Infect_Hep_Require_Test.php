<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$Infect_Hep_Require_Test = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Medical_Intake_Assess` SET `Infect_Hep_Require_Test` = '$Infect_Hep_Require_Test' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

