<?php
define('DB_SERVER', '192.168.0.27');
define('DB_USERNAME', 'demo');
define('DB_PASSWORD', 'demo');
define('DB_NAME', 'papa');
define('DB_PORT', '3306');
 
/* Attempt to connect to MySQL database */
$mysqli = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME,DB_PORT);
 
// Check connection
if($mysqli === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>
