<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
	include('../papa/mysqli_connect.php');

	// initialize variables
$operator=$_SESSION["id"];

			$Res_ID = $_POST['Res_ID'];
			$Enq_ID = $_POST['Enq_ID'];
			$D_Date = $_POST['ddate'];
			$thisname = $_POST['thisname'];
			$Medical_ID = $_POST['Medical_ID'];
			$Signature = mysqli_real_escape_string($db, $_POST['Signature']);
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$adate = mysqli_real_escape_string($db, $_POST['adate']);
			$ID_No = mysqli_real_escape_string($db, $_POST['ID_No']);
			$DOB = mysqli_real_escape_string($db, $_POST['DOB']);
			$Age = mysqli_real_escape_string($db, $_POST['Age']);
			$Gender = mysqli_real_escape_string($db, $_POST['Gender']);
			$Marital = mysqli_real_escape_string($db, $_POST['Marital']);
			$Children = $_POST['Children'];
			$Dependents_Desc = mysqli_real_escape_string($db, $_POST['Dependents_Desc']);
			$Country = $_POST['Country'];
			$A_History = mysqli_real_escape_string($db, $_POST['A_History']);
			$Region = $_POST['Region'];
			$Town = $_POST['Town'];
			$Employed_Desc = mysqli_real_escape_string($db, $_POST['Employed_Desc']);
			$Drug_of_Choice_1 = mysqli_real_escape_string($db, $_POST['Drug_of_Choice_1']);
			$Drug_of_Choice_2 = mysqli_real_escape_string($db, $_POST['Drug_of_Choice_2']);
			$Current_Medical_Cond = mysqli_real_escape_string($db, $_POST['Current_Medical_Cond']);
			$History_Eyes = $_POST['History_Eyes'];
			$History_Eyes_Desc = $_POST['History_Eyes_Desc'];
			$History_Ears = $_POST['History_Ears'];
			$History_Ears_Desc = $_POST['History_Ears_Desc'];
			$History_Nose = $_POST['History_Nose'];
			$History_Nose_Desc = $_POST['History_Nose_Desc'];
			$History_Heart = $_POST['History_Heart'];
			$History_Heart_Desc = $_POST['History_Heart_Desc'];
			$History_Blood = $_POST['History_Blood'];
			$History_Blood_Desc = $_POST['History_Blood_Desc'];
			$History_Resp = $_POST['History_Resp'];
			$History_Resp_Desc = $_POST['History_Resp_Desc'];
			$History_Digestive = $_POST['History_Digestive'];
			$History_Digestive_Desc = $_POST['History_Digestive_Desc'];
			$History_Kidney = $_POST['History_Kidney'];
			$History_Kidney_Desc = $_POST['History_Kidney_Desc'];
			$History_Neuro = $_POST['History_Neuro'];
			$History_Neuro_Desc = $_POST['History_Neuro_Desc'];
			$History_Endo = $_POST['History_Endo'];
			$History_Endo_Desc = $_POST['History_Endo_Desc'];
			$History_Skin = $_POST['History_Skin'];
			$History_Skin_Desc = $_POST['History_Skin_Desc'];
			$History_Muscle = $_POST['History_Muscle'];
			$History_Muscle_Desc = $_POST['History_Muscle_Desc'];
			$History_Mental = $_POST['History_Mental'];
			$History_Mental_Desc = $_POST['History_Mental_Desc'];
			$History_Phobia = $_POST['History_Phobia'];
			$History_Phobia_Desc = $_POST['History_Phobia_Desc'];
			$History_Tropical = $_POST['History_Tropical'];
			$History_Tropical_Desc = $_POST['History_Tropical_Desc'];
			$History_Growths = $_POST['History_Growths'];
			$History_Growths_Desc = $_POST['History_Growths_Desc'];
			$History_Sleep = $_POST['History_Sleep'];
			$History_Sleep_Desc = $_POST['History_Sleep_Desc'];
			$History_Allergy = $_POST['History_Allergy'];
			$History_Allergy_Desc = $_POST['History_Allergy_Desc'];
			$History_Medication = $_POST['History_Medication'];
			$History_Medication_Desc = $_POST['History_Medication_Desc'];
			$History_Pregnant = $_POST['History_Pregnant'];
			$History_Pregnant_Desc = $_POST['History_Pregnant_Desc'];
			$History_Exercise = $_POST['History_Exercise'];
			$History_Exercise_Desc = $_POST['History_Exercise_Desc'];
			$History_Surgery = $_POST['History_Surgery'];
			$History_Surgery_Desc = $_POST['History_Surgery_Desc'];
			$Substance_Alcohol = mysqli_real_escape_string($db, $_POST['Substance_Alcohol']);
			$Substance_Cigarettes = mysqli_real_escape_string($db, $_POST['Substance_Cigarettes']);
			$Substance_72_Hours = mysqli_real_escape_string($db, $_POST['Substance_72_Hours']);
			$Substance_Lifetime = mysqli_real_escape_string($db, $_POST['Substance_Lifetime']);
			$Substance_Duration = mysqli_real_escape_string($db, $_POST['Substance_Duration']);
			$Substance_Previous = mysqli_real_escape_string($db, $_POST['Substance_Previous']);
			$Substance_Sleeping = mysqli_real_escape_string($db, $_POST['Substance_Sleeping']);
			$Psych_Diagnosed = mysqli_real_escape_string($db, $_POST['Psych_Diagnosed']);
			$Psych_Treated = mysqli_real_escape_string($db, $_POST['Psych_Treated']);
			$Psych_Prescribed = mysqli_real_escape_string($db, $_POST['Psych_Prescribed']);
			$Psych_Suffered = mysqli_real_escape_string($db, $_POST['Psych_Suffered']);
			$Infect_HIV_Tested = mysqli_real_escape_string($db, $_POST['Infect_HIV_Tested']);
			$Infect_High_Risk = mysqli_real_escape_string($db, $_POST['Infect_High_Risk']);
			$Infect_HIV_Require_Test = $_POST['Infect_HIV_Require_Test'];
			$Infect_TB_Previous = mysqli_real_escape_string($db, $_POST['Infect_TB_Previous']);
			$Infect_TB_Exposed = mysqli_real_escape_string($db, $_POST['Infect_TB_Exposed']);
			$Infect_Hep_Previous = mysqli_real_escape_string($db, $_POST['Infect_Hep_Previous']);
			$Infect_Hep_Require_Test = $_POST['Infect_Hep_Require_Test'];
			$Infect_STD_Previous = mysqli_real_escape_string($db, $_POST['Infect_STD_Previous']);
			$Infect_STD_Require_Test = $_POST['Infect_STD_Require_Test'];
			$Mood_Feel = mysqli_real_escape_string($db, $_POST['Mood_Feel']);
			$Mood_Anxiety = mysqli_real_escape_string($db, $_POST['Mood_Anxiety']);
			$Mood_Suicidal = mysqli_real_escape_string($db, $_POST['Mood_Suicidal']);
			$Mood_Suicidal_Attempt = mysqli_real_escape_string($db, $_POST['Mood_Suicidal_Attempt']);
			$Mood_Cutting = mysqli_real_escape_string($db, $_POST['Mood_Cutting']);
			$Family_Heart = $_POST['Family_Heart'];
			$Family_Heart_Desc = $_POST['Family_Heart_Desc'];
			$Family_Seizure = $_POST['Family_Seizure'];
			$Family_Seizure_Desc = $_POST['Family_Seizure_Desc'];
			$Family_Eye = $_POST['Family_Eye'];
			$Family_Eye_Desc = $_POST['Family_Eye_Desc'];
			$Family_Diabetes = $_POST['Family_Diabetes'];
			$Family_Diabetes_Desc = $_POST['Family_Diabetes_Desc'];
			$Family_Cancer = $_POST['Family_Cancer'];
			$Family_Cancer_Desc = $_POST['Family_Cancer_Desc'];
			$Family_Asthma = $_POST['Family_Asthma'];
			$Family_Asthma_Desc = $_POST['Family_Asthma_Desc'];
			$Family_Hereditary = $_POST['Family_Hereditary'];
			$Family_Hereditary_Desc = $_POST['Family_Hereditary_Desc'];
			$Family_Psychiatric = $_POST['Family_Psychiatric'];
			$Family_Psychiatric_Desc = $_POST['Family_Psychiatric_Desc'];
			$Family_Addiction = $_POST['Family_Addiction'];
			$Family_Addiction_Desc = $_POST['Family_Addiction_Desc'];
			$Physical_Height = mysqli_real_escape_string($db, $_POST['Physical_Height']);
			$Physical_Weight = mysqli_real_escape_string($db, $_POST['Physical_Weight']);
			$Physical_BMI = mysqli_real_escape_string($db, $_POST['Physical_BMI']);
			$Physical_P_bpm = mysqli_real_escape_string($db, $_POST['Physical_P_bpm']);
			$Physical_BP = mysqli_real_escape_string($db, $_POST['Physical_BP']);
			$Physical_Resp = mysqli_real_escape_string($db, $_POST['Physical_Resp']);
			$Physical_HGT = mysqli_real_escape_string($db, $_POST['Physical_HGT']);
			$Physical_Temp = mysqli_real_escape_string($db, $_POST['Physical_Temp']);
			$Meds_Check= $_POST['Meds_Check'];
			$Physical_Appearance = $_POST['Physical_Appearance'];
			$Physical_Eye_External = $_POST['Physical_Eye_External'];
			$Physical_Ear_Mastoid = $_POST['Physical_Ear_Mastoid'];
			$Physical_Mouth = $_POST['Physical_Mouth'];
			$Physical_UR_Tract = $_POST['Physical_UR_Tract'];
			$Physical_LR_Tract = $_POST['Physical_LR_Tract'];
			$Physical_Heart_Sound = $_POST['Physical_Heart_Sound'];
			$Physical_Chest = $_POST['Physical_Chest'];
			$Physical_Vascular = $_POST['Physical_Vascular'];
			$Physical_Abdomen = $_POST['Physical_Abdomen'];
			$Physical_Limbs = $_POST['Physical_Limbs'];
			$Physical_Back = $_POST['Physical_Back'];
			$Physical_Skin = $_POST['Physical_Skin'];
			$Physical_Neuro = $_POST['Physical_Neuro'];
			$Physical_Thyroid = $_POST['Physical_Thyroid'];
/*			$Urine_Leuco = mysqli_real_escape_string($db, $_POST['Urine_Leuco']);
			$Urine_Nitrate = mysqli_real_escape_string($db, $_POST['Urine_Nitrate']);
			$Urine_Uro = mysqli_real_escape_string($db, $_POST['Urine_Uro']);
			$Urine_Prot = mysqli_real_escape_string($db, $_POST['Urine_Prot']);
			$Urine_Gluc = mysqli_real_escape_string($db, $_POST['Urine_Gluc']);
			$Urine_Bili = mysqli_real_escape_string($db, $_POST['Urine_Bili']);
			$Urine_Ket = mysqli_real_escape_string($db, $_POST['Urine_Ket']);
			$Urine_Blood = mysqli_real_escape_string($db, $_POST['Urine_Blood']);
			$Urine_Menst = $_POST['Urine_Menst'];*/
			$MedAid = $_POST['MedAid'];
			$Med_Aid_No = mysqli_real_escape_string($db, $_POST['Med_Aid_No']);
			$MedAidDesc = mysqli_real_escape_string($db, $_POST['MedAidDesc']);
			$Med_Aid_Main = mysqli_real_escape_string($db, $_POST['Med_Aid_Main']);
			$Med_Aid_Dependent = $_POST['Med_Aid_Dependent'];
			$In_Date = mysqli_real_escape_string($db, $_POST['In_Date']);
			$Med_Name = mysqli_real_escape_string($db, $_POST['Med_Name']);
			$Med_Desc = mysqli_real_escape_string($db, $_POST['Med_Desc']);
			$Med_Qty = $_POST['Med_Qty'];
			$Notes = mysqli_real_escape_string($db, $_POST['Notes']);

$DOB = !empty($DOB) ? "'$DOB'" : 'NULL';
$In_Date = !empty($In_Date) ? "'$In_Date'" : 'NULL';



if ($History_Eyes <> 1){$History_Eyes_Desc = NULL;}
if ($History_Ears <> 1){$History_Ears_Desc = NULL;}
if ($History_Nose <> 1){$History_Nose_Desc = NULL;}
if ($History_Heart <> 1){$History_Heart_Desc = NULL;}
if ($History_Blood <> 1){$History_Blood_Desc = NULL;}
if ($History_Resp <> 1){$History_Resp_Desc = NULL;}
if ($History_Digestive <> 1){$History_Digestive_Desc = NULL;}
if ($History_Kidney <> 1){$History_Kidney_Desc = NULL;}
if ($History_Neuro <> 1){$History_Neuro_Desc = NULL;}
if ($History_Endo <> 1){$History_Endo_Desc = NULL;}
if ($History_Skin <> 1){$History_Skin_Desc = NULL;}
if ($History_Muscle <> 1){$History_Muscle_Desc = NULL;}
if ($History_Mental <> 1){$History_Mental_Mental = NULL;}
if ($History_Phobia <> 1){$History_Phobia_Desc = NULL;}
if ($History_Tropical <> 1){$History_Tropical_Desc = NULL;}
if ($History_Growths <> 1){$History_Growths_Desc = NULL;}
if ($History_Sleep <> 1){$History_Sleep_Desc = NULL;}
if ($History_Allergy <> 1){$History_Allergy_Desc = NULL;}
if ($History_Medication <> 1){$History_Medication_Desc = NULL;}
if ($History_Pregnant <> 1){$History_Pregnant_Desc = NULL;}
if ($History_Exercise <> 1){$History_Exercise_Desc = NULL;}
if ($History_Surgery <> 1){$History_Surgery_Desc = NULL;}


if ($Family_Heart <> 1){$Family_Heart_Desc = NULL;}
if ($Family_Seizure <> 1){$Family_Seizure_Desc = NULL;}
if ($Family_Eye <> 1){$Family_Eye_Desc = NULL;}
if ($Family_Diabetes <> 1){$Family_Diabetes_Desc = NULL;}
if ($Family_Cancer <> 1){$Family_Cancer_Desc = NULL;}
if ($Family_Asthma <> 1){$Family_Asthma_Desc = NULL;}
if ($Family_Hereditary <> 1){$Family_Hereditary_Desc = NULL;}
if ($Family_Psychiatric <> 1){$Family_Psychiatric_Desc = NULL;}
if ($Family_Addiction <> 1){$Family_Addiction_Desc = NULL;}

if ($MedAid <> 1){$MedAid = NULL;}

	$sql = "UPDATE 
Medical_Intake_Assess
SET
Assess_Date ='$adate', 
Current_Medical_Cond ='$Current_Medical_Cond', 
Notes ='$Notes', 

History_Eyes = '$History_Eyes',
History_Eyes_Desc = '$History_Eyes_Desc',
History_Ears = '$History_Ears',
History_Ears_Desc = '$History_Ears_Desc',
History_Nose = '$History_Nose',
History_Nose_Desc = '$History_Nose_Desc',
History_Heart = '$History_Heart',
History_Heart_Desc= '$History_Heart_Desc',
History_Blood = '$History_Blood',
History_Blood_Desc = '$History_Blood_Desc',
History_Resp = '$History_Resp',
History_Resp_Desc = '$History_Resp_Desc',
History_Digestive = '$History_Digestive',
History_Digestive_Desc = '$History_Digestive_Desc',
History_Kidney = '$History_Kidney',
History_Kidney_Desc = '$History_Kidney_Desc',
History_Neuro = '$History_Neuro',
History_Neuro_Desc = '$History_Neuro_Desc',
History_Endo = '$History_Endo',
History_Endo_Desc = '$History_Endo_Desc',
History_Skin = '$History_Skin',
History_Skin_Desc = '$History_Skin_Desc',
History_Muscle = '$History_Muscle',
History_Muscle_Desc = '$History_Muscle_Desc',
History_Mental = '$History_Mental',
History_Mental_Desc = '$History_Mental_Desc',
History_Phobia = '$History_Phobia',
History_Phobia_Desc = '$History_Phobia_Desc',
History_Tropical = '$History_Tropical',
History_Tropical_Desc = '$History_Tropical_Desc',
History_Growths = '$History_Growths',
History_Growths_Desc = '$History_Growths_Desc',
History_Sleep = '$History_Sleep',
History_Sleep_Desc= '$History_Sleep_Desc',
History_Allergy = '$History_Allergy',
History_Allergy_Desc = '$History_Allergy_Desc',
History_Medication = '$History_Medication',
History_Medication_Desc = '$History_Medication_Desc',
History_Pregnant = '$History_Pregnant',
History_Pregnant_Desc = '$History_Pregnant_Desc',
History_Exercise = '$History_Exercise',
History_Exercise_Desc = '$History_Exercise_Desc',
History_Surgery = '$History_Surgery',
History_Surgery_Desc = '$History_Surgery_Desc',

Mood_Feel = '$Mood_Feel',
Mood_Anxiety = '$Mood_Anxiety',
Mood_Suicidal = '$Mood_Suicidal',
Mood_Suicidal_Attempt = '$Mood_Suicidal_Attempt',
Mood_Cutting = '$Mood_Cutting',

Family_Heart = '$Family_Heart',
Family_Heart_Desc = '$Family_Heart_Desc',
Family_Seizure = '$Family_Seizure',
Family_Seizure_Desc = '$Family_Seizure_Desc',
Family_Eye = '$Family_Eye',
Family_Eye_Desc = '$Family_Eye_Desc',
Family_Diabetes = '$Family_Diabetes',
Family_Diabetes_Desc = '$Family_Diabetes_Desc',
Family_Cancer = '$Family_Cancer',
Family_Cancer_Desc = '$Family_Cancer_Desc',
Family_Asthma = '$Family_Asthma',
Family_Asthma_Desc = '$Family_Asthma_Desc',
Family_Hereditary = '$Family_Hereditary',
Family_Hereditary_Desc = '$Family_Hereditary_Desc',
Family_Psychiatric = '$Family_Psychiatric',
Family_Psychiatric_Desc = '$Family_Psychiatric_Desc',
Family_Addiction = '$Family_Addiction',
Family_Addiction_Desc = '$Family_Addiction_Desc',

Substance_Alcohol = '$Substance_Alcohol',
Substance_Cigarettes = '$Substance_Cigarettes',
Substance_72_Hours = '$Substance_72_Hours',
Substance_Lifetime = '$Substance_Lifetime',
Substance_Duration = '$Substance_Duration',
Substance_Previous = '$Substance_Previous',
Substance_Sleeping = '$Substance_Sleeping',

Physical_Height = '$Physical_Height',
Physical_Weight = '$Physical_Weight',
Physical_BMI = '$Physical_BMI',
Physical_BP = '$Physical_BP',
Physical_P_bpm = '$Physical_P_bpm',
Physical_Resp = '$Physical_Resp',
Physical_HGT = '$Physical_HGT',
Physical_Temp = '$Physical_Temp',
Physical_Appearance = '$Physical_Appearance',
Physical_Eye_External = '$Physical_Eye_External',
Physical_Ear_Mastoid = '$Physical_Ear_Mastoid',
Physical_Mouth = '$Physical_Mouth',
Physical_UR_Tract = '$Physical_UR_Tract',
Physical_LR_Tract = '$Physical_LR_Tract',
Physical_Heart_Sound = '$Physical_Heart_Sound',
Physical_Chest = '$Physical_Chest',
Physical_Vascular = '$Physical_Vascular',
Physical_Abdomen = '$Physical_Abdomen',
Physical_Limbs = '$Physical_Limbs',
Physical_Back = '$Physical_Back',
Physical_Skin = '$Physical_Skin',
Physical_Neuro = '$Physical_Neuro',
Physical_Thyroid = '$Physical_Thyroid',

Psych_Diagnosed = '$Psych_Diagnosed',
Psych_Treated = '$Psych_Treated',
Psych_Prescribed = '$Psych_Prescribed',
Psych_Suffered = '$Psych_Suffered',

Infect_HIV_Tested = '$Infect_HIV_Tested',
Infect_High_Risk = '$Infect_High_Risk',
Infect_HIV_Require_Test = '$Infect_HIV_Require_Test',
Infect_TB_Previous = '$Infect_TB_Previous',
Infect_TB_Exposed = '$Infect_TB_Exposed',
Infect_Hep_Previous = '$Infect_Hep_Previous',
Infect_Hep_Require_Test = '$Infect_Hep_Require_Test',
Infect_STD_Previous = '$Infect_STD_Previous',
Infect_STD_Require_Test = '$Infect_STD_Require_Test'

WHERE Res_ID = '$Res_ID';";
//		echo $sql . " sql </br>"; ?><br><?php
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Assessment File Updated!" . "</i>"; 

	$sqle = "UPDATE 
Enquiry
SET
ID_No ='$ID_No', 
DOB =$DOB, 
Age ='$Age', 
Male_Female ='$Gender', 
Marital ='$Marital', 
Children ='$Children',
Dependents_Desc ='$Dependents_Desc',
Country ='$Country', 
Area ='$Region', 
Town ='$Town', 
EmployedDesc = '$Employed_Desc',
MedAid = '$MedAid'

WHERE ID = '$Enq_ID';";

		mysqli_query($db, $sqle);
		$_SESSION['message'] = "<i>" . "Enquiry file Updated!" . "</i>"; 
//		echo $sqle . " sqle  sess " . $_SESSION['message']; ?><br><?php
//		header('location: /Medical/Med_Comp_Intake_Assess.php?edit='.$Res_ID);
 

	$sqlm="UPDATE 
Medical 
SET
Drug_of_Choice_1 = '$Drug_of_Choice_1',
Drug_of_Choice_2 = '$Drug_of_Choice_2',
Med_Aid_No = '$Med_Aid_No',
MedAidDesc = '$MedAidDesc',
Med_Aid_Main = '$Med_Aid_Main',
Med_Aid_Dependent = '$Med_Aid_Dependent'

WHERE Enq_ID='$Enq_ID'";
		mysqli_query($db, $sqlm);
		$_SESSION['message'] = "<i>" . "Medical file Updated!" . "</i>"; 
//		echo $sqlm . " sqlm  sess " . $_SESSION['message']; ?><br><?php
//		header('location: /Medical/Med_Comp_Intake_Assess.php?edit='.$Res_ID);


	$sqlw="INSERT 
    INTO 
    Medical_Weekly_Assess (A_Height, A_Weight, Medical_ID, Enq_ID, Res_ID, Assess_Date, Physical_BP, Physical_P_bpm, Physical_Height, Physical_Weight, Meds_Check, Signature) 
    VALUES 
('$Physical_Height',
'$Physical_Weight',
'$Medical_ID',
'$Enq_ID',
'$Res_ID',
curdate(),
'$Physical_BP', 
'$Physical_P_bpm', 
'$Physical_Height',
'$Physical_Weight', 
'$Meds_Check', 
'$Signature')
ON DUPLICATE KEY UPDATE
	Assess_Date = curdate(),
    Physical_BP = '$Physical_BP', 
    Physical_P_bpm = '$Physical_P_bpm', 
    Physical_Height = '$Physical_Height',
    Physical_Weight = '$Physical_Weight', 
    Meds_Check = '$Meds_Check', 
    Signature = '$Signature';";
//		echo $sqlw . " sqlw </br>"; ?><br><?php
		mysqli_query($db, $sqlw);
		$_SESSION['message'] = "<i>" . "Medical Weekly Assess File Updated!" . "</i>"; 

	$sqlmi="INSERT IGNORE
    INTO 
    `Medication_Intake` (`Res_ID`, `In_Date`, `Med_Name`, `Med_Desc`, `Med_Qty`, `Staff_Name`, `Signature`) 
    VALUES 
('$Res_ID',
$In_Date,
'$Med_Name',
'$Med_Desc',
'$Med_Qty',
'$thisname',
'$Signature')
ON DUPLICATE KEY UPDATE
	`In_Date` = $In_Date,
	`Med_Name` = '$Med_Name',
	`Med_Desc` = '$Med_Desc',
	`Med_Qty` = '$Med_Qty',    
	`Staff_Name` = '$thisname',
	`Signature` = '$Signature';";
		mysqli_query($db, $sqlmi);
		$_SESSION['message'] = "<i>" . "Medication Intake Form Updated!" . "</i>"; 
//		echo $sqlmi. " sqlmi </br>"; ?><br><?php echo " is set " . $_POST['issignature'];

	if(isset($_POST['update'])){
	header('location: /Medical/Med_Comp_Intake_Assess.php?edit='.$Res_ID);
}
	if(isset($_POST['issignature'])){
	header('location: /enquiry/pad/medication_Resident_index.php?edit='.$Res_ID.'&firstname='.$FirstName);
}

?>
<input type="button" value="Continue" class="homebutton" id="btnHome" 
onClick="document.location.href='/Medical/Med_Comp_Intake_Assess.php?edit=<?php echo $Res_ID; ?>'"/>
