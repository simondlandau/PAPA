<?php 
	session_start();
include('mysqli_connect.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login/login.php");
    exit;
}

$operator=$_SESSION["id"];
		$ID = $_GET['edit'];

		$sql="select 
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`) as `ID_Res_ID`,
	    concat('/gallery/Residents/', `FirstName`, '_', left(`LastName`,1), '_', `Res_ID`, '/') as `imagepath`,
	`Res_ID`,
	`Enq_ID`,
	`FirstName`,
	`LastName`,
	DATE_FORMAT(`A_Date`, '%d/%m/%y') as `A_Date`,
	(select
		`Male_Female`
	from
		`Enquiry`
	where
		`Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) as `Gender`,
	(select
		`Photo`
	from
		`Photo`
	where
		`Photo`.`Res_ID` = `Residents`.`Res_ID`) as `Image`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `Residents`.`Clr_ID`) as `Clr`,
	(select
		`Status`
	from
		`Status`
	where
		`Status`.`ID` = `Residents`.`Status`) as `Location`
from
	`Residents`
where
	`Residents`.`Enq_ID` =  $ID;";


		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID_Res_ID = $n['ID_Res_ID'];
			$imagepath = $n['imagepath'];
			$Image = $n['Image'];
			$Res_ID = $n['Res_ID'];
			$Enq_ID = $n['Enq_ID'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$A_Date = $n['A_Date'];
			$Gender = $n['Gender'];
			$Res_Image = $n['Res_Image'];
			$Clr = $n['Clr'];
			$Location = $n['Location'];

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<link rel="stylesheet" href="/menucss/imagename.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA ITP Cabinet - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="Images/papaicon.ico" type="image/x-icon">
<style>
.btn-card {
  color: blue;
  background-color: grey;
  border-color: #ffc107;
}

.btn-card:hover {
  color: grey;
  background-color: lightgrey;
  border-color: #d39e00;
}

.btn-card:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.5rem rgba(255, 193, 7, 0.5);
}
.btn-warning {
  color: white;
  background-color: blue;
  border-color: #ffc107;
}

.btn-warning:hover {
  color: blue;
  background-color: lightgrey;
  border-color: #d39e00;
}

.btn-warning:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);
}
.buttonhome {
  float: left;
  background-color: #026E83;
  border: none;
  color: white;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.buttonhome:hover {
  background-color: cyan;
  color: #026E83;
}

.btn-danger {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}

.btn-danger:hover {
  color: #fff;
  background-color: #c82333;
  border-color: #bd2130;
}

.btn-danger:focus, .btn-danger.focus {
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.5);
}
.fset {
  color: white;
  background-color: blue;
  border-color: purple;
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);

}


</style>
    </head>
    <body>
<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<img src="Images/Banner.jpg" style="width:100%;">
<h1><b><?php echo htmlspecialchars($FirstName) . "`s " ; ?></b>Individual Treatment Program Cabinet.</h1>
    <p>
        <a href="/enquiry/cabinet_itp.php" class="btn btn-card">Index Card</a><a href="/papa/call_papa_menu.php" class="btn btn-warning">Menu</a>
            </p>
 		<?php include('database.php'); ?>
<container>

<table>
  <colgroup>
    <col span="2" style="background-color:lightgreen" color="blue">
  </colgroup>
	<tr>
		<td width="100"><p><p align="center">
<a style="text-decoration:none;" href="<?php echo $imagepath . $Image;?>"><img title="Image - <?php echo $FirstName;?>" src="<?php echo $imagepath . $Image;?>" onerror="this.onerror=null; this.src='/gallery/Residents/unknown.png'" alt="no image" style="width:50px;height:50px"/>
		</td>
		<td width="800"><p align="center"><font face="Arial, sans-serif">
			<font size="4" color="blue" style="font-size: 12pt" ><?php echo $FirstName . " " . $LastName . ", " . $Gender . ". File: " . $ID_Res_ID . ". Admitted: " . $A_Date . " to: " . $Location . ". Counsellor: " . $Clr; ?></font></p>
	</tr>
</table>
<container>
 <table>
<fieldset>
	<div class='content'>
		<div class='photo'>
			<div class='image'><a href="/papa/php_pages/ITP04.php?edit=<?php echo $Res_ID?>"><img title="Stepwork Sheet" src="/papa/Images/stepwork_cabinet.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Stepwork Sheet</div>
		</div>

		<div class='photo'>
			<div class='image'><a href="/enquiry/Cabinet_pnote_weekly.php?edit=<?php echo $Res_ID?>"><img title="Process Notes (Counsellor)" src="/papa/Images/itp_cabinet.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Counsellor Process Notes</div>
		</div>

		<div class='photo'>
			<div class='image'><a href="/papa/Cabinet_sw_weekly.php?edit=<?php echo $Res_ID?>"><img title="Process Notes (Social Worker)" src="/papa/Images/sw_process_note.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Social Worker Process Notes</div>
		</div>

		<div class='photo'>
			<div class='image'><a href="/papa/Cabinet_progress_assessment.php?edit=<?php echo $Res_ID?>"><img title="Progress Assessment" src="/papa/Images/progress_assessment.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Progress Assessment</div>
		</div>

		<div class='photo'>
			<div class='image'><a href="/Goals/Goals.php?enqid=<?php echo $Enq_ID?>"><img title="Treatment Goals" src="/papa/Images/Goals.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Treatment Goals</div>
		</div>

</div>
	</fieldset>
		</table>

</container>



</div></div>
<footer id="footer">
 <div id="footer-content">
 <?php include('footer.php'); ?></div></div>
</footer>
</body>

