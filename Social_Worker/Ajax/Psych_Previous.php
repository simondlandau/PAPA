<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$Psych_Previous = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `S_Worker_Intake_Assess` SET `Psych_Previous` = '$Psych_Previous' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

