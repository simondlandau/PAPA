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
  #edited_Details {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:900px;
    height:60px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#edited_Details:focus {
    background-color:white;
    color:black;
    width:900px;
    height:60px;
    font-size:12px;
}

  #new_Details {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:900px;
    height:60px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#new_Details:focus {
    background-color:white;
    color:black;
    width:900px;
    height:60px;
    font-size:12px;
}

</style>
<?php
$resid = $_GET["resid"];
?>
<div class="container">
<div class="col-md-12 head"><div class="float-centre"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="Medical_Daily_Nurse.php?resid=<?php echo $resid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-success">Please Enter New Information</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$medical_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='editdaily.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
    `Date`,
    `Details`,
    `ID`
from 
	`Medical_Daily_Nurse` 
where
	`ID` = $medical_id
order by 
	`Medical_Daily_Nurse`.`Date`;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
$Tdate = date("Y-m-d\TH:i:s", strtotime($row[0]));
echo "<tr>";
echo "  <td>Date</td>";
echo "  <td><input type='datetime-local' name='edited_Date' value='".$Tdate."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Details</td>";
echo "  <td><input type='textarea' id='edited_Details' name='edited_Details' value='".$row[1]."'/></textarea></td>"; // changeable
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
$edited_Date = $_POST["edited_Date"];
$edited_Details = $_POST["edited_Details"];
$medical_id = $_POST["medical_id"];
$edited_Date = !empty($edited_Date) ? "$edited_Date" : "NULL";
$sql = "update `Medical_Daily_Nurse` set `Date` = '$edited_Date', `Details` = '$edited_Details', `Log_By` = '$operator' where ID = $medical_id";
mysqli_query($db, $sql);
//echo $sql . "resid " . $resid;
 header('Location: Medical_Daily_Nurse.php?resid=' . $resid);
}

if ($function == "new") {
echo "<form action='editdaily.php?function=new_done' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
echo "<tr>";
echo "  <td>Details";
echo "  <td><textarea id='new_Details' name='new_Details' value=''/></textarea></td>"; // changeable
echo "</tr>";

echo "</table>";

echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}


if ($function == "new_done") {
$resid = $_POST["resid"];
$new_Details = $_POST["new_Details"];
$sql = "insert into `Medical_Daily_Nurse` 
	(`Res_ID`, 
	`Enq_ID`,
	`Date`, 
	`Details`,
	`Log_By`) 
values 
	($resid, 
    (select
		`Enq_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $resid), 
	now(), 
    '$new_Details',
    '$operator');";
echo $sql;
mysqli_query($db, $sql);
 header('Location: Medical_Daily_Nurse.php?resid=' . $resid);
}


?>
