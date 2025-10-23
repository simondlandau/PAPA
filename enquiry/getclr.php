<?php 
	session_start();
	include('database.php');
?>
<?php

include("/var/www/html/papa/mysqli_connect.php");

	$patient = ($_GET['patient']);
	
	$query = "SELECT `ID` as `Note_Case_Manager_ID`, 
`CFName` as `Note_Case_Manager`
FROM `Counsellors` 
where
(select
	`Clr_ID`
from
	`Residents`
where
	`Residents`.`Res_ID` = '$patient') = `Counsellors`.`ID`;";
	
	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
   		echo "<option value=" . $row{'Note_Case_Manager_ID'} . " selected>" .  $row{'Note_Case_Manager'} . "</option>";
	}
?>
