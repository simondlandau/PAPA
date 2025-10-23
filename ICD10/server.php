<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');
	if(isset($_POST['save'])){
    }
	// initialize variables
	$update = false;
	if (isset($_POST['save'])) {
			$Res_ID = mysqli_real_escape_string($db, $_POST['Res_Name']);
			$Transgression = mysqli_real_escape_string($db, $_POST['Transgression']);
			$Modification = mysqli_real_escape_string($db, $_POST['Modification']);
			$Mod_Type = $_POST['Mod_Type'];
			$Issuer = $_POST['Issuer'];
			$Days = $_POST['Days'];
			$Date_Iss = $_POST['Date_Iss'];
			$Date_Start = $_POST['Date_Start'];
			$Date_End = $_POST['Date_End'];
			$Attitude = mysqli_real_escape_string($db, $_POST['Attitude']);
			$Signed = $_POST['Signed'];

	$sql = "INSERT INTO Disc_Action (Res_ID, Date_Iss, Transgression, Modification, Mod_Type, Issued_ID, Days, Date_Start, Attitude, Sign_Off) VALUES ('$Res_ID', '$Date_Iss', '$Transgression', '$Modification', '$Mod_Type', '$Issuer', '$Days', '$Date_Start', '$Attitude', if ('$Signed' < 1, null, '$Signed'))";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Job Card Saved" . "</i>"; 
//		echo $sql;
		header('location: index.php');
	}


	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$Date_Iss = $_POST['Date_Iss'];
			$Res_ID = mysqli_real_escape_string($db, $_POST['Res_Name']);
			$Transgression = mysqli_real_escape_string($db, $_POST['Transgression']);
			$Modification = mysqli_real_escape_string($db, $_POST['Modification']);
			$Mod_Type = $_POST['Mod_Type'];
			$Issuer = $_POST['Issuer'];
			$Days = $_POST['Days'];
			$Date_Start = $_POST['Date_Start'];
			$Date_End = $_POST['Date_End'];
			$Attitude = mysqli_real_escape_string($db, $_POST['Attitude']);
			$Signed = $_POST['Signed'];

	$sql="UPDATE Disc_Action SET ID='$ID',  Res_ID='$Res_ID', Date_Iss='$Date_Iss', Transgression='$Transgression', Modification='$Modification', Mod_Type='$Mod_Type', Issued_ID='$Issuer', Days='$Days', Date_Start='$Date_Start', Attitude='$Attitude', Sign_Off=if ('$Signed' < 1, null, '$Signed') WHERE ID='$ID'";
//	echo $sql . "<br><br>";
//	echo "ID-" . $ID . "<br><br>";
//	echo "Res_ID-" . $Res_ID . "<br><br>";
//	echo "stdlog-" . $stdlog . "<br><br>";
//	echo "Log_Entry-" . $Log_Entry . "<br><br>";
//	echo "Res_IDid-" . $Res_IDid . "<br><br>";
//	echo "stdlogid-" . $stdlogid . "<br><br>";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Job Card Updated!" . "</i>"; 
//		echo $sql;
		header('location: index.php');
	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM Disc_Action WHERE ID=$ID");
	$_SESSION['message'] = "<i>" . "Job Card  deleted!" . "</i>"; 
	header('location: index.php');
}


	$results = mysqli_query($db, "SELECT * FROM Disc_Action");


?>
