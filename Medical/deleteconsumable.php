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
     $consumable_id = $_GET["id"];
     $resid = $_GET["resid"];
     if ($function == "delete") {
          $sql = "delete from `Resident_Consumables` where `ID` = $consumable_id";
// echo $sql;
          mysqli_query($db, $sql);
       header('Location: Resident_Consumables.php?resid=' . $resid);
     }

?>
