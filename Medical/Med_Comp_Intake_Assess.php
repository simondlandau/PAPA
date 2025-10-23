<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include("../papa/mysqli_connect.php");
$operator=$_SESSION["id"];
$thisname=$_SESSION["username"];

	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$update = true;
	}else{
		$ID = $_POST['txtid'];
		$update = false;
	}		

$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

$sql="SELECT CFName, CLName, SW_Reg_No, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$SW_Reg_No = $n['SW_Reg_No'];
			$Signature = $n['Signature'];
			$Note_Signature = $n['Signature'];

if ($update == true) { 	
		$sql="SELECT 
		`Medical_ID`,
		`Assess_Date` as `Assess_Date`,
		`Res_ID`,
		`Enq_ID`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `ID_Res_ID`,
    (select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Medical_Intake_Assess`.`Res_ID`) as `FirstName`,
    (select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Medical_Intake_Assess`.`Res_ID`) as `LastName`,
    date_format((select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Medical_Intake_Assess`.`Res_ID`), '%d-%m-%Y') as `A_Date`,
    (select
		`ID_No`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`) as `ID_No`,
    (select
		`DOB`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`) as `DOB`,
	(select
		`Age`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Age`,
	(select
		`Male_Female`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Gender`,
	(select
		`Marital`
	from
		`YNU`
	where
		`YNU`.`ID` = 
			(select
				`Marital`
			from
				`Enquiry`
			where
				`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`)) as `Marital`,
	(select
		`ID`
	from
		`YNU`
	where
		`YNU`.`ID` = 
			(select
				`Marital`
			from
				`Enquiry`
			where
				`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`)) as `Marital_ID`,
	ifnull((select
		`Children`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`), 'No Information') as `Children`,
	(select
		`Dependents_Desc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Dependents_Desc`,
    ifnull((select
		`Country`
	from
		`Country`
	where
		`Country`.`Country_ID` = 
			(select
				`Country`
			from
				`Enquiry`
			where
				`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`)), 'Unknown') as `Country`,
	ifnull((select
		`Country`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`), '24') as `Country_ID`,
    ifnull((select
		`Region`
	from
		`Region`
	where
		`Region`.`Region_ID` = 
			(select
				`Area`
			from
				`Enquiry`
			where
				`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`)), 'Unknown') as `Region`,
	ifnull((select
		`Area`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`), '63') as `Region_ID`,
    ifnull((select
		`Town`
	from
		`Town`
	where
		`Town`.`ID` = 
			(select
				`Town`
			from
				`Enquiry`
			where
				`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`)), 'Unknown') as `Town`,
	ifnull((select
		`Town`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`), '197') as `Town_ID`,
	(select
		`EmployedDesc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Employed_Desc`,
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
									`Medical_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`)) as `Drug_of_Choice_1`,
	(select
		`ID`
	from
		`papa`.`Drug_of_Choice`
	where
		`Drug_of_Choice`.`ID` = (select
									`Drug_of_Choice_1`
								from
									`papa`.`Medical`
								where
									`Medical_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`)) as `Drug_of_Choice_1_ID`,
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
									`Medical_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`)) as `Drug_of_Choice_2`,
	(select
		`ID`
	from
		`papa`.`Drug_of_Choice`
	where
		`Drug_of_Choice`.`ID` = (select
									`Drug_of_Choice_2`
								from
									`papa`.`Medical`
								where
									`Medical_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`)) as `Drug_of_Choice_2_ID`,
	(select
		`Other_Addictions`
			from
		`papa`.`Medical`
			where
		`Medical_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`) as `Other_Addictions`,
    `Current_Medical_Cond`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Eyes`) as `History_Eyes`,
    `History_Eyes` as `History_Eyes_ID`,
	`History_Eyes_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Ears`) as `History_Ears`,
	`History_Ears` as `History_Ears_ID`,
	`History_Ears_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Nose`) as `History_Nose`,
    `History_Nose` as `History_Nose_ID`,
	`History_Nose_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Heart`) as `History_Heart`,
    `History_Heart` as `History_Heart_ID`,
	`History_Heart_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Blood`) as `History_Blood`,
    `History_Blood` as `History_Blood_ID`,
	`History_Blood_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Resp`) as `History_Resp`,
    `History_Resp` as `History_Resp_ID`,
	`History_Resp_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Digestive`) as `History_Digestive`,
    `History_Digestive` as `History_Digestive_ID`,
	`History_Digestive_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Kidney`) as `History_Kidney`,
    `History_Kidney` as `History_Kidney_ID`,
	`History_Kidney_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Neuro`) as `History_Neuro`,
    `History_Neuro` as `History_Neuro_ID`,
	`History_Neuro_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Endo`) as `History_Endo`,
    `History_Endo` as `History_Endo_ID`,
	`History_Endo_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Skin`) as `History_Skin`,
    `History_Skin` as `History_Skin_ID`,
	`History_Skin_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Muscle`) as `History_Muscle`,
    `History_Muscle` as `History_Muscle_ID`,
	`History_Muscle_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Mental`) as `History_Mental`,
    `History_Mental` as `History_Mental_ID`,
	`History_Mental_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Phobia`) as `History_Phobia`,
    `History_Phobia` as `History_Phobia_ID`,
	`History_Phobia_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Tropical`) as `History_Tropical`,
    `History_Tropical` as `History_Tropical_ID`,
	`History_Tropical_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Growths`) as `History_Growths`,
    `History_Growths` as `History_Growths_ID`,
	`History_Growths_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Sleep`) as `History_Sleep`,
    `History_Sleep` as `History_Sleep_ID`,
	`History_Sleep_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Allergy`) as `History_Allergy`,
    `History_Allergy` as `History_Allergy_ID`,
	`History_Allergy_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Medication`) as `History_Medication`,
    `History_Medication` as `History_Medication_ID`,
	`History_Medication_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Pregnant`) as `History_Pregnant`,
    `History_Pregnant` as `History_Pregnant_ID`,
	`History_Pregnant_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Exercise`) as `History_Exercise`,
    `History_Exercise` as `History_Exercise_ID`,
	`History_Exercise_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `History_Surgery`) as `History_Surgery`,
    `History_Surgery` as `History_Surgery_ID`,
	`History_Surgery_Desc`,
	`Mood_Feel`,
    `Mood_Anxiety`,
    `Mood_Suicidal`,
    `Mood_Suicidal_Attempt`,
    `Mood_Cutting`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Family_Heart`) as `Family_Heart`,
	`Family_Heart` as `Family_Heart_ID`,
	`Family_Heart_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Family_Seizure`) as `Family_Seizure`,
	`Family_Seizure` as `Family_Seizure_ID`,
	`Family_Seizure_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Family_Eye`) as `Family_Eye`,
	`Family_Eye` as `Family_Eye_ID`,
	`Family_Eye_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Family_Diabetes`) as `Family_Diabetes`,
	`Family_Diabetes` as `Family_Diabetes_ID`,
	`Family_Diabetes_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Family_Cancer`) as `Family_Cancer`,
	`Family_Cancer` as `Family_Cancer_ID`,
	`Family_Cancer_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Family_Asthma`) as `Family_Asthma`,
	`Family_Asthma` as `Family_Asthma_ID`,
	`Family_Asthma_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Family_Hereditary`) as `Family_Hereditary`,
	`Family_Hereditary` as `Family_Hereditary_ID`,
	`Family_Hereditary_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Family_Psychiatric`) as `Family_Psychiatric`,
	`Family_Psychiatric` as `Family_Psychiatric_ID`,
	`Family_Psychiatric_Desc`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Family_Addiction`) as `Family_Addiction`,
	`Family_Addiction` as `Family_Addiction_ID`,
	`Family_Addiction_Desc`,
	`Physical_Height`,
	`Physical_Weight`,
	`Physical_BMI`,
	`Physical_BP`,
	`Physical_P_bpm`,
	`Physical_Resp`,
	`Physical_HGT`,
	`Physical_Temp`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = 
		(select
			`Meds_Check`
		from
			`Medical_Weekly_Assess`
		where
			`Medical_Weekly_Assess`.`Medical_ID` = `Medical_Intake_Assess`.`Medical_ID`)) as `Meds_Check`,
    (select
		`ID`
	from
		`YNU`
	where
		`YNU`.`ID` = 
		(select
			`Meds_Check`
		from
			`Medical_Weekly_Assess`
		where
			`Medical_Weekly_Assess`.`Medical_ID` = `Medical_Intake_Assess`.`Medical_ID`)) as `Meds_Check_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Appearance`) as `Physical_Appearance`,
	`Physical_Appearance` as `Physical_Appearance_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Eye_External`) as `Physical_Eye_External`,
	`Physical_Eye_External` as `Physical_Eye_External_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Ear_Mastoid`) as `Physical_Ear_Mastoid`,
	`Physical_Ear_Mastoid` as `Physical_Ear_Mastoid_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Mouth`) as `Physical_Mouth`,
	`Physical_Mouth` as `Physical_Mouth_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_UR_Tract`) as `Physical_UR_Tract`,
	`Physical_UR_Tract` as `Physical_UR_Tract_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_LR_Tract`) as `Physical_LR_Tract`,
	`Physical_LR_Tract` as `Physical_LR_Tract_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Heart_Sound`) as `Physical_Heart_Sound`,
	`Physical_Heart_Sound` as `Physical_Heart_Sound_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Chest`) as `Physical_Chest`,
	`Physical_Chest` as `Physical_Chest_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Vascular`) as `Physical_Vascular`,
	`Physical_Vascular` as `Physical_Vascular_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Abdomen`) as `Physical_Abdomen`,
	`Physical_Abdomen` as `Physical_Abdomen_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Limbs`) as `Physical_Limbs`,
	`Physical_Limbs` as `Physical_Limbs_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Back`) as `Physical_Back`,
	`Physical_Back` as `Physical_Back_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Skin`) as `Physical_Skin`,
	`Physical_Skin` as `Physical_Skin_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Neuro`) as `Physical_Neuro`,
	`Physical_Neuro` as `Physical_Neuro_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Physical_Thyroid`) as `Physical_Thyroid`,
	`Physical_Thyroid` as `Physical_Thyroid_ID`,
	`Substance_Alcohol`,
	`Substance_Cigarettes`,
	`Substance_72_Hours`,
	`Substance_Lifetime`,
	`Substance_Duration`,
	`Substance_Previous`,
	`Substance_Sleeping`,
    `Psych_Diagnosed`,
    `Psych_Treated`,
    `Psych_Prescribed`,
    `Psych_Suffered`,
    `Infect_HIV_Tested`,
    `Infect_High_Risk`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Infect_HIV_Require_Test`) as `Infect_HIV_Require_Test`,
    `Infect_HIV_Require_Test` as `Infect_HIV_Require_Test_ID`,
    `Infect_TB_Previous`,
    `Infect_TB_Exposed`,
    `Infect_Hep_Previous`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Infect_Hep_Require_Test`) as `Infect_Hep_Require_Test`,
    `Infect_Hep_Require_Test` as `Infect_Hep_Require_Test_ID`,
    `Infect_STD_Previous`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Infect_STD_Require_Test`) as `Infect_STD_Require_Test`,
    `Infect_STD_Require_Test` as `Infect_STD_Require_Test_ID`,
-- Removed as unecessary 20211001
--    `Urine_Leuco`,
--    `Urine_Nitrate`,
--    `Urine_Uro`,
--    `Urine_Prot`,
--    `Urine_Gluc`,
--    `Urine_Bili`,
--    `Urine_Ket`,
--    `Urine_Blood`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Urine_Menst`) as `Urine_Menst`,
	`Urine_Menst` as `Urine_Menst_ID`,
	`Notes`,
-- Insert Medical Aid details 2021001
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = 
			(select
				`MedAid`
			from
				`Enquiry`
			where
				`Enquiry`.`Resident_Number` =  `Medical_Intake_Assess`.`Res_ID`)) as `MedAid`,
    (select
		`ID`
	from
		`YNU`
	where
		`YNU`.`ID` = 
			(select
				`MedAid`
			from
				`Enquiry`
			where
				`Enquiry`.`Resident_Number` =  `Medical_Intake_Assess`.`Res_ID`)) as `MedAid_ID`,
	(select
		`Med_Aid_No`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` =  `Medical_Intake_Assess`.`Enq_ID`) as `Med_Aid_No`,
	(select
		`MedAidDesc`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` =  `Medical_Intake_Assess`.`Enq_ID`) as `MedAidDesc`,
	(select
		`Med_Aid_Main`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` =  `Medical_Intake_Assess`.`Enq_ID`) as `Med_Aid_Main`,
	(select
		`Med_Aid_Dependent`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` =  `Medical_Intake_Assess`.`Enq_ID`) as `Med_Aid_Dependent`,
	(select
		`In_Date`
	from
		`Medication_Intake`
	where
		`Medication_Intake`.`Res_ID` = $ID) as `In_Date`,
	(select
		`Med_Name`
	from
		`Medication_Intake`
	where
		`Medication_Intake`.`Res_ID` = $ID) as `Med_Name`,
	(select
		`Med_Desc`
	from
		`Medication_Intake`
	where
		`Medication_Intake`.`Res_ID` = $ID) as `Med_Desc`,
	(select
		`Med_Qty`
	from
		`Medication_Intake`
	where
		`Medication_Intake`.`Res_ID` = $ID) as `Med_Qty`,
	if((select
		`Res_Signature`
	from
		`Medication_Intake`
	where
		`Medication_Intake`.`Res_ID` = $ID) is null
        or
        (select
		`Res_Signature`
	from
		`Medication_Intake`
	where
		`Medication_Intake`.`Res_ID` = $ID) = '', 'Signatures/unsigned.png',
        (select
		`Res_Signature`
	from
		`Medication_Intake`
	where
		`Medication_Intake`.`Res_ID` = $ID)) as `Res_Signature`

	from
		`papa`.`Medical_Intake_Assess`
	where
		`Res_ID` = $ID;";
		
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$Medical_ID = $n['Medical_ID'];
			$Assess_Date = $n['Assess_Date'];
			$Res_ID = $n['Res_ID'];
			$Enq_ID = $n['Enq_ID'];			
			$ID_Res_ID = $n['ID_Res_ID'];
			$FirstName = $n['FirstName'];			
			$LastName = $n['LastName'];			
			$A_Date = $n['A_Date'];
			$ID_No = $n['ID_No'];			
			$DOB = $n['DOB'];			
			$Age = $n['Age'];			
			$Gender = $n['Gender'];			
			$Marital = $n['Marital'];			
			$Marital_ID = $n['Marital_ID'];			
			$Children = $n['Children'];			
			$Dependents_Desc = $n['Dependents_Desc'];			
			$Country = $n['Country'];			
			$Country_ID = $n['Country_ID'];			
			$Region = $n['Region'];			
			$Region_ID = $n['Region_ID'];			
			$Town = $n['Town'];			
			$Town_ID = $n['Town_ID'];			
			$Employed_Desc = $n['Employed_Desc'];			
			$Drug_of_Choice_1 = $n['Drug_of_Choice_1'];			
			$Drug_of_Choice_1_ID = $n['Drug_of_Choice_1_ID'];			
			$Drug_of_Choice_2 = $n['Drug_of_Choice_2'];			
			$Drug_of_Choice_2_ID = $n['Drug_of_Choice_2_ID'];			
			$Other_Addictions = $n['Other_Addictions'];
			$Current_Medical_Cond = $n['Current_Medical_Cond'];			
			$History_Eyes = $n['History_Eyes'];			
			$History_Eyes_ID = $n['History_Eyes_ID'];			
			$History_Eyes_Desc = $n['History_Eyes_Desc'];			
			$History_Ears = $n['History_Ears'];			
			$History_Ears_ID = $n['History_Ears_ID'];			
			$History_Ears_Desc = $n['History_Ears_Desc'];			
			$History_Nose = $n['History_Nose'];			
			$History_Nose_ID = $n['History_Nose_ID'];			
			$History_Nose_Desc = $n['History_Nose_Desc'];			
			$History_Heart = $n['History_Heart'];			
			$History_Heart_ID = $n['History_Heart_ID'];			
			$History_Heart_Desc = $n['History_Heart_Desc'];			
			$History_Blood = $n['History_Blood'];			
			$History_Blood_ID = $n['History_Blood_ID'];			
			$History_Blood_Desc = $n['History_Blood_Desc'];			
			$History_Resp = $n['History_Resp'];			
			$History_Resp_ID = $n['History_Resp_ID'];			
			$History_Resp_Desc = $n['History_Resp_Desc'];			
			$History_Digestive = $n['History_Digestive'];			
			$History_Digestive_ID = $n['History_Digestive_ID'];			
			$History_Digestive_Desc = $n['History_Digestive_Desc'];			
			$History_Kidney = $n['History_Kidney'];			
			$History_Kidney_ID = $n['History_Kidney_ID'];			
			$History_Kidney_Desc = $n['History_Kidney_Desc'];			
			$History_Neuro = $n['History_Neuro'];			
			$History_Neuro_ID = $n['History_Neuro_ID'];			
			$History_Neuro_Desc = $n['History_Neuro_Desc'];			
			$History_Endo = $n['History_Endo'];			
			$History_Endo_ID = $n['History_Endo_ID'];			
			$History_Endo_Desc = $n['History_Endo_Desc'];			
			$History_Skin = $n['History_Skin'];			
			$History_Skin_ID = $n['History_Skin_ID'];			
			$History_Skin_Desc = $n['History_Skin_Desc'];			
			$History_Muscle = $n['History_Muscle'];			
			$History_Muscle_ID = $n['History_Muscle_ID'];			
			$History_Muscle_Desc = $n['History_Muscle_Desc'];			
			$History_Mental = $n['History_Mental'];			
			$History_Mental_ID = $n['History_Mental_ID'];			
			$History_Mental_Desc = $n['History_Mental_Desc'];			
			$History_Phobia = $n['History_Phobia'];			
			$History_Phobia_ID = $n['History_Phobia_ID'];			
			$History_Phobia_Desc = $n['History_Phobia_Desc'];			
			$History_Tropical = $n['History_Tropical'];			
			$History_Tropical_ID = $n['History_Tropical_ID'];			
			$History_Tropical_Desc = $n['History_Tropical_Desc'];			
			$History_Growths = $n['History_Growths'];			
			$History_Growths_ID = $n['History_Growths_ID'];			
			$History_Growths_Desc = $n['History_Growths_Desc'];			
			$History_Sleep = $n['History_Sleep'];			
			$History_Sleep_ID = $n['History_Sleep_ID'];			
			$History_Sleep_Desc = $n['History_Sleep_Desc'];			
			$History_Allergy = $n['History_Allergy'];			
			$History_Allergy_ID = $n['History_Allergy_ID'];			
			$History_Allergy_Desc = $n['History_Allergy_Desc'];			
			$History_Medication = $n['History_Medication'];			
			$History_Medication_ID = $n['History_Medication_ID'];			
			$History_Medication_Desc = $n['History_Medication_Desc'];			
			$History_Pregnant = $n['History_Pregnant'];			
			$History_Pregnant_ID = $n['History_Pregnant_ID'];			
			$History_Pregnant_Desc = $n['History_Pregnant_Desc'];			
			$History_Exercise = $n['History_Exercise'];			
			$History_Exercise_ID = $n['History_Exercise_ID'];			
			$History_Exercise_Desc = $n['History_Exercise_Desc'];			
			$History_Surgery = $n['History_Surgery'];			
			$History_Surgery_ID = $n['History_Surgery_ID'];			
			$History_Surgery_Desc = $n['History_Surgery_Desc'];			
			$Mood_Feel = $n['Mood_Feel'];			
			$Mood_Anxiety = $n['Mood_Anxiety'];			
			$Mood_Suicidal = $n['Mood_Suicidal'];			
			$Mood_Suicidal_Attempt = $n['Mood_Suicidal_Attempt'];			
			$Mood_Cutting = $n['Mood_Cutting'];			
			$Family_Heart = $n['Family_Heart'];			
			$Family_Heart_ID = $n['Family_Heart_ID'];			
			$Family_Heart_Desc = $n['Family_Heart_Desc'];			
			$Family_Seizure = $n['Family_Seizure'];			
			$Family_Seizure_ID = $n['Family_Seizure_ID'];			
			$Family_Seizure_Desc = $n['Family_Seizure_Desc'];			
			$Family_Eye = $n['Family_Eye'];			
			$Family_Eye_ID = $n['Family_Eye_ID'];			
			$Family_Eye_Desc = $n['Family_Eye_Desc'];			
			$Family_Diabetes = $n['Family_Diabetes'];			
			$Family_Diabetes_ID = $n['Family_Diabetes_ID'];			
			$Family_Diabetes_Desc = $n['Family_Diabetes_Desc'];			
			$Family_Cancer = $n['Family_Cancer'];			
			$Family_Cancer_ID = $n['Family_Cancer_ID'];			
			$Family_Cancer_Desc = $n['Family_Cancer_Desc'];			
			$Family_Asthma = $n['Family_Asthma'];			
			$Family_Asthma_ID = $n['Family_Asthma_ID'];			
			$Family_Asthma_Desc = $n['Family_Asthma_Desc'];			
			$Family_Hereditary = $n['Family_Hereditary'];			
			$Family_Hereditary_ID = $n['Family_Hereditary_ID'];			
			$Family_Hereditary_Desc = $n['Family_Hereditary_Desc'];			
			$Family_Psychiatric = $n['Family_Psychiatric'];			
			$Family_Psychiatric_ID = $n['Family_Psychiatric_ID'];			
			$Family_Psychiatric_Desc = $n['Family_Psychiatric_Desc'];			
			$Family_Addiction = $n['Family_Addiction'];			
			$Family_Addiction_ID = $n['Family_Addiction_ID'];			
			$Family_Addiction_Desc = $n['Family_Addiction_Desc'];			
			$Physical_Height = $n['Physical_Height'];			
			$Physical_Weight = $n['Physical_Weight'];			
			$Physical_BMI = $n['Physical_BMI'];			
			$Physical_BP = $n['Physical_BP'];			
			$Physical_P_bpm = $n['Physical_P_bpm'];			
			$Physical_Resp = $n['Physical_Resp'];			
			$Physical_HGT = $n['Physical_HGT'];			
			$Physical_Temp = $n['Physical_Temp'];	
			$Meds_Check = $n['Meds_Check'];		
			$Meds_Check_ID = $n['Meds_Check_ID'];		
			$Physical_Appearance = $n['Physical_Appearance'];			
			$Physical_Appearance_ID = $n['Physical_Appearance_ID'];			
			$Physical_Eye_External = $n['Physical_Eye_External'];			
			$Physical_Eye_External_ID = $n['Physical_Eye_External_ID'];			
			$Physical_Ear_Mastoid = $n['Physical_Ear_Mastoid'];			
			$Physical_Ear_Mastoid_ID = $n['Physical_Ear_Mastoid_ID'];			
			$Physical_Mouth = $n['Physical_Mouth'];			
			$Physical_Mouth_ID = $n['Physical_Mouth_ID'];			
			$Physical_UR_Tract = $n['Physical_UR_Tract'];			
			$Physical_UR_Tract_ID = $n['Physical_UR_Tract_ID'];			
			$Physical_LR_Tract = $n['Physical_LR_Tract'];			
			$Physical_LR_Tract_ID = $n['Physical_LR_Tract_ID'];			
			$Physical_Heart_Sound = $n['Physical_Heart_Sound'];			
			$Physical_Heart_Sound_ID = $n['Physical_Heart_Sound_ID'];			
			$Physical_Chest = $n['Physical_Chest'];			
			$Physical_Chest_ID = $n['Physical_Chest_ID'];			
			$Physical_Vascular = $n['Physical_Vascular'];			
			$Physical_Vascular_ID = $n['Physical_Vascular_ID'];			
			$Physical_Abdomen = $n['Physical_Abdomen'];			
			$Physical_Abdomen_ID = $n['Physical_Abdomen_ID'];			
			$Physical_Limbs = $n['Physical_Limbs'];			
			$Physical_Limbs_ID = $n['Physical_Limbs_ID'];			
			$Physical_Back = $n['Physical_Back'];			
			$Physical_Back_ID = $n['Physical_Back_ID'];			
			$Physical_Skin = $n['Physical_Skin'];			
			$Physical_Skin_ID = $n['Physical_Skin_ID'];			
			$Physical_Neuro = $n['Physical_Neuro'];			
			$Physical_Neuro_ID = $n['Physical_Neuro_ID'];			
			$Physical_Thyroid = $n['Physical_Thyroid'];			
			$Physical_Thyroid_ID = $n['Physical_Thyroid_ID'];			
			$Substance_Alcohol = $n['Substance_Alcohol'];			
			$Substance_Cigarettes = $n['Substance_Cigarettes'];			
			$Substance_72_Hours = $n['Substance_72_Hours'];			
			$Substance_Lifetime = $n['Substance_Lifetime'];			
			$Substance_Duration = $n['Substance_Duration'];			
			$Substance_Previous = $n['Substance_Previous'];			
			$Substance_Sleeping = $n['Substance_Sleeping'];			
			$Psych_Diagnosed = $n['Psych_Diagnosed'];			
			$Psych_Treated = $n['Psych_Treated'];			
			$Psych_Prescribed = $n['Psych_Prescribed'];			
			$Psych_Suffered = $n['Psych_Suffered'];			
			$Infect_HIV_Tested = $n['Infect_HIV_Tested'];			
			$Infect_High_Risk = $n['Infect_High_Risk'];			
			$Infect_HIV_Require_Test = $n['Infect_HIV_Require_Test'];			
			$Infect_HIV_Require_Test_ID = $n['Infect_HIV_Require_Test_ID'];			
			$Infect_TB_Previous = $n['Infect_TB_Previous'];			
			$Infect_TB_Exposed = $n['Infect_TB_Exposed'];			
			$Infect_Hep_Previous = $n['Infect_Hep_Previous'];			
			$Infect_Hep_Require_Test = $n['Infect_Hep_Require_Test'];			
			$Infect_Hep_Require_Test_ID = $n['Infect_Hep_Require_Test_ID'];			
			$Infect_STD_Previous = $n['Infect_STD_Previous'];			
			$Infect_STD_Require_Test = $n['Infect_STD_Require_Test'];			
			$Infect_STD_Require_Test_ID = $n['Infect_STD_Require_Test_ID'];			
			$Urine_Leuco = $n['Urine_Leuco'];			
			$Urine_Nitrate = $n['Urine_Nitrate'];			
			$Urine_Uro = $n['Urine_Uro'];			
			$Urine_Prot = $n['Urine_Prot'];			
			$Urine_Gluc = $n['Urine_Gluc'];			
			$Urine_Bili = $n['Urine_Bili'];			
			$Urine_Ket = $n['Urine_Ket'];			
			$Urine_Blood = $n['Urine_Blood'];			
			$Urine_Menst = $n['Urine_Menst'];			
			$Urine_Menst_ID = $n['Urine_Menst_ID'];
			$In_Date = $n['In_Date'];
			$Med_Name = $n['Med_Name'];
			$Med_Desc = $n['Med_Desc'];
			$Med_Qty = $n['Med_Qty'];
			$Res_Signature = $n['Res_Signature'];
			$Notes = $n['Notes'];			
			$MedAid = $n['MedAid'];			
			$MedAid_ID = $n['MedAid_ID'];			
			$Med_Aid_No = $n['Med_Aid_No'];			
			$MedAidDesc = $n['MedAidDesc'];			
			$Med_Aid_Main = $n['Med_Aid_Main'];			
			$Med_Aid_Dependent = $n['Med_Aid_Dependent'];			
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body, html {
  height: 100%;
  color: <?php echo $bgtext ?>;
  background-color: transparent;
  
 /*     padding: 5px; */
}
  
}

* {
  box-sizing: border-box;
}

.bg-img {
  /* The image used */
  background-image: url("<?php echo "/enquiry/uploads/" . $image ?>");
  /*background-image: url("uploads/night.jpg");*/
  background-repeat: no-repeat;
  background-attachment: fixed;
  /*background: rgba(0, 151, 19, 0.3);*/

  /* Control the height of the image */
  min-height: 640px;

  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
}

/* Add styles to the form container */
.container {
  position: absolute;
  right: 0;
  margin: 20px;
  max-width: 300px;
  padding: 16px;
  background-color: grey;
}

</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Medical Intake) - "));
</script>
	<script src="../enquiry/js/jquery.min.js"></script>
	<script src="../enquiry/js/condition.js"></script>
<script>
		$(function() {
		$("#Country").change(function() {
			  $("#Region").load("getarea.php?country=" + $("#Country").val());
			});

		$("#Region").blur(function() {
			  $("#Town").load("gettown.php?region=" + $("#Region").val());
			});
});
	</script>
<link rel="stylesheet" href="/enquiry/css/med_intake_assess_comp.css" type='text/css' />

 <link rel="shortcut icon" href="../papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="../papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="Med_Comp_Intake_Assess_Server.php" >
 			<font size="6">Hi <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Please Complete the Medical Intake Assessment <i>(Comprehensive)</i>.</font></br>
<p>
<a href="/papa/call_papa_menu.php" class="btn">Menu</a>
 		<?php include("../papa/database.php"); ?>
        		<?php if ($update == true): ?>
<a class="btn btn-warning btn-sm" href="Med_Comp_Intake_Assess.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>
    <a class="btn" href="/papa/php_pages/MED07.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
		<?php else: ?>
		<font color="grey" size="4px">Please select a Resident - <i>(use <b>'Ctrl + F'</b> to search)</i>
		<?php endif ?>
 <container>
			<?php if ($update == true): ?>
   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
<!--	<tr>
	<th>1</th><th>2</th><th>3</th><th>4</th>5<th>6</th>7<th>8</th> 
	</tr> -->
	<tr>
<td><label><strong>Patient Name:</strong></td>
<td><label><strong> Admission Date: </strong></label></td>
<td><label><strong> Assessment Date: </strong></label></td>
<td><label><strong> Passport or ID No: </strong></label></td></tr>
<tr>
<td></label><font color="black"><?php echo " " . $FirstName . " " . $LastName . " ";?></font></td>
<td><font color="black"><?php echo " " . $A_Date . " ";?></font></td>
<td>
<input type="date" id="adate" name="adate" required value="<?php echo $Assess_Date; ?>"></td>
<td>
<input type="text" name="ID_No" id="ID_No"  value="<?php echo $ID_No; ?>"></td></tr>
<tr>

<td><label><strong>Medical Aid</strong></label><!-- </td>
               	<td> -->
<select id="MedAid" name="MedAid">
   <option value="2"><?php echo $MedAid; ?></option>       
   <option value="1" <?php if($MedAid_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($MedAid_ID == '3'){echo("selected");}?>>No</option>
</select>

<div id="Medaid1">
<label for="Med_Aid_No"><font size="2" color="black">No: </label>
<input type="text" id="Med_Aid_No" name="Med_Aid_No" value="<?php echo $Med_Aid_No; ?>">

<label for="MedAidDesc">Provider: </label>
<input type="text" id="MedAidDesc" name="MedAidDesc" value="<?php echo $MedAidDesc; ?>">

<label for="MedAidDesc">Mem: </label>
<input type="text" id="Med_Aid_Main" name="Med_Aid_Main" value="<?php echo $Med_Aid_Main; ?>">

<label for="MedAidDesc">Dep: </label>
<input type="text" id="Med_Aid_Dependent" name="Med_Aid_Dependent" value="<?php echo $Med_Aid_Dependent; ?>">
</div>
<div id="3">
</div>
</td>
</tr>
<td><label><strong>Date of Birth:</strong></label></td>
<td><label><strong>Gender:</strong></label></td>
<td><label><strong>Age:</strong></label></td>
<td><label><strong>Relationship Status:</strong></label></td></tr>
<tr>
<td><input type="date"name="DOB" id="DOB"  value="<?php echo $DOB; ?>"></td>
               	<td><select id="Gender" name="Gender" required>
                                 <option value="<?php echo $Gender; ?>" ><?php echo $Gender; ?></option> 
                    <?php
                    $sql="select ID, Gender from YNU where ID < 4 order by Gender;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Gender']}\" " . ($amenu == $row['Gender'] ? " selected" : "") . ">{$row['Gender']}</option>");
                                }
                                ?>
                            </select></td>
<td><input type="text" id="Age" name="Age"  value="<?php echo $Age; ?>"></td>

               	<td><select id="Marital" name="Marital" required>
                                 <option value="<?php echo $Marital_ID; ?>" ><?php echo $Marital; ?></option> 
                    <?php
                    $sql="select ID, Marital from YNU where ID < 6 order by ID;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($amenu == $row['ID'] ? " selected" : "") . ">{$row['Marital']}</option>");
                                }
                                ?>
                            </select></td></tr>
                            <tr>
<td><label><strong>Children:</strong></label></td>
<td><label><strong>Age & Gender:</strong></label></td></tr>
<tr>
<td><input type="number" id="Children" name="Children" min="0" max="10" step="1" value="<?php echo $Children; ?>"></td>
<td><input type="text" id="Dependents_Desc" name="Dependents_Desc"  value="<?php echo $Dependents_Desc; ?>"></td></tr>
<tr>
<td><label><strong>Country of Residence:</strong></label></td>
<td><label><strong>Region:</strong></label></td>
<td ><label><strong>Town:</strong></label></td></tr>
<tr>
               	<td><select id="Country" name="Country" >
                                 <option value="<?php echo $Country_ID; ?>" ><?php echo $Country; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT Country_ID, Country FROM papa.Country order by Country;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Country
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Country_ID']}\" " . ($bmenu == $row['Country_ID'] ? " selected" : "") . ">{$row['Country']}</option>");
                                }
                                ?>
                            </select></td>

		<td><select id="Region" name="Region" >
                                 <option value="<?php echo $Region_ID; ?>" ><?php echo $Region; ?></option> 
		</select></td>

		<td><select id="Town" name="Town">
                                 <option value="<?php echo $Town_ID; ?>" ><?php echo $Town; ?></option> 
		</select></td>
</tr>
                            <tr>
<td colspan="2"><label><strong>Employment Status:</strong></label></td></tr>
<tr>
<td colspan="2"><textarea id="Employed_Desc" name="Employed_Desc" value=""><?php echo $Employed_Desc; ?></textarea></td></tr>
<tr>
		<td>  <label for="Drug_of_Choice_1"><strong>Primary Drug of Choice</strong></label></td>
		<td>  <label for="Drug_of_Choice_2"><strong>Secondary Drug of Choice</strong></i></label></td>
		<td><label for="Other_Addictions"><strong>Other Addictions:</strong></label></td></tr><tr>
             	<td><select id="Drug_of_Choice_1" name="Drug_of_Choice_1" >
                      <option value="<?php echo $Drug_of_Choice_1_ID; ?>" ><?php echo $Drug_of_Choice_1; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `Drug` FROM papa.Drug_of_Choice order by `Drug` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Drug']}</option>");
                                }
                                ?>
                            </select></td>
             	<td><select id="Drug_of_Choice_2" name="Drug_of_Choice_2" >
                      <option value="<?php echo $Drug_of_Choice_2_ID; ?>" ><?php echo $Drug_of_Choice_2; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `Drug` FROM papa.Drug_of_Choice order by `Drug` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Drug']}</option>");
                                }
                                ?>
                            </select></td>
		<td><textarea id="Other_Addictions" name="Other_Addictions" value=""><?php echo $Other_Addictions; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><strong>Current Medical Conditions:</strong></label></td></tr>
<tr>
<td colspan="2"><textarea id="Current_Medical_Cond" name="Current_Medical_Cond" value=""><?php echo $Current_Medical_Cond; ?></textarea></td></tr>
                            </table>
                            </div>
                            </fieldset>
<a class="ptext"><font size="4"><b><u>Medical History</b></u></font></br>
<font size="2"><i>Have you ever had or do you now have any trouble / diseases with any of the following: (Detail if </i><b>Yes</b><i>)</i></font></a>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
    
<td><label><strong>Eyes, vision</strong></label><!-- </td>
               	<td> -->
<select id="History_Eyes" name="History_Eyes">
   <option value="2"><?php echo $History_Eyes; ?></option>       
   <option value="1" <?php if($History_Eyes_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Eyes_ID == '3'){echo("selected");}?>>No</option>
</select>

<div id="1">
		<input type="text" id="History_Eyes_Desc" name="History_Eyes_Desc" value="<?php echo $History_Eyes_Desc; ?>">
</div>
<div id="3">
</div>
</td>
<td><label><strong>Ears, hearing loss, infection, tinnitus</strong></label><!-- </td>
               	<td> -->
<select id="History_Ears" name="History_Ears">
   <option value="2"><?php echo $History_Ears; ?></option>       
   <option value="1" <?php if($History_Ears_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Ears_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Ears1">
		<input type="text" id="History_Ears_Desc" name="History_Ears_Desc" value="<?php echo $History_Ears_Desc; ?>">
</div>
<div id="Ears3">
</div>
</td>
</tr><tr>

<td><label><strong>Nose, throat, hoarseness, tonsilitis, sinusitis</strong></label><!-- </td>
               	<td> -->
<select id="History_Nose" name="History_Nose">
   <option value="2"><?php echo $History_Nose; ?></option>       
   <option value="1" <?php if($History_Nose_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_NoseID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Nose1">
		<input type="text" id="History_Nose_Desc" name="History_Nose_Desc" value="<?php echo $History_Nose_Desc; ?>">
</div>
<div id="Nose3">
</div>
</td>
<td><label><strong>Heart, circulatory problems, high blood pressure</strong></label><!-- </td>
               	<td> -->
<select id="History_Heart" name="History_Heart">
   <option value="2"><?php echo $History_Heart; ?></option>       
   <option value="1" <?php if($History_Heart_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Heart_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Heart1">
		<input type="text" id="History_Heart_Desc" name="History_Heart_Desc" value="<?php echo $History_Heart_Desc; ?>">
</div>
<div id="Heart3">
</div>
</td>
</tr><tr>

<td><label><strong>Blood, blood forming organs, anaemia, immune deficiency</strong></label><!-- </td>
               	<td> -->
<select id="History_Blood" name="History_Blood">
   <option value="2"><?php echo $History_Blood; ?></option>       
   <option value="1" <?php if($History_Blood_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Blood_ID == '3'){echo("selected");}?>>No</option>
</select>

<div id="Blood1">
		<input type="text" id="History_Blood_Desc" name="History_Blood_Desc" value="<?php echo $History_Blood_Desc; ?>">
</div>
<div id="Blood3">
</div>
</td>
<td><label><strong>Respiratory system, pneumonia, chronic cough, asthma</strong></label><!-- </td>
               	<td> -->
<select id="History_Resp" name="History_Resp">
   <option value="2"><?php echo $History_Resp; ?></option>       
   <option value="1" <?php if($History_Resp_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Resp_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Resp1">
		<input type="text" id="History_Resp_Desc" name="History_Resp_Desc" value="<?php echo $History_Resp_Desc; ?>">
</div>
<div id="Resp3">
</div>
</td>
</tr><tr>

<td><label><strong>Digestive system, heartburn, ulcers, rectal bleeding</strong></label><!-- </td>
               	<td> -->
<select id="History_Digestive" name="History_Digestive">
   <option value="2"><?php echo $History_Digestive; ?></option>       
   <option value="1" <?php if($History_Digestive_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Digestive_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Digestive1">
		<input type="text" id="History_Digestive_Desc" name="History_Digestive_Desc" value="<?php echo $History_Digestive_Desc; ?>">
</div>
<div id="Digestive3">
</div>
</td>
<td><label><strong>Kidneys, bladder, kidney stones, reproductive system, STD's</strong></label><!-- </td>
               	<td> -->
<select id="History_Kidney" name="History_Kidney">
   <option value="2"><?php echo $History_Kidney; ?></option>       
   <option value="1" <?php if($History_Kidney_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Kidney_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Kidney1">
		<input type="text" id="History_Kidney_Desc" name="History_Kidney_Desc" value="<?php echo $History_Kidney_Desc; ?>">
</div>
<div id="Kidney3">
</div>
</td>
</tr><tr>

<td><label><strong>Neurological system, paralysis, headaches, numbness, seizures</strong></label><!-- </td>
               	<td> -->
<select id="History_Neuro" name="History_Neuro">
   <option value="2"><?php echo $History_Neuro; ?></option>       
   <option value="1" <?php if($History_Neuro_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Neuro_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Neuro1">
		<input type="text" id="History_Neuro_Desc" name="History_Neuro_Desc" value="<?php echo $History_Neuro_Desc; ?>">
</div>
<div id="Neuro3">
</div>
</td>
<td><label><strong>Endocrine, nutritional, metabolic, thyroid, anorexia, bulimia, diabetes</strong></label><!-- </td>
               	<td> -->
<select id="History_Endo" name="History_Endo">
   <option value="2"><?php echo $History_Endo; ?></option>       
   <option value="1" <?php if($History_Endo_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Endo_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Endo1">
		<input type="text" id="History_Endo_Desc" name="History_Endo_Desc" value="<?php echo $History_Endo_Desc; ?>">
</div>
<div id="Endo3">
</div>
</td>
</tr><tr>
<td><label><strong>Skin, eczema, acne, dermatitis, sunburn</strong></label><!-- </td>
               	<td> -->
<select id="History_Skin" name="History_Skin">
   <option value="2"><?php echo $History_Skin; ?></option>       
   <option value="1" <?php if($History_Skin_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Skin_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Skin1">
		<input type="text" id="History_Skin_Desc" name="History_Skin_Desc" value="<?php echo $History_Skin_Desc; ?>">
</div>
<div id="Skin3">
</div>
</td>
<td><label><strong>Muscles, bones, joints, limbs, neck, spine, knees, rheumatism, gout</strong></label><!-- </td>
               	<td> -->
<select id="History_Muscle" name="History_Muscle">
   <option value="2"><?php echo $History_Muscle; ?></option>       
   <option value="1" <?php if($History_Muscle_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Muscle_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Muscle1"
<label for="History_Muscle_Desc"><strong></strong></label>
		<input type="text" id="History_Muscle_Desc" name="History_Muscle_Desc" value="<?php echo $History_Muscle_Desc; ?>">
</div>
<div id="Muscle3">
</div>
</td>
</tr><tr>
<td><label><strong>Mental, phobias, schizophrenia, depression</strong></label><!-- </td>
               	<td> -->
<select id="History_Mental" name="History_Mental">
   <option value="2"><?php echo $History_Mental; ?></option>       
   <option value="1" <?php if($History_Mental_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Mental_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Mental1">
		<input type="text" id="History_Mental_Desc" name="History_Mental_Desc" value="<?php echo $History_Mental_Desc; ?>">
</div>
<div id="Mental3">
</div>
</td>
<td><label><strong>Claustrophobia, fear of enclosed spaces, fear of dark</strong></label><!-- </td>
               	<td> -->
<select id="History_Phobia" name="History_Phobia">
   <option value="2"><?php echo $History_Phobia; ?></option>       
   <option value="1" <?php if($History_Phobia_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Phobia_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Phobia1">
		<input type="text" id="History_Phobia_Desc" name="History_Phobia_Desc" value="<?php echo $History_Phobia_Desc; ?>">
</div>
<div id="Phobia3">
</div>
</td>
</tr><tr>
<td><label><strong>Tropical disease, malaria, bilharzia, worms, parasites</strong></label><!-- </td>
               	<td> -->
<select id="History_Tropical" name="History_Tropical">
   <option value="2"><?php echo $History_Tropical; ?></option>       
   <option value="1" <?php if($History_Tropical_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Tropical_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Tropical1">
		<input type="text" id="History_Tropical_Desc" name="History_Tropical_Desc" value="<?php echo $History_Tropical_Desc; ?>"></div>
<div id="Tropical3">
</div>
</td>
<td><label><strong>Growths, Tumours</strong></label><!-- </td>
               	<td> -->
<select id="History_Growths" name="History_Growths">
   <option value="2"><?php echo $History_Growths; ?></option>       
   <option value="1" <?php if($History_Growths_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Growths_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Growths1">
		<input type="text" id="History_Growths_Desc" name="History_Growths_Desc" value="<?php echo $History_Growths_Desc; ?>">
</div>
<div id="Growths3">
</div>
</td>
</tr><tr>
<td><label><strong>Sleep disorder</strong></label><!-- </td>
               	<td> -->
<select id="History_Sleep" name="History_Sleep">
   <option value="2"><?php echo $History_Sleep; ?></option>       
   <option value="1" <?php if($History_Sleep_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Sleep_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Sleep1">
		<input type="text" id="History_Sleep_Desc" name="History_Sleep_Desc" value="<?php echo $History_Sleep_Desc; ?>">
</div>
<div id="Sleep3">
</div>
</td>
<td><label><strong>Allergy - food, medication</strong></label><!-- </td>
               	<td> -->
<select id="History_Allergy" name="History_Allergy">
   <option value="2"><?php echo $History_Allergy; ?></option>       
   <option value="1" <?php if($History_Allergy_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Allergy_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Allergy1">
		<input type="text" id="History_Allergy_Desc" name="History_Allergy_Desc" value="<?php echo $History_Allergy_Desc; ?>">
</div>
<div id="Allergy3">
</div>
</td>
</tr><tr>

<td><label><strong>Medication</strong></label><!-- </td>
               	<td> -->
<select id="History_Medication" name="History_Medication">
   <option value="2"><?php echo $History_Medication; ?></option>       
   <option value="1" <?php if($History_Medication_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Medication_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Medication1">
		<textarea id="History_Medication_Desc" name="History_Medication_Desc" value="<?php echo $History_Medication_Desc; ?>"></textarea>
</div>
<div id="Medication3">
</div>
</td>
<td><label><strong>Pregnant</strong></label><!-- </td>
               	<td> -->
<select id="History_Pregnant" name="History_Pregnant">
   <option value="2"><?php echo $History_Pregnant; ?></option>       
   <option value="1" <?php if($History_Pregnant_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Pregnant_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Pregnant1">
		<input type="text" id="History_Pregnant_Desc" name="History_Pregnant_Desc" value="<?php echo $History_Pregnant_Desc; ?>">
</div>
<div id="Pregnant3">
</div>
</td>
</tr><tr>

<td><label><strong>Exercise</strong></label><!-- </td>
               	<td> -->
<select id="History_Exercise" name="History_Exercise">
   <option value="2"><?php echo $History_Exercise; ?></option>       
   <option value="1" <?php if($History_Exercise_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Exercise_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Exercise11">
		<input type="text" id="History_Exercise_Desc" name="History_Exercise_Desc" value="<?php echo $History_Exercise_Desc; ?>">
</div>
<div id="Exercise3">
</div>
</td>
<td><label><strong>Previous Surgeries</strong></label><!-- </td>
               	<td> -->
<select id="History_Surgery" name="History_Surgery">
   <option value="2"><?php echo $History_Surgery; ?></option>       
   <option value="1" <?php if($History_Surgery_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($History_Surgery_ID == '3'){echo("selected");}?>>No</option>
</select>
<div id="Surgery1">
		<input type="text" id="History_Surgery_Desc" name="History_Surgery_Desc" value="<?php echo $History_Surgery_Desc; ?>">
</div>
<div id="Surgery3">
</div>
</td>
</tr>
                            </table>
                            </div>
                            </fieldset>
<a class="ptext"><font size="4"><b><i><u>Substance Abuse History</b></i></u></font></br></a>
     <fieldset>
	<div class="input-group">
	<table>
<td><label><strong>Alcohol, past 72 hours used, frequency, history:</strong></label>
<td><textarea id="Substance_Alcohol" name="Substance_Alcohol" value=""><?php echo $Substance_Alcohol; ?></textarea></td><tr>
<td><label><strong>Cigarettes, how many per day:</strong></label>
<td><textarea id="Substance_Cigarettes" name="Substance_Cigarettes" value=""><?php echo $Substance_Cigarettes; ?></textarea></td><tr>
<td><label><strong>Substance, past 72 hours used, frequency, history:</strong></label>
<td><textarea id="Substance_72_Hours" name="Substance_72_Hours" value=""><?php echo $Substance_72_Hours; ?></textarea></td><tr>
<td><label><strong>Substances used in lifetime:</strong></label>
<td><textarea id="Substance_Lifetime" name="Substance_Lifetime" value=""><?php echo $Substance_Lifetime; ?></textarea></td><tr>
<td><label><strong>Duration of substance abuse:</strong></label>
<td><textarea id="Substance_Duration" name="Substance_Duration" value=""><?php echo $Substance_Duration; ?></textarea></td></tr>
<td><label><strong>Attempted previous treatment:</strong></label>
<td><textarea id="Substance_Previous" name="Substance_Previous" value=""><?php echo $Substance_Previous; ?></textarea></td></tr>
<td><label><strong>Abuse of medication, sleeping medication, detail:</strong></label>
<td><textarea id="Substance_Sleeping" name="Substance_Sleeping" value=""><?php echo $Substance_Sleeping; ?></textarea></td></tr>
                            </table>
                            </div>
                            </fieldset>
<a class="ptext"><font size="4"><b><i><u>Psychiatric History</b></i></u></font></br></a>
     <fieldset>
	<div class="input-group">
	<table>
<td><label><strong>Diagnosed with psychiatric condition:</strong></label>
<td><textarea id="Psych_Diagnoses" name="Psych_Diagnosed" value=""><?php echo $Psych_Diagnosed; ?></textarea></td><tr>
<td><label><strong>Treated by psychiatrist / psychologist:</strong></label>
<td><textarea id="Psych_Treated" name="Psych_Treated" value=""><?php echo $Psych_Treated; ?></textarea></td><tr>
<td><label><strong>Prescribed psychiatric medication, what:</strong></label>
<td><textarea id="Psych_Prescribed" name="Psych_Prescribed" value=""><?php echo $Psych_Prescribed; ?></textarea></td><tr>
<td><label><strong>Suffered from drug induced psychosis:</strong></label>
<td><textarea id="Psych_Suffered" name="Psych_Suffered" value=""><?php echo $Psych_Suffered; ?></textarea></td><tr>
                            </table>
                            </div>
                            </fieldset>
<a class="ptext"><font size="4"><b><i><u>Infectious disease risk assessment</b></i></u></font></br></a>
     <fieldset>
	<div class="input-group">
	<table>
<td><label><strong>Previous HIV test, when, where:</strong></label>
<td><textarea id="Infect_HIV_Tested" name="Infect_HIV_Tested" value=""><?php echo $Infect_HIV_Tested; ?></textarea></td><tr>
<td><label><strong>High risk behaviour, potential exposure to HIV:</strong></label>
<td><textarea id="Infect_High_Risk" name="Infect_High_Risk" value=""><?php echo $Infect_High_Risk; ?></textarea></td><tr>
<td><label><strong>Require HIV test?</strong></label>
               	<td><select id="Infect_HIV_Require_Test" name="Infect_HIV_Require_Test" >
                                 <option value="<?php echo $Infect_HIV_Require_Test_ID; ?>" ><?php echo $Infect_HIV_Require_Test; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID = 1 or ID = 3 order by ID;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td><label><strong>Have you had TB, treated:</strong></label>
<td><textarea id="Infect_TB_Previous" name="Infect_TB_Previous" value=""><?php echo $Infect_TB_Previous; ?></textarea></td><tr>
<td><label><strong>Been exposed to TB, when, where:</strong></label>
<td><textarea id="Infect_TB_Exposed" name="Infect_TB_Exposed" value=""><?php echo $Infect_TB_Exposed; ?></textarea></td><tr>
<td><label><strong>Had Hepatitis B, C, when, where:</strong></label>
<td><textarea id="Infect_Hep_Previous" name="Infect_Hep_Previous" value=""><?php echo $Infect_Hep_Previous; ?></textarea></td><tr>
<td><label><strong>Require Hepatitis screen?</strong></label>
               	<td><select id="Infect_Hep_Require_Test" name="Infect_Hep_Require_Test" >
                                 <option value="<?php echo $Infect_Hep_Require_Test_ID; ?>" ><?php echo $Infect_Hep_Require_Test; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID = 1 or ID = 3 order by ID;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td><label><strong>Previous STD:</strong></label>
<td><textarea id="Infect_STD_Previous" name="Infect_STD_Previous" value=""><?php echo $Infect_STD_Previous; ?></textarea></td><tr>
<td><label><strong>Require STD screen?</strong></label>
               	<td><select id="Infect_STD_Require_Test" name="Infect_STD_Require_Test" >
                                 <option value="<?php echo $Infect_STD_Require_Test_ID; ?>" ><?php echo $Infect_STD_Require_Test; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID = 1 or ID = 3 order by ID;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
                            </table>
                            </div>
                            </fieldset>
<a class="ptext"><font size="4"><b><i><u>Current Mood</b></i></u></font></br></a>
     <fieldset>
	<div class="input-group">
	<table>
<td><label><strong>How do you currently feel?</strong></label>
<td><textarea id="Mood_Feel" name="Mood_Feel" value=""><?php echo $Mood_Feel; ?></textarea></td><tr>
<td><label><strong>Anxiety, panic attacks? Treatment</strong></label>
<td><textarea id="Mood_Anxiety" name="Mood_Anxiety" value=""><?php echo $Mood_Anxiety; ?></textarea></td><tr>
<td><label><strong>Suicidal, homicidal?</strong></label>
<td><textarea id="Mood_Suicidal" name="Mood_Suicidal" value=""><?php echo $Mood_Suicidal; ?></textarea></td><tr>
<td><label><strong>Previous suicide attempt, detail?</strong></label>
<td><textarea id="Mood_Suicidal_Attempt" name="Mood_Suicidal_Attempt" value=""><?php echo $Mood_Suicidal_Attempt; ?></textarea></td><tr>
<td><label><strong>Cutting, self-harm, detail?</strong></label>
<td><textarea id="Mood_Cutting" name="Mood_Cutting" value=""><?php echo $Mood_Cutting; ?></textarea></td><tr>
                            </table>
                            </div>
                            </fieldset>
<a class="ptext"><font size="4"><b><u>Family History</b></u></font></br>
<font size="2"><i>Does any relative - mother, father, brother, sister - suffer from any of the following?</font></a>
     <fieldset>
	<div class="input-group">
	<table>
<td><label><strong>Heart disease, high blood pressure</strong></label></td>
               	<td>
<select id="Family_Heart" name="Family_Heart">
   <option value="2"><?php echo $Family_Heart; ?></option>       
   <option value="1" <?php if($Family_Heart_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Family_Heart_ID == '3'){echo("selected");}?>>No</option>
</select></td>
<td><div id="FHeart1">
		<input type="textarea" id="Family_Heart_Desc" name="Family_Heart_Desc" value="<?php echo $Family_Heart_Desc; ?>"></td>
</div>
<div id="FHeart3">
</div>
</tr><tr>

<td><label><strong>Seizures, fits</strong></label></td>
               	<td>
<select id="Family_Seizure" name="Family_Seizure">
   <option value="2"><?php echo $Family_Seizure; ?></option>       
   <option value="1" <?php if($Family_Seizure_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Family_Seizure_ID == '3'){echo("selected");}?>>No</option>
</select></td>
<td><div id="Seizure1">
		<input type="textarea" id="Family_Seizure_Desc" name="Family_Seizure_Desc" value="<?php echo $Family_Seizure_Desc; ?>"></td>
</div>
<div id="Seizure3">
</div>
</tr><tr>

<td><label><strong>Eye problems</strong></label></td>
               	<td>
<select id="Family_Eye" name="Family_Eye">
   <option value="2"><?php echo $Family_Eye; ?></option>       
   <option value="1" <?php if($Family_Eye_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Family_Eye_ID == '3'){echo("selected");}?>>No</option>
</select></td>
<td><div id="Eye1">
		<input type="textarea" id="Family_Eye_Desc" name="Family_Eye_Desc" value="<?php echo $Family_Eye_Desc; ?>"></td>
</div>
<div id="Eye3">
</div>
</tr><tr>

<td><label><strong>Diabetes</strong></label></td>
               	<td>
<select id="Family_Diabetes" name="Family_Diabetes">
   <option value="2"><?php echo $Family_Diabetes; ?></option>       
   <option value="1" <?php if($Family_Diabetes_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Family_Diabetes_ID == '3'){echo("selected");}?>>No</option>
</select></td>
<td><div id="Diabetes1">
		<input type="textarea" id="Family_Diabetes_Desc" name="Family_Diabetes_Desc" value="<?php echo $Family_Diabetes_Desc; ?>"></td>
</div>
<div id="Diabetes3">
</div>
</tr><tr>

<td><label><strong>Cancer, growths</strong></label></td>
               	<td>
<select id="Family_Cancer" name="Family_Cancer">
   <option value="2"><?php echo $Family_Cancer; ?></option>       
   <option value="1" <?php if($Family_Cancer_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Family_Cancer_ID == '3'){echo("selected");}?>>No</option>
</select></td>
<td><div id="Cancer1">
		<input type="textarea" id="Family_Cancer_Desc" name="Family_Cancer_Desc" value="<?php echo $Family_Cancer_Desc; ?>"></td>
</div>
<div id="Cancer3">
</div>
</tr><tr>

<td><label><strong>Asthma, TB, Allergies</strong></label></td>
               	<td>
<select id="Family_Asthma" name="Family_Asthma">
   <option value="2"><?php echo $Family_Asthma; ?></option>       
   <option value="1" <?php if($Family_Asthma_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Family_Asthma_ID == '3'){echo("selected");}?>>No</option>
</select></td>
<td><div id="Asthma1">
		<input type="textarea" id="Family_Asthma_Desc" name="Family_Asthma_Desc" value="<?php echo $Family_Asthma_Desc; ?>"></td>
</div>
<div id="Asthma3">
</div>
</tr><tr>

<td><label><strong>Other hereditary diseases</strong></label></td>
               	<td>
<select id="Family_Hereditary" name="Family_Hereditary">
   <option value="2"><?php echo $Family_Hereditary; ?></option>       
   <option value="1" <?php if($Family_Hereditary_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Family_Hereditary_ID == '3'){echo("selected");}?>>No</option>
</select></td>
<td><div id="Hereditary1">
		<input type="textarea" id="Family_Hereditary_Desc" name="Family_Hereditary_Desc" value="<?php echo $Family_Hereditary_Desc; ?>"></td>
</div>
<div id="Hereditary3">
</div>
</tr><tr>

<td><label><strong>Psychiatric conditions</strong></label></td>
               	<td>
<select id="Family_Psychiatric" name="Family_Psychiatric">
   <option value="2"><?php echo $Family_Psychiatric; ?></option>       
   <option value="1" <?php if($Family_Psychiatric_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Family_Psychiatric_ID == '3'){echo("selected");}?>>No</option>
</select></td>
<td><div id="Psychiatric1">
		<input type="textarea" id="Family_Psychiatric_Desc" name="Family_Psychiatric_Desc" value="<?php echo $Family_Psychiatric_Desc; ?>"></td>
</div>
<div id="Psychiatric3">
</div>
</tr><tr>

<td><label><strong>Addiction - alcohol, drugs, rehab</strong></label></td>
               	<td>
<select id="Family_Addiction" name="Family_Addiction">
   <option value="2"><?php echo $Family_Addiction; ?></option>       
   <option value="1" <?php if($Family_Addiction_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Family_Addiction_ID == '3'){echo("selected");}?>>No</option>
</select></td>
<td><div id="Addiction1">
		<input type="textarea" id="Family_Addiction_Desc" name="Family_Addiction_Desc" value="<?php echo $Family_Addiction_Desc; ?>"></td>
</div>
<div id="Addiction3">
</div>
</tr><tr>

                            </table>
                            </div>
                            </fieldset>
<a class="ptext"><font size="4"><b><i><u>Physical examination</b></i></u></font></br></a>
     <fieldset>
	<div class="input-group">
	<table>
<td width ="275px"><label><strong>Height</strong></label></td>
<td>	<input type="text"  width ="125px" id="Physical_Height" name="Physical_Height" value="<?php echo $Physical_Height; ?>"></td>
<td width ="275px"><label><strong>Weight</strong></label></td>
<td>	<input type="text"  width ="125px" id="Physical_Weight" name="Physical_Weight" value="<?php echo $Physical_Weight; ?>"></td>
<td width ="275px"><label><strong>BMI</strong></label></td>
<td>	<input type="text"  width ="125px" id="Physical_BMI" name="Physical_BMI" value="<?php echo $Physical_BMI; ?>"></td></tr>
<td width ="275px"><label><strong>BP mmHg</strong></label></td>
<td>	<input type="text" id="Physical_BP" name="Physical_BP" value="<?php echo $Physical_BP; ?>"></td>
<td width ="275px"><label><strong>P bpm</strong></label></td>
<td>	<input type="text"  width ="125px" id="Physical_P_bpm" name="Physical_P_bpm" value="<?php echo $Physical_P_bpm; ?>"></td>
<td width ="275px"><label><strong>Resp pm</strong></label></td>
<td>	<input type="text"  width ="125px" id="Physical_Resp" name="Physical_Resp" value="<?php echo $Physical_Resp; ?>"></td></tr>
<td width ="275px"><label><strong>HGT mmol/l</strong></label></td>
<td>	<input type="text"  width ="125px" id="Physical_HGT" name="Physical_HGT" value="<?php echo $Physical_HGT; ?>"></td>
<td width ="275px"><label><strong>Temp °C</strong></label></td>
<td>	<input type="text"  width ="125px" id="Physical_Temp" name="Physical_Temp" value="<?php echo $Physical_Temp; ?>"></td>
<td width ="275px"><label><strong>Meds Check</strong></label>
               	<td><select id="Meds_Check" name="Meds_Check" >
                                 <option value="<?php echo $Meds_Check_ID; ?>" ><?php echo $Meds_Check; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID = 1 or ID = 3 order by ID;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>

<td width ="275px"><label><strong>General Appearance</strong></label></td>
               	<td><select id="Physical_Appearance" name="Physical_Appearance" >
                                 <option value="<?php echo $Physical_Appearance_ID; ?>" ><?php echo $Physical_Appearance; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>External eye, opthalmoscopoly</strong></label></td>
               	<td><select id="Physical_Eye_External" name="Physical_Eye_External" >
                                 <option value="<?php echo $Physical_Eye_External_ID; ?>" ><?php echo $Physical_Eye_External; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Ear, mastoid</strong></label></td>
               	<td><select id="Physical_Ear_Mastoid" name="Physical_Ear_Mastoid" >
                                 <option value="<?php echo $Physical_Ear_Mastoid_ID; ?>" ><?php echo $Physical_Ear_Mastoid; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Mouth, teeth</strong></label></td>
               	<td><select id="Physical_Mouth" name="Physical_Mouth" >
                                 <option value="<?php echo $Physical_Mouth_ID; ?>" ><?php echo $Physical_Mouth; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Upper respiratory tract</strong></label></td>
               	<td><select id="Physical_UR_Tract" name="Physical_UR_Tract" >
                                 <option value="<?php echo $Physical_UR_Tract_ID; ?>" ><?php echo $Physical_UR_Tract; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Lower respiratory tract</strong></label></td>
               	<td><select id="Physical_LR_Tract" name="Physical_LR_Tract" >
                                 <option value="<?php echo $Physical_LR_Tract_ID; ?>" ><?php echo $Physical_LR_Tract; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Heart Sounds</strong></label></td>
               	<td><select id="Physical_Heart_Sound" name="Physical_Heart_Sound" >
                                 <option value="<?php echo $Physical_Heart_Sound_ID; ?>" ><?php echo $Physical_Heart_Sound; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Chest</strong></label></td>
               	<td><select id="Physical_Chest" name="Physical_Chest" >
                                 <option value="<?php echo $Physical_Chest_ID; ?>" ><?php echo $Physical_Chest; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Vascular, lymphatic system</strong></label></td>
               	<td><select id="Physical_Vascular" name="Physical_Vascular" >
                                 <option value="<?php echo $Physical_Vascular_ID; ?>" ><?php echo $Physical_Vascular; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Abdomen, organs</strong></label></td>
               	<td><select id="Physical_Abdomenl" name="Physical_Abdomen" >
                                 <option value="<?php echo $Physical_Abdomen_ID; ?>" ><?php echo $Physical_Abdomen; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Limbs - movement, strength</strong></label></td>
               	<td><select id="Physical_Limbs" name="Physical_Limbs" >
                                 <option value="<?php echo $Physical_Limbs_ID; ?>" ><?php echo $Physical_Limbs; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Back, spine</strong></label></td>
               	<td><select id="Physical_Back" name="Physical_Back" >
                                 <option value="<?php echo $Physical_Back_ID; ?>" ><?php echo $Physical_Back; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Skin</strong></label></td>
               	<td><select id="Physical_Skin" name="Physical_Skin" >
                                 <option value="<?php echo $Physical_Skin_ID; ?>" ><?php echo $Physical_Skin; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Neurological exam</strong></label></td>
               	<td><select id="Physical_Neuro" name="Physical_Neuro" >
                                 <option value="<?php echo $Physical_Neuro_ID; ?>" ><?php echo $Physical_Neuro; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<td width ="275px"><label><strong>Thyroid</strong></label></td>
               	<td><select id="Physical_Thyroid" name="Physical_Thyroid" >
                                 <option value="<?php echo $Physical_Thyroid_ID; ?>" ><?php echo $Physical_Thyroid; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID between 20 and 22 order by YNU;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<!-- Removed as unnnecessary 20211001
<td width ="275px"><label><strong>Urine</strong></label></td>
<td width><label><strong>Leuco</strong></label></td>
<td>	<input type="text"  width ="125px" id="Urine_Leuco" name="Urine_Leuco" value="<?php echo $Urine_Leuco; ?>"></td>
<td width ="275px"><label><strong>Nitrate</strong></label></td>
<td>	<input type="text"  width ="125px" id="Urine_Nitrate" name="Urine_Nitrate" value="<?php echo $Urine_Nitrate; ?>"></td>
<td width ="275px"><label><strong>Uro</strong></label></td>
<td>	<input type="text"  width ="125px" id="Urine_Uro" name="Urine_Uro" value="<?php echo $Urine_Uro; ?>"></td>
<td width ="275px"><label><strong>Prot</strong></label></td>
<td>	<input type="text" id="Urine_Prot" name="Urine_Prot" value="<?php echo $Urine_Prot; ?>"></td></tr>
<td width ="275px"><label><strong></strong></label></td>
<td width><label><strong>Gluc</strong></label></td>
<td>	<input type="text"  width ="125px" id="Urine_Gluc" name="Urine_Gluc" value="<?php echo $Urine_Gluc; ?>"></td>
<td width ="275px"><label><strong>Bili</strong></label></td>
<td>	<input type="text"  width ="125px" id="Urine_Bili" name="Urine_Bili" value="<?php echo $Urine_Bili; ?>"></td>
<td width ="275px"><label><strong>Ket</strong></label></td>
<td>	<input type="text"  width ="125px" id="Urine_Ket" name="Urine_Ket" value="<?php echo $Urine_Ket; ?>"></td>
<td width ="275px"><label><strong>Urine Blood</strong></label></td>
<td>	<input type="text" id="Urine_Blood" name="Urine_Blood" value="<?php echo $Urine_Blood; ?>"></td></tr> -->
<td width ="275px"><label><strong></strong></label></td></tr>
<td width ="275px"><label><strong>Menst</strong></label></td>
               	<td><select id="Urine_Menst" name="Urine_Menst" >
                                 <option value="<?php echo $Urine_Menst_ID; ?>" ><?php echo $Urine_Menst; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID  = 1 or ID = 3 order by ID;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
                           </table>
                            </div>
                            </fieldset>
<a class="ptext"><font size="4"><b><i><u>Medication Intake</b></i></u></font></br></a>
     <fieldset>

<table class="table-xl table-striped table-bordered">
<thead class="thead-dark">
                <tr>
                    <th style="width: 10%">Date</th>
                    <th style="width: 15%">Medication Name</th>
                    <th style="width: 40%">Description & Details</th>
                    <th style="width: 10%">No. of tablets</th>
                    <th style="width: 15%">Signature</th>
                    <th style="width: 10%">SIgn</th>
                </tr>
            </thead>
            <td>	<input type="date"  id="In_Date" name="In_Date" value="<?php echo $In_Date; ?>"></td>
            <td>	<input type="text"  id="Med_Name" name="Med_Name" value="<?php echo $Med_Name; ?>"></td>
            <td>	<input type="text"  id="Med_Desc" name="Med_Desc" value="<?php echo $Med_Desc; ?>"></td>
            <td>	<input type="text"  id="Med_Qty" name="Med_Qty" value="<?php echo $Med_Qty; ?>"></td>
            <td><a id="Res_Signature" name="Res_Signature" ><img src="<?php echo '/enquiry/' . $Res_Signature; ?>" width="150" height="25" alt=""></td>
<td><button class="editbtn" type="submit" id="issignature" name="issignature" >Sign</button></td>
            </table></fieldset>

<a class="ptext"><font size="4"><b><i><u>Notes / Comments / Observations</b></i></u></font></br></a>
     <fieldset>
	<div class="input-group">
	<table>
<td><textarea id="Notes" name="Notes" value=""><?php echo $Notes; ?></textarea></td><tr>
                            </table>
                            </div>
                            </fieldset>

	<input type="hidden" name="Res_ID" value="<?php echo $ID; ?>">
	<input type="hidden" name="Enq_ID" value="<?php echo $Enq_ID; ?>">
	<input type="hidden" name="thisname" value="<?php echo $thisname; ?>">
	<input type="hidden" name="FirstName" value="<?php echo $FirstName; ?>">
	<input type="hidden" name="LastName" value="<?php echo $LastName; ?>">
	<input type="hidden" name="Medical_ID" value="<?php echo $Medical_ID; ?>">
	<input type="hidden" name="Signature" value="<?php echo $Signature; ?>">
			<button class="btn" type="submit" id="update" name="update" >Submit</button><a class="buttonstep" href="Med_Comp_Intake_Assess.php" target="_self">Reset</a>
		<?php else: ?>
			<a class="ctext"><font size="5"><b><i><u><br>Please select Patient for Assessment</b></i></u></font></br></a>
<!--			<button class="btn" type="submit" id="save" name="save" >Submit</button> -->
</p>
        </form>
		<?php endif ?>
  	<?php if (isset($_SESSION['message'])): ?>
		<div class="msg">
			<?php 
				echo $_SESSION['message']; 
				unset($_SESSION['message']);
			?>
		</div>
	<?php endif ?>
<?php $results = mysqli_query($db, "SELECT 
		`Res_ID`,
		`Enq_ID`,
    (select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Medical_Intake_Assess`.`Res_ID`) as `FirstName`,
    (select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Medical_Intake_Assess`.`Res_ID`) as `LastName`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `ID_Res_ID`,
    date_format((select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Medical_Intake_Assess`.`Res_ID`), '%d-%m-%Y') as `A_Date`,
ifnull(date_format(`Assess_Date`,  '%d-%m-%Y'), 'Not Assessed') as `Assess_Date`
	from
		`papa`.`Medical_Intake_Assess`
	order by 
	(select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Medical_Intake_Assess`.`Res_ID`) desc;"); ?>

<table>
	<thead>
		<tr>
			<th colspan="2">Name</th>
			<th>File Number & Status</th>
			<th>Admitted</th>
			<th>Assessed</th>
			<th>Edit</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['FirstName']; ?></td>
			<td><?php echo $row['LastName']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td><?php echo $row['A_Date']; ?></td>
			<td><?php echo $row['Assess_Date']; ?></td>
			<td>
			<td>
				<a href="Med_Comp_Intake_Assess.php?edit=<?php echo $row['Res_ID']; ?>" class="editbtn" >Edit</a>
			</td>
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

