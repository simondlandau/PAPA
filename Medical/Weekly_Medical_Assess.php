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
	if (isset($_GET['resid'])) {
		$Res_ID = $_GET['resid'];
		$sql="SELECT 
	`Res_ID`, 
	date(`A_Date`) as `A_Date`,
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`) as `ID_Res_ID`,	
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
	`FirstName`,

	`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $Res_ID;";

		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$Res_ID = $n['Res_ID'];
			$A_Date = $n['A_Date'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$A_Weight = $n['A_Weight'];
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
<link rel="stylesheet" href="bootstrap.min.css" type='text/css' />
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<div class="container">
<div class="col-md-12 head"><div class="float-right"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
<a href="/papa/call_papa_menu.php" target="_self" class="btn btn-primary btn-sm">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
<?php	if (isset($_GET['resid'])) {
 $resetid = $_GET['resid']; ?>
<a href="Weekly_Medical_Assess.php" target="_self" class="btn btn-primary btn-sm">Reset</a>
    <a href="/papa/php_pages/MED10.php?edit=<?php echo $resetid; ?>" target="_self" class="btn btn-info btn-sm">View Form</a>    
<?php } ?>
    <div class="col-xs-12">
 <div class="alert alert-success">Welcome <?php echo $cfname . ". "?>
   Resident Weekly Medical Assessment </br>
<b>Resident: </b>

<?php if (isset($_GET['resid']) && ($_GET['resid'] != ''))
{
    echo $FirstName . " " . $LastName . " <b>File Number: </b>" . $ID_Res_ID . " <b>Admission Date: </b>" . $A_Date . " <b>Admission Weight (kg): </b>" . $A_Weight; 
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
	`Assess_Date`,
    `Physical_BP`,
    `Physical_P_bpm`,
    `Physical_Height`,
    `Physical_Weight`,
    if(`Signature` is null
    	or
    `Signature` = '', 'unsigned.png', `Signature`) as `Signature`,
    `ID`
from 
	`Medical_Weekly_Assess` 
where
	`Res_ID` = $Res_ID
order by 
	`Medical_Weekly_Assess`.`Assess_Date`;";
	
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
if (isset($_GET['resid'])) {
echo "<a href='edit.php?function=new&resid=$Res_ID' class='btn btn-success btn-sm'><i class='plus'></i> Add new line</a>";
echo "<a href='aweight.php?function=edit&resid=$Res_ID' class='btn btn-warning btn-sm'><i class='plus'></i> Amend Admission Weight</a>";

echo "</div>
        </div>";
echo "<table class='table-xl table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 14%'>Date</th>
                    <th style='width: 14%'>BP (mmHg)</th>
                    <th style='width: 14%'>Pulse (Bpm)</th>
                    <th style='width: 14%'>Height (cm)</th>
                    <th style='width: 14%'>Weight (kg)</th>
                    <th style='width: 14%'>Signature</th>
                    <th style='width: 16%' colspan='2'>Action</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 5; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }

     echo "<td><img src='/enquiry/Clr_Signatures/$row[5]' width='200' height='20' alt=''></td>";
     
     echo "  <td><a href='edit.php?function=edit&id=$row[6]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a></td>";
echo '<td><a  class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\')" href="delete.php?function=delete&id='.$row[6].'&resid='.$Res_ID.'">Delete</a></td>' ;
	    echo "</tr>";
}
?></div><?php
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
				<a href="Weekly_Medical_Assess.php?resid=<?php echo $row['Res_ID']; ?>&operator=<?php echo $operator; ?>" class="btn btn-success btn-sm" ><i class="plus"></i>Edit</a>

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
