<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$Sleep_Patterns = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `S_Worker_Intake_Assess` SET `Sleep_Patterns` = '$Sleep_Patterns' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

