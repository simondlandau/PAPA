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
 <div class="alert alert-success">Enter Strength</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$goal_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='strengthedit.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
	`ID`, 
	`Res_ID`, 
	`Strength`
from `Strengths` where `Strengths`.`ID` = $goal_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Edit Strength</td>";
echo "  <td><textarea name='edited_strength' value='".$row[2]."'/>$row[2]</textarea></td>"; // changeable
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
$edited_strength = $_POST["edited_strength"];
$goal_id = $_POST["goal_id"];
$sql = "update `Strengths` set `Strength` = '$edited_strength' where ID = $goal_id";
mysqli_query($db, $sql);
//echo $sql . "resid " . $resid;
header('Location: Social_Worker_Intake_Assess.php?edit=' . $resid . '#Mood_Cutting');
}

if ($function == "new") {
echo "<form action='strengthedit.php?function=new_done' method='POST'>";
echo "<table>";
echo "<tr>";
echo "  <td>Add Strength</td>";
echo "  <td><textarea name='new_strength_done' value=''/></textarea></td>"; // changeable
echo "</tr>";

echo "<input name='resid' value='$resid' type='hidden'/>";

echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}

if ($function == "new_done") {
$resid = $_POST["resid"];
$new_strength_done = $_POST["new_strength_done"];

$sql = "insert into `Strengths` 
	(`Res_ID`, 
    `Enq_ID`,
	`Strength`) 
values 
	($resid, 
    (select
		`Enq_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $resid), 
    '$new_strength_done');";
//echo $sql;
mysqli_query($db, $sql);
header('Location: Social_Worker_Intake_Assess.php?edit=' . $resid . '#Mood_Cutting');
}

?>
