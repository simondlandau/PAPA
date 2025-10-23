<?php 
	session_start();
$operator=$_SESSION["id"];
$thisname=$_SESSION["username"];
	include('/var/www/html/papa/mysqli_connect.php');

	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$ID_No = mysqli_real_escape_string($db, $_POST['ID_No']);
			$Res_EMail = mysqli_real_escape_string($db, $_POST['Res_EMail']);
			$Res_Contact_No = mysqli_real_escape_string($db, $_POST['Res_Contact_No']);
			$Signature_Resident_Agree_Date = mysqli_real_escape_string($db, $_POST['Signature_Resident_Agree_Date']);
			$Signature_Resident_Agree_Place = $_POST['Signature_Resident_Agree_Place'];
			$Over_18 = mysqli_real_escape_string($db, $_POST['Over_18']);
			$SName = mysqli_real_escape_string($db, $_POST['SName']);
			$S_ID_No = mysqli_real_escape_string($db, $_POST['S_ID_No']);
			$SEmail = mysqli_real_escape_string($db, $_POST['SEmail']);
			$SMobile = mysqli_real_escape_string($db, $_POST['SMobile']);
			$SNumber = mysqli_real_escape_string($db, $_POST['SNumber']);
			$Signature_Sponsor_Agree_Date = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Agree_Date']);
			$Signature_Sponsor_Agree_Place = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Agree_Place']);

	$sql="UPDATE Enquiry SET ID='$ID',  ID_No = '$ID_No', FirstName='$FirstName', LastName='$LastName' WHERE ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Enquiry Updated!" . "</i>"; 
//		echo $sql ;
//		header('location: agreement.php?operator='.$operator.'&edit='.$ID);

	$sql="UPDATE Contact_Information SET 
	Cont2_Name='$SName', Cont2_ID_No='$S_ID_No', Cont2_EMail='$SEmail', Cont2_MNumber='$SMobile', Cont2_LLNumber='$SNumber'
	 WHERE Contact_Information.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Contact Information Updated!" . "</i>"; 
//		echo $sql; ?><br><?php
//		header('location: agreement.php?operator='.$operator.'&edit='.$ID);


	$sql="UPDATE Medical SET  
	ID_No = '$ID_No',
	Res_Contact_No = '$Res_Contact_No', 
	Res_EMail = '$Res_EMail', 
	Signature_Resident_Agree_Date = '$Signature_Resident_Agree_Date', 
	Signature_Resident_Agree_Place = '$Signature_Resident_Agree_Place', 
	Signature_Sponsor_Agree_Date = '$Signature_Sponsor_Agree_Date', 
	Signature_Sponsor_Agree_Place = '$Signature_Sponsor_Agree_Place', 
	Over_18 = '$Over_18'
 WHERE Medical.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Medical File Updated!" . "</i>"; 
		echo $sql . "<br>" . $Signature_Resident_Agree. "<br>"; 		header('location: agreement.php?operator='.$operator.'&edit='.$ID);

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM Enquiry WHERE ID=$ID");
	mysqli_query($db, "DELETE FROM `papa`.`Contact_Information` WHERE `Enq_ID` = $ID");
	mysqli_query($db, "DELETE FROM `papa`.`Medical` WHERE `Enq_ID` = $ID");
	$_SESSION['message'] = "<i>" . "Enquiry  deleted!" . "</i>"; 
//		header('location: agreement.php?operator='.$operator);
}


	$results = mysqli_query($db, "SELECT * FROM Enquiry");


?>
