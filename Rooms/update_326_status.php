<?php
   
 require_once('/var/www/html/papa/conn.php');
 $itemid  = intval($_POST['itemid']);

 //SQL query to get results from database
 $sql = "update Rooms set Res_ID = $itemid where ID = 326";
$conn->query($sql);
 
 $conn->close();
 
//send a JSON encded array to client
 echo json_encode(array('success'=>1));

