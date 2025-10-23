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
<?php
$operator=$_SESSION["id"];
$weeknow = date("Y-m-d");
$weeknow = date("W", strtotime($weeknow));
$tday = new DateTime('now');
$head_year = date_format($tday, 'Y');
$head_week = date_format($tday, 'W');
$week_array = getStartAndEndDate($head_week,$head_year);
//print_r($week_array);
$week_Start = $week_array["week_start"];
$week_End = $week_array["week_end"];
$key_Start = $week_array["key_start"];
$key_End = $week_array["key_end"];
$Res_ID = $_GET['resid'];
// echo  " 1Res " . $Res_ID . " start " . $key_Start . " end " . $key_End;

$sqlo="SELECT CFName, CLName, Salutation, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sqlo);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$salutation = $n['Salutation'];
			$Signature = $n['Signature'];

	if (isset($_POST['postweek'])) {
	$Res_ID = $_POST['resid'];
		$repweek = $_POST['postweek'];
$head_year = substr($repweek, 0, 4);
$head_week = substr($repweek, 6, 2);
$week_array = getStartAndEndDate($head_week,$head_year);
//print_r($week_array);
$week_Start = $week_array["week_start"];
$week_End = $week_array["week_end"];
$key_Start = $week_array["key_start"];
$key_End = $week_array["key_end"];
// echo " 2start " . $key_Start . " end " . $key_End . " Res " . $Res_ID;
}

//FUNCTIONS
function getStartAndEndDate($week, $year) {
  $dto = new DateTime();
  $dto->setISODate($year, $week);
  $ret['week_start'] = $dto->format('D M d, Y');
  $ret['key_start'] = $dto->format('Ymd');
  $dto->modify('+6 days');
  $ret['week_end'] = $dto->format('D M d, Y');
  $ret['key_end'] = $dto->format('Ymd');
  return $ret;
}

	if (isset($_GET['resid'])) {
		$Res_ID = $_GET['resid'];
		$sql="SELECT 
	`Res_ID`, 
	`Enq_ID`,
	date_format(curdate(), '%M %Y') as `Iss_Month`,
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`) as `ID_Res_ID`,	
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
	'None',
    (select
		`History_Allergy_Desc`
	from
		`Medical_Intake_Assess`
	where
		`Medical_Intake_Assess`.`Res_ID` = `Residents`.`Res_ID`)) as`Allergies`,	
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
	'None',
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
	if((select
		`ID_No`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`) is null
	or
    (select
		`ID_No`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`) = '',
	'None',
    (select
		`ID_No`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) as`ID_No`,
	concat('$salutation' , ' ', left('$cfname',1), ' ', '$clname') as `Nurse`,
	`FirstName`,
	`LastName`,
STR_TO_DATE(concat($head_year,' ', $head_week, ' Monday'), '%x%v%W') as `MonDate`,
STR_TO_DATE(concat($head_year,' ', $head_week, ' Tuesday'), '%x%v%W') as `TueDate`,
STR_TO_DATE(concat($head_year,' ', $head_week, ' Wednesday'), '%x%v%W') as `WedDate`,
STR_TO_DATE(concat($head_year,' ', $head_week, ' Thursday'), '%x%v%W') as `ThuDate`,
STR_TO_DATE(concat($head_year,' ', $head_week, ' Friday'), '%x%v%W') as `FriDate`,
STR_TO_DATE(concat($head_year,' ', $head_week, ' Saturday'), '%x%v%W') as `SatDate`,
STR_TO_DATE(concat($head_year,' ', $head_week, ' Sunday'), '%x%v%W') as `SunDate`,
    concat($key_Start, $key_End, $Res_ID) as `signature_key`

	from
		`Residents`
	where
		`Residents`.`Res_ID` = $Res_ID;";
//echo $sql;
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$Res_ID = $n['Res_ID'];
			$Enq_ID = $n['Enq_ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$Iss_Month = $n['Iss_Month'];
			$Doctor = $n['Doctor'];
			$Rx_Date = $n['Rx_Date'];
			$Rx_Repeat = $n['Rx_Repeat'];
			$ID_No = $n['ID_No'];
			$Nurse = $n['Nurse'];
			$MonDate = $n['MonDate'];
			$TueDate = $n['TueDate'];
			$WedDate = $n['WedDate'];
			$ThuDate = $n['ThuDate'];
			$FriDate = $n['FriDate'];
			$SatDate = $n['SatDate'];
			$SunDate = $n['SunDate'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$Allergies = $n['Allergies'];
			$Signature_Key = $n['signature_key'];
}

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 50"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">

<!-- SELECT OLD -->
<!-- <link rel="stylesheet" href="bootstrap.min.css" type='text/css' /> -->
<link rel="stylesheet" href="css/skewchronictop.css">        
<script src="js/modernizr-2.7.1.js"></script> 


<!-- SELECT NEW -->
<script src="../Goals/jquery-3.3.1.slim.min.js"></script>
<script src="../Goals/popper.min.js"></script>
  <link rel="stylesheet" href="/enquiry/css/3.4.1/bootstrap.min.css">
  <script src="/enquiry/js/3.4.1/bootstrap.min.js"></script> 


<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<style>
.col-sm-3half, .col-sm-8half {
    position: relative;
    min-height: 1px;
    padding-right: 15px;
    padding-left: 15px;
}

@media (min-width: 768px) {
    .col-sm-3half, .col-sm-8half {
        float: left;
    }
    .col-sm-3half {
        width: 29.16666667%;
    }
    .col-sm-8half {
        width: 70.83333333%;
    }
}
</style>
</head>
<!-- <div class="container"> 
<div class="col-md-12 head"> -->
    <div class="col-xs-12">
    <div class="float-right"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="202" height="62" border="0"/>
<a href="/papa/call_papa_menu.php" target="_self" class="btn btn-primary btn-sm">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
<?php	if (isset($_GET['resid'])) {
 $resetid = $_GET['resid']; ?>
<a href="Weekly_Chronic_Medication.php" target="_self" class="btn btn-primary btn-sm">Reset</a>
    <a href="/papa/php_pages/MEDChronic.php?edit=<?php echo $resetid . "&head_year=" . $head_year . "&head_week=" . $head_week . "&key_Start=" . $key_Start . "&key_End=" . $key_End . "&week_Start=" . $week_Start . "&week_End=" . $week_End; ?>" target="_self" class="btn btn-info btn-sm">View Form</a>    
<?php } ?>
    <div class="col-xs-12">
 <div class="alert alert-success">Welcome <?php echo $cfname . ". "?>
 <br><font face='Arial, sans-serif'><font size='2' style='font-size: 16pt' color='blue'>Weekly Chronic Medication Issue </b></font></br>
<b>Resident: </b>

<?php if (isset($_GET['resid']) && ($_GET['resid'] != ''))
{
    echo "<font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $FirstName . " " . $LastName . " </font><b>File Number: </b><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $ID_Res_ID . " </font><b>ID/Pasport No: </b><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $ID_No . "</font><br>"; 
    echo "<b>Doctor: </b><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $Doctor . "</font><br>"; 
    echo "<b>Rx Date: </b><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $Rx_Date .  ' - ' . $Rx_Repeat ."</font><br>"; 
    echo "<b>Nurse: </b><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $Nurse . "</font><br>"; 
    echo "<b>Allergies: </b> <font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='red'>" . $Allergies . "</font><br>";
    echo "<b>Treatment Dates: </b><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $week_Start .  ' - ' . $week_End . '. Week No: <b><i>' . $weeknow ."</font></b></i><br>";
}
else
{
    echo " <font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='orange'>Please Select a Resident </font>";
}
?>
</div>
</div>
<?php

$sql = "select 
    `Medication`,
    `am1`, `am12`, `pm1`, `pm12`,
    `am2`, `am22`, `pm2`, `pm22`,
    `am3`, `am32`, `pm3`, `pm32`,
    `am4`, `am42`, `pm4`, `pm42`,
    `am5`, `am52`, `pm5`, `pm52`,
    `am6`, `am62`, `pm6`, `pm62`,
    `am7`, `am72`, `pm7`, `pm72`,
    `ID`,
    if((select 
`Res_Signatuream1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream1`,
    if((select 
`Signatuream1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream1`,

    if((select 
`Res_Signaturepm1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm1`,
    if((select 
`Signaturepm1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm1` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm1`,

    if((select 
`Res_Signatuream2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream2`,
    if((select 
`Signatuream2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream2`,

    if((select 
`Res_Signaturepm2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm2`,
    if((select 
`Signaturepm2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm2` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm2`,

    if((select 
`Res_Signatuream3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream3`,
    if((select 
`Signatuream3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream3`,

    if((select 
`Res_Signaturepm3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm3`,
    if((select 
`Signaturepm3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm3` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm3`,

    if((select 
`Res_Signatuream4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream4`,
    if((select 
`Signatuream4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream4`,

    if((select 
`Res_Signaturepm4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm4`,
    if((select 
`Signaturepm4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm4` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm4`,

    if((select 
`Res_Signatuream5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream5`,
    if((select 
`Signatuream5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream5`,

    if((select 
`Res_Signaturepm5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm5`,
    if((select 
`Signaturepm5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm5` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm5`,

    if((select 
`Res_Signatuream6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream6`,
    if((select 
`Signatuream6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream6`,

    if((select 
`Res_Signaturepm6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm6`,
    if((select 
`Signaturepm6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm6` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm6`,

    if((select 
`Res_Signatuream7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream7`,
    if((select 
`Signatuream7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream7`,

    if((select 
`Res_Signaturepm7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm7`,
    if((select 
`Signaturepm7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm7` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm7`,

    if((select 
`Res_Signatuream12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream12`,
    if((select 
`Signatuream12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream12`,

    if((select 
`Res_Signaturepm12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm12`,
    if((select 
`Signaturepm12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm12` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm12`,

    if((select 
`Res_Signatuream22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream22`,
    if((select 
`Signatuream22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream22`,

    if((select 
`Res_Signaturepm22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm22`,
    if((select 
`Signaturepm22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm22` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm22`,

    if((select 
`Res_Signatuream32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream32`,
    if((select 
`Signatuream32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream32`,

    if((select 
`Res_Signaturepm32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm32`,
    if((select 
`Signaturepm32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm32` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm32`,

    if((select 
`Res_Signatuream42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream42`,
    if((select 
`Signatuream42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream42`,

    if((select 
`Res_Signaturepm42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm42`,
    if((select 
`Signaturepm42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm42` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm42`,

    if((select 
`Res_Signatuream52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream52`,
    if((select 
`Signatuream52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream52`,

    if((select 
`Res_Signaturepm52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm52`,
    if((select 
`Signaturepm52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm52` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm52`,

    if((select 
`Res_Signatuream62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream62`,
    if((select 
`Signatuream62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream62`,

    if((select 
`Res_Signaturepm62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm62`,
    if((select 
`Signaturepm62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm62` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm62`,

    if((select 
`Res_Signatuream72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signatuream72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signatuream72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signatuream72`,
    if((select 
`Signatuream72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signatuream72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signatuream72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signatuream72`,

    if((select 
`Res_Signaturepm72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Res_Signaturepm72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Res_Signaturepm72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Res_Signaturepm72`,
    if((select 
`Signaturepm72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) is null or
    	(select 
`Signaturepm72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID)) = '',
        'Signatures/unsigned_small.png', 
        (select 
`Signaturepm72` from `Medical_Chronic_Signature` where `Medical_Chronic_Signature`.`Signature_Key` = 
        concat($key_Start,$key_End,$Res_ID))) as 
`Signaturepm72`,
concat($key_Start, $key_End, $Res_ID) as `signature_key`
from 
	`Medical_Chronic`
where
	`Res_ID` = $Res_ID
	and
	`Iss_Datetime` 
	between
	$key_Start
	and
	$key_End
order by 
	`Medical_Chronic`.`Iss_Datetime`;";
//	echo " Res " . $Res_ID . " start " . $key_Start . " end " . $key_End;
//echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
// echo "<div class='col-sm-3half'>";

if (isset($_GET['resid'])) {
echo "<a href='chronicedit.php?function=new&resid=$Res_ID&key=$Signature_Key' class='btn btn-success btn-sm'><i class='plus'></i> Add new line</a>";
echo "<a href='aallergy.php?function=edit&resid=$Res_ID&retloc=Weekly_Chronic_Medication' class='btn btn-warning btn-sm'><i class='plus'></i> Amend Allergies</a>";
echo "<a href='adoctor.php?function=edit&resid=$Res_ID&retloc=Weekly_Chronic_Medication&enqid=$Enq_ID' class='btn btn-info btn-sm'><i class='plus'></i> Amend Doctor/Rx</a>";
echo "<button type='button' class='btn btn-primary btn-sm' data-toggle='modal' data-target='#chronicall_modal'>Issue Date</button>";
echo '<td><a  class="btn btn-danger btn-sm" onclick="return confirm(\'Current Medication will be copied to this weeks issues. Are you sure?\')" href="use.php?function=use&resid='.$Res_ID.'&key_Start='.$key_Start.'&key_End='.$key_End.'">Copy Issue Data</a></td>' ;
echo "</div>
        </div>";

echo "<table class='table table-header-rotated'>";
echo "
                <tr>
                    <th class='norotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>Medication</span></th>
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>Monday</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>Tuesday</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>Wednesday</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>Thursday</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>Friday</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>Saturday</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>Sunday</span></div></th> 
                </tr>
                <tr>
                    <th class='norotate'><div><span></span></th>
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>$MonDate</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>$TueDate</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>$WedDate</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>$ThuDate</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>$FriDate</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>$SatDate</span></div></th> 
      <th class='norotate' colspan='4'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>$SunDate</span></div></th> 
                </tr>
                <tr>
                    <th class='norotate'><div><span>Packed</span></th>
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (2)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (2)</span></div></th> 

      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (2)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (2)</span></div></th> 

      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (2)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (2)</span></div></th> 

      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (2)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (2)</span></div></th> 

      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (2)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (2)</span></div></th> 

      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (2)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (2)</span></div></th> 

      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>AM (2)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (1)</span></div></th> 
      <th class='rotate'><div><span><font face='Arial, sans-serif'><font size='2' style='font-size: 8pt' color='blue'>PM (2)</span></div></th> 

      <th class='norotate' colspan='2'><div><span>Action</span></div></th> 
                </tr>
            </thead>";
$am1_sum = 0;
$am12_sum = 0;
$pm1_sum = 0;
$pm12_sum = 0;
$am2_sum = 0;
$am22_sum = 0;
$pm2_sum = 0;
$pm22_sum = 0;
$am3_sum = 0;
$am32_sum = 0;
$pm3_sum = 0;
$pm32_sum = 0;
$am4_sum = 0;
$am42_sum = 0;
$pm4_sum = 0;
$pm42_sum = 0;
$am5_sum = 0;
$am52_sum = 0;
$pm5_sum = 0;
$pm52_sum = 0;
$am6_sum = 0;
$am62_sum = 0;
$pm6_sum = 0;
$pm62_sum = 0;
$am7_sum = 0;
$am72_sum = 0;
$pm7_sum = 0;
$pm72_sum = 0;
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     echo "<td><font style='font-size: 10pt' >".$row[0]."</td>";
     for ($j = 1; $j < 29; $j++) { // we're expecting 17 attributes
          echo "<td><font style='font-size: 10pt' >" . $row[$j]."</td>"; // gives the current item of the current attribute
     }

     echo "  <td><a href='chronicedit.php?function=edit&id=$row[29]&resid=$Res_ID&key=$Signature_Key' class='btn btn-warning btn-sm'>Edit</a></td>";
echo '<td><a  class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\')" href="chronicdelete.php?function=delete&id='.$row[29].'&resid='.$Res_ID.'">Delete</a></td>' ;
	    echo "</tr>";
	    $am1_sum += $row['1'];
	    $am12_sum += $row['2'];
	    $pm1_sum += $row['3'];
	    $pm12_sum += $row['4'];
	    $am2_sum += $row['5'];
	    $am22_sum += $row['6'];
	    $pm2_sum += $row['7'];
	    $pm22_sum += $row['8'];
	    $am3_sum += $row['9'];
	    $am32_sum += $row['10'];
	    $pm3_sum += $row['11'];
	    $pm32_sum += $row['12'];
	    $am4_sum += $row['13'];
	    $am42_sum += $row['14'];
	    $pm4_sum += $row['15'];
	    $pm42_sum += $row['16'];
	    $am5_sum += $row['17'];
	    $am52_sum += $row['18'];
	    $pm5_sum += $row['19'];
	    $pm52_sum += $row['20'];
	    $am6_sum += $row['21'];
	    $am62_sum += $row['22'];
	    $pm6_sum += $row['23'];
	    $pm62_sum += $row['24'];
	    $am7_sum += $row['25'];
	    $am72_sum += $row['26'];
	    $pm7_sum += $row['27'];
	    $pm72_sum += $row['28'];

	$psig16 = $row['30'];
	$psig18 = $row['58'];
	$psig20 = $row['32'];
	$psig22 = $row['60'];
	$psig24 = $row['34'];
	$psig26 = $row['62'];
	$psig28 = $row['36'];
	$psig30 = $row['64'];
	$psig32 = $row['38'];
	$psig34 = $row['66'];
	$psig36 = $row['40'];
	$psig38 = $row['68'];
	$psig40 = $row['42'];
	$psig42 = $row['70'];
	
	$psig44 = $row['44'];
	$psig46 = $row['72'];
	$psig48 = $row['46'];
	$psig50 = $row['74'];
	$psig52 = $row['48'];
	$psig54 = $row['76'];
	$psig56 = $row['50'];
	$psig58 = $row['78'];
	$psig60 = $row['52'];
	$psig62 = $row['80'];
	$psig64 = $row['54'];
	$psig66 = $row['82'];
	$psig68 = $row['56'];
	$psig70 = $row['84'];
	
	$prow = $row['86'];
	
	$nsig17 = $row['31'];
	$nsig19 = $row['33'];
	$nsig21 = $row['35'];
	$nsig23 = $row['37'];
	$nsig25 = $row['39'];
	$nsig27 = $row['41'];
	$nsig29 = $row['43'];
	$nsig31 = $row['45'];
	$nsig33 = $row['47'];
	$nsig35 = $row['49'];
	$nsig37 = $row['51'];
	$nsig39 = $row['53'];
	$nsig41 = $row['55'];
	$nsig43 = $row['57'];
}
echo "<tr><td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'>Totals: </td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am1_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am12_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm1_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm12_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am2_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am22_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm2_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm22_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am3_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am32_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm3_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm32_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am4_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am42_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm4_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm42_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am5_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am52_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm5_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm52_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am6_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am62_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm6_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm62_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am7_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $am72_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm7_sum . "</td>
<td><font style='font-size: 10pt' color='blue'><b><i>" . $pm72_sum . "</td>
</tr>";


echo "<tr><td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'>Patient Sig: </td>
<td><img src='/enquiry/$psig16' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig18' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig20' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig22' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig24' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig26' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig28' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig30' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig32' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig34' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig36' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig38' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig40' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig42' width='35' height='16' alt=''</td>

<td><img src='/enquiry/$psig44' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig46' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig48' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig50' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig52' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig54' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig56' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig58' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig60' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig62' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig64' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig66' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig68' width='35' height='16' alt=''</td>
<td><img src='/enquiry/$psig70' width='35' height='16' alt=''</td>
</tr>";

echo "<tr><td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'>Sign: </td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream1&show=Monday AM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream12&show=Monday AM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm1&show=Monday PM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm12&show=Monday PM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream2&show=Tuesday AM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream22&show=Tuesday AM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm2&show=Tuesday PM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm22&show=Tuesday PM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream3&show=Wednesday AM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream32&show=Wednesday AM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm3&show=Wednesday PM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm32&show=Wednesday PM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream4&show=Thursday AM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream42&show=Thursday AM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm4&show=Thursday PM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm42&show=Thursday PM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream5&show=Friday AM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream52&show=Friday AM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm5&show=Friday PM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm52&show=Friday PM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream6&show=Saturday AM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream62&show=Saturday AM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm6&show=Saturday PM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm62&show=Saturday PM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream7&show=Sunday AM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signatuream72&show=Sunday AM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm7&show=Sunday PM 1&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
<td><a href='/enquiry/pad/cmed_index.php?field=Res_Signaturepm72&show=Sunday PM 2&rowid=$prow&firstname=$FirstName&edit=$Res_ID' class='btn btn-warning btn-sm'>s</a></td>
</tr>";


echo "<tr><td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'>Nurse Sig: </td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig17' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig19' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig21' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig23' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig25' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig27' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig29' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig31' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig33' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig35' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig37' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig39' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig41' width='35' height='16' alt=''</td>
<td colspan='2'><img src='/enquiry/Clr_Signatures/$nsig43' width='35' height='16' alt=''</td>
</tr>";

?></div><?php
include('chronicmodal.php');
echo "</table>";
}
if (!isset($_GET['resid'])) {
echo "<table>";

	 ?>
<?php $reslist=mysqli_query($db, "SELECT 
	date_format(`A_Date`, '%d-%m-%Y') as `A_Date`,
	`Res_ID`,
	`Enq_ID`,
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`) as `ID_Res_ID`,	
	`FirstName`,
	`LastName`
	from
		`Residents`
	where
    `Res_ID` in
    (select
		`Res_ID`
	from
		`Medical_Intake_Assess`)
	and
		isnull(`D_Date`)
		and
		(`Status` = 3 or
		`Status` = 4 or
		`Status` = 28 or
		`Status` = 29 or
		`Status` = 34)
	order by
		`FirstName`, `LastName`;"); { ?>
	</div>
<?php
echo "</font><font face='Arial, sans-serif'><font size='4' style='font-size: 10pt' color='black'><table class='table-lg table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th style='width: 40%'>Resident</th>
                    <th style='width: 25%'>Admission Date</th>
                    <th style='width: 25%'>File Number</th>
                    <th style='width: 10%'>Action</th>
                </tr>
            </thead>";
            ?>
	
	<?php while ($row = mysqli_fetch_array($reslist)) { ?>
		<tr></tr><tr>
			<td><?php echo $row['FirstName'] . " " . $row['LastName']; ?></td>
			<td><?php echo $row['A_Date']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td>
				<a href="Weekly_Chronic_Medication.php?resid=<?php echo $row['Res_ID']; ?>&operator=<?php echo $operator; ?>" class="btn btn-success btn-sm" ><i class="plus"></i>Edit</a>

			</td>
		</tr></div>
	<?php } ?>
</table>
	<?php } ?>
	<?php } ?>
</div>
<tr></tr>
</body>
</html>
