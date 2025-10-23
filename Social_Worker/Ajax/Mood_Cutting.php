<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$Mood_Cutting = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Medical_Intake_Assess` SET `Mood_Cutting` = '$Mood_Cutting' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

