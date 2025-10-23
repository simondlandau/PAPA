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
 <div class="alert alert-success">Enter Therapeutic Goals</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$goal_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='goalstherapeuticedit.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
	`ID`, 
	`Res_ID`, 
	`Goals_Therapeutic`
from `Goals_Therapeutic` where `Goals_Therapeutic`.`ID` = $goal_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Edit Therapeutic Goal</td>";
echo "  <td><textarea name='edited_goal' value='".$row[2]."'/>$row[2]</textarea></td>"; // changeable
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
$edited_goal = $_POST["edited_goal"];
$goal_id = $_POST["goal_id"];
$sql = "update `Goals_Therapeutic` set `Goals_Therapeutic` = '$edited_goal' where ID = $goal_id";
mysqli_query($db, $sql);
//echo $sql . "resid " . $resid;
header('Location: Clr_Intake_Assess.php?edit=' . $resid . '#goalsmark');
}

if ($function == "new") {
echo "<form action='goalstherapeuticedit.php?function=new_done' method='POST'>";
echo "<table>";
echo "<tr>";
echo "  <td>Add Therapeutic Goal</td>";
echo "  <td><textarea name='new_goal_done' value=''/></textarea></td>"; // changeable
echo "</tr>";

echo "<input name='resid' value='$resid' type='hidden'/>";

echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}

if ($function == "new_done") {
$resid = $_POST["resid"];
$new_goal_done = $_POST["new_goal_done"];

$sql = "insert into `Goals_Therapeutic` 
	(`Res_ID`, 
    `Enq_ID`,
	`Goals_Therapeutic`) 
values 
	($resid, 
    (select
		`Enq_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $resid), 
    '$new_goal_done');";
//echo $sql;
mysqli_query($db, $sql);
header('Location: Clr_Intake_Assess.php?edit=' . $resid . '#goalsmark');
}

?>
