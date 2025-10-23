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
$retloc = $_GET['retloc'];
$enqid = $_GET['enqid'];
?>
<div class="container">
<div class="col-md-12 head"><div class="float-centre"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="<?php echo $_GET['retloc']; ?>.php?resid=<?php echo $resid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-warning">Alter <b><i>Doctor & Rx Information</i></b> - This will overwrite the existing value in the <b><i>Medical</i></b> form.</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$medical_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='adoctor.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
	if((select
		`Doctor`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`) is null
	or
    (select
		`Doctor`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`) = '',
	'No Data',
    (select
		`Doctor`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) as`Doctor`,	
	if((select
		`Rx_Date`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`) is null
	or
    (select
		`Rx_Date`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`) = '',
	null,
    (select
		`Rx_Date`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) as`Rx_Date`,
	if((select
		`Rx_Repeat`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`) is null
	or
    (select
		`Rx_Repeat`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`) = '',
	'None',
    (select
		`Rx_Repeat`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) as`Rx_Repeat`,
    `Res_ID`
from 
	`Residents` 
where
	`Res_ID` = $resid;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Doctor</td>";
echo "  <td><input type='text' name='edited_Doctor' value='".$row[0]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Rx Date</td>";
echo "  <td><input type='date' name='edited_Rx_Date' value='".$row[1]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Rx Repeat</td>";
echo "  <td><input type='text' name='edited_Rx_Repeat' value='".$row[2]."'/></td>"; // changeable
echo "</tr>";

echo "</tr>";
echo "</table>";

}
echo "</table>";
echo "<input name='medical_id' value='$medical_id' type='hidden'/>";
echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='enqid' value='$enqid' type='hidden'/>";
echo "<input name='retloc' value='$retloc' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "edited") {
$resid = $_POST["resid"];
$enqid = $_POST["enqid"];
$retloc = $_POST['retloc'];
$edited_Doctor = $_POST["edited_Doctor"];
$edited_Rx_Date = $_POST["edited_Rx_Date"];
$edited_Rx_Repeat = $_POST["edited_Rx_Repeat"];
$medical_id = $_POST["medical_id"];
$edited_Rx_Date = !empty($edited_Rx_Date) ? "$edited_Rx_Date" : "NULL";
$sql = "update `Medical` set `Doctor` = '$edited_Doctor', `Rx_Date` = '$edited_Rx_Date', `Rx_Repeat` = '$edited_Rx_Repeat' where Enq_ID = $enqid;";
mysqli_query($db, $sql);
//echo $sql;
 header('Location: ' . $retloc . '.php?resid=' . $resid);
}



?>
