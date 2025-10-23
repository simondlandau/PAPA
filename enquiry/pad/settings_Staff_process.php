<?php
	session_start();
	include('../../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$image = "";
    $image = mysqli_real_escape_string($db, $_POST['signature']);
    $thissig = $_POST["thissig"];
    $returnto = $_POST["returnto"];
    $firstname = $_POST["firstname"];
    $output_file = $firstname . "_" . $thissig . "_sig.png";
    $output_path = "../Clr_Signatures/";
    $output_write = $output_path . $output_file;
    $output_sql = $output_file;

file_put_contents($output_write, file_get_contents($image));


     	$sql="UPDATE 
Counsellors
SET
Signature = '$output_sql'
 WHERE ID = '$thissig';";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Settings Updated!" . "</i>"; 

		header('location: /papa/login/reset-password.php');
 exit();
   
    ?>
