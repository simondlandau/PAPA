<?php 
	session_start();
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
$head_year = date_format($tday, 'Y');
$head_month = date_format($tday, 'm');
$shortdate = date_format($tday, 'M-Y');
	if (isset($_POST['postmonth'])) {
	$Res_ID = $_POST['resid'];
		$repmonth = $_POST['postmonth'];
$head_year = substr($repmonth, 0, 4);
$head_month = substr($repmonth, 5, 2);
		$sdate = new DateTime($repmonth);
		$shortdate = date_format($sdate, 'M-Y');
}


	if (isset($_GET['resid'])) {
		$Res_ID = $_GET['resid'];
		$sql="SELECT 
	`Res_ID`, 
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
	`FirstName`,
	`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $Res_ID;";

		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$Res_ID = $n['Res_ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$Iss_Month = $n['Iss_Month'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$Allergies = $n['Allergies'];
}

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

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
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="stylesheet" href="css/skewprntop.css">        
<script src="js/modernizr-2.7.1.js"></script>


<!-- SELECT NEW -->
<script src="../Goals/jquery-3.3.1.slim.min.js"></script>
<script src="../Goals/popper.min.js"></script>
  <link rel="stylesheet" href="/enquiry/css/3.4.1/bootstrap.min.css">
  <script src="/enquiry/js/3.4.1/bootstrap.min.js"></script> 

<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<div class="container">
<div class="col-md-12 head"><div class="float-right"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="202" height="62" border="0"/>
<a href="/papa/call_papa_menu.php" target="_self" class="btn btn-primary btn-sm">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
<?php	if (isset($_GET['resid'])) {
 $resetid = $_GET['resid']; ?>
<a href="Monthly_Medical_PRN.php" target="_self" class="btn btn-primary btn-sm">Reset</a>
    <a href="/papa/php_pages/MEDPRN.php?edit=<?php echo $resetid . "&head_year=" . $head_year . "&head_month=" . $head_month . "&shortdate=" . $shortdate; ?>" target="_self" class="btn btn-info btn-sm">View Form</a>    
<?php } ?>
    <div class="col-xs-12">
 <div class="alert alert-success">Welcome <?php echo $cfname . ","?>
 <br><font face='Arial, sans-serif'><font size='2' style='font-size: 16pt' color='blue'>Resident Monthly PRN Issue </b></font></br>
<b>Resident: </b>

<?php if (isset($_GET['resid']) && ($_GET['resid'] != ''))
{
    echo "<font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $FirstName . " " . $LastName . " </font><b>File Number: </b><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $ID_Res_ID . "</font><br>"; 
    echo "<b>Allergies: </b> <font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='red'>" . $Allergies . "</font><br>";
    echo "<b>Selected Date: </b><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'>" . $shortdate. "</font><br>";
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
	date_format(`Iss_Datetime`, '%d-%m-%Y') as `Iss_Date`,
	date_format(`Iss_Datetime`, '%H:%i') as `Iss_Time`,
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
    `Other`,
    if(`Signature` is null
    	or
    `Signature` = '', 'unsigned.png', `Signature`) as `Signature`,
    `ID`
from 
	`Medical_PRN`
where
	`Res_ID` = $Res_ID
	and
	(year(`Iss_Datetime`) = $head_year
	and
	month(`Iss_Datetime`) = $head_month)
order by 
	`Medical_PRN`.`Iss_Datetime`;";
	
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
if (isset($_GET['resid'])) {
echo "<a href='prnedit.php?function=new&resid=$Res_ID' class='btn btn-success btn-sm'><i class='plus'></i> Add new line</a>";
echo "<a href='aallergy.php?function=edit&resid=$Res_ID&retloc=Monthly_Medical_PRN' class='btn btn-warning btn-sm'><i class='plus'></i> Amend Allergies</a>";
echo "<button type='button' class='btn btn-info btn-sm' data-toggle='modal' data-target='#prnall_modal'>Date</button>";
echo "</div>
        </div>";

echo "<table class='table table-header-rotated'>";
echo "
                <tr>
                    <th class='norotate'><div><span>Date</span></th>
      <th class='rotate'><div><span>Time</span></div></th> 
      <th class='rotate'><div><span>Reason</span></div></th> 
      <th class='rotate'><div><span>Panado</span></div></th> 
      <th class='rotate'><div><span>Brufen</span></div></th> 
      <th class='rotate'><div><span>Hyospasmol</span></div></th> 
      <th class='rotate'><div><span>Loperamide</span></div></th> 
      <th class='rotate'><div><span>Valoid</span></div></th> 
      <th class='rotate'><div><span>Allergex</span></div></th> 
      <th class='rotate'><div><span>Benylin Syrup</span></div></th> 
      <th class='rotate'><div><span>Rehidrat</span></div></th> 
      <th class='rotate'><div><span>Mayogel</span></div></th> 
      <th class='rotate'><div><span>ACC 200</span></div></th> 
      <th class='rotate'><div><span>Sinustat</span></div></th> 
      <th class='rotate'><div><span>Senokot</span></div></th> 
      <th class='rotate'><div><span>Wormstop</span></div></th> 
      <th class='rotate'><div><span>Other</span></div></th> 
      <th class='rotate'><div><span>Signature</span></div></th> 
      <th class='rotate'><div><span>Action</span></div></th> 
                </tr>
            </thead>";
$panado_sum = 0;
$brufen_sum = 0;
$hyospasmol_sum = 0;
$loperamide_sum = 0;
$valoid_sum = 0;
$allergex_sum = 0;
$benylin_sum = 0;
$rehidrat_sum = 0;
$mayogel_sum = 0;
$acc_sum = 0;
$sinustat_sum = 0;
$senokot_sum = 0;
$wormstop_sum = 0;
$other_sum = 0;
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     echo "<td>".$row[0]."</td>";
     for ($j = 1; $j < 17; $j++) { // we're expecting 17 attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }

     echo "<td><img src='/enquiry/Clr_Signatures/$row[16]' width='90' height='20' alt=''></td>";
     
     echo "  <td><a href='prnedit.php?function=edit&id=$row[18]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a></td>";
echo '<td><a  class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\')" href="prndelete.php?function=delete&id='.$row[18].'&resid='.$Res_ID.'">Delete</a></td>' ;
	    echo "</tr>";
	    $panado_sum += $row['3'];
	    $brufen_sum += $row['4'];
	    $hyospasmol_sum += $row['5'];
	    $loperamide_sum += $row['6'];
	    $valoid_sum += $row['7'];
	    $allergex_sum += $row['8'];
	    $benylin_sum += $row['9'];
	    $rehidrat_sum += $row['10'];
	    $mayogel_sum += $row['11'];
	    $acc_sum += $row['12'];
	    $sinustat_sum += $row['13'];
	    $senokot_sum += $row['14'];
	    $wormstop_sum += $row['15'];
	    $other_sum += $row['16'];
}
echo "<tr><td></td><td></td><td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'>Totals: </td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $panado_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $brufen_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $hyospasmol_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $loperamide_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $valoid_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $allergex_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $benylin_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $rehidrat_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $mayogel_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $acc_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $sinustat_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $senokot_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $wormstop_sum . "</td>
<td><font face='Arial, sans-serif'><font style='font-size: 10pt' color='blue'><b><i>" . $other_sum . "</td>
</tr>";
?></div><?php
include('prnmodal.php');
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
				<a href="Monthly_Medical_PRN.php?resid=<?php echo $row['Res_ID']; ?>&operator=<?php echo $operator; ?>" class="btn btn-success btn-sm" ><i class="plus"></i>Edit</a>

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
