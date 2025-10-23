<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

include('../papa/mysqli_connect.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="bootstrap.min.css" type='text/css' />
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<style>
footer {
  height: 25px; /* the footer's total height */
    background:#CCB76C;
    text-align: center;
    color: blue;
}
</style>
<?php
$resid = $_GET["resid"];
?>
<div class="container">
<div class="col-md-12 head"><div class="float-right"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="Clr_Intake_Assess.php?edit=<?php echo $resid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-success">Enter Sibling Information</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$goal_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='siblingedit.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
	`ID`, 
    `Res_ID`, 
	(select
		`Gender`
	from
		`YNU`
    where
	`Sibling`.`Sibling_Gender` = `YNU`.`ID`) as `Sibling_Gender` ,
    `Sibling_Name`,
    `Sibling_Age`,
    `Sibling_Deceased`,
    `Sibling_Gender` as `Sibling_Gender_ID`
    from `Sibling` where `Sibling`.`ID` = $goal_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Edit Gender</td>";
echo " <td><select name='edited_gender'><option value=''>--Select--</option>";
$sql1 = "SELECT `ID`, `Gender` FROM `papa`.`YNU` where `ID` = 1 or `ID` = 3 order by `ID` asc ;";
$gender = mysqli_query($db, $sql1);
echo $sql1. "<br>";
$selectedValue = "$row[6]";
while ($drow = mysqli_fetch_array($gender)) 
{
$selected = ( $drow['ID']==$selectedValue ? ' selected' : '' );
echo "<option value='".$drow['ID']."'".$selected.">" .$drow['Gender'] ."</option>";
  }
echo "</tr>";
 
echo "<tr>";
echo "  <td>Edit Name</td>";
echo "  <td><input type='text' name='edited_name' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Edit Age</td>";
echo "  <td><input type='number' name='edited_age' value='".$row[4]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Edit Deceased</td>";
echo " <td><select name='edited_deceased'><option value=''>--Select--</option>";
$sql2 = "SELECT `ID`, `YNU` FROM `papa`.`YNU` where `ID` = 1 or `ID` = 3 order by `ID` asc ;";
$deceased = mysqli_query($db, $sql2);
echo $sql2. "<br>";
$selectedValue = "$row[5]";
while ($drow = mysqli_fetch_array($deceased)) 
{
$selected = ( $drow['ID']==$selectedValue ? ' selected' : '' );
echo "<option value='".$drow['ID']."'".$selected.">" .$drow['YNU'] ."</option>";
  }
echo "</tr>";
 
}

echo "</table>";
echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='goal_id' value='$goal_id' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "edited") {
$resid = $_POST["resid"];
$edited_gender = $_POST["edited_gender"];
$edited_name = $_POST["edited_name"];
$edited_age = $_POST["edited_age"];
$edited_deceased = $_POST["edited_deceased"];
$goal_id = $_POST["goal_id"];
$sql = "update `Sibling` set `Sibling_Gender` = '$edited_gender', `Sibling_Name` = '$edited_name', `Sibling_Age` = '$edited_age', `Sibling_Deceased` = '$edited_deceased' where id = $goal_id";
mysqli_query($db, $sql);
//echo $sql . "resid " . $resid;
header('Location: Clr_Intake_Assess.php?edit=' . $resid . '#Partner_Name');
}

if ($function == "new") {
echo "<form action='siblingedit.php?function=new_done' method='POST'>";
echo "<table>";
echo "<tr>";
echo "  <td>Add Gender</td>";
echo " <td><select name='new_gender_done'><option value=''>--Select--</option>";
$sql1 = "SELECT `ID`, `Gender` FROM `papa`.`YNU` where `ID` = 1 or `ID` = 3  order by `ID` asc ;";
$gender = mysqli_query($db, $sql1);
while ($drow = mysqli_fetch_array($gender)) 
{
$selected = ( $drow['ID']==$selectedValue ? ' selected' : '' );
echo "<option value='".$drow['ID']."'".$selected.">" .$drow['Gender'] ."</option>";
  }

echo "</tr>";
echo "<tr>";
echo "  <td> Add Name</td>";
echo "  <td><input type='text' name='new_name_done' value=''/></td>"; // changeable
echo "</tr>";
echo "<tr>";

echo "  <td>Add Age</td>";
echo "  <td><input type='number' name='new_age_done' value=''/></td>"; // changeable
echo "</tr>";
echo "<tr>";

echo "  <td>Add Deceased</td>";
echo " <td><select name='new_deceased_done'><option value=''>--Select--</option>";
$sql1 = "SELECT `ID`, `YNU` FROM `papa`.`YNU` where `ID` = 1 or `ID` = 3  order by `ID` asc ;";
$deceased = mysqli_query($db, $sql1);
while ($drow = mysqli_fetch_array($deceased)) 
{
$selected = ( $drow['ID']==$selectedValue ? ' selected' : '' );
echo "<option value='".$drow['ID']."'".$selected.">" .$drow['YNU'] ."</option>";
  }

echo "<input name='resid' value='$resid' type='hidden'/>";

echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}

if ($function == "new_done") {
$resid = $_POST["resid"];
$new_gender_done = $_POST["new_gender_done"];
$new_name_done = $_POST["new_name_done"];
$new_age_done = $_POST["new_age_done"];
$new_deceased_done = $_POST["new_deceased_done"];

$sql = "insert into `Sibling` 
	(`Res_ID`, 
    `Enq_ID`,
	`Sibling_Name`, 
	`Sibling_Age`,
	`Sibling_Gender`,
	`Sibling_Deceased`) 
values 
	($resid, 
    (select
		`Enq_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $resid), 
    '$new_name_done',
    '$new_age_done',
    '$new_gender_done',
    '$new_deceased_done');";
//echo $sql;
mysqli_query($db, $sql);
header('Location: Clr_Intake_Assess.php?edit=' . $resid . '#Partner_Name');
}

?>
