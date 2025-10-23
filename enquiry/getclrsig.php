<?php 
	session_start();
	include('database.php');
?>
<?php


include("/var/www/html/papa/mysqli_connect.php");

	$patient = ($_GET['patient']);
	
	$query = "SELECT `ID` as `Note_Case_Manager_ID`, 
`Signature` as `Note_Case_Manager_Signature`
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
		echo "<img src=/enquiry/Clr_Signatures/" . $row{'Note_Case_Manager_Signature'} . ">";
	}
?>
