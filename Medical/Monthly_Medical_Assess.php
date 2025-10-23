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
$tday = new DateTime('now');
$fday = date_format($tday, 'Y-m-d');
$defdate = date_format($tday, 'Y-m');
	if (isset($_POST['postmonth'])) {
		$repmonth = $_POST['postmonth'];
		$repfull = "$repmonth-01";
		$shortdate = "$repmonth";
}
	if (isset($_GET['repmonth'])) {
		$repmonth = $_GET['repmonth'];
		$sdate = new DateTime($repmonth);
		$shortdate = date_format($sdate, 'Y-m');
		$repfull = "$repmonth";
}
 $repfull = !empty($repfull) ? "$repfull" : "$fday";
 $shortdate = !empty($shortdate) ? "$shortdate" : "$defdate";
	if (isset($_GET['resid'])) {
		$Res_ID = $_GET['resid'];

		$sql="select 
`Res_ID`,
`FirstName`,
`LastName`,
(select
	`ID_Res_ID`
from
	`ID_Res_ID`
where
	`ID_Res_ID`.`Res_ID` = $Res_ID) as `ID_Res_ID`,
(select
	`Psych_Diagnosed`
from
	`Medical_Intake_Assess`
where
	`Medical_Intake_Assess`.`Res_ID` = $Res_ID) as `Psych_Diagnosed`,
(select
	min(`Assess_Date`)
from 
	`Medical_Weekly_Assess`
where
	(select
		min(`Assess_Date`)
	from 
		`Medical_Weekly_Assess`
	where
		MONTH(`Assess_Date`) = (month($repfull) - 1)
	and
		`Res_ID` = $Res_ID)) as `mindate`,
(select
	`Physical_Weight`
from
	`Medical_Weekly_Assess`
where
    `Medical_Weekly_Assess`.`Res_ID` = $Res_ID
    and
    `Medical_Weekly_Assess`.`Assess_Date` = 
	(select
		min(`Assess_Date`)
	from 
		`Medical_Weekly_Assess`
	where
		MONTH(`Assess_Date`) = (month($repfull) - 1)
	and
		`Res_ID` = $Res_ID)) as `minweight`,
(select
	max(`Assess_Date`)
	from 
		`Medical_Weekly_Assess`
	where
	(select
		max(`Assess_Date`)
	from 
		`Medical_Weekly_Assess`
	where
		MONTH(`Assess_Date`) = month($repfull)
	and
		`Res_ID` = $Res_ID)) as `maxdate`,
(select
	`Physical_Weight`
from
	`Medical_Weekly_Assess`
    where
    `Medical_Weekly_Assess`.`Res_ID` = $Res_ID
    and
    `Medical_Weekly_Assess`.`Assess_Date` = 
	(select
	max(`Assess_Date`)
	from 
		`Medical_Weekly_Assess`
	where
		MONTH(`Assess_Date`) = month($repfull)
		and
		`Res_ID` = $Res_ID)) as `maxweight`,
((select
	`Physical_Weight`
from
	`Medical_Weekly_Assess`
    where
    `Medical_Weekly_Assess`.`Res_ID` = $Res_ID
    and
    `Medical_Weekly_Assess`.`Assess_Date` = 
	(select
	max(`Assess_Date`)
	from 
    `Medical_Weekly_Assess`
	where
	MONTH(`Assess_Date`) = month('$repfull')
	and
	`Res_ID` = $Res_ID)) -
	(select
	`Physical_Weight`
	from
	`Medical_Weekly_Assess`
    where
    `Medical_Weekly_Assess`.`Res_ID` = $Res_ID
    and
    `Medical_Weekly_Assess`.`Assess_Date` = 
	(select
	min(`Assess_Date`)
	from 
    `Medical_Weekly_Assess`
	where
	MONTH(`Assess_Date`) = (month('$repfull') - 1)
	and
	`Res_ID` = $Res_ID))) as `diffweight`
from
	`Residents`
where 
	`Res_ID` = $Res_ID;";

		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$Res_ID = $n['Res_ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$Psych_Diagnosed = $n['Psych_Diagnosed'];
			$diffweight = $n['diffweight'];
}

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$salutation = $n['Salutation'];
			$Signature = $n['Signature'];

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 50"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

$sqlsig="select 
`Assessment_Date`,
`Medical_Concerns`,
if(`Soc_Worker_Signature` is null or `Soc_Worker_Signature` = '', 'Signatures/unsigned.png', `Soc_Worker_Signature`) 
as `Soc_Worker_Signature`, 
if(`Management_Signature` is null or `Management_Signature` = '', 'Signatures/unsigned.png', `Management_Signature`) 
as `Management_Signature` from `Medical_Monthly_Assess` 
where `Res_ID` = $Res_ID and `shortdate` = '$shortdate';"; 

/*		$sigs = mysqli_query($db,$sqlsig);
			$n = mysqli_fetch_array($sigs);
			$Assessment_Date = $n['Assessment_Date'];
			$Medical_Concerns = $n['Medical_Concerns'];
			$Soc_Worker_Signature = $n['Soc_Worker_Signature'];
			$Management_Signature = $n['Management_Signature'];*/

?>
<!DOCTYPE html>
<html>
<head>
<style>
 #Medical_Concerns {
    background-color:lightgrey;
    color:black;
    border: black;
    outline:1;
    width:700px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Medical_Concerns:focus {
    background-color:lightblue;
    color: black;
    width:700px;
    height:45px;
    font-size:12px;
}
</style>
<script src="../Goals/jquery-3.3.1.slim.min.js"></script>
<script src="../Goals/popper.min.js"></script>
  <link rel="stylesheet" href="/enquiry/css/3.4.1/bootstrap.min.css">
  <script src="/enquiry/js/3.4.1/bootstrap.min.js"></script> 
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<!-- <link rel="stylesheet" href="bootstrap.min.css" type='text/css' /> -->
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<div class="container">
<div class="col-md-12 head"><div class="float-right"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="202" height="62" border="0"/>
<a href="/papa/call_papa_menu.php" target="_self" class="btn btn-primary btn-sm">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
<?php	if (!isset($_GET['resid'])) { ?>
<button type='button' class='btn btn-success btn-sm' data-toggle='modal' data-target='#viewall_modal'>Date</button>
<?php } ?>
<?php	if (isset($_GET['resid'])) {
 $resetid = $_GET['resid']; ?>
<a href="Monthly_Medical_Assess.php" target="_self" class="btn btn-primary btn-sm">Reset</a>
    <a href="/papa/php_pages/MED14.php?edit=<?php echo $resetid; ?>&shortdate=<?php echo $shortdate; ?>&repfull=<?php echo $repfull; ?>"" target="_self" class="btn btn-info btn-sm">View Form</a>    
<?php } ?>
    <div class="col-xs-12">
 <div class="alert alert-success">Welcome <?php echo $cfname . ". "?>
   <br><font face='Arial, sans-serif'><font size='2' style='font-size: 16pt' color='blue'><b>Resident Monthly Medical Assessment for Month: </b><?php echo $repfull;?></font></br>
<b>Resident: </b>

<?php if (isset($_GET['resid']) && ($_GET['resid'] != ''))
{
    echo "<font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $FirstName . " " . $LastName . " </font><b>File Number: </b><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $ID_Res_ID . "</font><br>"; 
    echo "<b>Psychiatric Diagnosis </b><i>(Current): </i> <font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $Psych_Diagnosed . "</font><br>";
    echo "<b>Weight gain </b><i>(+) </i><b>loss </b><i> (-) </i><b> this month:  <font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $diffweight . "</font> kg's</b><br>";
}
else
{
    echo " <font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='orange'>Please Select a Resident </font><br>";
    echo " short " . $shortdate;
    
}
?>
</div>
</div>

<!-- Start Group One -->
<?php

$sql2 = "SELECT `Medical_Chronic`.`Medication`,
	if((select
		`Doctor`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Medical_Chronic`.`Enq_ID`) is null
	or
    (select
		`Doctor`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Medical_Chronic`.`Enq_ID`) = '',
	'None',
    (select
		`Doctor`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Medical_Chronic`.`Enq_ID`)) as`Doctor`
 from `Medical_Chronic`,
           (select `Medication`,max(date(`Iss_Datetime`)) as `Iss_Date`
                from `Medical_Chronic`
                group by `Medication`) `max_medication`
             where 
             `Medical_Chronic`.`Res_ID` = $Res_ID and
             `Medical_Chronic`.`Medication`=`max_medication`.`Medication`
             and date(`Medical_Chronic`.`Iss_Datetime`)=`max_medication`.`Iss_Date`;";
		
		echo "<div class='row'>";
		
echo "<div class='col-md-12 head'>";
if (isset($_GET['resid'])) {
echo "<font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>Current Prescribed Medication </font>";
echo "</div>
        </div>";
echo "<table class='table-xl table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 80%'>Name</th>
                    <th style='width: 20%'>Doctor</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql2);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 2; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
	    echo "</tr>";
}
?></div><?php
echo "</table>";
}
?>
<tr></tr>
<!-- Start Group Two -->
<?php

$sql2 = "select
		`Name`,
		`Dose`,
		`Reason`,
		`SIgnature`
		from
		`pivot_Medical_PRN`
		where
		month(`Iss_Datetime`) = month('$repfull')
		and
		`Res_ID` = $Res_ID
		order by `Iss_Datetime`;";
		
		echo "<div class='row'>";
		
echo "<div class='col-md-12 head'>";
if (isset($_GET['resid'])) {
echo "<font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>PRN Medication for this last month </font>";
echo "</div>
        </div>";
echo "<table class='table-xl table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 20%'>Name</th>
                    <th style='width: 10%'>Dose</th>
                    <th style='width: 50%'>Reason</th>
                    <th style='width: 20%'>Administered by</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql2);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 3; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }

     echo "<td><img src='/enquiry/Clr_Signatures/$row[3]' width='200' height='20' alt=''></td>";
    
	    echo "</tr>";
}
?></div><?php
echo "</table>";
}


// Start Group Three -->
//<?php

$sql = "select 
	date_format(`Int_Date`, '%d-%m-%Y') as `Int_Date`,
	`Practitioner`,
	`Reason`,
	(select
		`YNU`
	from
		`YNU`
	where
		`Script` = `YNU`.`ID`) as `Script`,
	(select
		`YNU`
	from
		`YNU`
	where
		`Obtained` = `YNU`.`ID`) as `Obtained`,
	(select
		`YNU`
	from
		`YNU`
	where
		`Follow_Up` = `YNU`.`ID`) as `Follow_Up`,
	date_format(`Follow_Up_Date`, '%d-%m-%Y') as `Follow_Up_Date`,
	`ID`
from 
	`Medical_Intervention` 
where
	`Res_ID` = $Res_ID
and
	month(`Int_Date`) = month('$repfull')-1
order by 
	`Medical_Intervention`.`Int_Date`;";
	
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
if (isset($_GET['resid'])) {
echo "<font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>Any medical appointments for this last month </font>";
echo "</div>
        </div>";
echo "<table class='table-xl table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 8%'>Date</th>
                    <th style='width: 8%'>Practitioner</th>
                    <th style='width: 58%'>Reason</th>
                    <th style='width: 8%'>Script</th>
                    <th style='width: 8%'>Medication </th>
                    <th style='width: 10%' colspan='2'>Follow Up</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 7; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     
	    echo "</tr>";
}
?></div><?php
echo "</table>";
}


// Start Group Four 

$sqlup = "select 
	date_format(`Int_Date`, '%d-%m-%Y') as `Int_Date`,
	`Practitioner`,
	`Reason`,
	(select
		`YNU`
	from
		`YNU`
	where
		`Script` = `YNU`.`ID`) as `Script`,
	(select
		`YNU`
	from
		`YNU`
	where
		`Obtained` = `YNU`.`ID`) as `Obtained`,
	(select
		`YNU`
	from
		`YNU`
	where
		`Follow_Up` = `YNU`.`ID`) as `Follow_Up`,
	date_format(`Follow_Up_Date`, '%d-%m-%Y') as `Follow_Up_Date`,
	`ID`
from 
	`Medical_Intervention` 
where
	`Res_ID` = $Res_ID
and
	((month(`Int_Date`) > month('$repfull')
    and
    year(`Int_Date`) > year('$repfull'))
    or
    (`Follow_Up_Date` is not null
    and
    (month(`Follow_Up_Date`) >= month('$repfull')
    and
    year(`Follow_Up_Date`) >= year('$repfull'))))
order by 
	`Medical_Intervention`.`Int_Date`;";
	
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
if (isset($_GET['resid'])) {
echo "<font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>Upcoming medical appointments </font>";
echo "</div>
        </div>";
echo "<table class='table-xl table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 8%'>Date</th>
                    <th style='width: 8%'>Practitioner</th>
                    <th style='width: 58%'>Reason</th>
                    <th style='width: 8%'>Script</th>
                    <th style='width: 8%'>Medication </th>
                    <th style='width: 10%' colspan='2'>Follow Up</th>
                </tr>
            </thead>";

$stmtup = mysqli_query($db, $sqlup);
while ($rowup = mysqli_fetch_row($stmtup)) {
     echo "<tr>";
     for ($j = 0; $j < 7; $j++) { // we're expecting three attributes
          echo "<td>".$rowup[$j]."</td>"; // gives the current item of the current attribute
     }
     
	    echo "</tr>";
}
?></div><?php
echo "</table>";
}

if (isset($_GET['resid'])) {
?>

  <form class="form" method = "post" action="Monthly_Medical_Assess_Server.php" >

 <container>

   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
<tr></tr>
	<tr>
		<td><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'><label for="Assessment_Date"><strong>Assessment Date:</strong></label></font>
		<input type="date" id="Assessment_Date" name="Assessment_Date" required value="<?php echo $Assessment_Date; ?>"></td>
</tr>
	<tr>
	<td>
<font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>Any identified medical concerns </font>
</td>
</tr>
<tr>
<td>
<textarea id="Medical_Concerns" name="Medical_Concerns" value=""><?php echo $Medical_Concerns; ?></textarea></td></tr>

<tr>
	<td> <?php echo $salutation . " " . $cfname . " " . $clname ?> </td>
	<td><img src='/enquiry/Clr_Signatures/<?php echo $Signature; ?>' width='200' height='20' alt=''></td>
	</tr>
	<tr>
	<td><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'><b>Nurse Name </b></font></td>
	<td><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'><b>Nurse Signature </b></font></td>
	</tr>
	<tr>
	<td>
	<a id="Management_Signature" name="Management_Signature" ><img src="<?php echo '/enquiry/' . $Management_Signature; ?>" width="200" height="20" alt="">
<button class="managementbtn" type="submit" id="management" name="management" >Management</button> </td>
	<td>
	<a id="Soc_Worker_Signature" name="Soc_Worker_Signature" ><img src="<?php echo '/enquiry/' . $Soc_Worker_Signature; ?>" width="200" height="20" alt="">
<button class="socworkerbtn" type="submit" id="socworker" name="socworker" >Social Worker</button> </td>
</tr>
                            </table>
                            </div>
                            </fieldset>

	<input type="hidden" name="Res_ID" value="<?php echo $Res_ID; ?>">
	<input type="hidden" name="FirstName" value="<?php echo $FirstName; ?>">
	<input type="hidden" name="LastName" value="<?php echo $LastName; ?>">
	<input type="hidden" name="salutation" value="<?php echo $salutation; ?>">
	<input type="hidden" name="cfname" value="<?php echo $cfname; ?>">
	<input type="hidden" name="clname" value="<?php echo $clname; ?>">
	<input type="hidden" name="repfull" value="<?php echo $repfull; ?>">
	<input type="hidden" name="Psych_Diagnosed" value="<?php echo $Psych_Diagnosed; ?>">
	<input type="hidden" name="diffweight" value="<?php echo $diffweight; ?>">
	
	<input type="hidden" name="Signature" value="<?php echo $Signature; ?>">
			<button class="btn" type="submit" id="update" name="update" >Submit</button><a class="buttonstep" href="Monthly_Medical_Assess.php" target="_self">Reset</a>
</p>
        </form>


<?php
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
include('viewmodal.php');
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
				<a href="Monthly_Medical_Assess.php?resid=<?php echo $row['Res_ID']; ?>&operator=<?php echo $operator; ?>&repmonth=<?php echo $repfull; ?>" class="btn btn-success btn-sm" ><i class="plus"></i>Assess</a>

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
