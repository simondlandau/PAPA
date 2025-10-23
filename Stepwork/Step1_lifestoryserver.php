<?php 
	session_start();
 
include('../papa/mysqli_connect.php');
include('../papa/database.php');

//Check if the user is logged in, if not then redirect him to login page
//if(!isset($_SESSION["login"]) || $_SESSION["user"] !== true){
  //  header("location: /register/resident.php");
    //exit;
    //}
?>


<?php

// New Entry
if (isset($_POST['start'])) {
$operator=$_SESSION["id"];
$Res_ID = $_POST['resid'];
//echo "post " . $_POST['resid'] . "<br> ResID " . $Res_ID;

$sqlstart="insert ignore
into `Step1_lifestory` 
	(`Res_ID`,
	`Start_Date`) 
values 
	($Res_ID,
	curdate())
on duplicate key
update
`Start_Date` = curdate();";

//echo $sqlstart;
mysqli_query($db, $sqlstart);
 header('Location: Step1_lifestory.php?edit=' . $Res_ID);
}

// Mark
if (isset($_POST['marked'])) {
$marker=$_POST['marker'];
$Res_ID = $_POST['resid'];
$grade = $_POST['grade'];

}

if ($_POST['grade'] == "redo") {
$operator=$_SESSION["id"];
$Res_ID = $_POST['resid'];
$grade = $_POST['grade'];

$sqlredo="insert ignore
into `Step1_lifestory` 
	(`Res_ID`,
	`Marker`,
	`Redo_Date`,
	`Complete_Date`) 
values 
	($Res_ID,
	'$marker',
	curdate(),
	null)
on duplicate key
update
`Redo_Date` = curdate(),
`Marker` = '$marker',
 `Complete_Date` = null;";

// echo "redo " . $grade . " <br> sqlredo". $sqlredo . "<br>";
mysqli_query($db, $sqlredo);
//header('Location: Step1_lifestory.php?edit=' . $Res_ID);

$sqlloan = "update `Loan` set
	`Pass_Redo` = 'Redo',
	`Redo_Date` = curdate(),
	`Return_Date` = null,
	`Sign_Off` = null,
	`Marked_By` = $operator
	where 
		`Resident_ID` = $Res_ID
	and
		`Media_ID` = 1;";

// echo "redo " . $grade . " <br> sqlloan " . $sqlloan . "<br>";
mysqli_query($db, $sqlloan);
header('Location: Step1_lifestory.php?edit=' . $Res_ID);
		
}

if ($_POST['grade'] == "pass") {
$operator=$_SESSION["id"];
$Res_ID = $_POST['resid'];
$grade = $_POST['grade'];

$sqlpass="insert ignore
into `Step1_lifestory` 
	(`Res_ID`,
	`Marker`,
	`Redo_Date`,
	`Complete_Date`) 
values 
	($Res_ID,
	'$marker',
	null,
	curdate())
on duplicate key
update
`Redo_Date` = null,
`Marker` = '$marker',
 `Complete_Date` = curdate();";

// echo "pass " . $grade . " <br> sqlpass". $sqlpass . "<br>";
mysqli_query($db, $sqlpass);
//header('Location: Step1_lifestory.php?edit=' . $Res_ID);

$sqlloanpass = "update `Loan` set
	`Pass_Redo` = 'Pass',
	`Redo_Date` = null,
	`Return_Date` = curdate(),
	`Sign_Off` = 1,
	`Marked_By` = $operator
	where 
		`Resident_ID` = $Res_ID
	and
		`Media_ID` = 1;";

// echo "pass " . $grade . " <br> sqlloanpass". $sqlloanpass . "<br>";
mysqli_query($db, $sqlloanpass);
header('Location: Step1_lifestory.php?edit=' . $Res_ID);
		
}

?>
