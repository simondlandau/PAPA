<?php 
	session_start();

include('../papa/mysqli_connect.php');
include('../papa/database.php');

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
$enqid = $_GET["enqid"];
?>
<div class="container">
<div class="col-md-12 head"><div class="float-centre"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="Goals.php?enqid=<?php echo $enqid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-success">Please Enter New Information</div>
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
    `Enq_ID`, 
    `Treatment_Goals`, 
    date(`completed`) as `completed`
    from `Treatment_Goals` where `Treatment_Goals`.`id` = $goal_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Treatment Goal</td>";
echo "  <td><input type='text' name='edited_treatment_goal' value='".$row[2]."'/></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Achieved</td>";
echo "  <td><input type='date' name='edited_complete_date' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";
}
echo "</table>";
echo "<input name='goal_id' value='$goal_id' type='hidden'/>";
echo "<input name='enqid' value='$enqid' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "edited") {
$enqid = $_POST["enqid"];
$edited_treatment_goal = $_POST["edited_treatment_goal"];
$edited_complete_date = $_POST["edited_complete_date"];
$goal_id = $_POST["goal_id"];
$edited_complete_date = !empty($edited_complete_date) ? "'$edited_complete_date'" : "NULL";
$sql = "update `Treatment_Goals` set `Treatment_Goals` = '$edited_treatment_goal', modified = now(), Modified_By = $operator, completed = $edited_complete_date where ID = $goal_id";
mysqli_query($db, $sql);
//echo $sql . "enqid " . $enqid;
 header('Location: Goals.php?enqid=' . $enqid);
}

if ($function == "new") {
echo "<form action='edit.php?function=new_done' method='POST'>";
echo "<table>";
echo "<tr>";
echo "  <td>Add Identified Goal</td>";
echo "  <td><input type='text' name='new_treatment_goal' value=''/></td>"; // changeable
echo "<input name='enqid' value='$enqid' type='hidden'/>";
echo "</tr>";
echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}


if ($function == "new_done") {
$enqid = $_POST["enqid"];
$new_treatment_goal = $_POST["new_treatment_goal"];
$sql = "insert into `Treatment_Goals` 
	(`Enq_ID`, 
    `Res_ID`,
	`created`, 
	`Treatment_Goals`) 
values 
	($enqid, 
    (select
		`Res_ID`
	from
		`Residents`
	where
		`Residents`.`Enq_ID` = $enqid), 
	now(), 
    '$new_treatment_goal');";
//echo $sql;
mysqli_query($db, $sql);
 header('Location: Goals.php?enqid=' . $enqid);
}

if ($function == "editrg") {
echo "<form action='edit.php?function=editedrg' method='POST'>";
echo "<table>";
$sql = "select 
	`id`, 
    `Enq_ID`, 
    `Residents_Treatment_Goals`, 
    date(`completed`) as `completed`
    from `Residents_Treatment_Goals` where `Residents_Treatment_Goals`.`id` = $goal_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Resident's Treatment Goal</td>";
echo "  <td><input type='text' name='edited_residents_treatment_goal' value='".$row[2]."'/></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Achieved</td>";
echo "  <td><input type='date' name='edited_residents_complete_date' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";
}
echo "</table>";
echo "<input name='goal_id' value='$goal_id' type='hidden'/>";
echo "<input name='enqid' value='$enqid' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "editedrg") {
$enqid = $_POST["enqid"];
$edited_residents_treatment_goal = $_POST["edited_residents_treatment_goal"];
$edited_residents_complete_date = $_POST["edited_residents_complete_date"];
$goal_id = $_POST["goal_id"];
$edited_residents_complete_date = !empty($edited_residents_complete_date) ? "'$edited_residents_complete_date'" : "NULL";
$sql = "update `Residents_Treatment_Goals` set `Residents_Treatment_Goals` = '$edited_residents_treatment_goal', modified = now(), Modified_By = $operator, completed = $edited_residents_complete_date where ID = $goal_id";
mysqli_query($db, $sql);
//echo $sql . "enqid " . $enqid;
 header('Location: Goals.php?enqid=' . $enqid);
}

if ($function == "newrg") {
echo "<form action='edit.php?function=newrg_done' method='POST'>";
echo "<table>";
echo "<tr>";
echo "  <td>Add Resident's Goal</td>";
echo "  <td><input type='text' name='new_residents_treatment_goal' value=''/></td>"; // changeable
echo "<input name='enqid' value='$enqid' type='hidden'/>";
echo "</tr>";
echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}

if ($function == "newrg_done") {
$enqid = $_POST["enqid"];
$new_residents_treatment_goal = $_POST["new_residents_treatment_goal"];
$sql = "insert into `Residents_Treatment_Goals` 
	(`Enq_ID`, 
    `Res_ID`,
	`created`, 
	`Residents_Treatment_Goals`) 
values 
	($enqid, 
    (select
		`Res_ID`
	from
		`Residents`
	where
		`Residents`.`Enq_ID` = $enqid), 
	now(), 
    '$new_residents_treatment_goal');";
//echo $sql;
mysqli_query($db, $sql);
 header('Location: Goals.php?enqid=' . $enqid);
}

if ($function == "editag") {
echo "<form action='edit.php?function=editedag' method='POST'>";
echo "<table>";
$sql = "select 
	`id`, 
    `Enq_ID`, 
    `Additional_Treatment_Goals`, 
    date(`completed`) as `completed`
    from `Additional_Treatment_Goals` where `Additional_Treatment_Goals`.`id` = $goal_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Additional Treatment Goal</td>";
echo "  <td><input type='text' name='edited_additional_treatment_goal' value='".$row[2]."'/></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Achieved</td>";
echo "  <td><input type='date' name='edited_additional_complete_date' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";
}
echo "</table>";
echo "<input name='goal_id' value='$goal_id' type='hidden'/>";
echo "<input name='enqid' value='$enqid' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "editedag") {
$enqid = $_POST["enqid"];
$edited_additional_treatment_goal = $_POST["edited_additional_treatment_goal"];
$edited_additional_complete_date = $_POST["edited_additional_complete_date"];
$goal_id = $_POST["goal_id"];
$edited_additional_complete_date = !empty($edited_additional_complete_date) ? "'$edited_additional_complete_date'" : "NULL";
$sql = "update `Additional_Treatment_Goals` set `Additional_Treatment_Goals` = '$edited_additional_treatment_goal', modified = now(), Modified_By = $operator, completed = $edited_additional_complete_date where ID = $goal_id";
mysqli_query($db, $sql);
echo $sql . "enqid " . $enqid;
 header('Location: Goals.php?enqid=' . $enqid);
}

if ($function == "newag") {
echo "<form action='edit.php?function=newag_done' method='POST'>";
echo "<table>";
echo "<tr>";
echo "  <td>Add Additional Goal</td>";
echo "  <td><input type='text' name='new_aditional_treatment_goal' value=''/></td>"; // changeable
echo "<input name='enqid' value='$enqid' type='hidden'/>";
echo "</tr>";
echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}

if ($function == "newstep") {
echo "<form action='edit.php?function=newstep_done' method='POST'>";
echo "<table>";
echo "<tr>";
echo "  <td>Identify Stepwork</td>";

echo " <td><select id='Media_ID' name='Media_ID'>
                                 <option value=''></option> ";
                    $sql="select distinct 
	`ID`, 
	concat(`Title`, ' - ',
    (select
		`Mediastyle`
	from
		`Mediastyle`
	where
		`Media`.`Edition` = `Mediastyle`.`ID`)) as `Title`,
	`Edition` 
from 
	`Media` 
where 
	(select
		`Identified`
	from
		`Loan`
	where
		`Media`.`ID` = `Loan`.`Media_ID`
    and
    `Loan`.`Resident_ID` = (select
		`Res_ID`
	from
		`Residents`
	where
		`Residents`.`Enq_ID` = $enqid)) is null
order by `Edition`, `Title`;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($amenu == $row['Title'] ? " selected" : "") . ">{$row['Title']}</option>");
                                }
echo "                    </select></td> ";


echo "<input name='enqid' value='$enqid' type='hidden'/>";
echo "</tr>";
echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}

if ($function == "newag_done") {
$enqid = $_POST["enqid"];
$new_additional_treatment_goal = $_POST["new_aditional_treatment_goal"];
$sql = "insert into `Additional_Treatment_Goals` 
	(`Enq_ID`, 
    `Res_ID`,
	`created`, 
	`Additional_Treatment_Goals`) 
values 
	($enqid, 
    (select
		`Res_ID`
	from
		`Residents`
	where
		`Residents`.`Enq_ID` = $enqid), 
	now(), 
    '$new_additional_treatment_goal');";
//echo $sql ;
mysqli_query($db, $sql);

 header('Location: Goals.php?enqid=' . $enqid);
}

if ($function == "newstep_done") {
$enqid = $_POST["enqid"];
$Media_ID = $_POST['Media_ID'];
$sql = "insert into `Loan`
	(`Media_ID`,
	`Resident_ID`,
	`Identified`,
	`Identified_By`)
values
	('$Media_ID',
    (select
		`Res_ID`
	from
		`Residents`
	where
		`Residents`.`Enq_ID` = '$enqid'), 
	curdate(),
	'$operator');";
// echo "<br> loan " . $sql;
mysqli_query($db, $sql);
 header('Location: edit.php?function=newstep&enqid=' . $enqid);
}
?>
