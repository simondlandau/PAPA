<?php
include_once '/var/www/html/papa/pdoconf.php';
try
{
    $database = new Connection();
    $db = $database->openConnection();
    $sql = "select 
    `Res_ID`,
	concat(`FirstName`, " ", `LastName`) as `ResName`,
    `FirstName`,
    `LastName`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`) as `ID_Res_ID`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Residents`.`Clr_ID` = `Counsellors`.`ID`) as `CurClr`
from
	`Residents`
where
	isnull(`D_Date`)
and
	(`Status` = 3
    or
    `Status` = 4
    or  
    `Status` = 28
    or
    `Status` = 29)
    order by
	`FirstName`, `LastName`;" ;
    foreach ($db->query($sql) as $row) {
    echo " ID: ".$row['ID_Res_ID'] . "<br>";
    echo " Name: ".$row['FirstName'] . "<br>";
    echo " Last Name: ".$row['LastName'] . "<br>";
    echo " concat: ".$row['ResName'] . "<br>";
    }
}
catch (PDOException $e)
{
    echo "There is some problem in connection: " . $e->getMessage();
}
?>
