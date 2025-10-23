<?php 
	session_start();
//	include('database.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link href="../import.css" rel="stylesheet">
<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<title>Update Stepwork</title>
<form action="http://192.168.0.27/Stepwork/call_Stepwork.php">
    <input type="submit" value="New Action">
</form>
<form action="dd3/allocate.php">
    <input type="submit" value="Reset">
</head>
<body>
</form>
<form action="Stepwork_Update.php" method="post">
<div class="ex2"><img src="/papa/Images/Banner.jpg" style="width:100%;"><br/>
<h2>
Confirm Allocate<br>
</h2>
<?php $actionid = $_POST["Result"]; ?>
<?php $operator=$_SESSION["id"]; ?>
<?php $redoread = $_POST["complete"]; ?>
<?php $outstandingread = $_POST["outstanding"]; ?>
<?php $allocateread = $_POST["allocate"]; ?>
<?php $redoid = $_POST["completeid"]; ?>
<?php $outid = $_POST["outstandingid"]; ?>
<?php $allid = $_POST["allocateid"]; ?>
<?php $allwork = $_POST["allocatework"]; ?>
<?php $allimage = $_POST["allocateimage"]; ?>
<?php $redwork = $_POST["redowork"]; ?>
<?php $redimage = $_POST["redoimage"]; ?>
<?php $Comment = $_POST["Comment"]; ?>
<i>For: </i><b><?php echo $_POST["ResName"]; ?><br>
</b><i>Comments: </i><b><?php echo $_POST["Comment"] . $sql; ?><br>
</b><i>Allocate: </i><b><?php echo $_POST["allocate"]; ?><br>
</b><i>Action : </i><b><?php
$fresult = "";

switch ($_POST['Result']) {
    case "5":
        echo "Redo";
        break;
    case "4":
        echo "Complete";
        break;
    case "3":
        echo "Allocate";
        break;
    default:
        echo "Unknown";
}
?></b><br>

<?php
require '/var/www/html/papa/mysqli_connect.php';

$Res_ID = $_POST["txtId"];
$Result = $_POST["Result"];

if ($actionid == '5') {
  $sql = "update Loan set Redo_Date = DATE(now()), Return_Date = null, Marked_By = '$operator', Comment = '$Comment', Pass_Redo = 'Redo', Sign_Off = null where Resident_ID = $res and Media_ID = $redoid";

if (mysqli_query($db, $sql)) {
    echo $_POST["complete"]."<strong>" . "<i>" ." Re-Allocated" . "</i>" . "</strong>" . "<br>" . "<br>";
echo "<a href='$redwork'>   <img src='$redimage' title='Print Workbook'/>";
} else {
    echo "Error updating Schedule: " . mysqli_error($db) . "<br>" . "<br>";
}
} elseif  ($actionid == '4') {
  $sql = "update Loan set Return_Date = DATE(now()), Comment = '$Comment', Marked_By = '$operator', Pass_Redo = 'Pass', Sign_Off = 1 where Resident_ID = '$res' and Media_ID = '$outid'";

if (mysqli_query($db, $sql)) {
    echo $_POST["outstanding"]."<strong>" . "<i>" ." Completed" . "</i>" . "</strong>" . "<br>" . "<br>";
} else {
    echo "Error updating Schedule: " . mysqli_error($db) . "<br>" . "<br>";
}
} elseif  ($actionid == '3') {
  $sql = "INSERT IGNORE INTO Loan (Media_ID, Resident_ID, Loan_Date,  Allocater, Comment) VALUES( '$allid', '$Res_ID', now(), '$operator', '$Comment')
  on duplicate key
  update
  Loan_Date = now(),
  Allocater = '$operator',
  Comment = '$Comment';";

 if (mysqli_query($db, $sql)) {
    echo $_POST["allocate"]."<strong>" . "<i>" ." Issued" . "</i>" . "</strong>" . "<br>" . "<br>";
echo "<a href='$allwork'>   <img src='$allimage' title='Print Workbook'/>";
} else {
    echo "Error updating Schedule: " . mysqli_error($db) . "<br>" . "<br>";
}
}else {
      echo '<p style="text-align:center;" "color:red;" <i><b>Nothing to do!</i></b></p>For '.$_POST["ResName"];
} 

//$conn->close();
?>
</h2>
</form>
</body>
</html>

</body>

