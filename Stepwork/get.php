<?php
  //include connection file 
 	include('/var/www/html/papa/database.php');
include('../enquiry/mysqli_connect.php');
 
$editData = $_POST['data'];


// Add your validation and save data to database
       $sql = "UPDATE Step1_lifestory SET Story = '$editData' WHERE Res_ID='1250'";
       echo $sql;
       $status = mysqli_query($db, $sql) or die("database error:". mysqli_error($db));
echo $editData;
?>
