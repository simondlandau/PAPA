<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

	// initialize variables
$operator=$_SESSION["id"];
	if (isset($_POST['save'])) {
			$ID = $_POST['ID'];
			$firstname = mysqli_real_escape_string($db, $_POST['firstname']);
			$Enq_ID = mysqli_real_escape_string($db, $_POST['Enq_ID']);
			$ID_Res_ID = mysqli_real_escape_string($db, $_POST['ID_Res_ID']);
			$AdmName = mysqli_real_escape_string($db, $_POST['AdmName']);
			$Item = mysqli_real_escape_string($db, $_POST['Item']);
			$Date_Out = mysqli_real_escape_string($db, $_POST['Date_Out']);
			$Date_In = mysqli_real_escape_string($db, $_POST['Date_In']);
			$Visitor_Contact = mysqli_real_escape_string($db, $_POST['Visitor_Contact']);
			$Signature_Resident_Safekeeping_In = mysqli_real_escape_string($db, $_POST['Signature_Resident_Safekeeping_In']);
			$Signature_Resident_Safekeeping_Out = mysqli_real_escape_string($db, $_POST['Signature_Resident_Safekeeping_Out']);
			$Signature_Staff_Safekeeping = mysqli_real_escape_string($db, $_POST['clrsig']);
			
				$sql = "INSERT INTO Safekeeping 
(Enq_ID, Date_In, Item, Signature_Staff_Safekeeping)
VALUES
('$Enq_ID', '$Date_In', '$Item', '$Signature_Staff_Safekeeping');";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Item Saved" . "</i>"; 
$lastid = mysqli_insert_id($db);
// echo "sql= " . $sql  . " enqid=  " . $Enq_ID; 
	header('location: /enquiry/pad/safekeepingin_Resident_index.php?edit='.$lastid.'&firstname='.$Enq_ID);

}

	if (isset($_POST['update'])) {
	$ID = $_POST['ID'];
	$Enq_ID = mysqli_real_escape_string($db, $_POST['Enq_ID']);
	$Item = mysqli_real_escape_string($db, $_POST['Item']);
	$Date_Out = mysqli_real_escape_string($db, $_POST['Date_Out']);
	$Signature_Staff_Safekeeping = mysqli_real_escape_string($db, $_POST['clrsig']);

	$sql="UPDATE Safekeeping SET 
	Item= '$Item', 
	Date_Out = " . ($Date_Out==NULL ? "NULL" : "'$Date_Out'") . ",
	Signature_Staff_Safekeeping = '$Signature_Staff_Safekeeping'

 WHERE Safekeeping.ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Item Updated!" . "</i>"; 
//		echo $sql;
		header('location: /enquiry/pad/safekeepingout_Resident_index.php?edit='.$ID.'&firstname='.$Enq_ID);

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	$sigin=$_GET['sigin'];
	$sigout=$_GET['sigout'];
	$sql="DELETE FROM Safekeeping WHERE ID='$ID'";
	mysqli_query($db, "DELETE FROM Safekeeping WHERE ID='$ID'");
    unlink($sigin);
    unlink($sigout);
	$_SESSION['message'] = "<i>" . "Record and Signatures deleted!" . "</i>"; 
//  echo $sql . "<br>sigin " . $sigin . "<br>sidout " . $sigout;
		header('location: safekeeping.php');
}


	$results = mysqli_query($db, "SELECT * FROM Safekeeping");


?>
