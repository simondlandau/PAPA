<?php 
	session_start();
$rowid = $_SESSION['rowid'];
echo "sess ";

$mysqli = new mysqli("192.168.0.27","demo","demo","papa");

if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}

$Individual_Session = $mysqli -> real_escape_string($_GET['content']);

   $sql = "UPDATE `Process_Notes_SW` SET `Individual_Session` = '$Individual_Session' where `ID` = $rowid;";
echo $sql;
if (!$mysqli -> query($sql)) {
  printf("%d Row inserted.\n", $mysqli->affected_rows);
}

$mysqli -> close();
?>

