<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php

	include('/var/www/html/papa/mysqli_connect.php');

	$country = ($_GET['country']);
	
	$query = "SELECT * FROM `Region` where `Country_ID` = '$country' or isnull(`Country_ID`) order by `Region`";
	
	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
   		echo "<option value=" . $row{'Region_ID'} . " selected>" .  $row{'Region'} . "</option>";
	}
?>
