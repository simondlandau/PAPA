<?php 
	session_start();
$rowid = $_SESSION['rowid'];


$mysqli = new mysqli("192.168.0.27","demo","demo","papa");

if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}

$Progress_resident = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `social_monthly_assessment` SET `Progress_resident` = '$Progress_resident' where `ID` = $rowid;";

if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

$mysqli -> close();
?>

