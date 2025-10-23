<?php 
	session_start();
	include('database.php');
?>
<?php


include("/var/www/html/papa/mysqli_connect.php");

	$clragree = ($_GET['clragree']);
	
	$query = "SELECT `ID` as `Signature_Clr_Agree_ID`, 
`Signature` as `Signature_Clr_Agree`
FROM `Counsellors` 
where
`Counsellors`.`ID` = $clragree;";
	
	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
		echo "<img src=/enquiry/Clr_Signatures/" . $row{'Signature_Clr_Agree'} . " width='200' height='20' >";
	}
?>
