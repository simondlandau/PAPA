<?php
   
include("/var/www/html/papa/conn.php");
 $itemid  = intval($_POST['itemid']);

 //SQL query to get results from database
 //$sql = "update Residents set Clr_ID = 120 where Res_ID = $itemid";

  $sql = "update Residents
    set
           Clr_ID = (CASE
            WHEN Clr_ID <> 120
              THEN 120
              ELSE 120
        END)
where Res_ID = $itemid";
 
$conn->query($sql);
 
 $inssql = "insert into `Clr_Res_Snapshot` (`Date`, `Res_ID`, `Clr_ID`, `Status`) 
values (CURRENT_DATE, $itemid, '120', `Status`)
   ON DUPLICATE KEY UPDATE
    Date = CURRENT_DATE,
    Clr_ID = (CASE
            WHEN 
				`Clr_ID` <> '120'
            THEN
				'120'
              ELSE `Clr_ID`
	        END),
		Res_ID = $itemid,
        `Status` = `Status`";
 
$conn->query($inssql);

 $conn->close();
 
//send a JSON encded array to client
 echo json_encode(array('success'=>1));

