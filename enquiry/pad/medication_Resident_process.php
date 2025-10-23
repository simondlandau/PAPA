<?php
	session_start();
	include('../../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$image = "";
    $image = mysqli_real_escape_string($db, $_POST['signature']);
    $thissig = $_POST["thissig"];
    $returnto = $_POST["returnto"];
    $firstname = $_POST["firstname"];
    $output_file = $firstname . "_" . $thissig . "_Med_Resident_sig.png";
    $output_path = "../Signatures/";
    $output_write = $output_path . $output_file;
    $output_sql = "Signatures/" . $output_file;

file_put_contents($output_write, file_get_contents($image));


     	$sql="INSERT IGNORE into `Medication_Intake` (`Res_ID`, `Res_Signature`)
VALUES ($thissig, '$output_sql')
ON DUPLICATE KEY UPDATE
`Res_Signature` = '$output_sql';";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Signature Updated!" . "</i>"; 

		header('location: /Medical/Med_Comp_Intake_Assess.php?edit='.$thissig.'&operator='.$operator.'#Notes');
 exit();
   

