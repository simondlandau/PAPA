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

$sql="SELECT CFName, CLName, Status, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$swstatus = $n['Status'];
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
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA SW Monthly Interview - "));
</script>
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
 <br><font face='Arial, sans-serif'><font size='2' style='font-size: 16pt' color='blue'>Social Worker Monthly Assessment Interview - All </b></font></br>
<b>Resident: </b>

<?php echo " <font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='orange'>Please Select a Resident <br></font><font face='Arial, sans-serif'><font size='2' style='font-size: 10pt' color='blue'><i>(use `Ctrl+F` to search for Name, or <img title='Share' src='/papa/Images/shareicon.png' style='width:25px;height:25px' />and <img title='Share' src='/papa/Images/magnifyicon.png' style='width:25px;height:25px' />on mobile.)</i></font>";
?>
</div>
</div>
	 <table>
<?php $reslist=mysqli_query($db, "SELECT 
		`ID`,
		`Res_ID`,
		`Enq_ID`,
		(case
			when
				`SW_ID` is null
			then
				'Unsigned'
			else
				(select
					`CFName`
				from
					`Counsellors`
				where
					`Counsellors`.`ID` = `social_monthly_assessment`.`SW_ID`)
			end) as `Signed`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Res_ID` = `social_monthly_assessment`.`Res_ID`) as `ID_Res_ID`,
	(select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `social_monthly_assessment`.`Res_ID`) as `FirstName`,
	(select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `social_monthly_assessment`.`Res_ID`) as `LastName`,
		`social_monthly_assessment`.`Clr_ID` as `Note_Case_Manager_ID`,
		(select
			`CFName`
		from
			`Counsellors`
		where
			`social_monthly_assessment`.`Clr_ID` = `Counsellors`.`ID`) as `Note_Case_Manager`,
		date_format(`Note_Date`, '%d-%m-%Y') as `Note_Date`,
		`Note_Time`,
		`Progress_resident`,
		`Progress_sw`,
		`Recommendations`,
		`Other`
				from
		`papa`.`social_monthly_assessment`
		where
		`social_monthly_assessment`.`SW_ID` = $operator
		order by 
   
	(select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `social_monthly_assessment`.`Res_ID`),
	(select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `social_monthly_assessment`.`Res_ID`),
		 `Note_Date` desc;");  
echo "</font><font face='Arial, sans-serif'><font size='4' style='font-size: 10pt' color='black'><table class='table-lg table-striped table-bordered'>";

echo "<thead class='thead-light'>
                <tr>
                    <th style='width: 30%'>Resident</th>
                    <th style='width: 16%'>Note Date</th>
                    <th style='width: 16%'>Note Time</th>
                    <th style='width: 16%'>Social Worker</th>
                    <th style='width: 16%'>Counsellor</th>
		    <th style='width: 6%'>Action<th>
</tr>
            </thead>";

 while ($row = mysqli_fetch_array($reslist)) { ?>
		<tr></tr><tr>
			<td><?php echo $row['FirstName'] . ' ' . $row['LastName']; ?></td>
		<td><?php echo $row['Note_Date']; ?></td>
		<td><?php echo $row['Note_Time']; ?></td>
		<td><?php echo $row['Signed']; ?></td>
		<td><?php echo $row['Note_Case_Manager']; ?></td>
			<td>
				<a href="/papa/php_pages/ITP13.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="btn btn-success btn-sm" ><i class="plus"></i>View Note</a>
			</td>
		</tr> <!-- </div> -->
	<?php } ?>
</table>
</div>
<tr></tr>
</body>
</html>
