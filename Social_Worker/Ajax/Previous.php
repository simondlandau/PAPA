<?php 
	session_start();
$rowid = $_SESSION['enqid'];


include ("./mysqli.php");

$Previous = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Medical` SET `Previous` = '$Previous' where `Enq_ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

