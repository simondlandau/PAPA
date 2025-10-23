<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php

include("/var/www/html/papa/mysqli_connect.php");

	$town = ($_GET['town']);
	
	$query = "SELECT * FROM `Country` where `Country_ID` = '$town' order by `Country`";
	
	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
   		echo "<option value=" . $row{'Country_ID'} . " selected>" .  $row{'Country'} . "</option>";
	}
?>
