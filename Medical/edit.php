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
<?php
$operator=$_SESSION["id"];
$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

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
<div class="col-md-12 head"><div class="float-centre"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="Weekly_Medical_Assess.php?resid=<?php echo $resid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-success">Please Enter New Information</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$medical_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='edit.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
	`Assess_Date`,
    `Physical_BP`,
    `Physical_P_bpm`,
    `Physical_Height`,
    `Physical_Weight`,
    `Signature`,
    `ID`
from 
	`Medical_Weekly_Assess` 
where
	`ID` = $medical_id
order by 
	`Medical_Weekly_Assess`.`Assess_Date`;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Date</td>";
echo "  <td><input type='date' name='edited_Assess_Date' value='".$row[0]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>BP (mmHg)</td>";
echo "  <td><input type='text' name='edited_Physical_BP' value='".$row[1]."'/></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Pulse (Bpm)</td>";
echo "  <td><input type='text' name='edited_Physical_P_bpm' value='".$row[2]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Height (cm)</td>";
echo "  <td><input type='text' name='edited_Physical_Height' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Weight (Kg)</td>";
echo "  <td><input type='text' name='edited_Physical_Weight' value='".$row[4]."'/></td>"; // changeable
echo "</tr>";

echo "</tr>";
echo "</table>";

}
echo "</table>";
echo "<input name='medical_id' value='$medical_id' type='hidden'/>";
echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "edited") {
$resid = $_POST["resid"];
$edited_Assess_Date = $_POST["edited_Assess_Date"];
$edited_Physical_BP = $_POST["edited_Physical_BP"];
$edited_Physical_P_bpm = $_POST["edited_Physical_P_bpm"];
$edited_Physical_Height = $_POST["edited_Physical_Height"];
$edited_Physical_Weight = $_POST["edited_Physical_Weight"];
$medical_id = $_POST["medical_id"];
$edited_Assess_Date = !empty($edited_Assess_Date) ? "$edited_Assess_Date" : "NULL";
$sql = "update `Medical_Weekly_Assess` set `Assess_Date` = '$edited_Assess_Date',  `Physical_BP` = '$edited_Physical_BP', `Physical_P_bpm` = '$edited_Physical_P_bpm',  `Physical_Height` = '$edited_Physical_Height', `Physical_Weight` = '$edited_Physical_Weight', `Signature` = '$Signature' where ID = $medical_id";
mysqli_query($db, $sql);
//echo $sql . "resid " . $resid;
 header('Location: Weekly_Medical_Assess.php?resid=' . $resid);
}

if ($function == "new") {
echo "<form action='edit.php?function=new_done' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
echo "<tr>";
echo "  <td>BP (mmHg)</td>";
echo "  <td><input type='text' name='new_Physical_BP' value=''/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Pulse (Bpm)</td>";
echo "  <td><input type='text' name='new_Physical_P_bpm' value=''/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Height (cm)</td>";
echo "  <td><input type='text' name='new_Physical_Height' value=''/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Weight (kg)</td>";
echo "  <td><input type='text' name='new_Physical_Weight' value=''/></td>"; // changeable
echo "</tr>";

echo "</table>";

echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}


if ($function == "new_done") {
$resid = $_POST["resid"];
$new_Physical_BP = $_POST["new_Physical_BP"];
$new_Physical_P_bpm = $_POST["new_Physical_P_bpm"];
$new_Physical_Height = $_POST["new_Physical_Height"];
$new_Physical_Weight = $_POST["new_Physical_Weight"];
$sql = "insert into `Medical_Weekly_Assess` 
	(`Res_ID`, 
    `Enq_ID`,
	`Assess_Date`, 
	`Physical_BP`,
	`Physical_P_bpm`,
	`Physical_Height`,
	`Physical_Weight`,
	`Signature`) 
values 
	($resid, 
    (select
		`Enq_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $resid), 
	curdate(), 
    '$new_Physical_BP',
    '$new_Physical_P_bpm',
    '$new_Physical_Height',
    '$new_Physical_Weight',
    '$Signature');";
//echo $sql;
mysqli_query($db, $sql);
 header('Location: Weekly_Medical_Assess.php?resid=' . $resid);
}


?>
