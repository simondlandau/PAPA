<?php
	session_start();
	include('../../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$image = "";
    $image = mysqli_real_escape_string($db, $_POST['signature']);
    $thissig = $_POST["thissig"];
    $shortdate = $_POST["shortdate"];
    $returnto = $_POST["returnto"];
    $firstname = $_POST["firstname"];
    $output_file = $firstname . "_" . $thissig . "_Asess_Management_sig.png";
    $output_path = "../Signatures/";
    $output_write = $output_path . $output_file;
    $output_sql = "Signatures/" . $output_file;

file_put_contents($output_write, file_get_contents($image));


     	$sql="UPDATE 
Medical_Monthly_Assess
SET
Management_Signature = '$output_sql'
 WHERE 
 Res_ID = '$thissig'
 AND
 shortdate = '$shortdate';";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Signature Updated!" . "</i>"; 
// echo $sql;
		header('location: /Medical/Monthly_Medical_Assess.php?resid='.$thissig.'&repmonth='.$shortdate.'-01');
   
    ?>
