<?php
$servername = "192.168.0.133";
$username = "demo";
$password = "demo";
$dbname = "DOOR_Suite";

// Create connection
$db = new mysqli($servername, $username, $password, $dbname, 3366);
// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

?>
