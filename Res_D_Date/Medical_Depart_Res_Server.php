<?php 
	session_start();
	include('../papa/mysqli_connect.php');

	// initialize variables
$operator=$_SESSION["id"];
	$update = false;
	if (isset($_POST['save'])) {
			$Res_ID = $_POST['Res_ID'];
			$Enq_ID = $_POST['Enq_ID'];
			$D_Date = $_POST['ddate'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$Salutation = mysqli_real_escape_string($db, $_POST['Salutation']);
			$Duration = mysqli_real_escape_string($db, $_POST['Duration']);
			$Discharge_Comment = mysqli_real_escape_string($db, $_POST['Discharge_Comment']);
			$A_Diagnosis = mysqli_real_escape_string($db, $_POST['A_Diagnosis']);
			$A_Medication = mysqli_real_escape_string($db, $_POST['A_Medication']);
			$A_History = mysqli_real_escape_string($db, $_POST['A_History']);
			$Pertinent_Medical_Ass = mysqli_real_escape_string($db, $_POST['Pertinent_Medical_Ass']);
			$Psych_Intervention = mysqli_real_escape_string($db, $_POST['Psych_Intervention']);
			$Pertinent_Medical_Int = mysqli_real_escape_string($db, $_POST['Pertinent_Medical_Int']);
			$D_Diagnosis = mysqli_real_escape_string($db, $_POST['D_Diagnosis']);
			$D_Medication = mysqli_real_escape_string($db, $_POST['D_Medication']);
			$Med_Officer = mysqli_real_escape_string($db, $_POST['Med_Officer']);
			$Med_Submit_Date = mysqli_real_escape_string($db, $_POST['Med_Submit_Date']);


	$sql = "INSERT INTO Discharge (Enq_ID, Res_ID, Duration, Discharge_Comment, A_Diagnosis, A_Medication, A_History, Pertinent_Medical_Ass, Psych_Intervention, Pertinent_Medical_Int, D_Diagnosis, D_Medication, Med_Officer, Med_Officer_Salutation, Med_Submit_Date) VALUES 
	('$Enq_ID', '$Res_ID', '$Duration', '$Discharge_Comment', '$A_Diagnosis', '$A_Medication', '$A_History', '$Pertinent_Medical_Ass', '$Psych_Intervention', '$Pertinent_Medical_Int', '$D_Diagnosis', '$D_Medication', '$Med_Officer', '$Salutation', '$Med_Submit_Date')";

		$result = mysqli_query($db, $sql); 

if ($result){
		$_SESSION['message'] = "<i>" . "Discharge Saved" . "</i>"; 
//		echo "Insert Discharge " . $sql; ?></br><?php
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Discharge File Update failed because of: </div>" . mysqli_error($db); 
}
//echo "Insert Discharge 2 " . $sql . " post " . $_POST['save']; "<br>";
	$sqld="UPDATE Residents set D_Date= " . ($D_Date==NULL ? "NULL" : "'$D_Date'") . " WHERE Res_ID='$Res_ID'";
		$resultd=mysqli_query($db, $sqld);

if ($resultd){
		$_SESSION['message'] = "<i>" . "Discharge Date Saved" . "</i>"; 
//		echo "Update D_Date in Insert " . $sqld; ?></br><?php
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Discharge Date Update failed because of: </div>" . mysqli_error($db); 
}
//echo "Update D_Date in nnsert 2 " . $sqld . "<br>";
  $botToken="bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
//  $filet = file_get_contents('../telegram/t_lb.msg', true);
  $website="https://api.telegram.org/".$botToken;
  $chatId=-1001451579017;  //** ===>>>NOTE: this chatId MUST be the chat_id of a person, NOT another bot chatId !!!**
  $params=[
      'chat_id'=>$chatId, 
      'text'=> " 🚑 " . $Med_Officer . " has submitted " . $FirstName . " " . $LastName . "`s Discharge document for Counsellor Input",
  ];
  $ch = curl_init($website . '/sendMessage');
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $result = curl_exec($ch);
    curl_close($ch);

 		header('location: Medical_Depart_Res.php');

}

	if (isset($_POST['update'])) {
			$Res_ID = $_POST['Res_ID'];
			$Enq_ID = $_POST['Enq_ID'];
			$D_Date = $_POST['ddate'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$Duration = mysqli_real_escape_string($db, $_POST['Duration']);
			$Discharge_Comment = mysqli_real_escape_string($db, $_POST['Discharge_Comment']);
			$A_Diagnosis = mysqli_real_escape_string($db, $_POST['A_Diagnosis']);
			$A_Medication = mysqli_real_escape_string($db, $_POST['A_Medication']);
			$A_History = mysqli_real_escape_string($db, $_POST['A_History']);
			$Pertinent_Medical_Ass = mysqli_real_escape_string($db, $_POST['Pertinent_Medical_Ass']);
			$Psych_Intervention = mysqli_real_escape_string($db, $_POST['Psych_Intervention']);
			$Pertinent_Medical_Int = mysqli_real_escape_string($db, $_POST['Pertinent_Medical_Int']);
			$D_Diagnosis = mysqli_real_escape_string($db, $_POST['D_Diagnosis']);
			$D_Medication = mysqli_real_escape_string($db, $_POST['D_Medication']);
			$Med_Officer = mysqli_real_escape_string($db, $_POST['Med_Officer']);
			$Salutation = mysqli_real_escape_string($db, $_POST['Salutation']);
			$Med_Submit_Date = mysqli_real_escape_string($db, $_POST['Med_Submit_Date']);

	$sqle="UPDATE Discharge set Duration='$Duration', Discharge_Comment='$Discharge_Comment', A_Diagnosis='$A_Diagnosis', A_Medication='$A_Medication', A_History='$A_History', Pertinent_Medical_Ass='$Pertinent_Medical_Ass', Psych_Intervention='$Psych_Intervention', Pertinent_Medical_Int='$Pertinent_Medical_Int', D_Diagnosis='$D_Diagnosis', D_Medication='$D_Medication', Med_Officer='$Med_Officer', Med_Officer_Salutation='$Salutation', Med_Submit_Date='$Med_Submit_Date' WHERE Res_ID='$Res_ID'";
		$resulte=mysqli_query($db, $sqle);

if ($resulte){
		$_SESSION['message'] = "<i>" . "Discharge Data Updated" . "</i>"; 
//		echo "Update Discharge " . $sqle; ?></br><?php
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Discharge Data Update failed because of: </div>" . mysqli_error($db); 
}
// echo " Update Discharge 2 " . $sqle . "<br>";

	$sqlf="UPDATE Residents set D_Date= " . ($D_Date==NULL ? "NULL" : "'$D_Date'") . " WHERE Res_ID='$Res_ID'";
		$resultf=mysqli_query($db, $sqlf);

if ($resultf){
		$_SESSION['message'] = "<i>" . "Discharge Date Updated" . "</i>"; 
//		echo "Update D_Date in Update " . $sqlf; ?></br><?php
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Discharge Date Update failed because of: </div>" . mysqli_error($db); 
}
echo "D_Date Update 2 " . $sqlf . "<br>";
//TEMP  }


//TEMP  	$results = mysqli_query($db, "SELECT * FROM Discharge");
// Telegram Section

  $botToken="bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
//  $filet = file_get_contents('../telegram/t_lb.msg', true);
  $website="https://api.telegram.org/".$botToken;
  $chatId=-1001451579017;  //** ===>>>NOTE: this chatId MUST be the chat_id of a person, NOT another bot chatId !!!**
  $params=[
      'chat_id'=>$chatId, 
      'text'=>  " 🚑 " . $Med_Officer . " has amended " . $FirstName . " " . $LastName . "`s Discharge document for Counsellor Input",
  ];
  $ch = curl_init($website . '/sendMessage');
	curl_setopt($ch, CURLOPT_HEADER, false);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	$result = curl_exec($ch);
	curl_close($ch);

  		header('location: Medical_Depart_Res.php');
}
?>
<input type="button" value="Continue" class="homebutton" id="btnHome" 
onClick="document.location.href='/Res_D_Date/Medical_Depart_Res.php?edit=<?php echo $Res_ID; ?>'"/>
