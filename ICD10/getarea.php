<?php 
	session_start();
	include('database.php');
?>
<?php
include("/var/www/html/papa/mysql-_connect.php");

	$country = ($_GET['country']);
	
	$query = "SELECT * FROM `Region` where `Country_ID` = '$country' order by `Region`";
	
	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
   		echo "<option value=" . $row{'Region_ID'} . " selected>" .  $row{'Region'} . "</option>";
	}
?>
