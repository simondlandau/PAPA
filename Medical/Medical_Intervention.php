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
	if (isset($_GET['resid'])) {
		$Res_ID = $_GET['resid'];
		$sql="SELECT 
	date_format(`A_Date`, '%d-%m-%Y') as `A_Date`,
	`Res_ID`,
	`Enq_ID`,
	(select
		`ID`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`) as `Medical_ID`,	
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Res_ID` = `Residents`.`Res_ID`) as `ID_Res_ID`,	
	`FirstName`,
	`LastName`
	from
		`Residents`
	where
    `Res_ID` = $Res_ID
	order by
		`FirstName`, `LastName`;";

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
<a href="Medical_Intervention.php" target="_self" class="btn btn-primary btn-sm">Reset</a>
    <a href="/papa/php_pages/MED11.php?edit=<?php echo $resetid; ?>" target="_self" class="btn btn-info btn-sm">View Form</a>    
<?php } ?>
    <div class="col-xs-12">
 <div class="alert alert-success">Welcome <?php echo $cfname . ". "?>
   Medical Intervention Record </br>
<b>Resident: </b>

<?php if (isset($_GET['resid']) && ($_GET['resid'] != ''))
{
    echo $FirstName . " " . $LastName . " <b>File Number: </b>" . $ID_Res_ID . " <b>Admission Date: </b>" . $A_Date; 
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
order by 
	`Medical_Intervention`.`Int_Date`;";
	
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
if (isset($_GET['resid'])) {
echo "<a href='intedit.php?function=new&resid=$Res_ID' class='btn btn-success btn-sm'><i class='plus'></i> Add new line</a>";

echo "</div>
        </div>";
echo "<table class='table-xl table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 8%'>Date</th>
                    <th style='width: 8%'>Practitioner</th>
                    <th style='width: 40%'>Intervention Reason</th>
                    <th style='width: 8%'>Script</th>
                    <th style='width: 8%'>medication</th>
                    <th style='width: 10%' colspan='2'>Follow Up</th>
                    <th style='width: 8%' colspan='2'>Action</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 7; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }

     echo "  <td><a href='intedit.php?function=edit&id=$row[7]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a></td>";
echo '<td><a  class="btn btn-danger btn-sm" onclick="return confirm(\'This woill delete the record, are you sure?\')" href="intdelete.php?function=delete&id='.$row[7].'&resid='.$Res_ID.'">Delete</a></td>' ;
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
				<a href="Medical_Intervention.php?resid=<?php echo $row['Res_ID']; ?>&operator=<?php echo $operator; ?>" class="btn btn-success btn-sm" ><i class="plus"></i>Edit</a>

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
