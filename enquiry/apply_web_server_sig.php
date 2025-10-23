<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');
$operator=$_SESSION["id"];
	if(isset($_POST['sponsor'])){
	$websig='Sponsor';
    }
	if(isset($_POST['resident'])){
	$websig='Resident';
    }
	if(isset($_POST['witness'])){
	$websig='Witness';
    }
	if(isset($_POST['witness2'])){
	$websig='Witness_2';
    }
	if(isset($_POST['sponsoractivity'])){
	$websig='Sponsoractivity';
    }
	if(isset($_POST['residentactivity'])){
	$websig='Residentactivity';
    }
	if(isset($_POST['sponsoragree'])){
	$websig='Sponsoragree';
    }
	if(isset($_POST['resagree'])){
	$websig='Residentagree';
    }
    

			$ID = $_POST['ID'];
			$EnqDate = mysqli_real_escape_string($db, $_POST['EnqDate']);
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$ID_No = mysqli_real_escape_string($db, $_POST['ID_No']);
			$Gender = mysqli_real_escape_string($db, $_POST['Gender']);
			$Age = $_POST['Age'];
			$DOB = mysqli_real_escape_string($db, $_POST['DOB']);
			$Marital = mysqli_real_escape_string($db, $_POST['Marital']);
			$Children = $_POST['Children'];
			$Res_Contact_No = mysqli_real_escape_string($db, $_POST['Res_Contact_No']);
			$Res_EMail = mysqli_real_escape_string($db, $_POST['Res_EMail']);
			$Drug_of_Choice_1 = mysqli_real_escape_string($db, $_POST['Drug_of_Choice_1']);
			$Drug_of_Choice_2 = mysqli_real_escape_string($db, $_POST['Drug_of_Choice_2']);
			$Other_Addictions = mysqli_real_escape_string($db, $_POST['Other_Addictions']);
			$LegalActionDesc = mysqli_real_escape_string($db, $_POST['LegalActionDesc']);
			$Previous = mysqli_real_escape_string($db, $_POST['Previous']);
			$Previous_Doctor = mysqli_real_escape_string($db, $_POST['Previous_Doctor']);
			$Previous_Date = mysqli_real_escape_string($db, $_POST['Previous_Date']);
			$PsychEval = mysqli_real_escape_string($db, $_POST['PsychEval']);
			$Medication = mysqli_real_escape_string($db, $_POST['Medication']);
			$Allergies = mysqli_real_escape_string($db, $_POST['Allergies']);
			$Eating_Desc = mysqli_real_escape_string($db, $_POST['Eating_Desc']);
			$Chronic_Conditions = mysqli_real_escape_string($db, $_POST['Chronic_Conditions']);
			$Meds_72_Hrs = mysqli_real_escape_string($db, $_POST['Meds_72_Hrs']);
			$Hospital_12_Months = mysqli_real_escape_string($db, $_POST['Hospital_12_Months']);
			$Hospital_12_Months_Notes = mysqli_real_escape_string($db, $_POST['Hospital_12_Months_Notes']);
			$Reoccurring = mysqli_real_escape_string($db, $_POST['Reoccurring']);
			$Siezures_24_Months = mysqli_real_escape_string($db, $_POST['Siezures_24_Months']);
			$Siezures_No = $_POST['Siezures_No'];
			$Siezures_Date = mysqli_real_escape_string($db, $_POST['Siezures_Date']);
			$Disability = mysqli_real_escape_string($db, $_POST['Disability']);
			$Med_Aid_Desc = mysqli_real_escape_string($db, $_POST['Med_Aid_Desc']);
			$Med_Aid_No = mysqli_real_escape_string($db, $_POST['Med_Aid_No']);
			$Med_Aid_Main = mysqli_real_escape_string($db, $_POST['Med_Aid_Main']);
			$Med_Aid_ID_No = mysqli_real_escape_string($db, $_POST['Med_Aid_ID_No']);
			$Med_Aid_Dependent = $_POST['Med_Aid_Dependent'];
			$Addiction_Duration = $_POST['Addiction_Duration'];
			$Addiction_Age = $_POST['Addiction_Age'];
			$Treatment_Before = mysqli_real_escape_string($db, $_POST['Treatment_Before']);
			$MaxCleanTime = $_POST['MaxCleanTime'];
			$Ack_Accurate = mysqli_real_escape_string($db, $_POST['Ack_Accurate']);
			$Ack_Agree = $_POST['Ack_Agree'];
			$Signature_Res_Date = mysqli_real_escape_string($db, $_POST['Signature_Res_Date']);
			$Signature_Witness_Date = mysqli_real_escape_string($db, $_POST['Signature_Witness_Date']);
			$Signature_Witness_Date_2 = mysqli_real_escape_string($db, $_POST['Signature_Witness_Date_2']);
			$SName = mysqli_real_escape_string($db, $_POST['SName']);
			$SRelation = mysqli_real_escape_string($db, $_POST['SRelation']);
			$SEmail = mysqli_real_escape_string($db, $_POST['SEmail']);
			$S_ID_No = mysqli_real_escape_string($db, $_POST['S_ID_No']);
			$SMobile = mysqli_real_escape_string($db, $_POST['SMobile']);
			$SNumber = mysqli_real_escape_string($db, $_POST['SNumber']);
			$KinName = mysqli_real_escape_string($db, $_POST['KinName']);
			$KinRelation = mysqli_real_escape_string($db, $_POST['KinRelation']);
			$KinEmail = mysqli_real_escape_string($db, $_POST['KinEmail']);
			$KinMobile = mysqli_real_escape_string($db, $_POST['KinMobile']);
			$KinNumber = mysqli_real_escape_string($db, $_POST['KinNumber']);
			$CallName = mysqli_real_escape_string($db, $_POST['CallName']);
			$CallRelation = mysqli_real_escape_string($db, $_POST['CallRelation']);
			$CallEmail = mysqli_real_escape_string($db, $_POST['CallEmail']);
			$CallMobile = mysqli_real_escape_string($db, $_POST['CallMobile']);
			$CallNumber = mysqli_real_escape_string($db, $_POST['CallNumber']);
			$Ack_Cost = mysqli_real_escape_string($db, $_POST['Ack_Cost']);
			$Ack_Indemnity = mysqli_real_escape_string($db, $_POST['Ack_Indemnity']);
			$Signature_Sponsor_Date = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Date']);
			$Signature_Sponsor_Place = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Place']);
			$Signature_Witness_Place = mysqli_real_escape_string($db, $_POST['Signature_Witness_Place']);
			$Date_Sponsor_Activity = mysqli_real_escape_string($db, $_POST['Date_Sponsor_Activity']);
			$Place_Sponsor_Activity = mysqli_real_escape_string($db, $_POST['Place_Sponsor_Activity']);
			$Date_Resident_Activity = mysqli_real_escape_string($db, $_POST['Date_Resident_Activity']);
			$Place_Resident_Activity = mysqli_real_escape_string($db, $_POST['Place_Resident_Activity']);
			$Signature_Sponsor_Agree_Date = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Agree_Date']);
			$Signature_Sponsor_Agree_Place = mysqli_real_escape_string($db, 
$_POST['Signature_Sponsor_Agree_Place']);
			$Signature_Resident_Agree_Date = mysqli_real_escape_string($db, $_POST['Signature_Resident_Agree_Date']);
			$Signature_Resident_Agree_Place = mysqli_real_escape_string($db, 
$_POST['Signature_Resident_Agree_Place']);
			$Over_18 = $_POST['Over_18'];
			
	$sql="UPDATE Enquiry SET FirstName='$FirstName', LastName='$LastName', Age='$Age', DOB=" . ($DOB==NULL ? "NULL" : 
"'$DOB'") . ", Marital='$Marital', Male_Female='$Gender', Children='$Children', LegalActionDesc='$LegalActionDesc' WHERE ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Enquiry Updated!" . "</i>"; 
		echo "Enquiry " . $sql; ?><br><?php
//		header('location: index.php?operator='.$operator);

	$sql="UPDATE Contact_Information SET 
	Cont2_Name='$SName', Cont2_Relation='$SRelation', Cont2_EMail='$SEmail', Cont2_MNumber='$SMobile', Cont2_LLNumber='$SNumber',
Cont2_ID_No='$S_ID_No', Cont2_LLNumber='$SNumber',
	Cont3_Name='$KinName', Cont3_Relation='$KinRelation', Cont3_EMail='$KinEmail', Cont3_MNumber='$KinMobile', Cont3_LLNumber='$KinNumber',
	Cont1_Name='$CallName', Cont1_Relation='$CallRelation', Cont1_EMail='$CallEmail', Cont1_MNumber='$CallMobile', Cont1_LLNumber='$CallNumber'	
	 WHERE Contact_Information.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Contact Information Updated!" . "</i>"; 
		echo "Contact " . $sql; ?><br><?php
//		header('location: application.php?operator='.$operator);

	$sql="UPDATE Consent_Release SET  
	Date_Sponsor_Activity = " . ($Date_Sponsor_Activity==NULL ? "NULL" : 
"'$Date_Sponsor_Activity'") . ",
	Place_Sponsor_Activity = '$Place_Sponsor_Activity', 
	Date_Resident_Activity = " . ($Date_Resident_Activity==NULL ? "NULL" : 
"'$Date_Resident_Activity'") . ",
	Place_Resident_Activity = '$Place_Resident_Activity'
 WHERE Consent_Release.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Consent File Updated!" . "</i>"; 
		echo "Consent " . $sql; ?><br><?php

	$sql="UPDATE Medical SET  
	ID_No = '$ID_No',
	Res_Contact_No = '$Res_Contact_No',
	Res_EMail = '$Res_EMail',
	Drug_of_Choice_1 = '$Drug_of_Choice_1', 
	Drug_of_Choice_2 = '$Drug_of_Choice_2', 
	Other_Addictions = '$Other_Addictions', 
	Previous = '$Previous', 
	Previous_Doctor = '$Previous_Doctor', 
	Previous_Date = " . ($Previous_Date==NULL ? "NULL" : "'$Previous_Date'") . ",
	PsychEval = '$PsychEval', 
	CurMeds = '$Medication', 
	Allergies = '$Allergies', 
	Eating_Desc = '$Eating_Desc', 
	Chronic_Conditions = '$Chronic_Conditions', 
	Meds_72_Hrs = '$Meds_72_Hrs', 
	Hospital_12_Months = '$Hospital_12_Months', 
	Notes = '$Hospital_12_Months_Notes', 
	Reoccurring = '$Reoccurring', 
	Siezures_24_Months = '$Siezures_24_Months', 
	Siezures_No = '$Siezures_No', 
	Siezures_Date = " . ($Siezures_Date==NULL ? "NULL" : "'$Siezures_Date'") . ",
	Disability = '$Disability', 
	MedAidDesc = '$Med_Aid_Desc', 
	Med_Aid_No = '$Med_Aid_No', 
	Med_Aid_Main = '$Med_Aid_Main', 
	Med_Aid_ID_No = '$Med_Aid_ID_No', 
	Med_Aid_Dependent = '$Med_Aid_Dependent', 
	Addiction_Duration = '$Addiction_Duration', 
	Addiction_Age = '$Addiction_Age', 
	Max_Clean_Time = '$MaxCleanTime', 
	Ack_Accurate = '$Ack_Accurate', 
	Ack_Agree = '$Ack_Agree', 
	Signature_Res_Date = " . ($Signature_Res_Date==NULL ? "NULL" : "'$Signature_Res_Date'") . ",
	Signature_Witness_Date = " . ($Signature_Witness_Date==NULL ? "NULL" : "'$Signature_Witness_Date'") . ",
	Signature_Witness_Place = '$Signature_Witness_Place', 
	Signature_Witness_Date_2 = " . ($Signature_Witness_Date_2==NULL ? "NULL" : "'$Signature_Witness_Date_2'") . ",
	Ack_Cost = '$Ack_Cost', 
	Ack_Indemnity = '$Ack_Indemnity', 
	Signature_Sponsor_Date = " . ($Signature_Sponsor_Date==NULL ? "NULL" : "'$Signature_Sponsor_Date'") . ",
	Signature_Sponsor_Place = '$Signature_Sponsor_Place', 
	Signature_Resident_Agree_Date = " . ($Signature_Resident_Agree_Date==NULL ? "NULL" : 
"'$Signature_Resident_Agree_Date'") . ",
	Signature_Resident_Agree_Place = '$Signature_Resident_Agree_Place', 
	Signature_Sponsor_Agree_Date = " . ($Signature_Sponsor_Agree_Date==NULL ? "NULL" : 
"'$Signature_Sponsor_Agree_Date'") . ",
	Signature_Sponsor_Agree_Place = '$Signature_Sponsor_Agree_Place', 
	Over_18 = '$Over_18'

 WHERE Medical.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Medical File Updated!" . "</i>"; 
//		echo "Medical " . $sql; ?><br><?php

	if(isset($_POST['save'])){
        if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){ 
            $secret_key = '6Lf9PLwbAAAAABoUcx_HkRMo9hEd7IPS596A5llt'; 
            $verify_captcha = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret_key.'&response='.$_POST['g-recaptcha-response']); 
            $verify_response = json_decode($verify_captcha); 
            if($verify_response->success){ 
// KEEP REM TELEGRAM 	
  $botToken="bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
// KEEP REM  $filet = file_get_contents('../telegram/t_lb.msg', true);
  $website="https://api.telegram.org/".$botToken;
  $chatId=-1001451579017;  //** ===>>>NOTE: this chatId MUST be the chat_id of a person, NOT another bot chatId !!!**
  $params=[
    'chat_id'=>$chatId, 
    'text'=> " 🥁 " . $CallName . " has updated their Enquiry, Number " . $ID . " Regarding " . $FirstName . " " . $LastName . ". From email  " . $CallEmail . ".",
  ];
  $ch = curl_init($website . '/sendMessage');
  curl_setopt($ch, CURLOPT_HEADER, false);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  $result = curl_exec($ch);
  curl_close($ch);
	header('location: /enquiry/apply_sent.php?callname='.$CallName.'&firstname='.$FirstName);
            $_SESSION['returnMsg'] = 'Telegram Sent.'; 
}else{ 
                $_SESSION['returnMsg'] = ' ❌ reCaptcha verification failed, please verify again.'; 
header('location: /enquiry/apply_web.php?edit='.$ID.'#save');
            } 
        }else{ 
            $_SESSION['returnMsg'] = ' ❌ Please check the CAPTCHA box.'; 
header('location: /enquiry/apply_web.php?edit='.$ID.'#save');
        } 
        }
echo $_SESSION['returnMsg']; 

	if(isset($_POST['sponsor'])){
		header('location: /enquiry/pad/web_application_'.$websig.'_index.php?edit='.$ID.'&firstname='.$FirstName);
}
	if(isset($_POST['resident'])){
		header('location: /enquiry/pad/web_application_'.$websig.'_index.php?edit='.$ID.'&firstname='.$FirstName);
}
	if(isset($_POST['witness'])){
		header('location: /enquiry/pad/web_application_'.$websig.'_index.php?edit='.$ID.'&firstname='.$FirstName);
}
	if(isset($_POST['witness2'])){
		header('location: /enquiry/pad/web_application_'.$websig.'_index.php?edit='.$ID.'&firstname='.$FirstName);
}
	if(isset($_POST['sponsoractivity'])){
		header('location: /enquiry/pad/web_application_'.$websig.'_index.php?edit='.$ID.'&firstname='.$FirstName);
}
	if(isset($_POST['residentactivity'])){
		header('location: /enquiry/pad/web_application_'.$websig.'_index.php?edit='.$ID.'&firstname='.$FirstName);
}
	if(isset($_POST['sponsoragree'])){
		header('location: /enquiry/pad/web_application_'.$websig.'_index.php?edit='.$ID.'&firstname='.$FirstName);
}
	if(isset($_POST['resagree'])){
		header('location: /enquiry/pad/web_application_'.$websig.'_index.php?edit='.$ID.'&firstname='.$FirstName);
}

	$results = mysqli_query($db, "SELECT * FROM Enquiry");


?>
