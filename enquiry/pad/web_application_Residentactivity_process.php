<?php
	session_start();
	include('../../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$image = "";
    $image = mysqli_real_escape_string($db, $_POST['signature']);
    $thissig = $_POST["thissig"];
    $returnto = $_POST["returnto"];
    $firstname = $_POST["firstname"];
    $output_file = $firstname . "_" . $thissig . "_Activity_Resident_sig.png";
    $output_path = "../Signatures/";
    $output_write = $output_path . $output_file;
    $output_sql = "Signatures/" . $output_file;

file_put_contents($output_write, file_get_contents($image));


     	$sql="UPDATE 
Consent_Release 
SET
Signature_Resident_Activity = '$output_sql'
 WHERE Enq_ID = '$thissig';";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Signature Updated!" . "</i>"; 
//echo "sql " . $sql . " output " . $output . " id " . $thissig;
		header('location: /enquiry/apply_web.php?edit='.$thissig.'&operator='.$operator.'&#Signature_Resident_Activity');
 exit();
   
    ?>
