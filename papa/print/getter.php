<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php

	include('/var/www/html/papa/mysqli_connect.php');

	$choice = ($_GET['choice']);
	
	$query = "SELECT * FROM Region where Country_ID = '$choice'";
	
	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
   		echo "<option>" . $row{'Region'} . "</option>";
	}
?>
