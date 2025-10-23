<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php

include("/var/www/html/papa/mysqli_connect.php");

	$country = ($_GET['country']);
	
	$query = "SELECT * FROM `Town` where `Country_ID` = '$country' or `ID` = '197' order by `Town`";
	
	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
   		echo "<option value=" . $row{'ID'} . " selected>" .  $row{'Town'} . "</option>";
	}
?>
