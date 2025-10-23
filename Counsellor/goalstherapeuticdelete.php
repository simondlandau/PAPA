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
     $goal_id = $_GET["id"];
     $resid = $_GET["resid"];
     if ($function == "delete") {
          $sql = "delete from `Goals_Therapeutic` where `ID` = $goal_id";
          mysqli_query($db, $sql);
         header('Location: Clr_Intake_Assess.php?edit=' . $resid . '#goalsmark');
// echo $sql;
     }
     
?>
