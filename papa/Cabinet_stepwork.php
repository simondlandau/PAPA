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
		`FirstName`
	from
		`Residents`
	where 
		`Residents`.`Res_ID` = `Loan`.`Resident_ID`) as `FName`,
        (select
		`LastName`
	from
		`Residents`
	where 
		`Residents`.`Res_ID` = `Loan`.`Resident_ID`) as `LName`,
	(select
		`Title`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Title`,
	(select
		`Comment`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Document`,
	(select
		`Picture`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Image`,
	(select
		`Edition`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Edition`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `Loan`.`Marked_By`) as `Actioned`,
	`Loan_Date`,
    `Return_Date`,
    `Redo_Date`,
    `Comment`
from
	`Loan`
where
	`Loan`.`Resident_ID` = $ID;";


		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$FirstName = $n['FName'];
			$LastName = $n['LName'];
			$Title = $n['Title'];
			$Document = $n['Document'];
			$Image = $n['Image'];
			$Edition = $n['Edition'];
			$Actioned = $n['Actioned'];
			$Loan_Date = $n['Loan_Date'];
			$Return_Date = $n['Return_Date'];
			$Redo_Date = $n['Redo_Date'];
			$Comment = $n['Comment'];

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
}(" - PAPA Step Work Cabinet - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="Images/papaicon.ico" type="image/x-icon">
<style>
.btn-card {
  color: white;
  background-color: grey;
  border-color: #ffc107;
}

.btn-card:hover {
  color: white;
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
  background-color: white;
  border: none;
  color: black;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.buttonhome:hover {
  color: white;
  background-color: black;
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
<h1><b><?php echo htmlspecialchars($FirstName) . "`s " ; ?></b>Step Work Cabinet.</h1>
    <p>
        <a href="/enquiry/cabinet_stepwork.php" class="btn btn-card">Index Card</a><a href="/papa/call_papa_menu.php" class="btn btn-warning">Menu</a><a href="/papa/php_pages/ITP04.php?edit=<?php echo $ID?>" class="btn buttonhome">View Sheet</a>
            </p>
 		<?php include('database.php'); ?>
<container>

<?php $outstanding = mysqli_query($db, "select 
	(select
		`FirstName`
	from
		`Residents`
	where 
		`Residents`.`Res_ID` = `Loan`.`Resident_ID`) as `FName`,
        (select
		`LastName`
	from
		`Residents`
	where 
		`Residents`.`Res_ID` = `Loan`.`Resident_ID`) as `LName`,
	(select
		`Title`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Title`,
	(select
		`Comment`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Document`,
	(select
		`Online`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Online`,
	(select
		`Picture`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Image`,
	(select
		`Edition`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Edition`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `Loan`.`Marked_By`) as `Actioned`,
	`Loan_Date`,
    `Return_Date`,
    `Redo_Date`,
    `Comment`
from
	`Loan`
where
	`Loan`.`Resident_ID` = $ID
    and 
    (not isnull(`Loan`.`Loan_Date`)
    and
    isnull(`Loan`.`Return_Date`)
    and
    isnull(`Loan`.`Redo_Date`));"); 
?>	
<table>
<fieldset>
<a class="fset" >Issued and Outstanding:</a>
	<div class='content'>
	<?php while ($row = mysqli_fetch_array($outstanding)) { ?>
		<div class='photo'>
	<div class='image'><a href="<?php echo "/Stepwork/" . $row['Online'] . "?edit=" . $ID;?>" ><img title="<?php echo $row['Title'];?>" src="<?php echo "/Stepwork/" . $row['Image'];?>" style="width:90px;height:90px"></a></div>
			<div class='photo-name'><?php echo$row['Title'];?></div>
			</div>
	<?php } ?>
</fieldset>
</table>

<?php $redo = mysqli_query($db, "select 
	(select
		`Title`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Title`,
	(select
		`Comment`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Document`,
	(select
		`Online`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Online`,
	(select
		`Picture`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Image`
from
	`Loan`
where
	`Loan`.`Resident_ID` = $ID
    and 
    (not isnull(`Loan`.`Loan_Date`)
    and
    isnull(`Loan`.`Return_Date`)
    and
    not isnull(`Loan`.`Redo_Date`));"); 
    ?>
    </a>
<table>
<fieldset>
<a class="fset" >Awaiting Redo</a>
	<div class='content'>
	<?php while ($row = mysqli_fetch_array($redo)) { ?>
		<div class='photo'>
	<div class='image'><a href="<?php echo "/Stepwork/" . $row['Online'] . "?edit=" . $ID;?>" ><img title="<?php echo $row['Title'];?>" src="<?php echo "/Stepwork/" . $row['Image'];?>" style="width:90px;height:90px"></a></div>
			<div class='photo-name'><?php echo$row['Title'];?></div>
		</div>
	<?php } ?>
</fieldset>
</table>

<?php $complete = mysqli_query($db, "select 
	(select
		`Title`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Title`,
	(select
		`Comment`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Document`,
	(select
		`Online`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Online`,
	(select
		`Picture`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Image`
from
	`Loan`
where
	`Loan`.`Resident_ID` = $ID
    and
    not isnull(`Loan`.`Return_Date`);"); 

?>
	
<table>
<fieldset>
<a class="fset" >Completed:</a>
	<div class='content'>
	<?php while ($row = mysqli_fetch_array($complete)) { ?>
		<div class='photo'>
			<div class='image'><a href="<?php echo "/Stepwork/" . $row['Online'] . "?edit=" . $ID;?>" ><img title="<?php echo $row['Title'];?>" src="<?php echo "/Stepwork/" . $row['Image'];?>" style="width:90px;height:90px"'></a></div>
			<div class='photo-name'><?php echo$row['Title'];?></div>
		</div>
	<?php } ?>
</fieldset>
</table>


</container>



</div></div>
<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa All Rights Reserved.</div>
</footer>
</body>

