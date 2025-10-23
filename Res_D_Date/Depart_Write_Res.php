<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA Discharge Result- "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="Images/papaicon.ico" type="image/x-icon">
<style>
.btn-warning {
  color: #212529;
  background-color: #ffc107;
  border-color: #ffc107;
}

.btn-warning:hover {
  color: #212529;
  background-color: #e0a800;
  border-color: #d39e00;
}

.btn-warning:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);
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

</style>
<?php
require_once('/var/www/html/papa/database.php');
?>
<script>
		$(function() {
		$("#Country").change(function() {
			  $("#Region").load("getarea.php?country=" + $("#Country").val());
			});

		$("#Region").change(function() {
			  $("#Town").load("gettown.php?region=" + $("#Region").val());
			});
});
	</script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
     <body>
<?php
$operator=$_SESSION["id"];
?>
<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<h1>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Discharge Results</h1>
    <p>
        <a href="/papa/call_papa_menu.php" class="btn btn-warning">Menu</a>
        <a href="/Res_D_Date/dd3/Depart_Select_Res.php" class="btn btn-danger">New Selection</a>
    </p>
<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">

  <container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
    
<td>For: <?php echo $_POST["Res_Name"]; ?>. Number: <?php echo $_POST["txtId"]; ?></td></tr>
<tr>
<td>Location: <?php echo $_POST["Status"]; ?></td></tr>
<tr>
<td>Admission: <?php echo $_POST["A_Date"]; ?> - Discharged : <?php echo $_POST["ddate"]; ?></td></tr>
<tr>
<td>Discharge Comment:</td></tr>
<tr>
<td><?php	if(!empty($_POST['User_Phone'])) {
	echo " ". $_POST['User_Phone']." " ;
}else{
	echo " No Discharge Comment. "; 
}
?></td></tr>


<?php
require ('/var/www/html/papa/conn.php');


$Res_ID = $_POST["txtId"];
$Comment = $_POST["User_Phone"];
$Result = $_POST["ddate"];
// $Notified = CURDATE()
$sql = "UPDATE Residents SET D_Date = '$Result', Discharge_Comment = '". $_POST['User_Phone']."' where Res_ID = '$Res_ID'"; 

if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ."Discharged successfully" . "</i>" . "</strong>" . "<br>" . "<br>";
} else {
    echo "Error Discharging: " . mysqli_error($conn) . "<br>" . "<br>";
}

$sql="delete FROM `dolibarrdebian`.`llx_facturedet` `da`
WHERE `da`.`fk_facture` IN(
SELECT `rowid` FROM `dolibarrdebian`.`llx_facture` `cu`
where `cu`.`fk_soc` IN (select
					`rowid` 
				FROM 
					`dolibarrdebian`.`llx_societe` `so`
				where 
					`so`.`fax` = '$Res_ID'));";

if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ."TuckOrder Details Removed successfully" . "</i>" . "</strong>" . "<br>" . "<br>";
} else {
    echo "No Tuck OrderDetails found. " . mysqli_error($conn) . "<br>" . "<br>";
}

$sql="delete FROM `dolibarrdebian`.`llx_paiement_facture` `da`
WHERE `da`.`fk_facture` IN(
SELECT `rowid` FROM `dolibarrdebian`.`llx_facture` `cu`
where `cu`.`fk_soc` IN (select
					`rowid` 
				FROM 
					`dolibarrdebian`.`llx_societe` `so`
				where 
					`so`.`fax` = '$Res_ID'));";

if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ."Tuck Payments Removed successfully" . "</i>" . "</strong>" . "<br>" . "<br>";
} else {
    echo "No Tuck Payments found: " . mysqli_error($conn) . "<br>" . "<br>";
}

$sql= "delete FROM `dolibarrdebian`.`llx_facture` `da`
WHERE `fk_soc` IN(
SELECT `rowid` FROM `dolibarrdebian`.`llx_societe` `cu`
where cu.fax = '$Res_ID');";

if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ."Tuck Orders Removed successfully" . "</i>" . "</strong>" . "<br>" . "<br>";
} else {
    echo "No Tuck Orders found. " . mysqli_error($conn) . "<br>" . "<br>";
}


$sql = "DELETE FROM `dolibarrdebian`.`llx_societe` WHERE (`fax` = '$Res_ID')";

if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ."Tuck Account Removed successfully" . "</i>" . "</strong>" . "<br>" . "<br>";
} else {
    echo "Error Removing Tuck Account: " . mysqli_error($conn) . "<br>" . "<br>";
}

$conn->close();

?>
                            </tr>
                            </table>
                            </div>
                            </fieldset>
                            </p>
</p>
        </form>
</div>
</div>

<footer id="footer">
  <div id="footer-content">© 2021 papa All Rights Reserved.</div>
</footer>
    </body>
</html>

