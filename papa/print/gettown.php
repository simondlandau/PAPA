<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php

	include('/var/www/html/papa/mysqli_connect.php');

	$region = ($_GET['region']);
	
	$query = "SELECT * FROM `Town` where `Region_ID` = '$region' or isnull(`Region_ID`) order by `Town`";
	
	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
   		echo "<option value=" . $row{'ID'} . " selected>" .  $row{'Town'} . "</option>";
	}
?>
