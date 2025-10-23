<?php 
	session_start();
// Check if the user is logged in, if not then redirect him to login page
//if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
  //  header("location: /papa/login/login.php");
    //exit;
    //}
                                $_SESSION["loggedin"] = true;
?>
<?php 
	include('/var/www/html/papa/database.php');
include('mysqli_connect.php');
$operator=$_SESSION["id"];

		$update = false;
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$update = true;
		$sql="SELECT 
-- Enquiries File ---
	`ID`, 
(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Enquiry`.`ID`) as `ID_Res_ID`,
	DATE(`EDate`) as `EnqDate`,
    DATE_FORMAT(`EDate`, '%d/%m/%y') as `EDate`,
	`FirstName`, 
    `LastName`, 
    `Age`,
	DATE(`DOB`) as `DOB`,
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
    `Marital` as `Marital_ID`,
    	(select
		`Marital`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Marital`) as `Marital`,
	`Male_Female` as `Gender_ID`, 
    	(select
		`Male_Female`
	from
		`papa`.`YNU`
	where
		`YNU`.`Gender` = `Enquiry`.`Male_Female`) as `Gender`,
    `Children`,
    `LegalActionDesc`,

-- Medical File ---
	(select
		`ID_No`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `ID_No`,
	(select
		`Res_Contact_No`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Res_Contact_No`,
	(select
		`Drug`
	from
		`papa`.`Drug_of_Choice`
	where
		`Drug_of_Choice`.`ID` = (select
									`Drug_of_Choice_1`
								from
									`papa`.`Medical`
								where
									`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Drug_of_Choice_1`,
	(select
		`Drug_of_Choice_1`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Drug_of_Choice_1_ID`,
	(select
		`Drug`
	from
		`papa`.`Drug_of_Choice`
	where
		`Drug_of_Choice`.`ID` = (select
									`Drug_of_Choice_2`
								from
									`papa`.`Medical`
								where
									`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Drug_of_Choice_2`,
	(select
		`Drug_of_Choice_2`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Drug_of_Choice_2_ID`,
	(select
		`Other_Addictions`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Other_Addictions`,
	(select
		`Previous`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Previous`,
	(select
		`Previous_Doctor`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Previous_Doctor`,
	(select
		`Previous_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Previous_Date`,
	(select
		`PsychEval`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `PsychEval`,
	(select
		`CurMeds`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Medication`,
	(select
		`Allergies`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Allergies`,
	(select
		`Eating_Desc`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Eating_Desc`,
	(select
		`Chronic_Conditions`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Chronic_Conditions`,
	(select
		`Meds_72_Hrs`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Meds_72_Hrs`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = 	(select
						`Hospital_12_Months`
						from
						`papa`.`Medical`
						where
						`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Hospital_12_Months`,
	(select
		`Hospital_12_Months`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Hospital_12_Months_ID`,
	(select
		`Notes`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Hospital_12_Months_Notes`,
	(select
		`Reoccurring`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Reoccurring`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = 	(select
						`Siezures_24_Months`
						from
						`papa`.`Medical`
						where
						`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Siezures_24_Months`,
	(select
		`Siezures_24_Months`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Siezures_24_Months_ID`,
	(select
		`Siezures_No`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Siezures_No`,
	(select
		`Siezures_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Siezures_Date`,
	(select
		`Disability`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Disability`,
	(select
		`MedAidDesc`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Med_Aid_Desc`,
	(select
		`Med_Aid_No`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Med_Aid_No`,
	(select
		`Med_Aid_ID_No`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Med_Aid_ID_No`,
	(select
		`Med_Aid_Main`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Med_Aid_Main`,
	(select
		`Med_Aid_Dependent`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Med_Aid_Dependent`,
	(select
		`Addiction_Duration`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Addiction_Duration`,
	(select
		`Addiction_Age`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Addiction_Age`,
	(select
		`Max_Clean_Time`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `MaxCleanTime`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = 	(select
						`Ack_Accurate`
						from
						`papa`.`Medical`
						where
						`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Ack_Accurate`,
	(select
		`Ack_Accurate`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Ack_Accurate_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = 	(select
						`Ack_Agree`
						from
						`papa`.`Medical`
						where
						`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Ack_Agree`,
	(select
		`Ack_Agree`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Ack_Agree_ID`,
	IF((select
		`Signature_Res`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) IS NULL 
        or 
        (select
		`Signature_Res`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) = '', 'Signatures/unsigned.png', (select
		`Signature_Res`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Res`,
	(select
		`Signature_Res_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Res_Date`,
	IF((select
		`Signature_Witness`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) IS NULL 
        or 
        (select
		`Signature_Witness`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) = '', 'Signatures/unsigned.png', (select
		`Signature_Witness`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Witness`,
	(select
		`Signature_Witness_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Witness_Date`,
	IF((select
		`Signature_Witness_2`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) IS NULL 
        or 
        (select
		`Signature_Witness_2`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) = '', 'Signatures/unsigned.png', (select
		`Signature_Witness_2`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Witness_2`,
	(select
		`Signature_Witness_Date_2`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Witness_Date_2`,
	(select
		`Signature_Witness_Place`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Witness_Place`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = 	(select
						`Ack_Cost`
						from
						`papa`.`Medical`
						where
						`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Ack_Cost`,
	(select
		`Ack_Cost`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Ack_Cost_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = 	(select
						`Ack_Indemnity`
						from
						`papa`.`Medical`
						where
						`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Ack_Indemnity`,
	(select
		`Ack_Indemnity`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Ack_Indemnity_ID`,
	IF((select
		`Signature_Sponsor`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) IS NULL 
        or 
        (select
		`Signature_Sponsor`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) = '', 'Signatures/unsigned.png', (select
		`Signature_Sponsor`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Sponsor`,
	(select
		`Signature_Sponsor_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor_Date`,
	(select
		`Signature_Sponsor_Place`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor_Place`,
	(select
		`Signature`
	from
		`papa`.`Counsellors`
	where
		`Counsellors`.`ID` = `Enquiry`.`Enq_Officer`) as `Signature_Clr`,

-- Contact Information File ---

    (select
		`Cont2_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SName`,
	(select
		`Cont2_Relation`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SRelation`,
	(select
		`Cont2_EMail`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SEmail`,
    	(select
		`Cont2_MNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SMobile`,
	(select
		`Cont2_LLNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SNumber`,
    (select
		`Cont3_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `KinName`,
	(select
		`Cont3_Relation`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `KinRelation`,
	(select
		`Cont3_EMail`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `KinEmail`,
    	(select
		`Cont3_MNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `KinMobile`,
	(select
		`Cont3_LLNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `KinNumber`,
(select
		`Cont1_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `CallName`,
(select
		`Cont1_Relation`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `CallRelation`,
(select
		`Cont1_MNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `CallMobile`,
    (select
		`Cont1_Email`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `CallEmail`,
    (select
		`Cont1_LLNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `CallNumber`,
    	concat(ifnull((select
		`Cont2_MNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'No Number'), ', ',
    	ifnull((select
		`Cont2_EMail`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'No Email')) as `FullContact`,
-- Agreement Fields --
	(select
		`Res_Contact_No`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Res_Contact_No`,
	(select
		`Res_EMail`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Res_EMail`,
	if((select
		`Signature_Resident_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) = ''
	or
	(select
		`Signature_Resident_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) is null, 'Signatures/unsigned.png',
	(select
		`Signature_Resident_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Resident_Agree`,
	(select
		`Signature_Resident_Agree_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Resident_Agree_Date`,
	(select
		`Signature_Resident_Agree_Place`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Resident_Agree_Place`,

	if((select
		`Signature_Sponsor_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) = ''
	or
	(select
		`Signature_Sponsor_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) is null, 'Signatures/unsigned.png',
	(select
		`Signature_Sponsor_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Sponsor_Agree`,
	(select
		`Signature_Sponsor_Agree_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor_Agree_Date`,
	(select
		`Signature_Sponsor_Agree_Place`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor_Agree_Place`,
    (select
		`Cont2_ID_No`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `S_ID_No`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Over_18`
					from
					`papa`.`Medical`
					where
					`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Over_18`,
	(select
		`Over_18`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Over_18_ID`,
-- Indemnity --
if((select
	`Signature_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) = ''
	or
	 (select
	`Signature_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) is null,  'Signatures/unsigned.png',
	(select
	`Signature_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Resident_Activity`,
(select
	`Date_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Resident_Activity`,
(select
	`Place_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Place_Resident_Activity`,
if((select
	`Signature_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) = ''
	or
	 (select
	`Signature_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) is null,  'Signatures/unsigned.png',
	(select
	`Signature_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Sponsor_Activity`,
(select
	`Date_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Sponsor_Activity`,
(select
	`Place_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Place_Sponsor_Activity`



FROM `Enquiry`
where
 -- isnull(`Resident_Number`)and 
 ID = $ID";
		$record = mysqli_query($db,$sql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$EDate = $n['EDate'];
			$EnqDate = $n['EnqDate'];
			$CallName = $n['CallName'];
			$CallNumber = $n['CallNumber'];
			$CallRelation = $n['CallRelation'];
			$CallMobile = $n['CallMobile'];
			$CallEmail = $n['CallEmail'];
			$KinName = $n['KinName'];
			$KinNumber = $n['KinNumber'];
			$KinRelation = $n['KinRelation'];
			$KinMobile = $n['KinMobile'];
			$KinEmail = $n['KinEmail'];
			$SNumber = $n['SNumber'];
			$SEmail = $n['SEmail'];
			$SName = $n['SName'];
			$SMobile = $n['SMobile'];
			$SRelation = $n['SRelation'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$AdmName = $n['AdmName'];
			$Age = $n['Age'];
			$DOB = $n['DOB'];
			$Marital = $n['Marital'];
			$Marital_ID = $n['Marital_ID'];
			$Gender = $n['Gender'];
			$Gender_ID = $n['Gender_ID'];
			$Children = $n['Children'];
			$LegalActionDesc = $n['LegalActionDesc'];
			$ID_No = $n['ID_No'];
			$Res_Contact_No = $n['Res_Contact_No'];
			$Res_EMail = $n['Res_EMail'];
			$Drug_of_Choice_1 = $n['Drug_of_Choice_1'];
			$Drug_of_Choice_1_ID = $n['Drug_of_Choice_1_ID'];
			$Drug_of_Choice_2 = $n['Drug_of_Choice_2'];
			$Drug_of_Choice_2_ID = $n['Drug_of_Choice_2_ID'];
			$FeesComID = $n['FeesComID'];
			$Other_Addictions = $n['Other_Addictions'];
			$Previous = $n['Previous'];
			$Previous_Doctor = $n['Previous_Doctor'];
			$Previous_Date = $n['Previous_Date'];
			$PsychEval = $n['PsychEval'];
			$Medication = $n['Medication'];
			$Allergies = $n['Allergies'];
			$Eating_Desc = $n['Eating_Desc'];
			$Chronic_Conditions = $n['Chronic_Conditions'];
			$Meds_72_Hrs = $n['Meds_72_Hrs'];
			$Hospital_12_Months_ID = $n['Hospital_12_Months_ID'];
			$Hospital_12_Months = $n['Hospital_12_Months'];
			$Hospital_12_Months_Notes = $n['Hospital_12_Months_Notes'];
			$Reoccurring = $n['Reoccurring'];
			$Siezures_24_Months_ID = $n['Siezures_24_Months_ID'];
			$Siezures_24_Months = $n['Siezures_24_Months'];
			$Siezures_No = $n['Siezures_No'];
			$Siezures_Date = $n['Siezures_Date'];
			$Disability = $n['Disability'];
			$Med_Aid_Desc = $n['Med_Aid_Desc'];
			$Med_Aid_No = $n['Med_Aid_No'];
			$Med_Aid_ID_No = $n['Med_Aid_ID_No'];
			$Med_Aid_Main = $n['Med_Aid_Main'];
			$Med_Aid_Dependent = $n['Med_Aid_Dependent'];
			$Addiction_Duration = $n['Addiction_Duration'];
			$Addiction_Age = $n['Addiction_Age'];
			$Addiction_Duration = $n['Addiction_Duration'];
			$MaxCleanTime = $n['MaxCleanTime'];
			$Ack_Accurate = $n['Ack_Accurate'];
			$Ack_Accurate_ID = $n['Ack_Accurate_ID'];
			$Ack_Agree = $n['Ack_Agree'];
			$Ack_Agree_ID = $n['Ack_Agree_ID'];
			$Signature_Res = $n['Signature_Res'];
			$Signature_Res_Date = $n['Signature_Res_Date'];
			$Signature_Witness = $n['Signature_Witness'];
			$Signature_Witness_Date = $n['Signature_Witness_Date'];
			$Signature_Witness_2 = $n['Signature_Witness_2'];
			$Signature_Witness_Date_2 = $n['Signature_Witness_Date_2'];
			$Signature_Witness_Place = $n['Signature_Witness_Place'];
			$Ack_Cost = $n['Ack_Cost'];
			$Ack_Cost_ID = $n['Ack_Cost_ID'];
			$Ack_Indemnity = $n['Ack_Indemnity'];
			$Ack_Indemnity_ID = $n['Ack_Indemnity_ID'];
			$Signature_Sponsor = $n['Signature_Sponsor'];
			$Signature_Sponsor_Date = $n['Signature_Sponsor_Date'];
			$Signature_Sponsor_Place = $n['Signature_Sponsor_Place'];
			$Signature_Clr = $n['Signature_Clr'];
			
			$Signature_Resident_Agree = $n['Signature_Resident_Agree'];
			$Signature_Resident_Agree_Date = $n['Signature_Resident_Agree_Date'];
			$Signature_Resident_Agree_Place = $n['Signature_Resident_Agree_Place'];
			$Signature_Sponsor_Agree = $n['Signature_Sponsor_Agree'];
			$Signature_Sponsor_Agree_Date = $n['Signature_Sponsor_Agree_Date'];
			$Signature_Sponsor_Agree_Place = $n['Signature_Sponsor_Agree_Place'];
			$S_ID_No = $n['S_ID_No'];
			$Over_18 = $n['Over_18'];
			$Over_18_ID = $n['Over_18_ID'];
			
			$Signature_Resident_Activity = $n['Signature_Resident_Activity'];
			$Date_Resident_Activity = $n['Date_Resident_Activity'];
			$Place_Resident_Activity = $n['Place_Resident_Activity'];
			$Signature_Sponsor_Activity = $n['Signature_Sponsor_Activity'];
			$Date_Sponsor_Activity = $n['Date_Sponsor_Activity'];
			$Place_Sponsor_Activity = $n['Place_Sponsor_Activity'];
			$Date_Staff_Activity = $n['Date_Staff_Activity'];
		}

	}
?>
<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<!--    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet"> -->
<!--    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="/fontawesome5/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
    <style>
      html, body {
      min-height: 100%;
      }
@font-face {

   font-family: 'myRoboto' ;
   src: url('/enquiry/fonts/Roboto/Roboto-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myPacifico' ;
   src: url('/enquiry/fonts/Pacifico/Pacifico-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myLobster' ;
   src: url('/enquiry/fonts/Lobster/Lobster-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myWindsong' ;
   src: url('/enquiry/fonts/WindSong/WindSong-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myIndie' ;
   src: url('/enquiry/fonts/Indie_Flower/IndieFlower-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myCaveat' ;
   src: url('/enquiry/fonts/Caveat/Caveat-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myPalette' ;
   src: url('/enquiry/fonts/Palette_Mosaic/PaletteMosaic-Regular.ttf') format('truetype');

}
      body, div, form, input, select, textarea, p { 
      padding: 0;
      margin: 0;
      outline: none;
      font-family: myRoboto, Arial, sans-serif;
      font-size: 14px;
      color: #666;
      line-height: 20px;
      }
      h1 {
      position: absolute;
      margin: 0;
      font-family: myRoboto, Arial, sans-serif;
      font-size: 34px;
      color:lightgrey;
      z-index: 2;
      }
      h2 {
      position: absolute;
      margin: 0;
      font-family: myIndie, Arial, sans-serif;
      font-size: 32px;
      color: green;
      z-index: 1;
      }
      .testbox {
      display: flex;
      justify-content: center;
      align-items: center;
      height: inherit;
      padding: 20px;
      }
      form {
      width: 50%;
      padding: 20px;
      border-radius: 6px;
      background: #fff;
      box-shadow: 0 0 20px 0 #333; 
      }
      .banner {
      position: relative;
      height: 75px;
      background-image: url("/papa/Images/apply_header_left.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
}
      .banner::after {
      content: "";
      background-color: transparent;
      position: absolute;
      width: 100%;
      height: 100%;
      }
      .bannerh {
      position: relative;
      height: 50px;
      background-image: url("/papa/Images/apply_header.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      }
      .bannerh::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.4); 
      position: absolute;
      width: 100%;
      height: 100%;
      }
      .bannerall1 {
      position: relative;
      height: 50px;
      background-image: url("/papa/Images/apply_all1.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      }
      .bannerall1::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.4); 
      position: absolute;
      width: 100%;
      height: 100%;
      }
      .bannerall2 {
      position: relative;
      height: 50px;
      background-image: url("/papa/Images/apply_all2.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      }
      .bannerall2::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.4); 
      position: absolute;
      width: 100%;
      height: 100%;
      }
      input, textarea, select {
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 3px;
      }
      input {
      width: calc(50% - 10px);
      padding: 5px;
      }
      select {
      width: 25%;
      padding: 7px 0;
      background: transparent;
      }
      textarea {
      width: calc(50% - 12px);
      padding: 5px;
      }
      .item:hover p, .item:hover i, .question:hover p, .question label:hover, input:hover::placeholder {
      color: blue;
      }
      .item input:hover, .item select:hover, .item textarea:hover {
      border: 1px solid transparent;
      box-shadow: 0 0 6px 0 #333;
      color: #333;
      }
      .item {
      position: relative;
      margin: 10px 0;
      }
      input[type="time"]::-webkit-inner-spin-button {
      margin: 2px 22px 0 0;
      }
      input[type=radio], input.other {
      display: none;
      }
      label.radio {
      position: relative;
      display: inline-block;
      margin: 5px 20px 10px 0;
      cursor: pointer;
      }
      .question span {
      margin-left: 30px;
      }
      label.radio:before {
      content: "";
      position: absolute;
      top: 2px;
      left: 0;
      width: 15px;
      height: 15px;
      border-radius: 50%;
      border: 2px solid #ccc;
      }
      #radio_5:checked ~ input.other {
      display: block;
      }
      input[type=radio]:checked + label.radio:before {
      border: 2px solid #444;
      background: #444;
      }
      label.radio:after {
      content: "";
      position: absolute;
      top: 7px;
      left: 5px;
      width: 7px;
      height: 4px;
      border: 3px solid #fff;
      border-top: none;
      border-right: none;
      transform: rotate(-45deg);
      opacity: 0;
      }
      input[type=radio]:checked + label:after {
      opacity: 1;
      }
      .btn-block {
      margin-top: 2px;
      text-align: center;
      }
      button {
      width: 125px;
      padding: 5px;
      border: none;
      border-radius: 5px; 
      color: white;
      background: blue;
      font-size: 14px;
      cursor: pointer;
      }
      button:hover {
      color:blue;
      background: lightblue;
      }
      @media (min-width: 568px) {
      .name-item, .city-item {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      }
      .name-item input, .city-item input {
      width: calc(50% - 20px);
      }
      .Age select {
      width: calc(50% - 8px);
      }
footer {
  width:100%;
  background-color:lightgrey;
  min-height:65px;    
}
.column {
  width:30%;
  background-color:lightgrey;
  height:65px;
  float:left;
  margin:0 10px;
}
#footer-content {
    background:#CCB76C;
  font-size: 10pt;
  height:10px;
    padding: 1em 0;
    text-align: center;
    color: blue;
}
#meta-links {
 width:100%;
 background-color:#75f3a1;
 float:right;   
 height:20px;
}
.editbtn {
  background-color: lightgreen;
  border: none;
  color: grey;
  padding: 1px 2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.editbtn:hover {
  background-color: green;
 color: white;
}
.msg {
	color: #D8000C;
	background-color: #FFBABA;
}
      }
    </style>
<script type="applijewelleryion/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<script type="text/javascript" src="js/move-top.js"></script>
       <script type="text/javascript" src="js/easing.js"></script>
		<script type="text/javascript">
			jQuery(document).ready(function($) {
				$(".scroll").click(function(event){		
					event.preventDefault();
					$('html,body').animate({scrollTop:$(this.hash).offset().top},1200);
				});
			});
		</script>
		<script type="text/javascript">
		$(document).ready(function() {
				/*
				var defaults = {
				containerID: 'toTop', // fading element id
				containerHoverID: 'toTopHover', // fading element hover id
				scrollSpeed: 1200,
				easingType: 'linear' 
				};
				*/
		$().UItoTop({ easingType: 'easeOutQuart' });
});
</script>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - papa Application - "));
</script>
	<script src="js/jquery.min.js"></script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<script src='https://www.google.com/recaptcha/api.js' async defer ></script>
</head>

<body>
    <div class="testbox">
  <form id="SignupForm" class="form" method = "post" action="apply_web_server_sig.php">
        <div class="banner">
	   <h2>        papa Treatment Centre  </h2>
	</div>
	
        <div class="bannerh">
	<h1> Resident Application</h1>
	</div>
        <div class="item">
	<p><strong>Patient File Number:</strong></p>
	<input type="text" id="ID_Res_ID" name="ID_Res_ID" readonly value="<?php echo $ID_Res_ID; ?>">
	</div>
        <div class="item">
	<p><strong>First Name:</strong></p>
	<input type="text" id="FirstName" name="FirstName" placeholder="First" required value="<?php echo $FirstName; ?>">
</div>
        <div class="item">
	<p><strong>Last Name:</strong></p>
	<input type="text" id="LastName" name="LastName" placeholder="Last" required value="<?php echo $LastName; ?>">
</div>
        <div class="item">
	<p><strong>SA ID / Passport No:</strong></p>
	<input type="text" id="ID_No" name="ID_No" value="<?php echo $ID_No; ?>">
</div>
        <div class="item">
	<p><strong>Contact Number (mobile):</strong></p>
	<input type="text" id="Res_Contact_No" name="Res_Contact_No" value="<?php echo $Res_Contact_No; ?>">
</div>
        <div class="item">
	<p><strong>Email address:</strong></p>
	<input type="email" id="Res_EMail" name="Res_EMail" value="<?php echo $Res_EMail; ?>">
</div>
        <div class="item">
                    <div class="select-list">
	<p><strong>Gender:</strong></p>
		<select id="Gender" name="Gender" >
			<option required value="<?php echo $Gender_ID; ?>" ><?php echo $Gender; ?></option> 
		<?php
		$sql="select ID, Gender from YNU where ID < 4 order by Gender;";
		$result = dbQuery($sql);
			while ($row = dbFetchAssoc($result)) {
			echo ("<option value=\"{$row['Gender']}\" " . ($amenu == $row['Gender'] ? " selected" : "") . ">{$row['Gender']}</option>");
		}
		?>
	</select>	
	</div>
</div>
        <div class="item">
	<p><strong>Age:</strong></p>
	<input type="number" id="Age" name="Age" min="18" max="100" step="1" required value="<?php echo $Age; ?>">
</div>
        <div class="item">
	<p><strong>Date of Birth: <strong></p>
	<input type="date" id="DOB" name="DOB" value="<?php echo $DOB; ?>">
</div>
        <div class="item">
                    <div class="select-list">
	<p><strong>Marital Status:</strong></p>
		<select id="Marital" name="Marital" >
			<option value="<?php echo $Marital_ID; ?>" ><?php echo $Marital; ?></option> 
		<?php
		$sql="SELECT `ID`, `Marital` FROM `papa`.`YNU` where `ID` < 6 order by `ID`;";
		$result = dbQuery($sql);
			while ($row = dbFetchAssoc($result)) {
			echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Marital']}</option>");
		}
		?>
		</select>
</div>
</div>
        <div class="item">
	<p><strong>Children:</strong></p>
	<input type="number" id="Children" name="Children" min="0" max="10" step="1" value="<?php echo $Children; ?>">
</div>
        <div class="item">
                    <div class="select-list">
	<p><strong>Primary Drug of Choice</strong></p>
	<select id="Drug_of_Choice_1" name="Drug_of_Choice_1" >
		<option required value="<?php echo $Drug_of_Choice_1_ID; ?>" ><?php echo $Drug_of_Choice_1; ?></option> 
		<?php
		$sql="SELECT `ID`, `Drug` FROM papa.Drug_of_Choice order by `Drug` asc ;";
		$result = dbQuery($sql);
			while ($row = dbFetchAssoc($result)) {
			echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Drug']}</option>");
		}
		?>
		</select>
</div>
        <div class="item">
	<p><strong>Secondary Drug of Choice</strong></p>
	<select id="Drug_of_Choice_2" name="Drug_of_Choice_2" >
		<option value="<?php echo $Drug_of_Choice_2_ID; ?>" ><?php echo $Drug_of_Choice_2; ?></option> 
		<?php
		$sql="SELECT `ID`, `Drug` FROM papa.Drug_of_Choice order by `Drug` asc ;";
		$result = dbQuery($sql);
			while ($row = dbFetchAssoc($result)) {
			echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Drug']}</option>");
		}
		?>
		</select>
</div>
</div>
        <div class="item">
	<p><strong>Other Addictions:</strong></p>
<textarea id="Other_Addictions" name="Other_Addictions" value=""><?php echo $Other_Addictions; ?></textarea>
</div>
        <div class="item">
	<p><strong>How many years have you been using substances? <strong></p>
	<input type="number" id="Addiction_Duration" name="Addiction_Duration" min="1" max="100" step="1" value="<?php echo $Addiction_Duration; ?>">
</div>
        <div class="item">
	<p><strong>From What Age? <strong></p>
	<input type="number" id="Addiction_Age" name="Addiction_Age" min="1" max="100" step="1" value="<?php echo $Addiction_Age; ?>">
</div>
        <div class="item">
	<p><strong>The Longest you have stayed clean outside a Facility? <strong></p>
	<input type="number" id="MaxCleanTime" name="MaxCleanTime" min="1" max="100" step="1" value="<?php echo $MaxCleanTime; ?>">
</div>
        <div class="item">
	<p><strong>Legal Issues Pending:</strong></p>
<textarea id="LegalActionDesc" name="LegalActionDesc" value=""><?php echo $LegalActionDesc; ?></textarea>
</div>
<div class="bannerh">
            <h1> Psychiatric</h1>
</div>
        <div class="item">
            <p><strong>Previous Psychiatric Treatment / Diagnosis: <strong></p>
            <textarea id="Previous" name="Previous" value=""><?php echo $Previous; ?></textarea>
</div>
        <div class="item">
            <p><strong>Previous Doctor: <strong></p>
            <input type="text" id="Previous_Doctor" name="Previous_Doctor" value="<?php echo $Previous_Doctor; ?>">
</div>
        <div class="item">
            <p><strong>Previous Doctor Visit Date: <strong></p>
            <input type="date" id="Previous_Date" name="Previous_Date" value="<?php echo $Previous_Date; ?>">
</div>
        <div class="item">
            <p><strong>Current Psychiatric Treatment: <strong></p>
            <textarea id="PsychEval" name="PsychEval" value=""><?php echo $PsychEval; ?></textarea>
</div>
        <div class="item">
		<p><strong>Current Medication: <strong></p>
		<textarea id="Medication" name="Medication" value=""><?php echo $Medication; ?></textarea>
        </div>

<div class="bannerh">
            <h1> Medical</h1>
</div>

        <div class="item">
	<p><strong>Allergies: <strong></p>
	<textarea id="Allergies" name="Allergies" value=""><?php echo $Allergies; ?></textarea>
</div>
        <div class="item">
	<p><strong>Food Allergies: <strong></p>
	<textarea id="Eating_Desc" name="Eating_Desc" value=""><?php echo $Eating_Desc; ?></textarea>
</div>
        <div class="item">
	<p><strong>Chronic Medication: <strong></p>
	<textarea id="Chronic_Conditions" name="Chronic_Conditions" value=""><?php echo $Chronic_Conditions; ?></textarea>
</div>
        <div class="item">
	<p><strong>Any Medication in the past 72 Hours: </strong></p>
	<textarea id="Meds_72_Hrs" name="Meds_72_Hrs" value=""><?php echo $Meds_72_Hrs; ?></textarea>
</div>
        <div class="item">
	<p><strong>Hospital Admission in the past 24 Months: <strong></p>
	<select id="Hospital_12_Months" name="Hospital_12_Months" >
                      <option value="<?php echo $Hospital_12_Months_ID; ?>" ><?php echo $Hospital_12_Months; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
</div>
        <div class="item">
	<p><strong>Details (if yes): <strong></p>
	<textarea id="Hospital_12_Months_Notes" name="Hospital_12_Months_Notes" value=""><?php echo $Hospital_12_Months_Notes; ?></textarea>
</div>
        <div class="item">
		<p><strong>Reoccurring Pain / Migraines: <strong></p></textarea>
	<textarea id="Reoccurring" name="Reoccurring" value=""><?php echo $Reoccurring; ?></textarea>
</div>
        <div class="item">
	<p><strong>Siezures in the past 24 Months: <strong></p>
	<select id="Siezures_24_Months" name="Siezures_24_Months" >
	<option value="<?php echo $Siezures_24_Months_ID; ?>" ><?php echo $Siezures_24_Months; ?></option> 
		<?php
			$sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
			$result = dbQuery($sql);
			while ($row = dbFetchAssoc($result)) {
			echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
			}
			?>
	</select>
</div>
        <div class="item">
	<p><strong>How Many: <strong></p>
	<input type="number" id="Siezures_No" name="Siezures_No" min="1" max="100" step="1" value="<?php echo $Siezures_No; ?>">
</div>
        <div class="item">
	<p><strong>Date of Last Siezure: <strong></p>
	<input type="date" id="Siezures_Date" name="Siezures_Date" value="<?php echo $Siezures_Date; ?>">
</div>
        <div class="item">
	<p><strong>Any Physical Disabilities: <strong></p>
	<textarea id="Disability" name="Disability" value=""><?php echo $Disability; ?></textarea>
</div>
        <div class="item">
	<p><strong>Medical Aid Provider: <strong></p>
	<input type="text" id="Med_Aid_Desc" name="Med_Aid_Desc" value="<?php echo $Med_Aid_Desc; ?>">
</div>
        <div class="item">
	<p><strong>Medical Aid Number: <strong></p>
	<input type="text" id="Med_Aid_No" name="Med_Aid_No" value="<?php echo $Med_Aid_No; ?>">
</div>
        <div class="item">
	<p><strong>Medical Aid Member: <strong></p>
	<input type="text" id="Med_Aid_Main" name="Med_Aid_Main" value="<?php echo $Med_Aid_Main; ?>">
</div>
        <div class="item">
	<p><strong>Member ID Number: <strong></p>
	<input type="text" id="Med_Aid_ID_No" name="Med_Aid_ID_No" value="<?php echo $Med_Aid_ID_No; ?>">
</div>
        <div class="item">
	<p><strong>Dependent: <strong></p>
	<input type="number" id="Med_Aid_Dependent" name="Med_Aid_Dependent" min="1" max="100" step="1" value="<?php echo $Med_Aid_Dependent; ?>">
	</div>

<div class="bannerh">
            <h1> Contact Information</h1>
</div>

            <p><b><i><u><font size="4" style="font-size: 12pt" color="blue">Primary Contact</i></b></u></font>
        <div class="item">
	<p><strong>Name:</strong></p>
	<input type="text" id="CallName" name="CallName" required value="<?php echo $CallName; ?>">
</div>
        <div class="item">
	<p><strong>Relation:</strong></p>
	<input type="text" id="CallRelation" name="CallRelation" value="<?php echo $CallRelation; ?>">
</div>
        <div class="item">
	<p><strong>EMail:</strong></p>
	<input type="email" id="CallEmail" name="CallEmail" required value="<?php echo $CallEmail; ?>">
</div>
        <div class="item">
	<p><strong>Mobile Number:</strong></p>
	<input type="text" id="CallMobile" name="CallMobile" required value="<?php echo $CallMobile; ?>">
</div>
        <div class="item">
	<p><strong>Aternate Number:</strong></p>
	<input type="text" id="CallNumber" name="CallNumber" value="<?php echo $CallNumber; ?>">
</div>
            <p><b><i><u><font size="4" style="font-size: 12pt" color="blue">Sponsor</u></i></b></font>
        <div class="item">
	<p><strong>Name:</strong></p>
	<input type="text" id="SName" name="SName" value="<?php echo $SName; ?>">
</div>
        <div class="item">
        <p><strong>Relation:</strong></p>
	<input type="text" id="SRelation" name="SRelation" value="<?php echo $SRelation; ?>">
</div>
        <div class="item">
        <p><strong>SA ID / Passport No:</strong></p>
	<input type="text" id="S_ID_No" name="S_ID_No" value="<?php echo $S_ID_No; ?>">
</div>
        <div class="item">
	<p><strong>EMail:</strong></p>
	<input type="email" id="SEmail" name="SEmail" value="<?php echo $SEmail; ?>">
</div>
        <div class="item">
	<p><strong>Mobile Number:</strong></p>
	<input type="text" id="SMobile" name="SMobile" value="<?php echo $SMobile; ?>">
</div>
        <div class="item">
	<p><strong>Alternate Number:</strong></p>
	<input type="text" id="SNumber" name="SNumber" value="<?php echo $SNumber; ?>">
</div>
       <p><b><i><u><font size="4" style="font-size: 12pt" color="blue">Next of Kin</u></i></b></font>
        <div class="item">
	<p><strong>Name:</strong></p>
	<input type="text" id="KinName" name="KinName" value="<?php echo $KinName; ?>">
</div>
        <div class="item">
	<p><strong>Relation:</strong></p>
	<input type="text" id="KinRelation" name="KinRelation" value="<?php echo $KinRelation; ?>">
</div>
        <div class="item">
	<p><strong>EMail:</strong></p>
	<input type="email" id="KinEmail" name="KinEmail" value="<?php echo $KinEmail; ?>">
</div>
        <div class="item">
	<p><strong>Mobile Number:</strong></p>
	<input type="text" id="KinMobile" name="KinMobile" value="<?php echo $KinMobile; ?>">
</div>
        <div class="item">
	<p><strong>Alternate Number:</strong></p>
	<input type="text" id="KinNumber" name="KinNumber" value="<?php echo $KinNumber; ?>">
</div>	

<div class="bannerh">
            <h1> Confirmation</h1>
</div>

        <div class="item">
	<p>
I, the Resident, acknowledge that all information provided above is accurate to the best of</br>my knowledge and understand that I am required to be entirely honest with the Centre, to</br>
ensure my safety, specifically acknowledging that my addiction has potentially</br>
compromised my medical health and fitness.</p>
                    <div class="select-list">
<select id="Ack_Accurate" name="Ack_Accurate" >
                      <option value="<?php echo $Ack_Accurate_ID; ?>" ><?php echo $Ack_Accurate; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` = 1 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
</div>
</div>
        <div class="item">
<p>
I, the Resident, agree and commit to completing the treatment process,to abiding by the</br>
Code-Of-Conduct of the Centre and to giving my full cooperation to the treatment staff.</br>
I acknowledge that should I become aggressive or break any of the conditions of the</br>
Code-Of-Conduct that I will be subjected to disciplinary action, which could include the</br>
involvement of the police, dependent on the severity of my transgression.</p>
                 <div class="select-list">
<select id="Ack_Agree" name="Ack_Agree" >
	<option value="<?php echo $Ack_Agree_ID; ?>" ><?php echo $Ack_Agree; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` = 1 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
</div>
</div>
        <div class="item">
	<p><strong>Signature </strong>(Resident):</p>
<p id="Signature_Res" name="Signature_Res" readonly><img src="<?php echo '/enquiry/' . $Signature_Res; ?>" width="215" height="30" alt="">
<button class="residentbtn" type="submit" id="resident" name="resident" >Resident Sign</button>
</div>
        <div class="item">
<p><strong>Date: </strong>(Resident):</p>
	<input type="date" id="Signature_Res_Date" name="Signature_Res_Date" value="<?php echo $Signature_Res_Date; ?>">
	</div>
	        <div class="item">
<p><strong>Signature </strong>(Witness): </p>
<p id="Signature_Witness" name="Signature_Witness" readonly><img src="<?php echo '/enquiry/' . $Signature_Witness; ?>" width="215" height="30" alt="">
<button class="witnessbtn" type="submit" id="witness" name="witness" >Witness Sign</button>
</div>
        <div class="item">
	<p><strong>Date: </strong>(Witness): </p>
	<input type="date" id="Signature_Witness_Date" name="Signature_Witness_Date" value="<?php echo $Signature_Witness_Date; ?>">
</div>
        <div class="item">
<p>
I, the Sponsor, have read and understood the fee structure as outlined in the welcome
letter of ZAR 20,000.00 per month (including VAT) for a minimum period of 6 months
and commit to covering any and all medical and tuckshop expenses incurred by the
resident during their treatment.</p>
                    <div class="select-list">
<select id="Ack_Cost" name="Ack_Cost" >
                      <option value="<?php echo $Ack_Cost_ID; ?>" ><?php echo $Ack_Cost; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` = 1 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
</div>
</div>
        <div class="item">
<p>
I, the Sponsor, have read, understood and agreed to the terms outlined within the
indemnity form and indemnify the Centre, it’s staff and shareholders against any claim
whatsoever that may arise during the treatment process.</p>
                    <div class="select-list">
<select id="Ack_Indemnity" name="Ack_Indemnity" >
                      <option value="<?php echo $Ack_Indemnity_ID; ?>" ><?php echo $Ack_Indemnity; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` = 1 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
</div>
</div>
        <div class="item">
	<p><strong>Signature </strong>(Sponsor):</p>
<a id="Signature_Sponsor" name="Signature_Sponsor" readonly><img src="<?php echo '/enquiry/' . $Signature_Sponsor; ?>" width="215" height="30" alt="">
<button class="sponsorbtn" type="submit" id="sponsor" name="sponsor" >Sponsor Sign</button>
</div>
        <div class="item">
	<p><strong>Date: </strong>(Sponsor):</p>
	<input type="date" id="Signature_Sponsor_Date" name="Signature_Sponsor_Date" required value="<?php echo $Signature_Sponsor_Date; ?>">
</div>
        <div class="item">
	<p><strong>Signed at Place: </strong>(Sponsor):</p>
	<input type="text" id="Signature_Sponsor_Place" name="Signature_Sponsor_Place" required value="<?php echo $Signature_Sponsor_Place; ?>">
</div>
        <div class="item">
	<p><strong>Signature </strong>(Witness):</p>
	<a id="Signature_Witness_2" name="Signature_Witness_2" readonly><img src="<?php echo '/enquiry/' . $Signature_Witness_2; ?>" width="215" height="30" alt="">
<button class="witness2btn" type="submit" id="witness2" name="witness2" >Witness Sign</button>
</div>
        <div class="item">
	<p><strong>Date: </strong>(Witness):</p>
<input type="date" id="Signature_Witness_Date_2" name="Signature_Witness_Date_2" value="<?php echo $Signature_Witness_Date_2; ?>">
</div>
        <div class="item">
<p><strong>Signed at Place </strong>(Witness):</p>
<input type="text" id="Signature_Witness_Place" name="Signature_Witness_Place" value="<?php echo $Signature_Witness_Place; ?>">
</div>
        <div class="item">
<p><strong>Signature </strong>(JTC):</p>
<a id="Signature_Clr" name="Signature_Clr" readonly><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature_Clr; ?>" width="215" height="30" alt="">
</div>
        <div class="item">
<p><strong>Date </strong>(JTC):</p>
<input type="date" id="Signature_Clr_Date" name="Signature_Clr_Date" readonly value="<?php echo $EnqDate; ?>">	
</div>
        <div class="item">
<p><strong>Signed at Place: </strong>(JTC):</p>
</div>
        <div class="item">
<p> <strong>papa Treatment Centre<br>Hoedspruit </strong></p>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
</div>
        <div class="item">
        </div>
<!-- Indemnity -->
<div class="bannerall1">
            <h1>Activity Indemnity</h1>
</div>
            <p><i><font size="4" style="font-size: 8pt" color="blue">(Person responsible for payment of accounts)</i></b></u></font>
        <div class="item">
	<p><strong>I, the Sponsor:</strong></p>
	<input type="text" id="activity_SName" name="activity_SName" readonly value="<?php echo $SName; ?>">
</div>

            <p><i><font size="4" style="font-size: 8pt" color="blue">(Person receiving treatment at papa Treatment Center)</i></b></u></font>
        <div class="item">
	<p><strong>I, the Resident:</strong></p>
		<td><input type="text" id="showFirstName" name="showFirstName" readonly value="<?php echo $FirstName; ?>">
</div>
        <div class="item">
	<p><strong>Surname:</strong></p>
		<td><input type="text" id="show_LastName" name="show_LastName" readonly value="<?php echo $LastName; ?>">
</div>

<p >
do hereby: acknowledge that I have read, understood and consent to the terms as set out in  
clause 1 on page 2; acknowledge the terms as more fully set out in clause 2 on page 2 and 3 
and irrevocably indemnify and hold harmless the Centre, it’s staff and shareholders as more 
fully set out in clause 3 on page 3. I further acknowledge that I have read and understood the  
rights and responsibilities as set out in clause 4.
</p>


        <div class="item">
	<p><strong>Signature </strong>(Sponsor):</p>
<a id="Signature_Sponsor_Activity" name="Signature_Sponsor_Activity" ><img src="<?php echo '/enquiry/' . $Signature_Sponsor_Activity; ?>" width="215" height="30" alt="">
<button class="sponsoractivitybtn" type="submit" id="sponsoractivity" name="sponsoractivity" >Sponsor Sign</button>
</div>
        <div class="item">
	<p><strong>Date: </strong>(Sponsor):</p>
	<input type="date" id="Date_Sponsor_Activity" name="Date_Sponsor_Activity"  value="<?php echo $Date_Sponsor_Activity; ?>">
</div>
        <div class="item">
	<p><strong>Signed at Place: </strong>(Sponsor):</p>
	<input type="text" id="Place_Sponsor_Activity" name="Place_Sponsor_Activity" value="<?php echo $Place_Sponsor_Activity; ?>">
</div>
        <div class="item">
	<p><strong>Signature </strong>(Resident):</p>
<a id="Signature_Resident_Activity" name="Signature_Resident_Activity" ><img src="<?php echo '/enquiry/' . $Signature_Resident_Activity; ?>" width="215" height="30" alt="">
<button class="residentactivitybtn" type="submit" id="residentactivity" name="residentactivity" >Resident Sign</button>
</div>
        <div class="item">
	<p><strong>Date: </strong>(Resident):</p>
	<input type="date" id="Date_Resident_Activity" name="Date_Resident_Activity" value="<?php echo $Date_Resident_Activity; ?>">
</div>
        <div class="item">
	<p><strong>Signed at Place: </strong>(Resident):</p>
	<input type="text" id="Place_Resident_Activity" name="Place_Resident_Activity" value="<?php echo $Place_Resident_Activity; ?>">
</div>
        <div class="item">
<p><strong>Signature </strong>(JTC):</p>
<a id="Signature_Clr" name="Signature_Clr" readonly><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature_Clr; ?>" width="215" height="30" alt="">
</div>
        <div class="item">
<p><strong>Date </strong>(JTC):</p>
<input type="date" id="Signature_Clr_Date" name="Signature_Clr_Date" readonly value="<?php echo $EnqDate; ?>">	
</div>
        <div class="item">
<p><strong>Signed at Place: </strong>(JTC):</p>
</div>
        <div class="item">
<p> <strong>papa Treatment Centre<br>Hoedspruit </strong></p>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
</div>

<!-- Agreement -->
<div class="bannerall2">
            <h1>Admission Agreement</h1>
</div>
            <p><b><i><u><font size="4" style="font-size: 12pt" color="blue">Sponsor Agreement</i></b></u></font>
        <div class="item">
	<p><strong>Name:</strong></p>
	<input type="text" id="agree_SName" name="agree_SName" readonly value="<?php echo $SName; ?>">
</div>
        <div class="item">
	<p><strong>Signature </strong>(Sponsor):</p>
<a id="Signature_Sponsor_Agree" name="Signature_Sponsor_Agree"><img src="<?php echo '/enquiry/' . $Signature_Sponsor_Agree; ?>" width="215" height="30" alt="">
<button class="sponsoagreebtn" type="submit" id="sponsoragree" name="sponsoragree" >Sponsor Sign</button>
</div>
        <div class="item">
	<p><strong>Date: </strong>(Sponsor):</p>
	<input type="date" id="Signature_Sponsor_Agree_Date" name="Signature_Sponsor_Agree_Date" value="<?php echo $Signature_Sponsor_Agree_Date; ?>">
</div>
        <div class="item">
	<p><strong>Signed at Place: </strong>(Sponsor):</p>
	<input type="text" id="Signature_Sponsor_Agree_Place" name="Signature_Sponsor_Agree_Place" value="<?php echo $Signature_Sponsor_Agree_Place; ?>">
</div>
            <p><b><i><u><font size="4" style="font-size: 12pt" color="blue">Resident Agreement</u></i></b></font>
        <div class="item">
	<p><strong>First Name:</strong></p>
	<input type="text" id="agree_FirstName" name="agree_FirstName" readonly value="<?php echo $FirstName; ?>">
</div>
        <div class="item">
	<p><strong>Surname:</strong></p>
	<input type="text" id="agree_LastName" name="agree_LastName" readonly value="<?php echo $LastName; ?>">
</div>
        <div class="item">
	<p><strong>Signature </strong>(Resident):</p>
<a id="Signature_Resident_Agree" name="Signature_Resident_Agree"><img src="<?php echo '/enquiry/' . $Signature_Resident_Agree; ?>" width="215" height="30" alt="">
<button class="resagreebtn" type="submit" id="resagree" name="resagree" >Resident Sign</button>
</div>
        <div class="item">
	<p><strong>Date: </strong>(Resident):</p>
	<input type="date" id="Signature_Resident_Agree_Date" name="Signature_Resident_Agree_Date" value="<?php echo $Signature_Resident_Agree_Date; ?>">
</div>
        <div class="item">
	<p><strong>Signed at Place: </strong>(Resident):</p>
	<input type="text" id="Signature_Resident_Agree_Place" name="Signature_Resident_Agree_Place" value="<?php echo $Signature_Resident_Agree_Place; ?>">
</div>
        <div class="item">
<p>
Please confirm you are Over 18 Years of Age.</p>
                    <div class="select-list">
<select id="Over_18" name="Over_18" >
                      <option value="<?php echo $Over_18_ID; ?>" ><?php echo $Over_18; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` = 1 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
                            </div>
</div>
            <p><b><i><u><font size="4" style="font-size: 12pt" color="blue">JTC Authority</u></i></b></font>
        <div class="item">
<p><strong>Signature </strong>(JTC):</p>
<a id="Signature_Clr" name="Signature_Clr" readonly><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature_Clr; ?>" width="215" height="30" alt="">
</div>
        <div class="item">
<p><strong>Date </strong>(JTC):</p>
<input type="date" id="Signature_Clr_Date" name="Signature_Clr_Date" readonly value="<?php echo $EnqDate; ?>">	
</div>
        <div class="item">
<p><strong>Signed at Place: </strong>(JTC):</p>
</div>
        <div class="item">
<p> <strong>papa Treatment Centre<br>Hoedspruit </strong></p>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
</div>

<p>
</span>
    <div class="g-recaptcha" data-sitekey="6Lf9PLwbAAAAAPFrhgT0i3JlQd2uLm31YkknSi97"></div>
  	<?php if (isset($_SESSION['returnMsg'])): ?>
		<div class="msg">
			<?php 
				echo $_SESSION['returnMsg']; 
				unset($_SESSION['returnMsg']);
			?>
		</div>
	<?php endif ?>

<!-- <button class="submitbtn" type="submit" id="save" name="save" > -->
<button class="sponsoagreebtn" type="submit" id="save" name="save" >Submit Application</button>
<a class="editbtn" href="/papa/php_pages/admweb.php?edit=<?php echo $ID; ?>" target="_self">View Form</a></p>

        </form>
<a href="#" id="toTop" style="display: block;"><span id="toTopHover" style="opacity: 0;"></span> <span id="toTopHover" style="opacity: 0;"> </span></a>
        
<footer id="footer">
       <div class="column"><font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">papa Treatment Centre (Pty) Ltd</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">Registration NO.: 2016/389249/07</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">Boekenhoutskloof, Kampersrus AH</font></div>
        <div class="column"></div>
        <div class="column"><font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">Tel: +27711001639</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">info@jahara.co.za</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">www.jahara.co.za</font></div>
        <div id="meta-links">

  <div id="footer-content">© 2020-<?php echo date("Y");?> papa </a> All Rights Reserved.</div></div>
</footer>
</body>
</html>
<!-- partial -->
	<script src="js/jquery-2.1.3.min.js"></script> 
  <script  src="apply_web_js.js"></script> 
</body>
</html>
