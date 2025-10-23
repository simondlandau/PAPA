<?php
   
include("/var/www/html/papa/conn.php");
 $itemid  = intval($_POST['itemid']);
 $citemid  = intval($_POST['citemid']);
 //SQL query to get results from database
 $sql = "UPDATE Residents SET Clr_ID = 96 where Res_ID = $citemid";
 $conn->query($sql);

 $conn->close();
 
//send a JSON encded array to client
 echo json_encode(array('success'=>1));
 

