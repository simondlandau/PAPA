<?php 
	session_start();
	include('mysqli_connect.php');
	if(isset($_POST['save'])){
    }
	// initialize variables
	$update = false;
	if (isset($_POST['save'])) {
			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$Clr_Signature = mysqli_real_escape_string($db, $_POST['Clr_Signature']);
			$Sponsor_Sig = mysqli_real_escape_string($db, $_POST['Sponsor_Sig']);
			$EnqDate = mysqli_real_escape_string($db, $_POST['EnqDate']);
			$CallName = mysqli_real_escape_string($db, $_POST['CallName']);
			$ContNumber = mysqli_real_escape_string($db, $_POST['ContNumber']);
			$SLLNumber = mysqli_real_escape_string($db, $_POST['SLLNumber']);
			$SEMail = mysqli_real_escape_string($db, $_POST['SEMail']);
			$SName = mysqli_real_escape_string($db, $_POST['SName']);
			$Relation = mysqli_real_escape_string($db, $_POST['Relation']);
			$Referred = mysqli_real_escape_string($db, $_POST['Referred']);
			$Marketing = $_POST['Marketing'];
			$Country = $_POST['Country'];
			$Region = $_POST['Region'];
			$Town = $_POST['Town'];
			$DocSent = $_POST['DocSent'];
			$ProgDesc = $_POST['ProgDesc'];
			$FeesCom = $_POST['FeesCom'];
			$FeesQuote = $_POST['FeesQuote'];
			$FinProb = $_POST['FinProb'];
			$Program = $_POST['Program'];
			$Male_Female = $_POST['Male_Female'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$ID_No = mysqli_real_escape_string($db, $_POST['ID_No']);
			$DOB = mysqli_real_escape_string($db, $_POST['DOB']);
			$Age = $_POST['Age'];
			$Drug_of_Choice_1 = $_POST['Drug_of_Choice_1'];
			$Drug_of_Choice_2 = $_POST['Drug_of_Choice_2'];
			$Previous = mysqli_real_escape_string($db, $_POST['Previous']);
			$Other_Addictions = mysqli_real_escape_string($db, $_POST['Other_Addictions']);
			$PsychEval = mysqli_real_escape_string($db, $_POST['PsychEval']);
			$MedAid = $_POST['MedAid'];
			$MedProvider = mysqli_real_escape_string($db, $_POST['MedProvider']);
			$Psych = $_POST['Psych'];
			$Persistence = $_POST['Persistence'];
			$Social = $_POST['Social'];
			$Taking_Meds = $_POST['Taking_Meds'];
			$Eating = $_POST['Eating'];
			$EatDesc = mysqli_real_escape_string($db, $_POST['EatDesc']);
			$Detox = $_POST['Detox'];
			$DetoxDetail = mysqli_real_escape_string($db, $_POST['DetoxDetail']);
			$Employed = $_POST['Employed'];
			$EmpDetail = mysqli_real_escape_string($db, $_POST['EmpDetail']);
			$Legal = $_POST['Legal'];
			$LegalDetail = mysqli_real_escape_string($db, $_POST['LegalDetail']);
			$Keep = $_POST['Keep'];
			$Disposition = $_POST['Disposition'];
			$Notes = mysqli_real_escape_string($db, $_POST['Notes']);
			$Marital = $_POST['Marital'];
			$Enq_Officer = $_POST['Enq_Officer'];
			$Children = $_POST['Children'];

$sql="SELECT ID,
		(select 
			ID_Res_ID
		from
			ID_Res_ID
		where
			ID_Res_ID.Enq_ID = Enquiry.ID) as ID_Res_ID
	 from 
	 	Enquiry
	 where 
	 	concat(Enquiry.FirstName, ' ', Enquiry.LastName) = concat('$FirstName', ' ', '$LastName');";

		$fname = mysqli_query($db,$sql);

		if (count($fname) == 1 ) {
			$n = mysqli_fetch_array($fname);
			$ID_Res_ID = $n['ID_Res_ID'];
			$EnqID = $n['ID'];
			
		$_SESSION['message'] = "<font face='Arial, sans-serif'><font size='4' style='font-size: 21pt' color='red'>" . $FirstName . " " . $LastName . " already exists as " . $ID_Res_ID . "<br> Please change the Name.</br></font>"; 
		echo $sql; ?></br><?php
//		header('location: name_exists.php?existname='.$EnqID);
}

	$sql = "INSERT INTO Enquiry (Clr_Sig, EDate, DOB, Referred, Marketing_Platform, Country, Area, Town, DocSent, ProgDesc, FeesCom, Fee_Quote, FinProb, P_Type, Enq_Officer, Male_Female, FirstName, LastName, Age, MedAid, Psych, Persistence, Social, Taking_Meds, Eating, ID_No, Detox, DetoxDesc, Employed, EmployedDesc, LegalAction, LegalActionDesc, Keep, Disposition, Marital, Children) VALUES 
	('$Clr_Signature', '$EnqDate', " . ($DOB==NULL ? "NULL" : "'$DOB'") . ",'$Referred', '$Marketing', '$Country', '$Region', '$Town', '$DocSent', '$ProgDesc', '$FeesCom', '$FeesQuote', '$FinProb', " . ($Program==NULL ? "'18'" : "'$Program'") . ", '$Enq_Officer', '$Male_Female', '$FirstName', '$LastName', '$Age', '$MedAid', '$Psych', '$Persistence', '$Social', '$Taking_Meds', '$Eating', '$ID_No', '$Detox', '$DetoxDetail', '$Employed', '$EmpDetail', '$Legal', '$LegalDetail', '$Keep', '$Disposition',  " . ($Marital==NULL ? "'5'" : "'$Marital'") . ", " . ($Children==NULL ? "'0'" : "'$Children'") . ")";
		$result = mysqli_query($db, $sql); 

if ($result){
		$_SESSION['message'] = "<i>" . "Enquiry Saved" . "</i>"; 
		echo $sql; ?></br><?php
//		header('location: index.php?operator='.$operator);
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Enquiry File Update failed because of: </div>" . mysqli_error($db) . $sql; 
}

$sql="select
	max(ID) as NewEnqID
from
	Enquiry;";

		$newenqid = mysqli_query($db,$sql);

		if (count($newenqid) == 1 ) {
			$n = mysqli_fetch_array($newenqid);
			$NewEnqID = $n['NewEnqID'];
			echo "hewenq " . $NewEnqID;
			}

	$sql = "INSERT INTO papa.Application 
(Enq_ID, Created)
VALUES
((select
	max(ID)
from
	Enquiry), DATE(now());";
		$appresult = mysqli_query($db, $sql); 
if ($appresult){
		$_SESSION['message'] = "<i>" . "Application created" . "</i>"; 
		echo $sql; ?></br><?php
//		header('location: index.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Application File failed because of: </div>" . mysqli_error($db) . $sql; 
}

	$sql = "INSERT INTO Contact_Information 
(Created, Enq_ID, Cont1_Name, Cont1_MNumber, Cont1_LLNumber, Cont1_EMail, Cont2_Name, Cont2_Relation) 
VALUES
(DATE(now()), (select
	max(ID)
from
	Enquiry), '$CallName', '$ContNumber', '$SLLNumber', '$SEMail', '$SName', '$Relation');";
		$ciresult = mysqli_query($db, $sql); 
if ($ciresult){
		$_SESSION['message'] = "<i>" . "Enquiry Saved" . "</i>"; 
		echo $sql; ?></br><?php
//		header('location: index.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Contacts File Update failed because of: </div>" . mysqli_error($db) . $sql; 
}

	$sql = "INSERT INTO Medical 
(Enq_ID,Signature_Sponsor, `Drug_of_Choice_1`, `Drug_of_Choice_2`, `Other_Addictions`, Previous, PsychEval, MedAidDesc, Eating_Desc, Notes, Created) 
VALUES
((select
	max(ID)
from
	Enquiry), '$Sponsor_Sig', '$Drug_of_Choice_1', '$Drug_of_Choice_2', '$Other_Addictions', '$Previous', '$PsychEval', '$MedProvider', '$EatDesc', '$Notes', DATE(now()));";
		$mresult = mysqli_query($db, $sql); 
if ($mresult){
		$_SESSION['message'] = "<i>" . "Enquiry Saved" . "</i>"; 
		echo $sql; ?></br><?php
//		header('location: index.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Medical File Update failed because of: </div>" . mysqli_error($db) . $sql; 
}
	

	$sql = "INSERT INTO Consent_Release 
(Enq_ID, Signature_Clr, Created) 
VALUES
((select
	max(ID)
from
	Enquiry), '$Clr_Signature', DATE(now()));";
		$crresult = mysqli_query($db, $sql); 
if ($crresult){
		$_SESSION['message'] = "<i>" . "Consent Saved" . "</i>"; 
		echo $sql; ?></br><?php
//		header('location: index.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Consent File Update failed because of: </div>" . mysqli_error($db) . $sql; 
}
	
	$sql = "INSERT INTO Admission_Checklist 
(Enq_ID, A_Date, Accompanied_By, Contact_No) 
VALUES
((select
	max(ID)
from
	Enquiry), DATE(now()), '$CallName', '$ContNumber');";
		$acresult = mysqli_query($db, $sql); 
if ($acresult){
		$_SESSION['message'] = "<i>" . "Enquiry Saved" . "</i>"; 
		echo $sql; ?></br><?php
		header('location: index.php?edit='.$NewEnqID.'&operator='.$operator);
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Admission File Update failed because of: </div>" . mysqli_error($db) . $sql; 
}

// Telegram Section
$sqlt="select
	CFName
from
	Counsellors
where
	Counsellors.ID = $Enq_Officer;";

		$officer = mysqli_query($db,$sqlt);

		if (count($officer) == 1 ) {
			$n = mysqli_fetch_array($officer);
			$Officer = $n['CFName'];
			echo "officer " . $Officer;
			}
  $botToken="bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
//  $filet = file_get_contents('../telegram/t_lb.msg', true);
  $website="https://api.telegram.org/".$botToken;
  $chatId=-1001451579017;  //** ===>>>NOTE: this chatId MUST be the chat_id of a person, NOT another bot chatId !!!**
  $params=[
      'chat_id'=>$chatId, 
      'text'=>  " 📧 A New Enquiry, No:" . $NewEnqID . " has been captured by " . $Officer . ". Caller- " . $CallName . ". Regarding- " . $FirstName . " " . $LastName . ". Dated- " . $EnqDate,
  ];
  $ch = curl_init($website . '/sendMessage');
  curl_setopt($ch, CURLOPT_HEADER, false);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  $result = curl_exec($ch);
  curl_close($ch);


	}


	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$Clr_Signature = mysqli_real_escape_string($db, $_POST['Clr_Signature']);
			$Sponsor_Sig = mysqli_real_escape_string($db, $_POST['Sponsor_Sig']);
			$EnqDate = mysqli_real_escape_string($db, $_POST['EnqDate']);
			$A_Date = mysqli_real_escape_string($db, $_POST['A_Date']);
			$CallName = mysqli_real_escape_string($db, $_POST['CallName']);
			$ContNumber = mysqli_real_escape_string($db, $_POST['ContNumber']);
			$SLLNumber = mysqli_real_escape_string($db, $_POST['SLLNumber']);
			$SEMail = mysqli_real_escape_string($db, $_POST['SEMail']);
			$SName = mysqli_real_escape_string($db, $_POST['SName']);
			$Relation = mysqli_real_escape_string($db, $_POST['Relation']);
			$Referred = mysqli_real_escape_string($db, $_POST['Referred']);
			$Marketing = $_POST['Marketing'];
			$Country = $_POST['Country'];
			$Region = $_POST['Region'];
			$Town = $_POST['Town'];
			$DocSent = $_POST['DocSent'];
			$ProgDesc = $_POST['ProgDesc'];
			$FeesCom = $_POST['FeesCom'];
			$FeesQuote = $_POST['FeesQuote'];
			$FinProb = $_POST['FinProb'];
			$Program = $_POST['Program'];
			$Enq_Officer = $_POST['Enq_Officer'];
			$Male_Female = $_POST['Male_Female'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$ID_No = mysqli_real_escape_string($db, $_POST['ID_No']);
			$DOB = mysqli_real_escape_string($db, $_POST['DOB']);
			$Age = $_POST['Age'];
			$Drug_of_Choice_1 = $_POST['Drug_of_Choice_1'];
			$Drug_of_Choice_2 = $_POST['Drug_of_Choice_2'];
			$Previous = mysqli_real_escape_string($db, $_POST['Previous']);
			$Other_Addictions = mysqli_real_escape_string($db, $_POST['Other_Addictions']);
			$Previous = mysqli_real_escape_string($db, $_POST['Previous']);
			$PsychEval = mysqli_real_escape_string($db, $_POST['PsychEval']);
			$MedAid = $_POST['MedAid'];
			$MedProvider = mysqli_real_escape_string($db, $_POST['MedProvider']);
			$Psych = $_POST['Psych'];
			$Persistence = $_POST['Persistence'];
			$Social = $_POST['Social'];
			$Taking_Meds = $_POST['Taking_Meds'];
			$Eating = $_POST['Eating'];
			$EatDesc = mysqli_real_escape_string($db, $_POST['EatDesc']);
			$Detox = $_POST['Detox'];
			$DetoxDetail = mysqli_real_escape_string($db, $_POST['DetoxDetail']);
			$Employed = $_POST['Employed'];
			$EmpDetail = mysqli_real_escape_string($db, $_POST['EmpDetail']);
			$Legal = $_POST['Legal'];
			$LegalDetail = mysqli_real_escape_string($db, $_POST['LegalDetail']);
			$Keep = $_POST['Keep'];
			$Disposition = $_POST['Disposition'];
			$Notes = mysqli_real_escape_string($db, $_POST['Notes']);
			$Marital = $_POST['Marital'];
			$Children = $_POST['Children'];


	$sql="UPDATE Enquiry SET ID='$ID',  Clr_Sig='$Clr_Signature', EDate='$EnqDate', DOB=" . ($DOB==NULL ? "NULL" : "'$DOB'") . ", Referred='$Referred', Marketing_Platform='$Marketing', Country='$Country', Area='$Region', Town='$Town', DocSent='$DocSent', ProgDesc='$ProgDesc', FeesCom='$FeesCom', Fee_Quote='$FeesQuote', FinProb='$FinProb', P_Type='$Program', Enq_Officer='$Enq_Officer', Male_Female='$Male_Female', FirstName='$FirstName', LastName='$LastName', Age='$Age', MedAid='$MedAid', Psych='$Psych', Persistence='$Persistence', Social='$Social', Taking_Meds='$Taking_Meds', Eating='$Eating', ID_No = '$ID_No', Detox='$Detox', DetoxDesc='$DetoxDetail', Employed='$Employed', EmployedDesc='$EmpDetail', LegalAction='$Legal', LegalActionDesc='$LegalDetail', Keep='$Keep', Disposition='$Disposition', Marital='$Marital', Children='$Children' WHERE ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Enquiry Updated!" . "</i>"; 
//		echo "Enquiry ==>" . $sql . "<br>";
//		header('location: index.php?operator='.$operator.'&edit='.$ID);

	$sql="UPDATE Contact_Information SET Cont1_Name='$CallName', Cont1_MNumber='$ContNumber',  Cont1_LLNumber='$SLLNumber', Cont1_EMail='$SEMail', Cont2_Name='$SName', Cont2_Relation='$Relation' WHERE Contact_Information.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Contact Information Updated!" . "</i>"; 
//		echo "Contact_Information ==>" . $sql . "<br>";
//		header('location: index.php?operator='.$operator.'&edit='.$ID);

	$sql="UPDATE Medical SET  Signature_Sponsor='$Sponsor_Sig', `Drug_of_Choice_1`='$Drug_of_Choice_1', `Drug_of_Choice_2`='$Drug_of_Choice_2', `Other_Addictions`='$Other_Addictions', Previous='$Previous', PsychEval='$PsychEval', MedAidDesc='$MedProvider', Eating_Desc='$EatDesc', Notes='$Notes' WHERE Medical.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Medical File Updated!" . "</i>"; 
//		echo "Medical ==>" . $sql . "<br>";
//		header('location: index.php?operator='.$operator);
		
	$sql="UPDATE Residents SET  A_Date=" . ($A_Date==NULL ? "NULL" : "'$A_Date'") . " WHERE Residents.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Admission Date Updated!" . "</i>"; 
//		echo "Residents ==>" . $sql . "<br>";
		header('location: index.php?operator='.$operator.'&edit='.$ID);

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM Enquiry WHERE ID=$ID");
	mysqli_query($db, "DELETE FROM `papa`.`Contact_Information` WHERE `Enq_ID` = $ID");
	mysqli_query($db, "DELETE FROM `papa`.`Medical` WHERE `Enq_ID` = $ID");
	mysqli_query($db, "DELETE FROM `papa`.`Consent_Release` WHERE `Enq_ID` = $ID");
	mysqli_query($db, "DELETE FROM `papa`.`Admision_Checklist` WHERE `Enq_ID` = $ID");
	$_SESSION['message'] = "<i>" . "Enquiry  deleted!" . "</i>"; 
		header('location: index.php?operator='.$operator);
}


	$results = mysqli_query($db, "SELECT * FROM Enquiry");


?>
