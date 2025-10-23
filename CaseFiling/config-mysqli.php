<?php
$servername = "192.168.0.133";
$username = "demo";
$password = "demo";
$dbname = "DOOR_Suite";

// Create connection
$connection = new mysqli($servername, $username, $password, $dbname, 3366);
// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

?>
