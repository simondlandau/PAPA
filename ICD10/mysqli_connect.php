<?php
define('DB_SERVER', 'remotemysql.com');
define('DB_USERNAME', 'ivr12Rcugv');
define('DB_PASSWORD', '0o54Q2TmiP');
define('DB_NAME', 'ivr12Rcugv');
define('DB_PORT', '3306');
 
/* Attempt to connect to MySQL database */
$db = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME,DB_PORT);
 
// Check connection
if($db === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>
