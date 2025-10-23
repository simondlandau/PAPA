<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('server.php');
$operator=$_SESSION["id"];
$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
	}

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
<meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">

<!-- SELECT NEW -->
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
<a href="/papa/call_Resident_cabinet.php" target="_self" class="btn btn-primary btn-sm">All Cabinets</a><a class="buttonhead" href="" target="_self"></font></a>
    <div class="col-xs-12">
 <div class="alert alert-success">Welcome <?php echo $cfname . ". "?>
 <br><font face='Arial, sans-serif'><font size='2' style='font-size: 16pt' color='blue'>Stepwork Cabinet Index Card</b></font></br>
<b>Resident: </b>
<font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='orange'>Please Select a Resident </font>

 		<?php include('/var/www/html/papa/database.php'); ?>

<?php $results = mysqli_query($db, "select
	`ID`,
	`Resident_Number`,
    `FirstName`,
    `LastName`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Enquiry`.`ID`) as `ID_Res_ID`,
	(select
		`Photo`
	from
		`Photo`
	where
		`Photo`.`Res_ID` = `Enquiry`.`Resident_Number`) as `Image`,
(select 
`Title`
	from 
		`Media`        
where
	`Media`.`ID` =
(select 
	`Media_ID`
from 
	`Loan` 
where
	(`Loan`.`Resident_ID` = `Enquiry`.`Resident_Number`
	and
	`Loan`.`ID` = 
		(select
			`Loan_Date`
		from
			`Stepwork_Group_Date`
        where
			`Stepwork_Group_Date`.`Resident_ID` = `Enquiry`.`Resident_Number`)))) as `Stepwork`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		(select
			`Clr_ID`
		from
			`Residents`
		where
			`Residents`.`Res_ID` = `Enquiry`.`Resident_Number`) = `Counsellors`.`ID`) as `Clr`
from
	`Enquiry`
where
isnull((select
		`D_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Enquiry`.`Resident_Number`))
order by
	`FirstName`, `LastName`;"); ?>

<?php
echo "</font><font face='Arial, sans-serif'><font size='4' style='font-size: 10pt' color='black'><table class='table-lg table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
			<th style='width: 20%'>Name</th>
			<th style='width: 20%'>Image</th>
			<th style='width: 30%'>Stepwork</th>
			<th style='width: 10%'>File Number</th>
			<th style='width: 10%'>Counsellor</th>
			<th style='width: 10%'>Open</th>
		</tr>
	</thead>";
            ?>
		
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['FirstName'] . " " . $row['LastName']; ?></td>
			<td><img title="Image - <?php echo $FirstName;?>" src="<?php echo "/Enqadd/dd3/images/" . $row['Image'];?>" style="width:25px;height:25px" /></td>
			<td><?php echo $row['Stepwork']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td><?php echo $row['Clr']; ?></td>
			<td><a href="/papa/Cabinet_stepwork.php?edit=<?php echo $row['Resident_Number']; ?>" class="editbtn" >Open Drawer</a>
			</td>
		</tr>
	<?php } ?>
</table>
</div>
  </div>
 </body>
 </html>

