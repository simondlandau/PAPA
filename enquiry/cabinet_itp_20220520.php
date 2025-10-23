<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('/var/www/html/papa/server.php');
$operator=$_SESSION["id"];
$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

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
.editbtn {
  background-color: lightgreen;
  border: none;
  color: grey;
  padding: 1px 2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.editbtn:hover {
  background-color: green;
 color: white;
}
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - ITP - "));
</script>
    </head>
<div class="col-md-12 head"> 
    <div class="col-xs-6">
    <div class="float-right"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="202" height="62" border="0"/>
<a href="/papa/call_papa_menu.php" target="_self" class="btn btn-primary btn-sm">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
<a href="/papa/call_Resident_cabinet.php" target="_self" class="btn btn-primary btn-sm">All Cabinets</a><a class="buttonhead" href="" target="_self"></font></a>
    <div class="col-xs-12">
 <div class="alert alert-success">Welcome <?php echo $cfname . ". "?>
 <br><font face='Arial, sans-serif'><font size='2' style='font-size: 16pt' color='blue'>ITP Cabinet Index Card</b></font></br>
<b>Resident: </b>
<font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='orange'>Please Select a Resident </font>

 		<?php include('/var/www/html/papa/database.php'); ?>

<?php $results = mysqli_query($db, "select
	`ID`,
    `FirstName`,
    `LastName`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Enquiry`.`ID`) as `ID_Res_ID`,
    concat('/gallery/Residents/', `FirstName`, '_', left(`LastName`,1), '_', `Resident_Number`, '/') as `imagepath`,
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
	`Loan`.`Loan_Date` = 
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
		`Complete_Date`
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
			<th>Name</th>
			<th>Image</th>
			<th>Stepwork</th>
			<th>File Number</th>
			<th>Counsellor</th>
			<th>Open</th>
		</tr>
	</thead>";
            ?>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['FirstName'] . " " . $row['LastName']; ?></td>
			<td> <a style="text-decoration:none;" href="<?php echo $row['imagepath'] . 		$row['Image'];?>"><img title="Image - <?php echo $row['FirstName'];?>" src="<?php echo $row['imagepath'] . $row['Image'];?>" onerror="this.onerror=null; this.src='/gallery/Residents/unknown.png'" alt="no image" style="width:35px;height:35px"/></td>
			
			<td><?php echo $row['Stepwork']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td><?php echo $row['Clr']; ?></td>
			<td> <a href="/papa/Cabinet_itp.php?edit=<?php echo $row['ID']; ?>" class="editbtn" >Open Drawer</a>
			</td>
		</tr>
	<?php } ?>
</table>

  </div>
<footer id="footer">
 <div id="footer-content">
 <?php include('/papa/footer.php'); ?></div></div>
</footer>
 </body>
 </html>

