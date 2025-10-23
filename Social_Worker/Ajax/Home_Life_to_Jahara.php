<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$Home_Life_to_papa = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `S_Worker_Intake_Assess` SET `Home_Life_to_papa` = '$Home_Life_to_papa' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

