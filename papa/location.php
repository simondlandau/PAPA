<?php 
	session_start();
ob_start();

include('../papa/mysqli_connect.php');
include('../papa/database.php');

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];
$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

$clientsql="SELECT 
	`client_id`,
    `client_name`,
    `long_name`,
    `reg_no`,
    `footer_line_3`,
    `tel_mobile`,
    `tel_land`,
    `email`,
    `web`,
    `post_code`,
    `logo`
FROM 
	`papa`.`client`
where
	`client_id` = 1;"; 
		$client = mysqli_query($db,$clientsql);
			$n = mysqli_fetch_array($client);
			$client_name = $n['client_name'];
			$long_name = $n['long_name'];
			$reg_no = $n['reg_no'];
			$footer_line_3 = $n['footer_line_3'];
			$tel_mobile = $n['tel_mobile'];
			$tel_land = $n['tel_land'];
			$email = $n['email'];
			$web = $n['web'];
			$post_code = $n['post_code'];
			$logo = $n['logo'];

?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../Medical/bootstrap.min.css" type='text/css' />
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<style>
.roTextarea
{
   display: block;
   background-color: black;
   color: white;
   width: 10%;
   height: 100%;
   text-align:center
}

.roTextarea:hover
{
   display: block;
   background-color: red;
   color: yellow;
   width: 10%;
   height: 100%;
   text-align:center
}
.myTextarea
{
   display: block;
   background-color: lightgrey;
   width: 45%;
   height: 100%;
}

.myTextarea:hover
{
   display: block;
   background-color: lightblue;
   width: 45%;
   height: 100%;
}
footer {
  height: 25px; /* the footer's total height */
    background:#CCB76C;
    text-align: center;
    color: blue;
}
</style>
<?php
$ID = $_GET["id"];
?>
<div class="container">
<div class="col-md-12 head"><div class="float-centre"><img src=<?php echo $logo; ?> name="Client_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="/papa/call_papa_menu.php" target="_self" class="btn btn-info">Menu</a>    
    <a href="/papa/status.php" target="_self" class="btn btn-outline-success">Staff, designation</a>    
    <a href="/papa/client.php?function=edit" target="_self" class="btn btn-outline-danger">Company data</a>    
    <a href="/papa/counsellor.php" target="_self" class="btn btn-outline-primary">Manage Staff</a>    
    <div class="col-xs-12">
 <div class="alert alert-warning">Alter Data - You may add new locations or change descriptions only.</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
?>
<?php
$sql = "SELECT 
	`ID`,
    `Status_Loc`
FROM 
	`papa`.`Status_Loc`
order by
	`ID`;";
	echo "<a href='location.php?function=new' class='btn btn-success btn-sm'><i class='plus'></i> New Location</a>";

echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "</div>
        </div>";

if (!isset($_GET['function'])) {
echo "<table class='table-xl table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 10%'>ID</th>
                    <th style='width: 55%'>Location</th>
                    <th style='width: 20%'>Action</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 2; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
?>
    <td>
    <a class="btn btn-warning btn-sm" href="location.php?function=edit&id=<?= $row[0] ?>">Edit</a>
    <a onclick="return confirm('This will delete the Data permanenty. Are you sure?')" class="btn btn-danger btn-sm" href="location.php?function=delete&id=<?= $row[0] ?>">Delete</a>
    </td>
<?php
}
?></div>
<?php
echo "</table>";
}

if ($function == "edit") {
echo "<form action='location.php?function=edited' method='POST' >";
echo "<table class='table table-striped table-bordered'>";
?>
<?php
$sql = "SELECT 
	`ID`,
    `Status_Loc`
FROM 
	`papa`.`Status_Loc`
where
	`ID` = $ID;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {

echo "<tr>";
echo "  <td><b>ID </b><i>(must be unique)</i></td>";
echo "  <td><input type='number' class='roTextarea' name='edited_ID' readonly value='".$row[0]."'/></td></tr><tr>"; // changeable

echo "  <td><b>Description </b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_Status' value='".$row[1]."'/></td>"; // changeable
echo "</tr>";
 
echo "</table>";

}
echo "</table>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}

if ($function == "edited") {
$edited_ID = $_POST["edited_ID"];
$edited_Status = $_POST["edited_Status"];

$sql = "update `Status_Loc` set 
`Status_Loc` = '$edited_Status'
where `ID` = '$edited_ID';";
mysqli_query($db, $sql);
header('Location: location.php');
}

if ($function == "new") {
echo "<form action='location.php?function=new_done' method='POST'>";
echo "<table>";
echo "<tr>";
echo "  <td>Add unique ID and designation</td>";
echo "  <td><input type='number' name='new_ID' min='20' value=''/></td>"; // changeable
echo "  <td><input type='text' name='new_Status' value=''/></td>"; // changeable
echo "</tr>";
echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}

if ($function == "new_done") {
$ID = $_POST["new_ID"];
$new_Status = $_POST["new_Status"];
$sql = "insert into `Status_Loc` 
	(`ID`, 
    `Status_Loc`) 
values 
	($ID, 
    	'$new_Status');";
// echo $sql;
mysqli_query($db, $sql);
header('Location: location.php');
}

if ($function == "delete") {
$ID = $_GET["id"];
$sql = "delete from `Status_Loc` 
where `ID` = $ID;";
//echo $sql;
mysqli_query($db, $sql);
header('Location: ./location.php');
ob_end_flush();

    exit;
}

