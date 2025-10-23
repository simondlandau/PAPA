<?php
	session_start();

//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
$operator = htmlspecialchars($_SESSION["id"]) ;
$servername = "192.168.0.27";
$username = "demo";
$password = "demo";
$dbname = "papa";

// Create connection
$db = new mysqli($servername, $username, $password, $dbname, 3306);
// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}
?>
