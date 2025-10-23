<?php 
	session_start();
	include('database.php');
?>
<?php

include("/var/www/html/papa/mysqli_connect.php");

//	$dbhandle = mysqli_connect($hostname, $username, $password, 3366) or die("Unable to connect to MySQL");
//	$selected = mysqli_select_db("DOOR_Suite", $dbhandle) or die("Could not select examples");
	$choice = ($_GET['choice']);
	
	$query = "SELECT * FROM Region where Country_ID = '$choice'";
	
	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
   		echo "<option>" . $row{'Region'} . "</option>";
	}
?>
