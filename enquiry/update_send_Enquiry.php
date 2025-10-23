<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

	// initialize variables
$ID = $_GET['edit'];


$sql = "UPDATE `send_Enquiry` SET 
	`ID_Res_ID` = (select
					`ID_Res_ID`
				from
					`ID_Res_ID`
				where
					`ID_Res_ID`.`Enq_ID` = '$ID'),
	`Enq_ID` = '$ID',
	`Cont1_Name` = (select
				`Cont1_Name`
			from
				`Contact_Information`
			where
				`Contact_Information`.`Enq_ID` = '$ID'),
	`Cont1_Email` = (select
				`Cont1_EMail`
			from
				`Contact_Information`
			where
				`Contact_Information`.`Enq_ID` = '$ID')
	 WHERE `send_Enquiry`.`ID` = 1;";
	 		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Admission form!" . "</i>"; 
		echo $sql . "<br>";
//		header('location: index.php?edit='.$ID);

$sqlproc = "call papa.make_Admission_html();";
	 		mysqli_query($db, $sqlproc);
		$_SESSION['message'] = "<i>" . "Admission form!" . "</i>"; 
		echo $sqlproc;

	$results = mysqli_query($db, "SELECT * FROM Enquiry");
?>
