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
          $sql = "delete from `Medical_PRN` where `id` = $medical_id";
          mysqli_query($db, $sql);
       header('Location: Monthly_Medical_PRN.php?resid=' . $resid);
// echo $sql;
     }

?>
