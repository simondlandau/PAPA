<?php
	session_start();
	include('../../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$image = "";
    $image = mysqli_real_escape_string($db, $_POST['signature']);
    $thissig = $_POST["thissig"];
    $returnto = $_POST["returnto"];
    $firstname = $_POST["firstname"];
    $output_file = $firstname . "_" . $thissig . "_visit_Visitor_sig.png";
    $output_path = "../Signatures/";
    $output_write = $output_path . $output_file;
    $output_sql = "Signatures/" . $output_file;

file_put_contents($output_write, file_get_contents($image));


     	$sql="UPDATE 
Visits 
SET
Visitor_Signature = '$output_sql'
 WHERE ID = '$thissig';";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Signature Updated!" . "</i>"; 

		header('location: /enquiry/Visits.php?edit='.$thissig.'&operator='.$operator);
 exit();
   
    ?>
