<?php 
	session_start();
	include('database.php');
?>
<?php

include("/var/www/html/papa/mysqli_connect.php");

	$module = ($_GET['module']);
	$resid = $_SESSION['resid'];
	$query = "select * from `Media` where
`Media`.`Edition` = $module
and
(`Media`.`ID` not in
(select
	`Media_ID`
from
	`Loan`
where
	(`Loan`.`Media_ID` = `Media`.`ID` and
    `Loan`.`Resident_ID` = $resid)))
and
(`Media`.`ID` not in
(select
	`Media_ID`
from
	`Loan_Request`
where
	(`Loan_Request`.`Media_ID` = `Media`.`ID` and
    `Loan_Request`.`Res_ID` = $resid)))
order by `Media`.`Title` asc;";
	
	$result = mysqli_query($db,$query);
		
	while ($row = mysqli_fetch_array($result)) {
   		echo "<option value=" . $row{'ID'} . " selected>" .  $row{'Title'} . "</option>";
	}

?>
