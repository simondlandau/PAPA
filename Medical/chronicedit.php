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
  <link rel="stylesheet" href="/enquiry/css/3.4.1/bootstrap.min.css">
<!-- <link rel="stylesheet" href="bootstrap.min.css" type='text/css' /> -->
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
  #edited_Medication {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:900px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#edited_Medication:focus {
    background-color:white;
    color:black;
    width:900px;
    height:20px;
    font-size:12px;
}

  #new_Medication {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:900px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#new_Medication:focus {
    background-color:white;
    color:black;
    width:900px;
    height:20px;
    font-size:12px;
}
</style>
<?php
$resid = $_GET["resid"];
$key = $_GET['key'];
?>
<div class="container">
<div class="col-sm-12 head"><div class="float-centre"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="Weekly_Chronic_Medication.php?resid=<?php echo $resid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-success">Please Enter Chronic Medication</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$medical_id = $_GET["id"];
$key = $_GET['key'];
if ($function == "edit") {
echo "<form action='chronicedit.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
	`Iss_Datetime`,
    `Medication`,
    `am1`,
    `am12`,
    `pm1`,
    `pm12`,
    `am2`,
    `am22`,
    `pm2`,
    `pm22`,
    `am3`,
    `am32`,
    `pm3`,
    `pm32`,
    `am4`,
    `am42`,
    `pm4`,
    `pm42`,
    `am5`,
    `am52`,
    `pm5`,
    `pm52`,
    `am6`,
    `am62`,
    `pm6`,
    `pm62`,
    `am7`,
    `am72`,
    `pm7`,
    `pm72`,
    `ID`
from 
	`Medical_Chronic`
where
	`ID` = $medical_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
$Tdate = date("Y-m-d\TH:i:s", strtotime($row[0]));
echo "<tr>";
echo "  <td>Issue Date</td>";
echo "  <td><input type='datetime-local' name='edited_Iss_Date' value='".$Tdate."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Medication</td>";
echo "  <td colspan='3'><input type='textarea' id='edited_Medication' name='edited_Medication' value='".$row[0]."'/></textarea></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Monday AM 1</td>";
echo "  <td><input type='number' name='edited_am1' min='0' max='250' step='1' value='".$row[1]."'/></td>"; 
echo "  <td>Monday AM 2</td>";
echo "  <td><input type='number' name='edited_am12' min='0' max='250' step='1' value='".$row[2]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Monday PM 1</td>";
echo "  <td><input type='number' name='edited_pm1' min='0' max='250' step='1' value='".$row[3]."'/></td>"; // changeable
echo "  <td>Monday PM 2</td>";
echo "  <td><input type='number' name='edited_pm12' min='0' max='250' step='1' value='".$row[4]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Tuesday AM 1</td>";
echo "  <td><input type='number' name='edited_am2' min='0' max='250' step='1' value='".$row[5]."'/></td>"; 
echo "  <td>Tuesday AM 2</td>";
echo "  <td><input type='number' name='edited_am22' min='0' max='250' step='1' value='".$row[6]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Tuesday PM 1</td>";
echo "  <td><input type='number' name='edited_pm2' min='0' max='250' step='1' value='".$row[7]."'/></td>"; // changeable
echo "  <td>Tuesday PM 2</td>";
echo "  <td><input type='number' name='edited_pm22' min='0' max='250' step='1' value='".$row[8]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Wednesday AM 1</td>";
echo "  <td><input type='number' name='edited_am3' min='0' max='250' step='1' value='".$row[9]."'/></td>"; 
echo "  <td>Wednesday AM 2</td>";
echo "  <td><input type='number' name='edited_am32' min='0' max='250' step='1' value='".$row[10]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Wednesday PM 1</td>";
echo "  <td><input type='number' name='edited_pm3' min='0' max='250' step='1' value='".$row[11]."'/></td>"; // changeable
echo "  <td>Wednesday PM 2</td>";
echo "  <td><input type='number' name='edited_pm32' min='0' max='250' step='1' value='".$row[12]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Thursday AM 1</td>";
echo "  <td><input type='number' name='edited_am4' min='0' max='250' step='1' value='".$row[13]."'/></td>"; 
echo "  <td>Thursday AM 2</td>";
echo "  <td><input type='number' name='edited_am42' min='0' max='250' step='1' value='".$row[14]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Thursday PM 1</td>";
echo "  <td><input type='number' name='edited_pm4' min='0' max='250' step='1' value='".$row[15]."'/></td>"; // changeable
echo "  <td>Thursday PM 2</td>";
echo "  <td><input type='number' name='edited_pm42' min='0' max='250' step='1' value='".$row[16]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Friday AM 1</td>";
echo "  <td><input type='number' name='edited_am5' min='0' max='250' step='1' value='".$row[17]."'/></td>"; 
echo "  <td>Friday AM 2</td>";
echo "  <td><input type='number' name='edited_am52' min='0' max='250' step='1' value='".$row[18]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Friday PM 1</td>";
echo "  <td><input type='number' name='edited_pm5' min='0' max='250' step='1' value='".$row[19]."'/></td>"; // changeable
echo "  <td>Friday PM 2</td>";
echo "  <td><input type='number' name='edited_pm52' min='0' max='250' step='1' value='".$row[20]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Saturday AM 1</td>";
echo "  <td><input type='number' name='edited_am6' min='0' max='250' step='1' value='".$row[21]."'/></td>"; 
echo "  <td>Saturday AM 2</td>";
echo "  <td><input type='number' name='edited_am62' min='0' max='250' step='1' value='".$row[22]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Saturday PM 1</td>";
echo "  <td><input type='number' name='edited_pm6' min='0' max='250' step='1' value='".$row[23]."'/></td>"; // changeable
echo "  <td>Saturday PM 2</td>";
echo "  <td><input type='number' name='edited_pm62' min='0' max='250' step='1' value='".$row[24]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Sunday AM 1</td>";
echo "  <td><input type='number' name='edited_am7' min='0' max='250' step='1' value='".$row[25]."'/></td>"; 
echo "  <td>Sunday AM 2</td>";
echo "  <td><input type='number' name='edited_am72' min='0' max='250' step='1' value='".$row[26]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Sunday PM 1</td>";
echo "  <td><input type='number' name='edited_pm7' min='0' max='250' step='1' value='".$row[27]."'/></td>"; // changeable
echo "  <td>Sunday PM 2</td>";
echo "  <td><input type='number' name='edited_pm72' min='0' max='250' step='1' value='".$row[28]."'/></td>"; // changeable
echo "</tr>";

}
echo "</table>";
echo "<input name='medical_id' value='$medical_id' type='hidden'/>";
echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='key' value='$key' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "edited") {
$resid = $_POST["resid"];
$key = $_POST["key"];
$edited_Iss_Date = $_POST["edited_Iss_Date"];
$edited_Medication = $_POST["edited_Medication"];
$edited_am1 = $_POST["edited_am1"];
$edited_am12 = $_POST["edited_am12"];
$edited_pm1 = $_POST["edited_pm1"];
$edited_pm12 = $_POST["edited_pm12"];
$edited_am2 = $_POST["edited_am2"];
$edited_am22 = $_POST["edited_am22"];
$edited_pm2 = $_POST["edited_pm2"];
$edited_pm22 = $_POST["edited_pm22"];
$edited_am3 = $_POST["edited_am3"];
$edited_am32 = $_POST["edited_am32"];
$edited_pm3 = $_POST["edited_pm3"];
$edited_pm32 = $_POST["edited_pm32"];
$edited_am4 = $_POST["edited_am4"];
$edited_am42 = $_POST["edited_am42"];
$edited_pm4 = $_POST["edited_pm4"];
$edited_pm42 = $_POST["edited_pm42"];
$edited_am5 = $_POST["edited_am5"];
$edited_am52 = $_POST["edited_am52"];
$edited_pm5 = $_POST["edited_pm5"];
$edited_pm52 = $_POST["edited_pm52"];
$edited_am6 = $_POST["edited_am6"];
$edited_am62 = $_POST["edited_am62"];
$edited_pm6 = $_POST["edited_pm6"];
$edited_pm62 = $_POST["edited_pm62"];
$edited_am7 = $_POST["edited_am7"];
$edited_am72 = $_POST["edited_am72"];
$edited_pm7 = $_POST["edited_pm7"];
$edited_pm72 = $_POST["edited_pm72"];
$medical_id = $_POST["medical_id"];

$edited_am1 = !empty($_POST['edited_am1']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am1'])."'" : "NULL";
$edited_am12 = !empty($_POST['edited_am12']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am12'])."'" : "NULL";
$edited_pm1 = !empty($_POST['edited_pm1']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm1'])."'" : "NULL";
$edited_pm12 = !empty($_POST['edited_pm12']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm12'])."'" : "NULL";
$edited_am2 = !empty($_POST['edited_am2']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am2'])."'" : "NULL";
$edited_am22 = !empty($_POST['edited_am22']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am22'])."'" : "NULL";
$edited_pm2 = !empty($_POST['edited_pm2']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm2'])."'" : "NULL";
$edited_pm22 = !empty($_POST['edited_pm22']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm22'])."'" : "NULL";
$edited_am3 = !empty($_POST['edited_am3']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am3'])."'" : "NULL";
$edited_am32 = !empty($_POST['edited_am32']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am32'])."'" : "NULL";
$edited_pm3 = !empty($_POST['edited_pm3']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm3'])."'" : "NULL";
$edited_pm32 = !empty($_POST['edited_pm32']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm32'])."'" : "NULL";
$edited_am4 = !empty($_POST['edited_am4']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am4'])."'" : "NULL";
$edited_am42 = !empty($_POST['edited_am42']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am42'])."'" : "NULL";
$edited_pm4 = !empty($_POST['edited_pm4']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm4'])."'" : "NULL";
$edited_pm42 = !empty($_POST['edited_pm42']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm42'])."'" : "NULL";
$edited_am5 = !empty($_POST['edited_am5']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am5'])."'" : "NULL";
$edited_am52 = !empty($_POST['edited_am52']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am52'])."'" : "NULL";
$edited_pm5 = !empty($_POST['edited_pm5']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm5'])."'" : "NULL";
$edited_pm52 = !empty($_POST['edited_pm52']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm52'])."'" : "NULL";
$edited_am6 = !empty($_POST['edited_am6']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am6'])."'" : "NULL";
$edited_am62 = !empty($_POST['edited_am62']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am62'])."'" : "NULL";
$edited_pm6 = !empty($_POST['edited_pm6']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm6'])."'" : "NULL";
$edited_pm62 = !empty($_POST['edited_pm62']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm62'])."'" : "NULL";
$edited_am7 = !empty($_POST['edited_am7']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am7'])."'" : "NULL";
$edited_am72 = !empty($_POST['edited_am72']) ? "'".mysqli_real_escape_string($db, $_POST['edited_am72'])."'" : "NULL";
$edited_pm7 = !empty($_POST['edited_pm7']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm7'])."'" : "NULL";
$edited_pm72 = !empty($_POST['edited_pm72']) ? "'".mysqli_real_escape_string($db, $_POST['edited_pm72'])."'" : "NULL";
$edited_Iss_Date = !empty($edited_Iss_Date) ? "$edited_Iss_Date" : "NULL";

$Signatuream1 = "'$Signature'";
$Signaturepm1 = "'$Signature'";
$Signatuream2 = "'$Signature'";
$Signaturepm2 = "'$Signature'";
$Signatuream3 = "'$Signature'";
$Signaturepm3 = "'$Signature'";
$Signatuream4 = "'$Signature'";
$Signaturepm4 = "'$Signature'";
$Signatuream5 = "'$Signature'";
$Signaturepm5 = "'$Signature'";
$Signatuream6 = "'$Signature'";
$Signaturepm6 = "'$Signature'";
$Signatuream7 = "'$Signature'";
$Signaturepm7 = "'$Signature'";


$sqledited = "update `Medical_Chronic` set `Iss_Datetime` = '$edited_Iss_Date', `Medication` = '$edited_Medication', 
`am1` = $edited_am1, `pm1` = $edited_pm1, 
`am12` = $edited_am12, `pm12` = $edited_pm12, 
`am2` = $edited_am2, `pm2` = $edited_pm2, 
`am22` = $edited_am22, `pm22` = $edited_pm22, 
`am3` = $edited_am3,  `pm3` = $edited_pm3, 
`am32` = $edited_am32,  `pm3` = $edited_pm32, 
`am4` = $edited_am4,  `pm4` = $edited_pm4, 
`am42` = $edited_am42,  `pm42` = $edited_pm42, 
`am5` = $edited_am5,  `pm5` = $edited_pm5, 
`am52` = $edited_am52,  `pm52` = $edited_pm52, 
`am6` = $edited_am6,  `pm6` = $edited_pm6, 
`am62` = $edited_am62,  `pm62` = $edited_pm62, 
`am7` = $edited_am7,  `pm7` = $edited_pm7,
`am72` = $edited_am72,  `pm72` = $edited_pm72
where ID = $medical_id;";
//echo "edited sqledited " . $sqledited;
mysqli_query($db, $sqledited);

     	$sqlsig= "insert ignore into Medical_Chronic_Signature
(Signature_Key, 
Signatuream1, Signaturepm1,
Signatuream2, Signaturepm2,
Signatuream3, Signaturepm3,
Signatuream4, Signaturepm4,
Signatuream5, Signaturepm5,
Signatuream6, Signaturepm6,
Signatuream7, Signaturepm7) 
values 
('$key',
$Signatuream1, $Signaturepm1,
$Signatuream2, $Signaturepm2,
$Signatuream3, $Signaturepm3,
$Signatuream4, $Signaturepm4,
$Signatuream5, $Signaturepm5,
$Signatuream6, $Signaturepm6,
$Signatuream7, $Signaturepm7)
on duplicate key
update
`Signatuream1` = $Signatuream1,  
`Signaturepm1` = $Signaturepm1,  
`Signatuream2` = $Signatuream2,  
`Signaturepm2` = $Signaturepm2,  
`Signatuream3` = $Signatuream3,  
`Signaturepm3` = $Signaturepm3,  
`Signatuream4` = $Signatuream4,  
`Signaturepm4` = $Signaturepm4,  
`Signatuream5` = $Signatuream5,  
`Signaturepm5` = $Signaturepm5,  
`Signatuream6` = $Signatuream6,  
`Signaturepm6` = $Signaturepm6,  
`Signatuream7` = $Signatuream7,  
`Signaturepm7` = $Signaturepm7;";

		$appresult = mysqli_query($db, $sqlsig); 
if ($appresult){
		$_SESSION['message'] = "<i>" . "Run" . "</i>"; 
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Signature File failed because of: </div>" . mysqli_error($db) . $sqlsig; 
}

// echo $sql . "<br> key " . $sqlsig . "<br> key " .  $GET_['key'] . " key2 " . $key;
  header('Location: Weekly_Chronic_Medication.php?resid=' . $resid);
}

if ($function == "new") {
echo "<form action='chronicedit.php?function=new_done' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
echo "<tr>";
echo "  <td>Issue Date</td>";
echo "  <td><input type='datetime-local' name='new_Iss_Date' required value='".$row[0]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Medication</td>";
echo "  <td colspan='3'><input type='textarea' id='new_Medication' name='new_Medication' value='".$row[0]."'/></textarea></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Monday AM 1</td>";
echo "  <td><input type='number' name='new_am1' min='0' max='250' step='1' value='".$row[1]."'/></td>"; 
echo "  <td>Monday AM 2</td>";
echo "  <td><input type='number' name='new_am12' min='0' max='250' step='1' value='".$row[2]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Monday PM 1</td>";
echo "  <td><input type='number' name='new_pm1' min='0' max='250' step='1' value='".$row[3]."'/></td>"; // changeable
echo "  <td>Monday PM 2</td>";
echo "  <td><input type='number' name='new_pm12' min='0' max='250' step='1' value='".$row[4]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Tuesday AM 1</td>";
echo "  <td><input type='number' name='new_am2' min='0' max='250' step='1' value='".$row[5]."'/></td>"; 
echo "  <td>Tuesday AM 2</td>";
echo "  <td><input type='number' name='new_am22' min='0' max='250' step='1' value='".$row[6]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Tuesday PM 1</td>";
echo "  <td><input type='number' name='new_pm2' min='0' max='250' step='1' value='".$row[7]."'/></td>"; // changeable
echo "  <td>Tuesday PM 2</td>";
echo "  <td><input type='number' name='new_pm22' min='0' max='250' step='1' value='".$row[8]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Wednesday AM 1</td>";
echo "  <td><input type='number' name='new_am3' min='0' max='250' step='1' value='".$row[9]."'/></td>"; 
echo "  <td>Wednesday AM 2</td>";
echo "  <td><input type='number' name='new_am32' min='0' max='250' step='1' value='".$row[10]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Wednesday PM 1</td>";
echo "  <td><input type='number' name='new_pm3' min='0' max='250' step='1' value='".$row[11]."'/></td>"; // changeable
echo "  <td>Wednesday PM 2</td>";
echo "  <td><input type='number' name='new_pm32' min='0' max='250' step='1' value='".$row[12]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Thursday AM 1</td>";
echo "  <td><input type='number' name='new_am4' min='0' max='250' step='1' value='".$row[13]."'/></td>"; 
echo "  <td>Thursday AM 2</td>";
echo "  <td><input type='number' name='new_am42' min='0' max='250' step='1' value='".$row[14]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Thursday PM 1</td>";
echo "  <td><input type='number' name='new_pm4' min='0' max='250' step='1' value='".$row[15]."'/></td>"; // changeable
echo "  <td>Thursday PM 2</td>";
echo "  <td><input type='number' name='new_pm42' min='0' max='250' step='1' value='".$row[16]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Friday AM 1</td>";
echo "  <td><input type='number' name='new_am5' min='0' max='250' step='1' value='".$row[17]."'/></td>"; 
echo "  <td>Friday AM 2</td>";
echo "  <td><input type='number' name='new_am52' min='0' max='250' step='1' value='".$row[18]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Friday PM 1</td>";
echo "  <td><input type='number' name='new_pm5' min='0' max='250' step='1' value='".$row[19]."'/></td>"; // changeable
echo "  <td>Friday PM 2</td>";
echo "  <td><input type='number' name='new_pm52' min='0' max='250' step='1' value='".$row[20]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Saturday AM 1</td>";
echo "  <td><input type='number' name='new_am6' min='0' max='250' step='1' value='".$row[21]."'/></td>"; 
echo "  <td>Saturday AM 2</td>";
echo "  <td><input type='number' name='new_am62' min='0' max='250' step='1' value='".$row[22]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Saturday PM 1</td>";
echo "  <td><input type='number' name='new_pm6' min='0' max='250' step='1' value='".$row[23]."'/></td>"; // changeable
echo "  <td>Saturday PM 2</td>";
echo "  <td><input type='number' name='new_pm62' min='0' max='250' step='1' value='".$row[24]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Sunday AM 1</td>";
echo "  <td><input type='number' name='new_am7' min='0' max='250' step='1' value='".$row[25]."'/></td>"; 
echo "  <td>Sunday AM 2</td>";
echo "  <td><input type='number' name='new_am72' min='0' max='250' step='1' value='".$row[26]."'/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td>Sunday PM 1</td>";
echo "  <td><input type='number' name='new_pm7' min='0' max='250' step='1' value='".$row[27]."'/></td>"; // changeable
echo "  <td>Sunday PM 2</td>";
echo "  <td><input type='number' name='new_pm72' min='0' max='250' step='1' value='".$row[28]."'/></td>"; // changeable
echo "</tr>";

echo "</table>";

echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='key' value='$key' type='hidden'/>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}


if ($function == "new_done") {
$resid = $_POST["resid"];
$key = $_POST["key"];
$new_Iss_Date = $_POST["new_Iss_Date"];
$new_Medication = $_POST["new_Medication"];
$new_am1 = $_POST["new_am1"];
$new_am12 = $_POST["new_am12"];
$new_pm1 = $_POST["new_pm1"];
$new_pm12 = $_POST["new_pm12"];
$new_am2 = $_POST["new_am2"];
$new_am22 = $_POST["new_am22"];
$new_pm2 = $_POST["new_pm2"];
$new_pm22 = $_POST["new_pm22"];
$new_am3 = $_POST["new_am3"];
$new_am32 = $_POST["new_am32"];
$new_pm3 = $_POST["new_pm3"];
$new_pm32 = $_POST["new_pm32"];
$new_am4 = $_POST["new_am4"];
$new_am42 = $_POST["new_am42"];
$new_pm4 = $_POST["new_pm4"];
$new_pm42 = $_POST["new_pm42"];
$new_am5 = $_POST["new_am5"];
$new_am52 = $_POST["new_am52"];
$new_pm5 = $_POST["new_pm5"];
$new_pm52 = $_POST["new_pm52"];
$new_am6 = $_POST["new_am6"];
$new_am62 = $_POST["new_am62"];
$new_pm6 = $_POST["new_pm6"];
$new_pm62 = $_POST["new_pm62"];
$new_am7 = $_POST["new_am7"];
$new_am72 = $_POST["new_am72"];
$new_pm7 = $_POST["new_pm7"];
$new_pm72 = $_POST["new_pm72"];

$new_am1 = !empty($_POST['new_am1']) ? "'".mysqli_real_escape_string($db, $_POST['new_am1'])."'" : "NULL";
$new_am12 = !empty($_POST['new_am12']) ? "'".mysqli_real_escape_string($db, $_POST['new_am12'])."'" : "NULL";
$new_pm1 = !empty($_POST['new_pm1']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm1'])."'" : "NULL";
$new_pm12 = !empty($_POST['new_pm12']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm12'])."'" : "NULL";
$new_am2 = !empty($_POST['new_am2']) ? "'".mysqli_real_escape_string($db, $_POST['new_am2'])."'" : "NULL";
$new_am22 = !empty($_POST['new_am22']) ? "'".mysqli_real_escape_string($db, $_POST['new_am22'])."'" : "NULL";
$new_pm2 = !empty($_POST['new_pm2']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm2'])."'" : "NULL";
$new_pm22 = !empty($_POST['new_pm22']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm22'])."'" : "NULL";
$new_am3 = !empty($_POST['new_am3']) ? "'".mysqli_real_escape_string($db, $_POST['new_am3'])."'" : "NULL";
$new_am32 = !empty($_POST['new_am32']) ? "'".mysqli_real_escape_string($db, $_POST['new_am32'])."'" : "NULL";
$new_pm3 = !empty($_POST['new_pm3']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm3'])."'" : "NULL";
$new_pm32 = !empty($_POST['new_pm32']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm32'])."'" : "NULL";
$new_am4 = !empty($_POST['new_am4']) ? "'".mysqli_real_escape_string($db, $_POST['new_am4'])."'" : "NULL";
$new_am42 = !empty($_POST['new_am42']) ? "'".mysqli_real_escape_string($db, $_POST['new_am42'])."'" : "NULL";
$new_pm4 = !empty($_POST['new_pm4']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm4'])."'" : "NULL";
$new_pm42 = !empty($_POST['new_pm42']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm42'])."'" : "NULL";
$new_am5 = !empty($_POST['new_am5']) ? "'".mysqli_real_escape_string($db, $_POST['new_am5'])."'" : "NULL";
$new_am52 = !empty($_POST['new_am52']) ? "'".mysqli_real_escape_string($db, $_POST['new_am52'])."'" : "NULL";
$new_pm5 = !empty($_POST['new_pm5']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm5'])."'" : "NULL";
$new_pm52 = !empty($_POST['new_pm52']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm52'])."'" : "NULL";
$new_am6 = !empty($_POST['new_am6']) ? "'".mysqli_real_escape_string($db, $_POST['new_am6'])."'" : "NULL";
$new_am62 = !empty($_POST['new_am62']) ? "'".mysqli_real_escape_string($db, $_POST['new_am62'])."'" : "NULL";
$new_pm6 = !empty($_POST['new_pm6']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm6'])."'" : "NULL";
$new_pm62 = !empty($_POST['new_pm62']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm62'])."'" : "NULL";
$new_am7 = !empty($_POST['new_am7']) ? "'".mysqli_real_escape_string($db, $_POST['new_am7'])."'" : "NULL";
$new_am72 = !empty($_POST['new_am72']) ? "'".mysqli_real_escape_string($db, $_POST['new_am72'])."'" : "NULL";
$new_pm7 = !empty($_POST['new_pm7']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm7'])."'" : "NULL";
$new_pm72 = !empty($_POST['new_pm72']) ? "'".mysqli_real_escape_string($db, $_POST['new_pm72'])."'" : "NULL";

$Signatuream1 = "'$Signature'";
$Signaturepm1 = "'$Signature'";
$Signatuream2 = "'$Signature'";
$Signaturepm2 = "'$Signature'";
$Signatuream3 = "'$Signature'";
$Signaturepm3 = "'$Signature'";
$Signatuream4 = "'$Signature'";
$Signaturepm4 = "'$Signature'";
$Signatuream5 = "'$Signature'";
$Signaturepm5 = "'$Signature'";
$Signatuream6 = "'$Signature'";
$Signaturepm6 = "'$Signature'";
$Signatuream7 = "'$Signature'";
$Signaturepm7 = "'$Signature'";

$sql = "insert into `Medical_Chronic` 
	(`Res_ID`, 
    `Enq_ID`,
    `Medical_ID`,
	`Iss_Datetime`, 
	`Medication`,
	`am1`, `am12`,
	`pm1`, `pm12`,
	`am2`, `am22`,
	`pm2`, `pm22`,
	`am3`, `am32`,
	`pm3`, `pm32`,
	`am4`, `am42`,
	`pm4`, `pm42`,
	`am5`, `am52`,
	`pm5`, `pm52`,
	`am6`, `am62`,
	`pm6`, `pm62`,
	`am7`, `am72`,
	`pm7`, `pm72`) 
values 
	($resid, 
    (select
		`Enq_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $resid), 
    (select
		`ID`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = (select
		`Enq_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $resid)), 
	'$new_Iss_Date',
	'$new_Medication',
    $new_am1, $new_am12,
    $new_pm1, $new_pm12,
    $new_am2, $new_am22,
    $new_pm2, $new_pm22,
    $new_am3, $new_am32,
    $new_pm3, $new_pm32,
    $new_am4, $new_am42,
    $new_pm4, $new_pm42,
    $new_am5, $new_am52,
    $new_pm5, $new_pm52,
    $new_am6, $new_am62,
    $new_pm6, $new_pm62,
    $new_am7, $new_am72,
    $new_pm7, $new_pm72);";

mysqli_query($db, $sql);

echo "Insert sql " . $sql . "<br>";

     	$sqlsig= "insert ignore into Medical_Chronic_Signature
(Signature_Key, 
Signatuream1, Signaturepm1,
Signatuream2, Signaturepm2,
Signatuream3, Signaturepm3,
Signatuream4, Signaturepm4,
Signatuream5, Signaturepm5,
Signatuream6, Signaturepm6,
Signatuream7, Signaturepm7) 
values 
('$key',
$Signatuream1, $Signaturepm1,
$Signatuream2, $Signaturepm2,
$Signatuream3, $Signaturepm3,
$Signatuream4, $Signaturepm4,
$Signatuream5, $Signaturepm5,
$Signatuream6, $Signaturepm6,
$Signatuream7, $Signaturepm7)
on duplicate key
update
`Signatuream1` = $Signatuream1,  
`Signaturepm1` = $Signaturepm1,  
`Signatuream2` = $Signatuream2,  
`Signaturepm2` = $Signaturepm2,  
`Signatuream3` = $Signatuream3,  
`Signaturepm3` = $Signaturepm3,  
`Signatuream4` = $Signatuream4,  
`Signaturepm4` = $Signaturepm4,  
`Signatuream5` = $Signatuream5,  
`Signaturepm5` = $Signaturepm5,  
`Signatuream6` = $Signatuream6,  
`Signaturepm6` = $Signaturepm6,  
`Signatuream7` = $Signatuream7,  
`Signaturepm7` = $Signaturepm7;";

		$appresult = mysqli_query($db, $sqlsig); 
if ($appresult){
		$_SESSION['message'] = "<i>" . "Run" . "</i>"; 
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Signature File failed because of: </div>" . mysqli_error($db) . $sqlsig; 
}

//echo " key " . $sqlsig ;


 header('Location: Weekly_Chronic_Medication.php?resid=' . $resid);
}


?>
