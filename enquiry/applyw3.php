<?php 
	session_start();
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
    }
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
	ifnull(`DOB`, 'Not Supplied') as `DOB`,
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

-- Medical File ---
	(select
		`ID_No`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `ID_No`,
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
		`Chronic_Meds`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Chronic_Meds`,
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
		`Referral`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Treatment_Before`,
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
						`Ack_Code`
						from
						`papa`.`Medical`
						where
						`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Ack_Code`,
	(select
		`Ack_Code`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Ack_Code_ID`,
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
	(select
		`Signature_Clr_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Clr_Date`,
	(select
		`Signature_Clr_Place`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Clr_Place`,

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
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'No Email')) as `FullContact`

FROM `Enquiry`
where isnull(`Resident_Number`)
and ID = $ID";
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
			$ID_No = $n['ID_No'];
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
			$Chronic_Meds = $n['Chronic_Meds'];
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
			$Med_Aid_Main = $n['Med_Aid_Main'];
			$Med_Aid_Dependent = $n['Med_Aid_Dependent'];
			$Addiction_Duration = $n['Addiction_Duration'];
			$Addiction_Age = $n['Addiction_Age'];
			$Treatment_Before = $n['Treatment_Before'];
			$Addiction_Duration = $n['Addiction_Duration'];
			$MaxCleanTime = $n['MaxCleanTime'];
			$Ack_Accurate = $n['Ack_Accurate'];
			$Ack_Accurate_ID = $n['Ack_Accurate_ID'];
			$Ack_Code = $n['Ack_Code'];
			$Ack_Code_ID = $n['Ack_Code_ID'];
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
			$Signature_Clr_Date = $n['EnqDate'];
			$Signature_Clr_Place = $n['Signature_Clr_Place'];
		}

	}
?>
<!DOCTYPE html>
<html>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet">
<style>
* {
  box-sizing: border-box;
}

body {
  background-color: #f1f1f1;
}

#regForm {
  background-color: #ffffff;
  margin: 100px auto;
  font-family: Raleway;
  padding: 40px;
  width: 70%;
  min-width: 300px;
}

h1 {
  text-align: center;  
}

input {
  padding: 10px;
  width: 100%;
  font-size: 17px;
  font-family: Raleway;
  border: 1px solid #aaaaaa;
}

/* Mark input boxes that gets an error on validation: */
input.invalid {
  background-color: #ffdddd;
}

/* Hide all steps by default: */
.tab {
  display: none;
}

button {
  background-color: #04AA6D;
  color: #ffffff;
  border: none;
  padding: 10px 20px;
  font-size: 17px;
  font-family: Raleway;
  cursor: pointer;
}

button:hover {
  opacity: 0.8;
}

#prevBtn {
  background-color: #bbbbbb;
}

/* Make circles that indicate the steps of the form: */
.step {
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbbbbb;
  border: none;  
  border-radius: 50%;
  display: inline-block;
  opacity: 0.5;
}

.step.active {
  opacity: 1;
}

/* Mark the steps that are finished and valid: */
.step.finish {
  background-color: #04AA6D;
}
</style>
<body>

<form id="regForm" action="/action_page.php">
  <h1>Welcome <?php echo $SName ?>, please complete.</h1>
  <!-- One "tab" for each step in the form: -->
  <div class="tab">Patient Information:
	<label for="ID_Res_ID"><strong>Patient File Number:</strong></label>
	<input type="text" id="ID_Res_ID" name="ID_Res_ID" readonly value="<?php echo $ID_Res_ID; ?>">
	<label for="FirstName"><strong>First Name:</strong></label>
	<input type="text" id="FirstName" name="FirstName" value="<?php echo $FirstName; ?>">
	<label for="LastName"><strong>Last Name:</strong></label>
	<input type="text" id="LastName" name="LastName" required value="<?php echo $LastName; ?>">
	<label for="ID_No"><strong>SA ID / Passport No:</strong></label>
	<input type="text" id="ID_No" name="ID_No" value="<?php echo $ID_No; ?>">
	<label for="Gender"><strong>Gender:</strong></label>
		<select id="Gender" name="Gender" >
			<option value="<?php echo $Gender_ID; ?>" ><?php echo $Gender; ?></option> 
		<?php
		$sql="select ID, Gender from YNU where ID < 4 order by Gender;";
		$result = dbQuery($sql);
			while ($row = dbFetchAssoc($result)) {
			echo ("<option value=\"{$row['Gender']}\" " . ($amenu == $row['Gender'] ? " selected" : "") . ">{$row['Gender']}</option>");
		}
		?>
	</select>	
	<label for="Age"><strong>Age:</strong></label>
	<input type="number" id="Age" name="Age" min="18" max="100" step="1" value="<?php echo $Age; ?>">
	<label for="Marital"><strong>Marital Status:</strong></label>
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
	<label for="Children"><strong>Children:</strong></label>
	<input type="number" id="Children" name="Children" min="0" max="10" step="1" value="<?php echo $Children; ?>">
	<label for="Drug_of_Choice_1"><strong>Primary Drug of Choice</strong><i>(Select:)</i></label>
	<select id="Drug_of_Choice_1" name="Drug_of_Choice_1" >
		<option value="<?php echo $Drug_of_Choice_1_ID; ?>" ><?php echo $Drug_of_Choice_1; ?></option> 
		<?php
		$sql="SELECT `ID`, `Drug` FROM papa.Drug_of_Choice order by `Drug` asc ;";
		$result = dbQuery($sql);
			while ($row = dbFetchAssoc($result)) {
			echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Drug']}</option>");
		}
		?>
		</select>
	<label for="Drug_of_Choice_2"><strong>Secondary Drug of Choice</strong><i>(Select:)</i></label>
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
	<label for="Other_Addictions"><strong>Other Addictions:</strong></label>
<textarea id="Other_Addictions" name="Other_Addictions" value=""><?php echo $Other_Addictions; ?></textarea>
	<label for="Addiction_Duration"><strong>How many years have you been using substances? <strong>
	<input type="number" id="Addiction_Duration" name="Addiction_Duration" min="1" max="100" step="1" value="<?php echo $Addiction_Duration; ?>">
	<label for="Addiction_Age"><strong>From What Age? <strong></label>
	<input type="number" id="Addiction_Age" name="Addiction_Age" min="1" max="100" step="1" value="<?php echo $Addiction_Age; ?>">
	<label for="MaxCleanTime"><strong>The Longest you have stayed clean outside a Facility? <strong></label>
	<input type="number" id="MaxCleanTime" name="MaxCleanTime" min="1" max="100" step="1" value="<?php echo $MaxCleanTime; ?>">
  </div>
  <div class="tab">Psychiatric:
            <label for="Previous"><strong>Previous Psychiatric Treatment / Diagnosis: <strong></label>
            <textarea id="Previous" name="Previous" value=""><?php echo $Previous; ?>
		</textarea>
            <label for="Previous_Doctor"><strong>Previous Doctor: <strong></label>
            <input type="text" id="Previous_Doctor" name="Previous_Doctor" value="<?php echo $Previous_Doctor; ?>">
            <label for="Previous_Date"><strong>Previous Date: <strong></label>
            <input type="date" id="Previous_Date" name="Previous_Date" value="<?php echo $Previous_Date; ?>">
            <label for="PsychEval"><strong>Current Psychiatric Treatment: <strong></label>
            <textarea id="PsychEval" name="PsychEval" value=""><?php echo $PsychEval; ?>
		</textarea>
		<label for="Medication"><strong>Current Medication: <strong></label>
		<textarea id="Medication" name="Medication" value=""><?php echo $Medication; ?>
		</textarea>
  </div>
  <div class="tab">Medical:
	<label for="Allergies"><strong>Allergies: <strong></label>
	<textarea id="Allergies" name="Allergies" value=""><?php echo $Allergies; ?></textarea>
	<label for="Eating_Desc"><strong>Food Allergies: <strong></label>
	<textarea id="Eating_Desc" name="Eating_Desc" value=""><?php echo $Eating_Desc; ?>
	</textarea>
	<label for="Chronic_Meds"><strong>Chronic Medication: <strong></label>
	<textarea id="Chronic_Conditions" name="Chronic_Conditions" value=""><?php echo $Chronic_Conditions; ?>
	</textarea>
	<label for="Meds_72_Hrs"><strong>Any Medication in the past 72 Hours: </strong></label>
	<textarea id="Meds_72_Hrs" name="Meds_72_Hrs" value=""><?php echo $Meds_72_Hrs; ?>
	</textarea>
	<label for="Hospital_12_Months"><strong>Hospital Admission in the past 24 Months: <strong></label>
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
	<label for="Hospital_12_Months_Notes"><strong>Details (if yes): <strong></label>
	<textarea id="Hospital_12_Months_Notes" name="Hospital_12_Months_Notes" value=""><?php echo $Hospital_12_Months_Notes; ?>
	</textarea>
		<label for="Reoccurring"><strong>Reoccurring Pain / Migraines: <strong></label>
	</textarea>
	<textarea id="Reoccurring" name="Reoccurring" value=""><?php echo $Reoccurring; ?>
	</textarea>
	<label for="Siezures_24_Months"><strong>Siezures in the past 24 Months: <strong></label>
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
	<label for="Siezures_No"><strong>How Many: <strong></label>
	<input type="number" id="Siezures_No" name="Siezures_No" min="1" max="100" step="1" value="<?php echo $Siezures_No; ?>">
	<label for="Siezures_Date"><strong>Date of Last Siezure: <strong></label>
	<input type="date" id="Siezures_Date" name="Siezures_Date" value="<?php echo $Siezures_Date; ?>">
	<label for="Disability"><strong>Any Physical Disabilities: <strong>
	<textarea id="Disability" name="Disability" value=""><?php echo $Disability; ?>
	</textarea>
	<label for="Med_Aid_Desc"><strong>Medical Aid Provider: <strong>
	<input type="text" id="Med_Aid_Desc" name="Med_Aid_Desc" value="<?php echo $Med_Aid_Desc; ?>">
	<label for="Med_Aid_No"><strong>Medical Aid Number: <strong>
	<input type="text" id="Med_Aid_No" name="Med_Aid_No" value="<?php echo $Med_Aid_No; ?>">
	<label for="Med_Aid_Main"><strong>Medical Aid Member: <strong>
	<input type="text" id="Med_Aid_Main" name="Med_Aid_Main" value="<?php echo $Med_Aid_Main; ?>">
	<label for="Med_Aid_Dependent"><strong>Dependent: <strong></label>
	<input type="number" id="Med_Aid_Dependent" name="Med_Aid_Dependent" min="1" max="100" step="1" value="<?php echo $Med_Aid_Dependent; ?>">
  </div>
  <div class="tab">Contact Information:
            <label><b><i><u><font size="4" style="font-size: 12pt" color="blue">Sponsor</u></i></b></font>
	<label for="SName"><strong>Name:</strong></label>
	<input type="text" id="SName" name="SName" value="<?php echo $SName; ?>">
        <label for="SRelation"><strong>Relation:</strong></label>
	<input type="text" id="SRelation" name="SRelation" value="<?php echo $SRelation; ?>">
	<label for="KinEmail"><strong>EMail:</strong></label>
	<input type="text" id="KinEmail" name="KinEmail" value="<?php echo $KinEmail; ?>">
	<label for="KinMobile"><strong>Mobile Number:</strong></label>
	<input type="text" id="KinMobile" name="KinMobile" value="<?php echo $KinMobile; ?>">
	<label for="KinNumber"><strong>Alternate Number:</strong></label>
	<input type="text" id="KinNumber" name="KinNumber" value="<?php echo $KinNumber; ?>">

       <label><b><i><u><font size="4" style="font-size: 12pt" color="blue">Next of Kin</u></i></b></font>
	<label for="KinName"><strong>Name:</strong></label>
	<input type="text" id="KinName" name="KinName" value="<?php echo $KinName; ?>">
	<label for="KinRelation"><strong>Relation:</strong></label>
	<input type="text" id="KinRelation" name="KinRelation" value="<?php echo $KinRelation; ?>">
	<label for="KinEmail"><strong>EMail:</strong></label>
	<input type="text" id="KinEmail" name="KinEmail" value="<?php echo $KinEmail; ?>">
	<label for="KinMobile"><strong>Mobile Number:</strong></label>
	<input type="text" id="KinMobile" name="KinMobile" value="<?php echo $KinMobile; ?>">
	<label for="KinNumber"><strong>Alternate Number:</strong></label>
	<input type="text" id="KinNumber" name="KinNumber" value="<?php echo $KinNumber; ?>">
	
            <label><b><i><u><font size="4" style="font-size: 12pt" color="blue">Primary Contact<br></b></u></font><font size="2" style="font-size: 10pt" color="blue">(if different to Sponsor above)</i></font></label>
	<label for="CallName"><strong>Name:</strong></label>
	<input type="text" id="CallName" name="CallName" value="<?php echo $CallName; ?>">
	<label for="CallRelation"><strong>Relation:</strong></label>
	<input type="text" id="CallRelation" name="CallRelation" value="<?php echo $CallRelation; ?>">
	<label for="CallEmail"><strong>EMail:</strong></label>
	<input type="text" id="CallEmail" name="CallEmail" value="<?php echo $CallEmail; ?>">
	<td><label for="CallMobile"><strong>Mobile Number:</strong></label>
	<input type="text" id="CallMobile" name="CallMobile" value="<?php echo $CallMobile; ?>">
	<label for="CallNumber"><strong>Alternate Number:</strong></label>
	<input type="text" id="CallNumber" name="CallNumber" value="<?php echo $CallNumber; ?>">
  </div>
  <div class="tab">Confirmation:
<label for="Ack_Accurate"><i>I, the Resident, acknowledge that all information provided above is accurate to the best of my knowledge and understand that I am required to be entirely honest with the Centre, to ensure my safety, specifically acknowledging that my addiction has potentially compromised my medical health and fitness. </i></label>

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
<label for="Ack_Code"><i>I, the Resident, agree and commit to completing the treatment process, to abiding by the Code-Of-Conduct of the Centre and to giving my full cooperation to the treatment staff. I acknowledge that should I become aggressive or break any of the conditions of the Code-Of-Conduct that I will be subjected to disciplinary action, which could include the involvement of the police, dependent on the severity of my transgression. </i></label>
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
	<label for="Signature_Res"><strong>Signature </strong><i>(Resident): </i></label>
<p id="Signature_Res" name="Signature_Res" readonly><img src="<?php echo '/enquiry/' . $Signature_Res; ?>" width="215" height="30" alt="">
<button class="residentbtn" type="submit" id="resident" name="resident" >Resident Sign</button>

<label for="Signature_Res_Date"><strong>Date: </strong><i>(Resident): </i></label>
	<input type="date" id="Signature_Res_Date" name="Signature_Res_Date" value="<?php echo $Signature_Res_Date; ?>">
	<td><label for="Signature_Witness"><strong>Signature </strong><i>(Witness): </i></label>
<p id="Signature_Witness" name="Signature_Witness" readonly><img src="<?php echo '/enquiry/' . $Signature_Witness; ?>" width="215" height="30" alt="">
<button class="witnessbtn" type="submit" id="witness" name="witness" >Witness Sign</button>

	<label for="Signature_Witness_Date"><strong>Date: </strong><i>(Witness): </i></label>
	<input type="date" id="Signature_Witness_Date" name="Signature_Witness_Date" value="<?php echo $Signature_Witness_Date; ?>">
<label for="Ack_Cost"><i>I, the Sponsor, have read and understood the fee structure as outlined in the welcome letter of ZAR 20,000.00 per month (including VAT) for a minimum period of 6 months and commit to covering any and all medical and tuckshop expenses incurred by the resident during their treatment.  </i></label>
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
<label for="Ack_Indemnity"><i>I, the Sponsor, have read, understood and agreed to the terms outlined within the indemnity form and indemnify the Centre, it’s staff and shareholders against any claim whatsoever that may arise during the treatment process. </i></label>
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
	<label for="Signature_Sponsor"><strong>Signature </strong><i>(Sponsor): </i></label>
<a id="Signature_Sponsor" name="Signature_Sponsor" readonly><img src="<?php echo '/enquiry/' . $Signature_Sponsor; ?>" width="215" height="30" alt="">
<button class="sponsorbtn" type="submit" id="sponsor" name="sponsor" >Sponsor Sign</button>
	<label for="Signature_Sponsor_Date"><strong>Date: </strong><i>(Sponsor): </i></label>
	<input type="date" id="Signature_Sponsor_Date" name="Signature_Sponsor_Date" value="<?php echo $Signature_Sponsor_Date; ?>">
	<label for="Signature_Sponsor_Place"><strong>Signed at Place: </strong><i>(Sponsor): </i></label>
	<input type="text" id="Signature_Sponsor_Place" name="Signature_Sponsor_Place" value="<?php echo $Signature_Sponsor_Place; ?>">
	<label for="Signature_Witness_2"><strong>Signature </strong><i>(Witness): </i></label>
	<a id="Signature_Witness_2" name="Signature_Witness_2" readonly><img src="<?php echo '/enquiry/' . $Signature_Witness_2; ?>" width="215" height="30" alt="">
<button class="witness2btn" type="submit" id="witness2" name="witness2" >Witness Sign</button>
	<label for="Signature_Witness_Date_2"><strong>Date </strong><i>(Witness): </i></label>
<input type="date" id="Signature_Witness_Date_2" name="Signature_Witness_Date_2" value="<?php echo $Signature_Witness_Date_2; ?>">
<label for="Signature_Witness_Place"><strong>Signed at Place </strong><i>(Witness): </i></label>
<input type="text" id="Signature_Witness_Place" name="Signature_Witness_Place" value="<?php echo $Signature_Witness_Place; ?>">
<label for="Signature_Clr"><strong>Signature </strong><i>(JTC): </i></label>
<a id="Signature_Clr" name="Signature_Clr" readonly><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature_Clr; ?>" width="215" height="30" alt="">
<label for="Signature_Clr_Date"><strong>Date </strong><i>(JTC): </i></label>
<input type="date" id="Signature_Clr_Date" name="Signature_Clr_Date" readonly value="<?php echo $Signature_Clr_Date; ?>">	
<label for="Signature_Sponsor_Place"><strong>Signed at Place: </strong><i>(JTC): </i></label>
<label> <strong>papa Treatment Centre<br>Hoedspruit </strong></label>


	
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
  </div>
  <div style="overflow:auto;">
    <div style="float:right;">
      <button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
      <button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
    </div>
  </div>
  <!-- Circles which indicates the steps of the form: -->
  <div style="text-align:center;margin-top:40px;">
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
  </div>
</form>

<script>
var currentTab = 0; // Current tab is set to be the first tab (0)
showTab(currentTab); // Display the current tab

function showTab(n) {
  // This function will display the specified tab of the form...
  var x = document.getElementsByClassName("tab");
  x[n].style.display = "block";
  //... and fix the Previous/Next buttons:
  if (n == 0) {
    document.getElementById("prevBtn").style.display = "none";
  } else {
    document.getElementById("prevBtn").style.display = "inline";
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn").innerHTML = "Submit";
  } else {
    document.getElementById("nextBtn").innerHTML = "Next";
  }
  //... and run a function that will display the correct step indicator:
  fixStepIndicator(n)
}

function nextPrev(n) {
  // This function will figure out which tab to display
  var x = document.getElementsByClassName("tab");
  // Exit the function if any field in the current tab is invalid:
  if (n == 1 && !validateForm()) return false;
  // Hide the current tab:
  x[currentTab].style.display = "none";
  // Increase or decrease the current tab by 1:
  currentTab = currentTab + n;
  // if you have reached the end of the form...
  if (currentTab >= x.length) {
    // ... the form gets submitted:
    document.getElementById("regForm").submit();
    return false;
  }
  // Otherwise, display the correct tab:
  showTab(currentTab);
}

function validateForm() {
  // This function deals with validation of the form fields
  var x, y, i, valid = true;
  x = document.getElementsByClassName("tab");
  y = x[currentTab].getElementsByTagName("input");
  // A loop that checks every input field in the current tab:
  for (i = 0; i < y.length; i++) {
    // If a field is empty...
    if (y[i].value == "") {
      // add an "invalid" class to the field:
      y[i].className += " invalid";
      // and set the current valid status to false
      valid = false;
    }
  }
  // If the valid status is true, mark the step as finished and valid:
  if (valid) {
    document.getElementsByClassName("step")[currentTab].className += " finish";
  }
  return valid; // return the valid status
}

function fixStepIndicator(n) {
  // This function removes the "active" class of all steps...
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  //... and adds the "active" class on the current step:
  x[n].className += " active";
}
</script>

</body>
</html>

