<?php
	session_start();
	include('../../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$image = "";
    $image = mysqli_real_escape_string($db, $_POST['signature']);
    $thissig = $_POST["thissig"];
    $field = $_POST["field"];
    $rowid = $_POST["rowid"];
    $firstname = $_POST["firstname"];
    $output_file = $firstname . "_" . $thissig . "_" . $field. "_" . $rowid . "_cmed.png";
    $signator = $firstname . "_" . $thissig . "_Resident";
    $output_path = "../Signatures/";
    $output_write = $output_path . $output_file;
    $output_sql = "Signatures/" . $output_file;

file_put_contents($output_write, file_get_contents($image));

  
     	$sql= "insert ignore into Medical_Chronic_Signature
(Signature_Key, $field) values ('$rowid', '$output_sql')
on duplicate key
update
$field = '$output_sql';";

		$appresult = mysqli_query($db, $sql); 
if ($appresult){
		$_SESSION['message'] = "<i>" . "Run" . "</i>"; 
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Signature File failed because of: </div>" . mysqli_error($db) . $sql; 
}

 echo $sql;	
		header('location: /Medical/Weekly_Chronic_Medication.php?resid='.$thissig.'&operator='.$operator);
   
    ?>
