<?php 
	session_start();
$rowid = $_SESSION['enqid'];


include ("./mysqli.php");

$Drug_of_Choice_2 = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Medical` SET `Drug_of_Choice_2` = '$Drug_of_Choice_2' where `Enq_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

