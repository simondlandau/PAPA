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
?>
<div class="container">
<div class="col-md-12 head"><div class="float-centre"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="<?php echo $_GET['retloc']; ?>.php?resid=<?php echo $resid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-warning">Alter <b><i>Allergies</i></b> - This will overwrite the existing value in the <b><i>Intake Assessment</i></b> form.</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$medical_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='aallergy.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
	if((select
		`History_Allergy_Desc`
	from
		`Medical_Intake_Assess`
	where
		`Medical_Intake_Assess`.`Res_ID` = `Residents`.`Res_ID`) is null
	or
    (select
		`History_Allergy_Desc`
	from
		`Medical_Intake_Assess`
	where
		`Medical_Intake_Assess`.`Res_ID` = `Residents`.`Res_ID`) = '',
	'No Data',
    (select
		`History_Allergy_Desc`
	from
		`Medical_Intake_Assess`
	where
		`Medical_Intake_Assess`.`Res_ID` = `Residents`.`Res_ID`)) as`Allergies`,	
    `Res_ID`
from 
	`Residents` 
where
	`Res_ID` = $resid;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Admission Allergies</td>";
echo "  <td><input type='text' name='edited_Admission_Allergies' value='".$row[0]."'/></td>"; // changeable
echo "</tr>";

echo "</tr>";
echo "</table>";

}
echo "</table>";
echo "<input name='medical_id' value='$medical_id' type='hidden'/>";
echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='retloc' value='$retloc' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "edited") {
$resid = $_POST["resid"];
$retloc = $_POST['retloc'];
$edited_Admission_Allergies = $_POST["edited_Admission_Allergies"];
$medical_id = $_POST["medical_id"];
$sql = "update `Medical_Intake_Assess` set `History_Allergy_Desc` = '$edited_Admission_Allergies' where Res_ID = $resid;";
mysqli_query($db, $sql);
//echo "retloc" . $retloc . " o " . $_GET['retloc'] . " resid " . $resid;
 header('Location: ' . $retloc . '.php?resid=' . $resid);
}



?>
