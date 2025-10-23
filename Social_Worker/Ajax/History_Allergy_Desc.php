<?php 
	session_start();
$rowid = $_SESSION['rowid'];


include ("./mysqli.php");

$History_Allergy_Desc = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Medical_Intake_Assess` SET `History_Allergy_Desc` = '$History_Allergy_Desc' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

