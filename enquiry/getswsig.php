<?php 
	session_start();
	include('database.php');
?>
<?php

include("/var/www/html/papa/mysqli_connect.php");

	$swid = ($_GET['swid']);
	
	$query = "SELECT `ID` as `Social_Worker_ID`, 
`Signature` as `Social_Worker_Signature`
FROM `Counsellors` 
where
`Counsellors`.`ID` = $swid;";
	
	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
		echo "<img src=/enquiry/Clr_Signatures/" . $row{'Social_Worker_Signature'} . ">";
	}
?>
