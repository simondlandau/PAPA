<?php 
	session_start();
	include('database.php');
?>
<?php

	$username = "demo";
	$password = "demo";
	$hostname = "localhost";
	$dbname = "papa";
	$query = "select `ID`, `FirstName` from `Enquiry` where `ID` = 10856";
	$country = 0;
	$country1 = 5;
	
$db = new mysqli($servername, $username, $password, $dbname, 3306);
	$country = ($_GET['country']);
	echo "country Head = "  . $country;?><br><?php
if ($country == 1) {
echo "1 " . $country;
}	
elseif ($country == 2) {
echo "2 " . $country;
}	
elseif ($country == 3) {
echo "3 " . $country;
}	
else {echo "none " . $country;
}
?>

