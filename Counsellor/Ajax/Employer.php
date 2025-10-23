<?php 
	session_start();
$rowid = $_SESSION['rowid'];

include ("./mysqli.php");

$Employer = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Enquiry` SET `Employer` = '$Employer' where `Resident_Number` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

 $mysqli -> close();
?>

