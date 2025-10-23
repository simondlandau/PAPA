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
			$Age = $_POST['Age'];
			$EDesc = mysqli_real_escape_string($db, $_POST['EDesc']);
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
			$Enq_Officer = $_POST['Enq_Officer'];
			$Children = $_POST['Children'];


	$sql = "INSERT INTO Enquiry (Clr_Sig, EDate, Referred, Marketing_Platform, Country, Area, Town, DocSent, ProgDesc, FeesCom, Fee_Quote, FinProb, P_Type, Enq_Officer, Male_Female, FirstName, LastName, Age, MedAid, Psych, Persistence, Social, Taking_Meds, Eating, Detox, DetoxDesc, Employed, EmployedDesc, LegalAction, LegalActionDesc, Keep, Disposition, Marital, Children) VALUES 
	('$Clr_Signature', '$EnqDate', '$Referred', '$Marketing', '$Country', '$Region', '$Town', '$DocSent', '$ProgDesc', '$FeesCom', '$FeesQuote', '$FinProb', '$Program', '$Enq_Officer', '$Male_Female', '$FirstName', '$LastName', '$Age', '$MedAid', '$Psych', '$Persistence', '$Social', '$Taking_Meds', '$Eating', '$Detox', '$DetoxDetail', '$Employed', '$EmpDetail', '$Legal', '$LegalDetail', '$Keep', '$Disposition',  '$Marital', '$Children')";
		$result = mysqli_query($db, $sql); 

if ($result){
		$_SESSION['message'] = "<i>" . "Enquiry Saved" . "</i>"; 
//		echo $sql; ?></br><?php
		header('location: index.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Enquiry File Update failed because of: </div>" . mysqli_error($db); 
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
//		echo $sql; ?></br><?php
		header('location: index.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Contacts File Update failed because of: </div>" . mysqli_error($db); 
}

	$sql = "INSERT INTO Medical 
(Enq_ID, Signature_Sponsor, `Desc`, Previous, PsychEval, MedAidDesc, Eating_Desc, Notes, Created) 
VALUES
((select
	max(ID)
from
	Enquiry), '$Sponsor_Sig', '$EDesc', '$Previous', '$PsychEval', '$MedProvider', '$EatDesc', '$Notes', DATE(now()));";
		$mresult = mysqli_query($db, $sql); 
if ($mresult){
		$_SESSION['message'] = "<i>" . "Enquiry Saved" . "</i>"; 
//		echo $sql; ?></br><?php
		header('location: index.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Medical File Update failed because of: </div>" . mysqli_error($db); 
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
		$_SESSION['message'] = "<i>" . "Enquiry Saved" . "</i>"; 
//		echo $sql; ?></br><?php
		header('location: index.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Consent File Update failed because of: </div>" . mysqli_error($db); 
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
//		echo $sql; ?></br><?php
		header('location: index.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> The Admission File Update failed because of: </div>" . mysqli_error($db); 
}
	}


	if (isset($_POST['update'])) {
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
			$Enq_Officer = $_POST['Enq_Officer'];
			$Male_Female = $_POST['Male_Female'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$Age = $_POST['Age'];
			$EDesc = mysqli_real_escape_string($db, $_POST['EDesc']);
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

	$sql="UPDATE Enquiry SET ID='$ID',  Clr_Sig='$Clr_Signature', EDate='$EnqDate', Referred='$Referred', Marketing_Platform='$Marketing', Country='$Country', Area='$Region', Town='$Town', DocSent='$DocSent', ProgDesc='$ProgDesc', FeesCom='$FeesCom', Fee_Quote='$FeesQuote', FinProb='$FinProb', P_Type='$Program', Enq_Officer='$Enq_Officer', Male_Female='$Male_Female', FirstName='$FirstName', LastName='$LastName', Age='$Age', MedAid='$MedAid', Psych='$Psych', Persistence='$Persistence', Social='$Social', Taking_Meds='$Taking_Meds', Eating='$Eating', Detox='$Detox', DetoxDesc='$DetoxDetail', Employed='$Employed', EmployedDesc='$EmpDetail', LegalAction='$Legal', LegalActionDesc='$LegalDetail', Keep='$Keep', Disposition='$Disposition', Marital='$Marital', Children='$Children' WHERE ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Enquiry Updated!" . "</i>"; 
//		echo $sql; ?><br><?php
		header('location: index.php?operator='.$operator);

	$sql="UPDATE Contact_Information SET Cont1_Name='$CallName', Cont1_MNumber='$ContNumber',  Cont1_LLNumber='$SLLNumber', Cont1_EMail='$SEMail', Cont2_Name='$SName', Cont2_Relation='$Relation' WHERE Contact_Information.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Contact Information Updated!" . "</i>"; 
//		echo $sql;
		header('location: index.php?operator='.$operator);

	$sql="UPDATE Medical SET  Signature_Sponsor='$Sponsor_Sig', `Desc`='$EDesc', Previous='$Previous', PsychEval='$PsychEval', MedAidDesc='$MedProvider', Eating_Desc='$EatDesc', Notes='$Notes' WHERE Medical.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Medical File Updated!" . "</i>"; 
//		echo $sql;
		header('location: index.php?operator='.$operator);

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
