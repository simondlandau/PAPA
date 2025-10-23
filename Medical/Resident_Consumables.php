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
}

$sql="SELECT CFName, CLName, Salutation, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Salutation = $n['Salutation'];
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
<script src="/Clr_Res/jquery-3.3.1.slim.min.js"></script>
<script src="/Clr_Res/popper.min.js"></script>
<script src="/Clr_Res/bootstrap.min.js"></script>
<script type="text/javascript" src="/Clr_Res/bootstrap-filestyle.min.js"> </script>
<script type="text/javascript" src="/Clr_Res/jquery.dataTables.min.js"></script>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Consumables  - "));
</script>
	<script src="/enquiry/js/jquery.min.js"></script>
<link rel="stylesheet" href="bootstrap.min.css" type='text/css' />
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<div class="container">
<div class="col-md-12 head"><div class="float-right"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
<a href="/papa/call_papa_menu.php" target="_self" class="btn btn-primary btn-sm">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
<a href="/Medical/consumables.php" target="_self" class="btn btn-success btn-sm">Consumables</a><a class="buttonhead" href="" target="_self"></font></a>
<?php	if (isset($_GET['resid'])) {
 $resetid = $_GET['resid']; 
 if (isset($_GET['datemodal']) && $_GET['datemodal']!="") {
$new_Year = $_POST['new_Year'];
$new_Month = $_POST['new_Month'];
} else {
$new_Year = $_GET['new_Year'];
$new_Month = $_GET['new_Month'];
}
?>
<a href="Resident_Consumables.php" target="_self" class="btn btn-primary btn-sm">Reset</a>
    <a href="/papa/php_pages/consumables.php?edit=<?php echo $resetid ?>&newMonth=<?php echo $new_Month ?>&newYear=<?php echo $new_Year ?>" target="_self" class="btn btn-info btn-sm">View Form</a>    
<?php } ?>
    <div class="col-xs-12">
 <div class="alert alert-success">Welcome <?php echo $cfname . ". "?>
   Monthly Resident Consumables </br>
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
if (isset($_GET['resid'])) {

if (isset($_GET['datemodal']) && $_GET['datemodal']!="") {
$new_Year = $_POST['new_Year'];
$new_Month = $_POST['new_Month'];
} else {
$new_Year = $_GET['new_Year'];
$new_Month = $_GET['new_Month'];
}

$sql = "select 
	(select
		concat(`Salutation`, ' ', `CFName`)
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = $operator) as `Nurse`,
	(select
		`Item`
	from 
		`Medical_Consumables`
    where
		`Resident_Consumables`.`consumable_Item` = `Medical_Consumables`.`ID`) as `Item`,
	concat('R ',(select
		`Cost`
	from 
		`Medical_Consumables`
    where
		`Resident_Consumables`.`consumable_Item` = `Medical_Consumables`.`ID`)) as `Cost`,
	`Quantity`,
	concat('R ',ROUND(((select
		`Cost`
	from 
		`Medical_Consumables`
    where
		`Resident_Consumables`.`consumable_Item` = `Medical_Consumables`.`ID`) * `Quantity`),2)) as `Total_Cost`,
	MONTHNAME(STR_TO_DATE(`Jnl_Month`, '%m')) as `Jnl_Month`,
	`Jnl_Year`,
	`ID`
from
	`Resident_Consumables`
where
	(`Jnl_Month` = $new_Month
and
	`Jnl_Year` = $new_Year)
and
	`Res_ID` = $Res_ID;";
	
echo "<div class='row'>";
echo "<div class='col-md-6 head'>";
echo "<a href='editconsumable.php?function=new&resid=$Res_ID' class='btn btn-success btn-sm'><i class='plus'></i> Add new line</a>";

echo "</div>
	</div>";
echo "<table class='table-sml table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th>Nurse</th>
                    <th>Item</th>
                    <th>Cost</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Month</th>
                    <th>Year</th>
                    <th colspan='2'>Action</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 7; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }

     echo "  <td><a href='editconsumable.php?function=edit&id=$row[7]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a></td>";
echo '<td><a  class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\')" href="deleteconsumable.php?function=delete&id='.$row[7].'&resid='.$Res_ID.'">Delete</a></td>' ;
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
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "<br></font><font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='orange'>Please select a Resident</br></font><div class='float-right'>";
echo "</div>
        </div>";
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
<?php include('datemodal.php'); ?>
		<tr></tr><tr>
			<td><?php echo $row['FirstName'] . " " . $row['LastName']; ?></td>
			<td><?php echo $row['A_Date']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
<?php echo			"<td><button type='button' class='btn btn-info btn-xs' data-toggle='modal' data-target='#viewdate_modal".$row['Res_ID']."'>Edit</button></td>";
?>
<!--				<a href="Resident_Consumables.php?resid=<?php echo $row['Res_ID']; ?>&operator=<?php echo $operator; ?>" class="btn btn-success btn-sm" ><i class="plus"></i>Edit</a>

			</td>-->
		</tr></div>
	<?php } ?>
</table>
	<?php } ?>
	<?php } ?>
</div>
<tr></tr>
</body>
</html>
