<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];
     $function = $_GET["function"];
     $medical_id = $_GET["id"];
     $resid = $_GET["resid"];
     if ($function == "delete") {
          $sql = "delete from `Medical_Daily_Nurse` where `id` = $medical_id";
          mysqli_query($db, $sql);
       header('Location: Medical_Daily_Nurse.php?resid=' . $resid);
// echo $sql;
     }

?>
