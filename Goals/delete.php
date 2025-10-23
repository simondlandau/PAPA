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
     $enqid = $_GET["enqid"];
     if ($function == "delete") {
          $sql = "delete from `Treatment_Goals` where `id` = $goal_id";
          mysqli_query($db, $sql);
         header('Location: Goals.php?enqid=' . $enqid);
// echo $sql;
     }
     
     if ($function == "deleterg") {
     $enqid = $_GET["enqid"];
          $sql = "delete from `Residents_Treatment_Goals` where `id` = $goal_id";
          mysqli_query($db, $sql);
         header('Location: Goals.php?enqid=' . $enqid);
// echo $sql;
     }

     if ($function == "deleteag") {
     $enqid = $_GET["enqid"];
          $sql = "delete from `Additional_Treatment_Goals` where `id` = $goal_id";
          mysqli_query($db, $sql);
         header('Location: Goals.php?enqid=' . $enqid);
// echo $sql;
     }

?>
