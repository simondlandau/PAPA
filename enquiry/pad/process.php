<?php
	session_start();
	include('../../papa/mysqli_connect.php');
$image = "";
    $image = mysqli_real_escape_string($db, $_POST['signature']);
    $thissig = $_POST["thissig"];
    $returnto = $_POST["returnto"];
    $firstname = $_POST["firstname"];
    $output_file = $firstname . "_" . $thissig . "_signature.png";
    $output_path = "../Signatures/";
    $output_write = $output_path . $output_file;
    $output_sql = "Signatures/" . $output_file;

file_put_contents($output_write, file_get_contents($image));


     	$sql="UPDATE 
signatures 
SET
Signature = '$output_sql'
 WHERE Enq_ID = '$thissig' and is_res_sig = '1';";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "SIgnature Updated!" . "</i>"; 

		header('location: /enquiry/pad/list_for_sig.php?page_no='.$returnto);
 exit();
   
    ?>
