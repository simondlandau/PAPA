<?php
   
 require_once('/var/www/html/papa/conn.php');
 $itemid  = intval($_POST['itemid']);

 //SQL query to get results from database
 $sql = "update Rooms set Res_ID = $itemid where ID = 332";
$conn->query($sql);

 $sql = "update Residents set Status = 4 where Res_ID = $itemid";
 $conn->query($sql);
 
 $sql = "update Residents set Clr_ID = 5 where Res_ID = $itemid";
 $conn->query($sql);
 
 $conn->close();
 
//send a JSON encded array to client
 echo json_encode(array('success'=>1));

