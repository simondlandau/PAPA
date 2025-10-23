<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$Infect_High_Risk = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Medical_Intake_Assess` SET `Infect_High_Risk` = '$Infect_High_Risk' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

