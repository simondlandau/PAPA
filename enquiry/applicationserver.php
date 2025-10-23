<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');
	if(isset($_POST['save'])){
    }
	// initialize variables
	$update = false;
	if (isset($_POST['save'])) {
			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$EnqDate = mysqli_real_escape_string($db, $_POST['EnqDate']);
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$ID_No = mysqli_real_escape_string($db, $_POST['ID_No']);
			$Gender = mysqli_real_escape_string($db, $_POST['Gender']);
			$Age = $_POST['Age'];
			$Marital = mysqli_real_escape_string($db, $_POST['Marital']);
			$Children = $_POST['Children'];
			$Drug_of_Choice_1 = mysqli_real_escape_string($db, $_POST['Drug_of_Choice_1']);
			$Drug_of_Choice_2 = mysqli_real_escape_string($db, $_POST['Drug_of_Choice_2']);
			$Desc = mysqli_real_escape_string($db, $_POST['Other_Addictions']);
			$Previous = mysqli_real_escape_string($db, $_POST['Previous']);
			$Previous_Doctor = mysqli_real_escape_string($db, $_POST['Previous_Doctor']);
			$Previous_Date = mysqli_real_escape_string($db, $_POST['Previous_Date']);
			$PsychEval = mysqli_real_escape_string($db, $_POST['PsychEval']);
			$Medication = mysqli_real_escape_string($db, $_POST['Medication']);
			$Allergies = mysqli_real_escape_string($db, $_POST['Allergies']);
			$Eating_Desc = mysqli_real_escape_string($db, $_POST['Eating_Desc']);
			$Chronic_Conditions = mysqli_real_escape_string($db, $_POST['Chronic_Conditions']);
			$Chronic_Meds = mysqli_real_escape_string($db, $_POST['Chronic_Meds']);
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
			$Med_Aid_Dependent = $_POST['Med_Aid_Dependent'];
			$Addiction_Duration = $_POST['Addiction_Duration'];
			$Addiction_Age = $_POST['Addiction_Age'];
			$Treatment_Before = mysqli_real_escape_string($db, $_POST['Treatment_Before']);
			$MaxCleanTime = $_POST['MaxCleanTime'];
			$Ack_Accurate = mysqli_real_escape_string($db, $_POST['Ack_Accurate']);
			$Ack_Code = mysqli_real_escape_string($db, $_POST['Ack_Code']);
			$Ack_Agree = $_POST['Ack_Agree'];
			$Signature_Res_Date = mysqli_real_escape_string($db, $_POST['Signature_Res_Date']);
			$Signature_Witness_Date = mysqli_real_escape_string($db, $_POST['Signature_Witness_Date']);
			$Signature_Witness_Date_2 = mysqli_real_escape_string($db, $_POST['Signature_Witness_Date_2']);
			$SName = mysqli_real_escape_string($db, $_POST['SName']);
			$SRelation = mysqli_real_escape_string($db, $_POST['SRelation']);
			$SEmail = mysqli_real_escape_string($db, $_POST['SEmail']);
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
			$Signature_Clr = mysqli_real_escape_string($db, $_POST['Signature_Clr']);
			$Signature_Sponsor_Date = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Date']);
			$Signature_Clr_Date = mysqli_real_escape_string($db, $_POST['Signature_Clr_Date']);
			$Signature_Sponsor_Place = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Place']);
			$Signature_Witness_Place = mysqli_real_escape_string($db, $_POST['Signature_Witness_Place']);
			$Signature_Clr_Place = mysqli_real_escape_string($db, $_POST['Signature_Clr_Place']);

$Previous_Date = !empty($Previous_Date) ? "'$Previous_Date'" : 'NULL';
$Siezures_Date = !empty($Siezures_Date) ? "'$Siezures_Date'" : 'NULL';
$Signature_Res_Date = !empty($Signature_Res_Date) ? "'$Signature_Res_Date'" : 'NULL';
$Signature_Witness_Date = !empty($Signature_Witness_Date) ? "'$Signature_Witness_Date'" : 'NULL';
$Signature_Witness_Date_2 = !empty($Signature_Witness_Date_2) ? "'$Signature_Witness_Date_2'" : 'NULL';
$Signature_Sponsor_Date = !empty($Signature_Sponsor_Date) ? "'$Signature_Sponsor_Date'" : 'NULL';
$Signature_Clr_Date = !empty($Signature_Clr_Date) ? "'$Signature_Clr_Date'" : 'NULL';

	$sql = "INSERT INTO Enquiry (FirstName, LastName, Age, Marital, Male_Female, Children) VALUES 
	('$FirstName', '$LastName', '$Age',  '$Marital', '$Gender', '$Children')";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Enquiry Saved" . "</i>"; 
//		echo $sql; ?><br><?php
//		header('location: application.php?operator='.$operator);

	$sql = "INSERT INTO Contact_Information 
(Created, Enq_ID, Cont2_Name, Cont2_Relation, Cont2_EMail, Cont2_MNumber, Cont2_LLNumber, Cont3_Name, Cont3_Relation, Cont3_EMail, Cont3_MNumber, Cont3_LLNumber,
Cont1_Name, Cont1_Relation, Cont1_EMail, Cont1_MNumber, Cont1_LLNumber)
VALUES
(DATE(now()), (select
	max(ID)
from
	Enquiry), '$SName', '$SRelation', '$SEmail', '$SMobile', '$SNumber', 
	'$KinName', '$KinRelation', '$KinEmail', '$KinMobile', '$KinNumber', 
	$CallName', '$CallRelation', '$CallEmail', '$CallMobile', '$CallNumber')";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Contact Information Saved" . "</i>"; 
//		echo $sql; ?><br><?php
//		header('location: application.php?operator='.$operator);

	$sql = "INSERT INTO Medical 
(Enq_ID, ID_No, Drug_of_Choice_1, Drug_of_Choice_2, `Desc`, Previous, Previous_Doctor, Previous_Date, PsychEval, CurMeds, Allergies, Eating_Desc, Chronic_Conditions, Chronic_Meds, Meds_72_Hrs, Hospital_12_Months, Notes, Reoccurring, Siezures_24_Months, Siezures_No, Siezures_Date, Disability, MedAidDesc, Med_Aid_No, Med_Aid_Main, Med_Aid_Dependent, Addiction_Duration, Addiction_Age, Referral, Max_Clean_Time, Ack_Accurate, Ack_Code, Ack_Agree, Signature_Res_Date,  Signature_Witness_Date, Signature_Witness_Place, Signature_Witness_Date_2, Ack_Cost, Ack_Indemnity, Signature_Sponsor_Date, Signature_Sponsor_Place, Signature_Clr_Date, Signature_Clr_Place, Created) 
VALUES
((select
	max(ID)
from
	Enquiry), '$ID_No', '$Drug_of_Choice_1', '$Drug_of_Choice_2', '$Desc', '$Previous', '$Previous_Doctor', $Previous_Date, '$PsychEval', '$Medication', '$Allergies', '$Eating_Desc', '$Chronic_Conditions', '$Chronic_Meds', '$Meds_72_Hrs', '$Hospital_12_Months', '$Hospital_12_Months_Notes', '$Reoccurring', '$Siezures_24_Months', '$Siezures_No', $Siezures_Date, '$Disability', '$Med_Aid_Desc', '$Med_Aid_No', '$Med_Aid_Main',  '$Med_Aid_Dependent', '$Addiction_Duration', '$Addiction_Age', '$Treatment_Before', '$MaxCleanTime', '$Ack_Accurate', '$Ack_Code', '$Ack_Agree', $Signature_Res_Date, $Signature_Witness_Date, '$Signature_Witness_Place', $Signature_Witness_Date_2, '$Ack_Cost', '$Ack_Indemnity', '$Signature_Sponsor', $Signature_Sponsor_Date, $Signature_Clr_Date, '$Signature_Clr_Place',  DATE(now()))";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Medical File Saved" . "</i>"; 
//		echo $sql;
		header('location: application.php?operator='.$operator);
	
	}


	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$EnqDate = mysqli_real_escape_string($db, $_POST['EnqDate']);
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$ID_No = mysqli_real_escape_string($db, $_POST['ID_No']);
			$Gender = mysqli_real_escape_string($db, $_POST['Gender']);
			$Age = $_POST['Age'];
			$Marital = mysqli_real_escape_string($db, $_POST['Marital']);
			$Children = $_POST['Children'];
			$Drug_of_Choice_1 = mysqli_real_escape_string($db, $_POST['Drug_of_Choice_1']);
			$Drug_of_Choice_2 = mysqli_real_escape_string($db, $_POST['Drug_of_Choice_2']);
			$Desc = mysqli_real_escape_string($db, $_POST['Other_Addictions']);
			$Previous = mysqli_real_escape_string($db, $_POST['Previous']);
			$Previous_Doctor = mysqli_real_escape_string($db, $_POST['Previous_Doctor']);
			$Previous_Date = mysqli_real_escape_string($db, $_POST['Previous_Date']);
			$PsychEval = mysqli_real_escape_string($db, $_POST['PsychEval']);
			$Medication = mysqli_real_escape_string($db, $_POST['Medication']);
			$Allergies = mysqli_real_escape_string($db, $_POST['Allergies']);
			$Eating_Desc = mysqli_real_escape_string($db, $_POST['Eating_Desc']);
			$Chronic_Conditions = mysqli_real_escape_string($db, $_POST['Chronic_Conditions']);
			$Chronic_Meds = mysqli_real_escape_string($db, $_POST['Chronic_Meds']);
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
			$Med_Aid_Dependent = $_POST['Med_Aid_Dependent'];
			$Addiction_Duration = $_POST['Addiction_Duration'];
			$Addiction_Age = $_POST['Addiction_Age'];
			$Treatment_Before = mysqli_real_escape_string($db, $_POST['Treatment_Before']);
			$MaxCleanTime = $_POST['MaxCleanTime'];
			$Ack_Accurate = mysqli_real_escape_string($db, $_POST['Ack_Accurate']);
			$Ack_Code = mysqli_real_escape_string($db, $_POST['Ack_Code']);
			$Ack_Agree = $_POST['Ack_Agree'];
			$Signature_Res_Date = mysqli_real_escape_string($db, $_POST['Signature_Res_Date']);
			$Signature_Witness_Date = mysqli_real_escape_string($db, $_POST['Signature_Witness_Date']);
			$Signature_Witness_Date_2 = mysqli_real_escape_string($db, $_POST['Signature_Witness_Date_2']);
			$SName = mysqli_real_escape_string($db, $_POST['SName']);
			$SRelation = mysqli_real_escape_string($db, $_POST['SRelation']);
			$SEmail = mysqli_real_escape_string($db, $_POST['SEmail']);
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
			$Signature_Clr_Date = mysqli_real_escape_string($db, $_POST['Signature_Clr_Date']);
			$Signature_Sponsor_Place = mysqli_real_escape_string($db, $_POST['Signature_Sponsor_Place']);
			$Signature_Witness_Place = mysqli_real_escape_string($db, $_POST['Signature_Witness_Place']);
			$Signature_Clr_Place = mysqli_real_escape_string($db, $_POST['Signature_Clr_Place']);

$Previous_Date = !empty($Previous_Date) ? "'$Previous_Date'" : 'NULL';
$Siezures_Date = !empty($Siezures_Date) ? "'$Siezures_Date'" : 'NULL';
$Signature_Res_Date = !empty($Signature_Res_Date) ? "'$Signature_Res_Date'" : 'NULL';
$Signature_Witness_Date = !empty($Signature_Witness_Date) ? "'$Signature_Witness_Date'" : 'NULL';
$Signature_Witness_Date_2 = !empty($Signature_Witness_Date_2) ? "'$Signature_Witness_Date_2'" : 'NULL';
$Signature_Sponsor_Date = !empty($Signature_Sponsor_Date) ? "'$Signature_Sponsor_Date'" : 'NULL';
$Signature_Clr_Date = !empty($Signature_Clr_Date) ? "'$Signature_Clr_Date'" : 'NULL';

	$sql="UPDATE Enquiry SET ID='$ID',  FirstName='$FirstName', LastName='$LastName', Age='$Age', Marital='$Marital', Male_Female='$Gender', Children='$Children' WHERE ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Enquiry Updated!" . "</i>"; 
//		echo " Enquiry " . $sql; ?><br><?php
//		header('location: index.php?operator='.$operator);

	$sql="UPDATE Contact_Information SET 
	Cont2_Name='$SName', Cont2_Relation='$SRelation', Cont2_EMail='$SEmail', Cont2_MNumber='$SMobile', Cont2_LLNumber='$SNumber',
	Cont3_Name='$KinName', Cont3_Relation='$KinRelation', Cont3_EMail='$KinEmail', Cont3_MNumber='$KinMobile', Cont3_LLNumber='$KinNumber',
	Cont1_Name='$CallName', Cont1_Relation='$CallRelation', Cont1_EMail='$CallEmail', Cont1_MNumber='$CallMobile', Cont1_LLNumber='$CallNumber'	
	 WHERE Contact_Information.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Contact Information Updated!" . "</i>"; 
//		echo " Contact Information " . $sql; ?><br><?php
//		header('location: application.php?operator='.$operator);


	$sql="UPDATE Medical SET  
	ID_No = '$ID_No',
	Drug_of_Choice_1 = '$Drug_of_Choice_1', 
	Drug_of_Choice_2 = '$Drug_of_Choice_2', 
	`Desc` = '$Desc', 
	Previous = '$Previous', 
	Previous_Doctor = '$Previous_Doctor', 
	Previous_Date = $Previous_Date, 
	PsychEval = '$PsychEval', 
	CurMeds = '$Medication', 
	Allergies = '$Allergies', 
	Eating_Desc = '$Eating_Desc', 
	Chronic_Conditions = '$Chronic_Conditions', 
	Chronic_Meds = '$Chronic_Meds', 
	Meds_72_Hrs = '$Meds_72_Hrs', 
	Hospital_12_Months = '$Hospital_12_Months', 
	Notes = '$Hospital_12_Months_Notes', 
	Reoccurring = '$Reoccurring', 
	Siezures_24_Months = '$Siezures_24_Months', 
	Siezures_No = '$Siezures_No', 
	Siezures_Date = $Siezures_Date, 
	Disability = '$Disability', 
	MedAidDesc = '$Med_Aid_Desc', 
	Med_Aid_No = '$Med_Aid_No', 
	Med_Aid_Main = '$Med_Aid_Main', 
	Med_Aid_Dependent = '$Med_Aid_Dependent', 
	Addiction_Duration = '$Addiction_Duration', 
	Addiction_Age = '$Addiction_Age', 
	Referral = '$Treatment_Before', 
	Max_Clean_Time = '$MaxCleanTime', 
	Ack_Accurate = '$Ack_Accurate', 
	Ack_Code = '$Ack_Code', 
	Ack_Agree = '$Ack_Agree', 
	Signature_Res_Date = $Signature_Res_Date,  
	Signature_Witness_Date = $Signature_Witness_Date, 
	Signature_Witness_Place = '$Signature_Witness_Place', 
	Signature_Witness_Date_2 = $Signature_Witness_Date_2, 
	Ack_Cost = '$Ack_Cost', 
	Ack_Indemnity = '$Ack_Indemnity', 
	Signature_Sponsor_Date = $Signature_Sponsor_Date, 
	Signature_Sponsor_Place = '$Signature_Sponsor_Place', 
	Signature_Clr_Date = $Signature_Clr_Date, 
	Signature_Clr_Place = '$Signature_Clr_Place'
 WHERE Medical.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Medical File Updated!" . "</i>"; 
	//	echo " Medical " . $sql;
		header('location: /enquiry/application.php?edit='.$ID.'&operator='.$operator);

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM Enquiry WHERE ID=$ID");
	mysqli_query($db, "DELETE FROM `papa`.`Contact_Information` WHERE `Enq_ID` = $ID");
	mysqli_query($db, "DELETE FROM `papa`.`Medical` WHERE `Enq_ID` = $ID");
	$_SESSION['message'] = "<i>" . "Enquiry  deleted!" . "</i>"; 
		header('location: application.php?operator='.$operator);
	header('location: index.php');
}


	$results = mysqli_query($db, "SELECT * FROM Enquiry");


?>
