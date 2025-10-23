<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php

	include('/var/www/html/papa/mysqli_connect.php');

	$query = "select `ID`, `FirstName` from `Enquiry` ";


$db = new mysqli($servername, $username, $password, $dbname, 3306);
	$status = ($_GET['status']);

if ($status == 1) {
	$query = "SELECT 
    `ID`, `FirstName`
FROM
    `Enquiry`
WHERE
	isnull(`Resident_Number`) and `Keep` = 1
ORDER BY `Enquiry`.`ID` DESC;";
	} 
	
elseif ($status == 2) {
	$query = "SELECT 
    `ID`, `FirstName`
FROM
    `Enquiry`
WHERE
		not isnull(`Enquiry`.`Resident_Number`)
			AND (ISNULL((SELECT 
						`D_Date`
					FROM
						`Residents`
					WHERE
						`Residents`.`Res_ID` = `Enquiry`.`Resident_Number`)))
ORDER BY `Enquiry`.`Resident_Number` DESC;";
	} 
elseif ($status == 3) {
	$query = "SELECT 
    `ID`, `FirstName`
FROM
    `Enquiry`
WHERE
		not isnull(`Enquiry`.`Resident_Number`)
			AND (NOT ISNULL((SELECT 
						`D_Date`
					FROM
						`Residents`
					WHERE
						`Residents`.`Res_ID` = `Enquiry`.`Resident_Number`)))
ORDER BY `Enquiry`.`Resident_Number` DESC;";
	} 
	else {$query = "select `ID`, `FirstName` from `Enquiry`;";
	}

	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
   		echo "<option value=" . $row{'ID'} . " selected>" .  $row{'FirstName'} . "</option>";
	}
?>
