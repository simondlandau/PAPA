<?php 
	session_start();
$rowid = $_SESSION['rowid'];


$mysqli = new mysqli("192.168.0.27","demo","demo","papa");

if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}

$Medical_Treatment = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `monthly_progress_clr` SET `Medical_Treatment` = '$Medical_Treatment' where `ID` = $rowid;";

if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

$mysqli -> close();
?>

