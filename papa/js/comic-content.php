<?php 
	session_start();
include('../mysqli_connect.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];

$sql = "SELECT COMIC.ID, Comic_Name, Publisher_Name from COMIC, PUBLISHER where COMIC.Publisher_ID = PUBLISHER.ID order by COMIC.Comic_Name;";
echo "<table>";
$stmt = mysqli_query($db, $sql);
$column_count = mysqli_num_fields($stmt);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < $column_count; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><a href='edit.php?function=edit&id=$row[0]'>Edit</a></td>";
     echo "  <td><a href='delete.php?function=delete&id=$row[0]'>Delete</a></td>";
     echo "</tr>";
}
echo "</table>";
echo "<a href='edit.php?function=new'>Create new comic</a>";
$sql = "SELECT ID, name, email, created, Additional_Treatment_Goals from Treatment_Goals;";
echo "<table>";
$stmt = mysqli_query($db, $sql);
$column_count = mysqli_num_fields($stmt);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < $column_count; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><a href='edit.php?function=edit&id=$row[0]'>Edit</a></td>";
     echo "  <td><a href='delete.php?function=delete&id=$row[0]'>Delete</a></td>";
     echo "</tr>";
}
echo "</table>";
echo "<a href='edit.php?function=new'>Create new comic</a>";
?>

