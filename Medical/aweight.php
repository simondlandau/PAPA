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
 <div class="alert alert-warning">Alter <b><i>Admission</i></b> Weight - This will overwrite the existing value in the <b><i>Intake Assessment</i></b> form.</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$medical_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='aweight.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
	if((select
		`Physical_Weight`
	from
		`Medical_Intake_Assess`
	where
		`Medical_Intake_Assess`.`Res_ID` = `Residents`.`Res_ID`) is null
	or
    (select
		`Physical_Weight`
	from
		`Medical_Intake_Assess`
	where
		`Medical_Intake_Assess`.`Res_ID` = `Residents`.`Res_ID`) = '',
	'No Data',
    (select
		`Physical_Weight`
	from
		`Medical_Intake_Assess`
	where
		`Medical_Intake_Assess`.`Res_ID` = `Residents`.`Res_ID`)) as`A_Weight`,	
    `Res_ID`
from 
	`Residents` 
where
	`Res_ID` = $resid;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Admission Weight (Kg)</td>";
echo "  <td><input type='text' name='edited_Admission_Weight' value='".$row[0]."'/></td>"; // changeable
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
$edited_Admission_Weight = $_POST["edited_Admission_Weight"];
$medical_id = $_POST["medical_id"];
$sql = "update `Medical_Intake_Assess` set `Physical_Weight` = '$edited_Admission_Weight' where Res_ID = $resid;";
mysqli_query($db, $sql);
//echo $sql . "resid ";
 header('Location: Weekly_Medical_Assess.php?resid=' . $resid);
}



?>
