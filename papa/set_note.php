<?php
/*$servername = "192.168.0.27";
$username = "demo";
$password = "demo";
$dbname = "dolibarrdebian";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);*/
$this_dir = dirname(__FILE__);

// admin's parent dir path can be represented by admin/..
$parent_dir = realpath($this_dir . '/..');

// concatenate the target path from the parent dir path
$tuck = $parent_dir . '/telegram/' . 'tuck.msg';
$tuckmsg = $parent_dir . '/telegram/' . 'tuckmsg.msg';

unlink($tuck);
unlink($tuckmsg);

echo "Deleted ".$tuck." Deleted ".$tuckmsg;
?>
