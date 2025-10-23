<?php 
	session_start();
	echo "START";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
//	include('/var/www/html/papa/database.php');
?>
<?php

include("/var/www/html/papa/mysqli_connect.php");

	$country = ($_GET['country']);
echo " country " . $country ."<br">;	
	$query = "SELECT * FROM `Region` where `Country_ID` = '$country' or isnull(`Country_ID`) order by `Region`";
echo " sql " . $query ."<br">;	
	
/*	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
   		echo "<option value=" . $row{'Region_ID'} . " selected>" .  $row{'Region'} . "</option>";
	}*/
	
?>
