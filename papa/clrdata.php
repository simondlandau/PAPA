<?php
//setting header to json
header('Content-Type: application/json');

//database
define('DB_HOST', '192.168.0.27');
define('DB_USERNAME', 'demo');
define('DB_PASSWORD', 'demo');
define('DB_NAME', 'papa');

//get connection
$mysqli = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

if(!$mysqli){
  die("Connection failed: " . $mysqli->error);
}

//query to get data from the table
$query = sprintf("select
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Residents`.`Clr_ID` = `Counsellors`.`ID`) as `resclr`,
	count(`Res_ID`) as `heads`
from
	`Residents`
where
	(isnull(D_Date) and `Lock` = 1)
	and
	(`Status` = 3
    or
	`Status` = 4
    or
	`Status` = 28
    or
	`Status` = 29
    or
	`Status` = 34)
    group by `Clr_ID`;");

//execute query
$result = $mysqli->query($query);

//loop through the returned data
$data = array();
foreach ($result as $row) {
  $data[] = $row;
}

//free memory associated with result
$result->close();

//close connection
$mysqli->close();

//now print the data
print json_encode($data);
