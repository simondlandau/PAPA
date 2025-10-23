<?php
	session_start();
	include('../../papa/mysqli_connect.php');
$image = "";
    $image = mysqli_real_escape_string($db, $_POST['signature']);
    $thissig = $_POST["thissig"];
    $firstname = $_POST["firstname"];
    $output_file = $firstname . "_" . $thissig . "_signature.png";
    $signator = $firstname . "_" . $thissig . "_signature";
   $output_path = "../Signatures/";
    $output_write = $output_path . $output_file;
    $output_sql = "Signatures/" . $output_file;

file_put_contents($output_write, file_get_contents($image));

$sqlchk="SELECT Signature from signatures WHERE Enq_ID = $thissig and is_res_sig = '1';";
//
		$result = mysqli_query($db,$sqlchk);

if(mysqli_num_rows($result) > 0)
{

     	$sql="UPDATE 
signatures 
SET
signator = '$signator', Signature = '$output_sql'
 WHERE Enq_ID = '$thissig' and is_res_sig = '1';";
		mysqli_query($db, $sql);
}	else {
   	$sqli="INSERT INTO signatures 
(Enq_ID,signator, signature, is_res_sig) 
VALUES
('$thissig', '$signator', '$output_sql', '1');";
		mysqli_query($db, $sqli);
}
	
		header('location: /enquiry/sig_ssm.php?operator='.$operator);
 exit();
   
    ?>
