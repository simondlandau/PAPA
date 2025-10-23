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
<!-- <script src="js/modernizr-2.7.1.js"></script>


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
    <div class="col-xs-12">
 <div class="alert alert-success">Welcome <?php echo $cfname . ","?>
 <br><font face='Arial, sans-serif'><font size='2' style='font-size: 16pt' color='blue'>Social Worker Process Notes - All </b></font></br>
<b>Resident: </b>

<?php echo " <font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='orange'>Please Select a Resident <br></font><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'><i>(use `Ctrl+F` to search for Name, or <img title='Share' src='/papa/Images/shareicon.png' style='width:25px;height:25px' />and <img title='Share' src='/papa/Images/magnifyicon.png' style='width:25px;height:25px' />on mobile.)</i></font>";
?>
</div>
</div>
	 <table>
<?php $reslist=mysqli_query($db, "SELECT 
		`ID`,
		`Res_ID`,
	(select
		concat(`FirstName`, ' ', `LastName`)
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Process_Notes_SW`.`Res_ID`) as `ResName`,
	    DATE_FORMAT(`Note_Date`, '%d/%m/%y') as `Note_Date`,
	    TIME_FORMAT(`Note_Time`, '%H:%i') as `Note_Time`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = 
			(select
				`Clr_ID`
			from
				`Residents`
			where
				`Process_Notes_SW`.`Res_ID` = `Residents`.`Res_ID`)) as `Clr`
from
	`Process_Notes_SW`
order by
	(select
		concat(`FirstName`, ' ', `LastName`)
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Process_Notes_SW`.`Res_ID`), `Note_Date`, `Note_Time`;");  
echo "</font><font face='Arial, sans-serif'><font size='4' style='font-size: 10pt' color='black'><table class='table-lg table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th style='width: 30%'>Resident</th>
                    <th style='width: 20%'>Note Date</th>
                    <th style='width: 20%'>Note Time</th>
                    <th style='width: 20%'>Counsellor</th>
                    <th style='width: 10%'>Action</th>
                </tr>
            </thead>";
 while ($row = mysqli_fetch_array($reslist)) { ?>
		<tr></tr><tr>
			<td><?php echo $row['ResName']; ?></td>
			<td><?php echo $row['Note_Date']; ?></td>
			<td><?php echo $row['Note_Time']; ?></td>
			<td><?php echo $row['Clr']; ?></td>
			<td>
				<a href="/papa/php_pages/ITP10_sw.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="btn btn-success btn-sm" ><i class="plus"></i>View Note</a>

			</td>
		</tr> <!-- </div> -->
	<?php } ?>
</table>
</div>
<tr></tr>
</body>
</html>
