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
    
    <a href="Social_Worker_Intake_Assess.php?edit=<?php echo $resid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-success">Enter Information</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$goal_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='edit.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
	`id`, 
    `Res_ID`, 
	(select
		`Drug`
	from
		`Drug_of_Choice`
    where
		`Drug_of_Choice`.`ID` = `Substance`) as `Substance` ,
    `started`,
    `Last_Year`,
    `How_Often`,
    `Substance` as `Substance_ID`
    from `Substance_Used` where `Substance_Used`.`id` = $goal_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Edit Substance</td>";
echo " <td><select name='edited_substance'><option value=''>--Select--</option>";
$sql1 = "SELECT `ID`, `Drug` FROM `papa`.`Drug_of_Choice` order by `Drug` asc ;";
$drugs = mysqli_query($db, $sql1);
echo $sql1. "<br>";
$selectedValue = "$row[6]";
while ($drow = mysqli_fetch_array($drugs)) 
{
$selected = ( $drow['ID']==$selectedValue ? ' selected' : '' );
echo "<option value='".$drow['ID']."'".$selected.">" .$drow['Drug'] ."</option>";
  }
echo "</tr>";
 
echo "<tr>";
echo "  <td>Age Started</td>";
echo "  <td><input type='number' name='edited_start_date' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Last Year</td>";
echo "  <td><input type='text' name='edited_last_year' value='".$row[4]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>How Often</td>";
echo "  <td><input type='text' name='edited_how_often' value='".$row[5]."'/></td>"; // changeable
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
$edited_substance = $_POST["edited_substance"];
$edited_start_date = $_POST["edited_start_date"];
$edited_last_year = $_POST["edited_last_year"];
$edited_how_often = $_POST["edited_how_often"];
$goal_id = $_POST["goal_id"];
$sql = "update `Substance_Used` set `Substance` = '$edited_substance', `started` = $edited_start_date, `Last_Year` =  '$edited_last_year', `How_Often` = '$edited_how_often' where id = $goal_id";
mysqli_query($db, $sql);
//echo $sql . "resid " . $resid;
header('Location: Social_Worker_Intake_Assess.php?edit=' . $resid);
}

if ($function == "new") {
echo "<form action='edit.php?function=new_done' method='POST'>";
echo "<table>";
echo "<tr>";
echo "  <td>Add Substance</td>";
echo " <td><select name='new_substance_done'><option value=''>--Select--</option>";
$sql1 = "SELECT `ID`, `Drug` FROM `papa`.`Drug_of_Choice` order by `Drug` asc ;";
$drugs = mysqli_query($db, $sql1);
while ($drow = mysqli_fetch_array($drugs)) 
{
$selected = ( $drow['ID']==$selectedValue ? ' selected' : '' );
echo "<option value='".$drow['ID']."'".$selected.">" .$drow['Drug'] ."</option>";
  }
echo "</tr>";
echo "<tr>";
echo "  <td>Add Age Started</td>";
echo "  <td><input type='number' name='new_startdate_done' value=''/></td>"; // changeable
echo "</tr>";
echo "<tr>";

echo "  <td>In Previous Year</td>";
echo "  <td><input type='text' name='new_lastyear_done' value=''/></td>"; // changeable
echo "</tr>";
echo "<tr>";

echo "  <td>Add How Often</td>";
echo "  <td><input type='text' name='new_howoften_done' value=''/></td>"; // changeable
echo "</tr>";
echo "<tr>";

echo "<input name='resid' value='$resid' type='hidden'/>";

echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}

if ($function == "new_done") {
$resid = $_POST["resid"];
$new_substance_done = $_POST["new_substance_done"];
$new_startdate_done = $_POST["new_startdate_done"];
$new_lastyear_done = $_POST["new_lastyear_done"];
$new_howoften_done = $_POST["new_howoften_done"];

$sql = "insert into `Substance_Used` 
	(`Res_ID`, 
    `Enq_ID`,
	`created`, 
	`Substance`,
	`started`,
	`Last_Year`,
	`How_Often`) 
values 
	($resid, 
    (select
		`Enq_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $resid), 
	now(), 
    '$new_substance_done',
    $new_startdate_done,
    '$new_lastyear_done',
    '$new_howoften_done');";
//echo $sql;
mysqli_query($db, $sql);
header('Location: Social_Worker_Intake_Assess.php?edit=' . $resid);
}

?>
