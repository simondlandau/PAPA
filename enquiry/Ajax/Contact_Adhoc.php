<?php 
	session_start();
$rowid = $_SESSION['rowid'];


$mysqli = new mysqli("192.168.0.27","demo","demo","papa");

if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}

$Call_Content = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Sponsor_calls_adhoc` SET `Call_Content` = concat('<font color=blue><b>(ad-hoc call:) </b></font>', '$Call_Content') where `ID` = $rowid;";

if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

$mysqli -> close();
?>

