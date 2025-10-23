<?php

$servername = "localhost";
$username = "demo";
$password = "demo";
$dbname = "papa";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, 3306);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
