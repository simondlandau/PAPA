<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: Jahara/login/login.php");
    exit;
}
    header("location: Jahara/call_Jahara_menu.php");
?>

