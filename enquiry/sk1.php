<!DOCTYPE html>
<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
//if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
//    header("location: /papa/login/login.php");
//    exit;
//}
include("/var/www/html/papa/mysqli_connect.php");
?>

<html>
<head>
  <title>PAPA - Safekeeping</title>
</head>
<body>

<h2>Safekeeping Details</h2>

<table border="2">
 <thead>
    <tr>
      <th>Date In</th>
      <th>Item</th>
      <th>Res. Sign In</th>
      <th>Staff Sign</th>
      <th>Date Out</th>
      <th>Res. Sign Out</th>
    </tr>
  </thead>
  <tbody>

<?php

// include "dbConn.php"; // Using database connection file here

$records = mysqli_query($db,"SELECT * FROM `Safekeeping` "); // fetch data from database

while($data = mysqli_fetch_array($records))
{
?>
  <tr>
    <td><?php echo $data['Date_In']; ?></td>
    <td><?php echo $data['Item']; ?></td>
    <td><?php echo $data['Signature_Resident_Safekeeping_In']; ?></td>
    <td><?php echo $data['Signature_Staff_Safekeeping']; ?></td>
    <td><?php echo $data['Date_Out']; ?></td>
    <td><?php echo $data['Signature_Resident_Safekeeping_Out']; ?></td>
    
  </tr>	
<?php
}
?>
</table>

<?php mysqli_close($db); // Close connection ?>

</body>
</html>
