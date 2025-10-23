<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');
$operator=$_SESSION["id"];
	if(isset($_POST['management'])){
	$websig='Management';
    }
	if(isset($_POST['socworker'])){
	$websig='Socworker';
    }

			$Res_ID = $_POST['Res_ID'];
			$operator = $_POST['operator'];
			$repfull = $_POST['repfull'];
			$ID_Res_ID = mysqli_real_escape_string($db, $_POST['ID_Res_ID']);
			$Assessment_Date = mysqli_real_escape_string($db, $_POST['Assessment_Date']);
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$Medical_Concerns = mysqli_real_escape_string($db, $_POST['Medical_Concerns']);
			$Signature = mysqli_real_escape_string($db, $_POST['Signature']);
			$salutation = mysqli_real_escape_string($db, $_POST['salutation']);
			$cfname = mysqli_real_escape_string($db, $_POST['cfname']);
			$clname = mysqli_real_escape_string($db, $_POST['clname']);
			$Psych_Diagnosed = mysqli_real_escape_string($db, $_POST['Psych_Diagnosed']);
			$diffweight = mysqli_real_escape_string($db, $_POST['diffweight']);
			
	$tday = new DateTime($repfull);
	$shortdate = date_format($tday, 'Y-m');
	$keydate = "$shortdate-01";

	$sql="insert ignore
	into
	`Medical_Monthly_Assess`  (`KeyField`, `shortdate`, `Res_ID`, `Assessment_Date`, `FirstName`, `LastName`, `Medical_Concerns`, `Signature`, `salutation`, `cfname`, `clname`, `Psych_Diagnosed`, `diffweight`) 
	VALUES
(concat('$keydate','$Res_ID'), '$shortdate', $Res_ID, '$Assessment_Date', '$FirstName', '$LastName', '$Medical_Concerns', '$Signature', '$salutation', '$cfname', '$clname', '$Psych_Diagnosed', '$diffweight')
ON DUPLICATE KEY UPDATE
	`Assessment_Date` = '$Assessment_Date',
	`Medical_Concerns` = '$Medical_Concerns',
	`Signature` = '$Signature',
	`salutation` = '$salutation',    
	`cfname` = '$cfname',
	`clname` = '$clname';";

		mysqli_query($db, $sql);

	if (isset($_POST['update'])) {
		$_SESSION['message'] = "<i>" . "Assessment Updated!" . "</i>"; 
//		echo $sql . "<br> keydate " . $keydate . " <br> tdate " . $tdate . "<br> concat " . date_format($repfull, 'Y-m-d');
		header('location: Monthly_Medical_Assess.php?resid='.$Res_ID.'&repmonth='.$keydate);
	}

	if(isset($_POST['management'])){
//echo $sql;
		header('location: /enquiry/pad/assess_'.$websig.'_index.php?edit='.$Res_ID.'&firstname='.$FirstName.'&shortdate='.$shortdate);
}
	if(isset($_POST['socworker'])){
		header('location: /enquiry/pad/assess_'.$websig.'_index.php?edit='.$Res_ID.'&firstname='.$FirstName.'&shortdate='.$shortdate);
}


	$results = mysqli_query($db, "SELECT * FROM Medical_Monthly_Assess");


?>
