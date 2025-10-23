<?php
 
// error_reporting(E_ERROR | E_PARSE);

$servername = "fdb25.runhosting.com";
$username = "3187459_suite";
$password = "s3nd@Freehosting";
$dbname = "3187459_suite";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, 3306);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

$sqlIncomplete    = "select Res_ID, FirstName, LastName,
(select
	CFName
from
	Counsellors
where
	Residents.Clr_ID = Counsellors.ID) as Clr
from
	Residents
where
        Res_ID = 5;";
        
		$result = mysqli_query($db,$sqlIncomplete);

		if (count($result) == 1 ) {
			$n = mysqli_fetch_array($result);
			$Clr = $n['Clr'];
	}

echo $$Clr;

?>

