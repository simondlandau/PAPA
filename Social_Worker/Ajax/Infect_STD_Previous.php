<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$Infect_STD_Previous = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Medical_Intake_Assess` SET `Infect_STD_Previous` = '$Infect_STD_Previous' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

