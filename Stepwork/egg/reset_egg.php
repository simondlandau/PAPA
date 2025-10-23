<?php 
	session_start();
include('/Stepwork/mysqli_connect.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// Check if Staff User logged in
if(isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] == true){
    // header("location: /papa/login/login.php");
//    exit;
    $operator=$_SESSION["id"];
}

// Check if Resident User logged in
if(isset($_SESSION["login"]) || $_SESSION["user"] == true){
//    header("location: /register/resident.php");
  //  exit;
                                $login = $_SESSION['login'];
                                $resid = $_SESSION['resid'];
    }
?>
<?php

$sql="UPDATE `papa`.`Step1_lifestory` SET `egg` = '' WHERE (`Res_ID` = '$resid');";
echo $sql;
// INSERT with named parameters
$conn = new PDO('mysql:host=192.168.0.27;dbname=papa', "demo", "demo");
$stmt = $conn->prepare($sql);
$stmt->execute();
$affected_rows = $stmt->rowCount();
echo $affected_rows;


//output response (link to image file, or error message)
print $success ? 'Image: <a href="'. $file .'" target="_blank">'. $file .'</a>' : 'Unable to save the file.' . $resid . $file;
//    header('location: /Stepwork/Step1_lifestory.php?edit='$resid);

?>
