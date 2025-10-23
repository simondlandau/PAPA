<?php
	session_start();
	include('../../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$image = "";
    $image = mysqli_real_escape_string($db, $_POST['signature']);
    $thissig = $_POST["thissig"];
    $returnto = $_POST["returnto"];
    $firstname = $_POST["firstname"];
    $output_file = $firstname . "_" . $thissig . "_Sponsor_signature.png";
    $signator = $firstname . "_" . $thissig . "_Sponsor";
    $output_path = "../Signatures/";
    $output_write = $output_path . $output_file;
    $output_sql = "Signatures/" . $output_file;

file_put_contents($output_write, file_get_contents($image));

$sqlchk="SELECT Signature from signatures WHERE Enq_ID = $thissig and is_res_sig = '2';";
//
		$result = mysqli_query($db,$sqlchk);

if(mysqli_num_rows($result) > 0)
{
     	$sql="UPDATE Medical SET  
     	Signature_Sponsor =  '$output_sql'
 WHERE Medical.Enq_ID='$thissig'";
		mysqli_query($db, $sqli);
}
// echo $sql;	
		header('location: /enquiry/index.php?edit='.$thissig.'&operator='.$operator);
 exit();
   
    ?>
