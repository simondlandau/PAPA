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

		$sql="SELECT 
	`ID`,
    `Title`,
    `Edition`,
    (select
		`Mediastyle`
	from
		`Mediastyle`
	where
		`Media`.`Edition` = `ID`) as `Section`,
    `Comment` as `Workbook`,
    `Picture`
from
	`papa`.`Media`
    where Edition = 1
    order by Title;";


		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$Title = $n['Title'];
			$Edition = $n['Edition'];
			$Section = $n['Section'];
			$Workbook = $n['Workbook'];
			$Picture = $n['Picture'];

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
}(" - PAPA Step Work Library - "));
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
<h1>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Please select an image to view or print.</h1>
    <p>
        <a href="/papa/call_papa_menu.php" class="btn btn-warning">Menu</a>
            </p>
 		<?php include('database.php'); ?>
<container>

<?php $stepwork = mysqli_query($db, "SELECT 
	`ID`,
    `Title`,
    `Edition`,
    (select
		`Mediastyle`
	from
		`Mediastyle`
	where
		`Media`.`Edition` = `ID`) as `Section`,
    `Comment` as `Workbook`,
    `Picture`
from
	`papa`.`Media`
    where Edition = 1
    order by Title;"); 
?>	
<table>
<fieldset>
<a class="fset" >Step Work:</a></br></br>
	<div class='content'>
<?php while ($row = mysqli_fetch_array($stepwork)) { ?>
		<div class='photo'>
			<div class='image'><a href="<?php echo"/Stepwork/".$row['Workbook'];?>"><img src="<?php echo"/Stepwork/".$row['Picture'];?>" alt="<?php echo$row['Title'];?>" width='90' height='90'></a></div>
			<div class='photo-name'><?php echo$row['Title'];?></div>
		</div>
<?php } ?>
	</div>
</fieldset>
</table>
<?php $inhouse = mysqli_query($db, "SELECT 
	`ID`,
    `Title`,
    `Edition`,
    (select
		`Mediastyle`
	from
		`Mediastyle`
	where
		`Media`.`Edition` = `ID`) as `Section`,
    `Comment` as `Workbook`,
    `Picture`
from
	`papa`.`Media`
    where Edition = 2
    order by Title;"); 
    ?>
<table>
<fieldset>
<a class="fset" >In Houses:</a></br></br>
	<div class='content'>
	<?php while ($row = mysqli_fetch_array($inhouse)) { ?>
		<div class='photo'>
			<div class='image'><a href="<?php echo"/Stepwork/".$row['Workbook'];?>"><img src="<?php echo"/Stepwork/".$row['Picture'];?>" alt="<?php echo$row['Title'];?>" width='90' height='90'></a></div>
			<div class='photo-name'><?php echo$row['Title'];?></div>
		</div>
<?php } ?>
	</div>
</fieldset>
</table>
<?php $extra = mysqli_query($db, "SELECT 
	`ID`,
    `Title`,
    `Edition`,
    (select
		`Mediastyle`
	from
		`Mediastyle`
	where
		`Media`.`Edition` = `ID`) as `Section`,
    `Comment` as `Workbook`,
    `Picture`
from
	`papa`.`Media`
    where Edition = 3
    order by Title;"); 

?>
<table>
<fieldset>
<a class="fset" >Extra Tasking:</a></br></br>
	<div class='content'>
	<?php while ($row = mysqli_fetch_array($extra)) { ?>
		<div class='photo'>
			<div class='image'><a href="<?php echo"/Stepwork/".$row['Workbook'];?>"><img src="<?php echo"/Stepwork/".$row['Picture'];?>" alt="<?php echo$row['Title'];?>" width='90' height='90'></a></div>
			<div class='photo-name'><?php echo$row['Title'];?></div>
		</div>
<?php } ?>
	</div>
</fieldset>
</table>
<?php $grad = mysqli_query($db, "SELECT 
	`ID`,
    `Title`,
    `Edition`,
    (select
		`Mediastyle`
	from
		`Mediastyle`
	where
		`Media`.`Edition` = `ID`) as `Section`,
    `Comment` as `Workbook`,
    `Picture`
from
	`papa`.`Media`
    where Edition = 8
    order by Title;"); 
    ?>
<table>
<fieldset>
<a class="fset" >Graduation Documents:</a></br></br>
	<div class='content'>
	<?php while ($row = mysqli_fetch_array($grad)) { ?>
		<div class='photo'>
			<div class='image'><a href="<?php echo"/Stepwork/".$row['Workbook'];?>"><img src="<?php echo"/Stepwork/".$row['Picture'];?>" alt="<?php echo$row['Title'];?>" width='90' height='90'></a></div>
			<div class='photo-name'><?php echo$row['Title'];?></div>
		</div>
<?php } ?>
	</div>
</fieldset>
</table>

</container>



</div></div>
<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa All Rights Reserved.</div>
</footer>
</body>

