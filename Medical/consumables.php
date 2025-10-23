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
    <a href="/Medical/Resident_Consumables.php" target="_self" class="btn btn-outline-warning">Return to List</a>    
    <div class="col-xs-12">
 <div class="alert alert-warning">Alter Data - You may add new consumables or change descriptions only.</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
?>
<?php
$sql = "SELECT 
	`ID`,
	`Item`,
    `Cost`
FROM 
	`papa`.`Medical_Consumables`
order by
	`Item`;";
if($function !== "new"){
	echo "<a href='consumables.php?function=new' class='btn btn-success btn-sm'><i class='plus'></i> New Consumable</a>";
	}
if (isset($_GET['function'])) {
	echo "<a href='consumables.php' class='btn btn-info btn-sm'><i class='plus'></i> Refresh</a>";
	}
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "</div>
        </div>";

if (!isset($_GET['function'])) {
echo "<table class='table-xl table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 55%'>Item</th>
                    <th style='width: 10%'>Cost</th>
                    <th style='width: 20%'>Action</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 1; $j < 3; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
?>
    <td>
    <a class="btn btn-warning btn-sm" href="consumables.php?function=edit&id=<?= $row[0] ?>">Edit</a>
    <a onclick="return confirm('This will delete the Data permanenty. Are you sure?')" class="btn btn-danger btn-sm" href="consumables.php?function=delete&id=<?= $row[0] ?>">Delete</a>
    </td>
<?php
}
?></div>
<?php
echo "</table>";
}

if ($function == "edit") {
echo "<form action='consumables.php?function=edited' method='POST' >";
echo "<table class='table table-striped table-bordered'>";
?>
<?php
$sql = "SELECT 
	`ID`,
	`Item`,
	`Cost`
FROM 
	`papa`.`Medical_Consumables`
where
	`ID` = $ID;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {

echo "<tr>";
echo "  <td><b>Item</b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_Item' value='".$row[1]."'/></td></tr><tr>"; // changeable

echo "  <td><b>Cost </b></td>";
echo "  <td><input type='number' class='myTextarea' name='edited_Cost' step='.01' value='".$row[2]."'/></td>"; // changeable
echo "<input type='hidden' name='ID' value='".$row[0]."'/>";
echo "</tr>";
 
echo "</table>";

}
echo "</table>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}

if ($function == "edited") {
$edited_Item = $_POST["edited_Item"];
$edited_Cost = $_POST["edited_Cost"];
$ID = $_POST['ID'];

$sql = "update `Medical_Consumables` set 
`Item` = '$edited_Item',
`Cost` = '$edited_Cost'
where `ID` = '$ID';";
//echo $sql;
mysqli_query($db, $sql);
header('Location: consumables.php');
}

if ($function == "new") {
echo "<form action='consumables.php?function=new_done' method='POST'>";
echo "<table>";
echo "<tr>";
echo "  <td>Add unique Item and Cost</td>";
echo "  <td><input type='text' name='new_Item' value=''/></td>"; // changeable
echo "  <td><input type='number' name='new_Cost' min='0' step='.01' value=''/></td>"; // changeable
echo "</tr>";
echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}

if ($function == "new_done") {
$new_Item = $_POST["new_Item"];
$new_Cost = $_POST["new_Cost"];
$sql = "insert into `Medical_Consumables` 
	(`Item`, 
    `Cost`) 
values 
	('$new_Item', 
    	$new_Cost);";
// echo $sql;
mysqli_query($db, $sql);
header('Location: consumables.php');
}

if ($function == "delete") {
$ID = $_GET["id"];
$sql = "delete from `Medical_Consumables` 
where `ID` = $ID;";
//echo $sql;
mysqli_query($db, $sql);
header('Location: ./consumables.php');
ob_end_flush();

    exit;
}

