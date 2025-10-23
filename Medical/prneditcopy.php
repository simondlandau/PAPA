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

		if (count($logby) == 1 ) {
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];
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
  #edited_Reason {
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
#edited_Reason:focus {
    background-color:white;
    color:black;
    width:900px;
    height:60px;
    font-size:12px;
}

  #new_Reason {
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
#new_Reason:focus {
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
    
    <a href="Monthly_Medical_PRN.php?resid=<?php echo $resid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-success">Please Enter New PRN Information</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$medical_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='prnedit.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
	`Iss_Datetime`,
    `Reason`,
    `Panado`,
    `Brufen`,
    `Hyospasmol`,
    `Loperamide`,
    `Valoid`,
    `Allergex`,
    `Benylin_Syrup`,
    `Rehidrat`,
    `Mayogel`,
    `ACC_200`,
    `Sinustat`,
    `Senokot`,
    `Wormstop`,
    if(`Signature` is null
    	or
    `Signature` = '', 'unsigned.png', `Signature`) as `Signature`,
    `ID`
from 
	`Medical_PRN` 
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
echo "  <td>Reason</td>";
echo "  <td><input type='textarea' id='edited_Reason' name='edited_Reason' value='".$row[1]."'/></textarea></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Panado</td>";
echo "  <td><input type='number' name='edited_Panado' min='0' max='250' step='1' value='".$row[2]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Brufen</td>";
echo "  <td><input type='number' name='edited_Brufen' min='0' max='250' step='1' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Hyospasmol</td>";
echo "  <td><input type='number' name='edited_Hyospasmol' min='0' max='250' step='1' value='".$row[4]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Loperamide</td>";
echo "  <td><input type='number' name='edited_Loperamide' min='0' max='250' step='1' value='".$row[5]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Valoid</td>";
echo "  <td><input type='number' name='edited_Valoid' min='0' max='250' step='1' value='".$row[6]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Allergex</td>";
echo "  <td><input type='number' name='edited_Allergex' min='0' max='250' step='1' value='".$row[7]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Benylin Syrup</td>";
echo "  <td><input type='number' name='edited_Benylin_Syrup' min='0' max='250' step='1' value='".$row[8]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Rehidrat</td>";
echo "  <td><input type='number' name='edited_Rehidrat' min='0' max='250' step='1' value='".$row[9]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Mayogel</td>";
echo "  <td><input type='number' name='edited_Mayogel' min='0' max='250' step='1' value='".$row[10]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>ACC 200</td>";
echo "  <td><input type='number' name='edited_ACC_200' min='0' max='250' step='1' value='".$row[11]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Sinustat</td>";
echo "  <td><input type='number' name='edited_Sinustat' min='0' max='250' step='1' value='".$row[12]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Senokot</td>";
echo "  <td><input type='number' name='edited_Senokot' min='0' max='250' step='1' value='".$row[13]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Wormstop</td>";
echo "  <td><input type='number' name='edited_Wormstop' min='0' max='250' step='1' value='".$row[14]."'/></td>"; // changeable
echo "</tr>";

}
echo "</table>";
echo "<input name='medical_id' value='$medical_id' type='hidden'/>";
echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "edited") {
$resid = $_POST["resid"];
$edited_Iss_Date = $_POST["edited_Iss_Date"];
$edited_Reason = $_POST["edited_Reason"];
$edited_Panado = $_POST["edited_Panado"];
$edited_Brufen = $_POST["edited_Brufen"];
$edited_Hyospasmol = $_POST["edited_Hyospasmol"];
$edited_Loperamide = $_POST["edited_Loperamide"];
$edited_Valoid = $_POST["edited_Valoid"];
$edited_Allergex = $_POST["edited_Allergex"];
$edited_Benylin_Syrup = $_POST["edited_Benylin_Syrup"];
$edited_Rehidrat = $_POST["edited_Rehidrat"];
$edited_Mayogel = $_POST["edited_Mayogel"];
$edited_ACC_200 = $_POST["edited_ACC_200"];
$edited_Sinustat = $_POST["edited_Sinustat"];
$edited_Senokot = $_POST["edited_Senokot"];
$edited_Wormstop = $_POST["edited_Wormstop"];
$medical_id = $_POST["medical_id"];
$edited_Iss_Date = !empty($edited_Iss_Date) ? "$edited_Iss_Date" : "NULL";
$sql = "update `Medical_PRN` set `Iss_Datetime` = '$edited_Iss_Date',  `Reason` = '$edited_Reason', `Panado` = '$edited_Panado',  `Brufen` = '$edited_Brufen', `Hyospasmol` = '$edited_Hyospasmol', `Loperamide` = '$edited_Loperamide', `Valoid` = '$edited_Valoid', `Allergex` = '$edited_Allergex', `Benylin_Syrup` = '$edited_Benylin_Syrup', `Rehidrat` = '$edited_Rehidrat', `Mayogel` = '$edited_Mayogel', `ACC_200` = '$edited_ACC_200', `Sinustat` = '$edited_Sinustat', `Senokot` = '$edited_Senokot', `Wormstop` = '$edited_Wormstop', `Signature` = '$Signature' where ID = $medical_id";
mysqli_query($db, $sql);
echo $sql . "resid " . $resid;
// header('Location: Monthly_Medical_PRN.php?resid=' . $resid);
}

if ($function == "new") {
echo "<form action='prnedit.php?function=new_done' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
echo "<tr>";
echo "  <td>Reason</td>";
echo "  <td><input type='textarea' id='new_Reason' name='new_Reason' value='".$row[1]."'/></textarea></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Panado</td>";
echo "  <td><input type='number' name='new_Panado' min='0' max='250' step='1' value='".$row[2]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Brufen</td>";
echo "  <td><input type='number' name='new_Brufen' min='0' max='250' step='1' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Hyospasmol</td>";
echo "  <td><input type='number' name='new_Hyospasmol' min='0' max='250' step='1' value='".$row[4]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Loperamide</td>";
echo "  <td><input type='number' name='new_Loperamide' min='0' max='250' step='1' value='".$row[5]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Valoid</td>";
echo "  <td><input type='number' name='new_Valoid' min='0' max='250' step='1' value='".$row[6]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Allergex</td>";
echo "  <td><input type='number' name='new_Allergex' min='0' max='250' step='1' value='".$row[7]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Benylin Syrup</td>";
echo "  <td><input type='number' name='new_Benylin_Syrup' min='0' max='250' step='1' value='".$row[8]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Rehidrat</td>";
echo "  <td><input type='number' name='new_Rehidrat' min='0' max='250' step='1' value='".$row[9]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Mayogel</td>";
echo "  <td><input type='number' name='new_Mayogel' min='0' max='250' step='1' value='".$row[10]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>ACC 200</td>";
echo "  <td><input type='number' name='new_ACC_200' min='0' max='250' step='1' value='".$row[11]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Sinustat</td>";
echo "  <td><input type='number' name='new_Sinustat' min='0' max='250' step='1' value='".$row[12]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Senokot</td>";
echo "  <td><input type='number' name='new_Senokot' min='0' max='250' step='1' value='".$row[13]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Wormstop</td>";
echo "  <td><input type='number' name='new_Wormstop' min='0' max='250' step='1' value='".$row[14]."'/></td>"; // changeable
echo "</tr>";


echo "</table>";
echo "<input name='medical_id' value='$medical_id' type='hidden'/>";
echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='Update' value='Insert' type='submit'/>";
echo "</form>";
}
if ($function == "new_done") {
$resid = $_POST["resid"];
$new_Reason = $_POST["new_Reason"];
$new_Panado = $new_Panado;
$new_Brufen = $new_Brufen;
$new_Hyospasmol = $new_Hyospasmol;
$new_Loperamide = $new_Loperamide;
$new_Valoid = $new_Valoid;
$new_Allergex = $new_Allergex;
$new_Benylin_Syrup = $new_Benylin_Syrup;
$new_Rehidrat = $new_Rehidrat;
$new_Mayogel = $new_Mayogel;
$new_ACC_200 = $new_ACC_200
$new_Sinustat = $new_Sinustat;
$new_Senokot = $new_Senokot;
$new_Wormstop = $new_Wormstop;
$sql = "insert into `Medical_PRN` 
	(`Res_ID`, 
    `Enq_ID`,
    `Medical_ID`,
	`Iss_Datetime`, 
	`Reason`,
	`Panado`,
	`Brufen`,
	`Hyospasmol`,
	`Loperamide`,
	`Valoid`,
	`Allergex`,
	`Benylin_Syrup`,
	`Rehidrat`,
	`Mayogel`,
	`ACC_200`,
	`Sinustat`,
	`Senokot`,
	`Wormstop`,
	`Signature`) 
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
	now(), 
	'$new_Reason',
    $new_Panado,
    $new_Brufen,
    $new_Hyospasmol,
    $new_Loperamide,
    $new_Valoid,
    $new_Allergex,
    $new_Benylin_Syrup,
    $new_Rehidrat,
    $new_Mayogel,
    $new_ACC_200,
    $new_Sinustat,
    $new_Senokot,
    $new_Wormstop,
    '$Signature');";
echo $sql;
//mysqli_query($db, $sql);
// header('Location: Monthly_Medical_PRN.php?resid=' . $resid);
}


?>
