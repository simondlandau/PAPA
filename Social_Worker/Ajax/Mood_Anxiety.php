<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$Mood_Anxiety = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Medical_Intake_Assess` SET `Mood_Anxiety` = '$Mood_Anxiety' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

