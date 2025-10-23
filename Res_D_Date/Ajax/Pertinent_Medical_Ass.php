<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
$rowid = $_SESSION['rowid'];

include ("./mysqli.php");

$Pertinent_Medical_Ass = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Discharge` SET `Pertinent_Medical_Ass` = '$Pertinent_Medical_Ass' where `Res_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

