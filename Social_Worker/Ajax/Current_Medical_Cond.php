<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$Current_Medical_Cond = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Medical_Intake_Assess` SET `Current_Medical_Cond` = '$Current_Medical_Cond' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

