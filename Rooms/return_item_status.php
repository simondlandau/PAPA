<?php
   
 require_once('/var/www/html/papa/conn.php');
 $itemid  = intval($_POST['itemid']);
 $citemid  = intval($_POST['citemid']);
 //SQL query to get results from database
 $sql = "update Rooms set Res_ID = null where Res_ID = $itemid";
 $conn->query($sql);

 $sql = "UPDATE Residents
SET Status = 
(CASE when
	(select
		Male_Female
	from
		Enquiry
	where
		Enquiry.Resident_Number = Residents.Res_ID) = 'Male'
	then 3
  ELSE 29
END)
where Residents.Res_ID = $itemid";
 $conn->query($sql);
 
 $conn->close();
 
//send a JSON encded array to client
 echo json_encode(array('success'=>1));

