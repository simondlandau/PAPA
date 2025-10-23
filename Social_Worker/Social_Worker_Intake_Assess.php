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
		$_SESSION['rowid'] = $ID;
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

$sql="SELECT CFName, CLName, SW_Reg_No, Signature, Status from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$SW_Reg_No = $n['SW_Reg_No'];
			$Signature = $n['Signature'];
			$Note_Signature = $n['Signature'];
			$swstatus = $n['Status'];

 	        if ($swstatus == 10 or $operator == 1) {
 	        	$new_SW_Name = $cfname;
 	        	$new_SW_Signature = $Signature;
 	        	}
 	
 	        if ($swstatus == 99) {
 	        	$new_Mgmt_Name = $cfname;
 	        	$new_Mgmt_Signature = $Signature;
 	        	}
if ($update == true) { 	
		$sql="SELECT 
		`Assess_Date` as `Assess_Date`,
		`Res_ID`,
		`Enq_ID`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `S_Worker_Intake_Assess`.`Enq_ID`) as `ID_Res_ID`,
    (select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `S_Worker_Intake_Assess`.`Res_ID`) as `FirstName`,
    (select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `S_Worker_Intake_Assess`.`Res_ID`) as `LastName`,
    date_format((select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `S_Worker_Intake_Assess`.`Res_ID`), '%d-%m-%Y') as `A_Date`,
    (select
		`ID_No`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`) as `ID_No`,
    (select
		`DOB`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`) as `DOB`,
	(select
		`Age`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`) as `Age`,
	(select
		`Male_Female`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`) as `Gender`,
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
				`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`)) as `Marital`,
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
				`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`)) as `Marital_ID`,
			(select
				`LegalActionDesc`
			from
				`Enquiry`
			where
				`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`) as `Legal_Desc`,
	(select
		`PsychEval`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `S_Worker_Intake_Assess`.`Enq_ID`) as `PsychEval`,
	(select
		`EmployedDesc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`) as `EmployedDesc`,
	`Criminal_Record`,
	ifnull((select
		`Children`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`), '0') as `Children`,
	if((select
		`Dependents_Desc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`) is null
	or 
    (select
		`Dependents_Desc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`) = '',
	'No Information',
	(select
		`Dependents_Desc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `S_Worker_Intake_Assess`.`Enq_ID`)) as `Dependents_Desc`,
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
									`S_Worker_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`)) as `Drug_of_Choice_1`,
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
									`S_Worker_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`)) as `Drug_of_Choice_1_ID`,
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
									`S_Worker_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`)) as `Drug_of_Choice_2`,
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
									`S_Worker_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`)) as `Drug_of_Choice_2_ID`,
	(select
		`Other_Addictions`
			from
		`papa`.`Medical`
			where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`) as `Other_Addictions`,
	`Education`,
	(select
		`History_Allergy_Desc`
	from
		`papa`.`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `History_Allergy_Desc`,
	(select
		`Current_Medical_Cond`
	from
		`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Current_Medical_Cond`,
	`Age_Experiment`,
	(select
		`Substance_Sleeping`
	from
		`papa`.`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Substance_Sleeping`,
    
    -- ***INSERT PROCEDURE SUBSTANCE_USED*** 
    
    
    `Why_Start`,
    `Psych_Previous`,
    `Family_Addiction`,
    `Stop_Query`,
	(select
		`Previous`
	from
		`papa`.`Medical`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`) as `Previous`,
    `Hospital_Query`,
	(select
		`Psych_Diagnosed`
	from
		`papa`.`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Psych_Diagnosed`,
	(select
		`Psych_Suffered`
	from
		`papa`.`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Psych_Suffered`,
	(select
		`Psych_Treated`
	from
		`papa`.`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Previous_Psychiatrist`,
	(select
		`Psych_Prescribed`
	from
		`papa`.`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Previous_Psychiatric`,
	`Family_History`,
	`School_Work_History`,
	`Previous_Treatment`,
	`Criminal_History`,
	`Trauma_History`,
	`Home_Life_to_papa`,
    (select
		`Infect_High_Risk`
	from
		`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Infect_High_Risk`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = 
        (select
		`Infect_HIV_Require_Test`
		from
		`Medical_Intake_Assess`
        where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`)) as `Infect_HIV_Require_Test`,
	(select
		`Infect_HIV_Require_Test`
	from
		`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Infect_HIV_Require_Test_ID`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = 
        (select
		`Infect_Hep_Require_Test`
		from
		`Medical_Intake_Assess`
        where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`)) as `Infect_Hep_Require_Test`,
    (select
		`Infect_Hep_Previous`
	from
		`Medical_Intake_Assess`
        where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Infect_Hep_Previous`,
	(select
		`Infect_Hep_Require_Test`
	from
		`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Infect_Hep_Require_Test_ID`,
    (select
		`Infect_STD_Previous`
	from
		`Medical_Intake_Assess`
        where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Infect_STD_Previous`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = 
        (select
		`Infect_STD_Require_Test`
		from
		`Medical_Intake_Assess`
        where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`)) as `Infect_STD_Require_Test`,
	(select
		`Infect_STD_Require_Test`
	from
		`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Infect_STD_Require_Test_ID`,
	(select
		`Mood_Anxiety`
	from
		`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Mood_Anxiety`,
	`Depression`,
    	(select
		`Mood_Suicidal`
	from
		`Medical_Intake_Assess`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Mood_Suicidal`,
	`Sleep_Patterns`,
	(select
		`Eating_Desc`
	from
		`Medical`
	where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`) as `Eating_Desc`,
    	(select
		`Mood_Cutting`
	from
		`Medical_Intake_Assess`
    where
		`S_Worker_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Mood_Cutting`,
	`Strengths`,
    `Goals_Achieve`,
    `Immediate_Concerns`,
    `Risk_Assessment`,
    `General_Comments`,
    `Treatment_Recommendation_Goals`,
    `Eligible`,
    `Assessments_Complete`,
    `Sign_Date`,
    if(`SW_Name` is null
    or `SW_Name` = '',
    '$new_SW_Name',
    `SW_Name`) as `SW_Name`,
    if(`SW_Signature` is null
    or `SW_Signature` = '',
    '$new_SW_Signature',
    `SW_Signature`) as `SW_Signature`,
    if(`Mgmt_Name` is null
    or `Mgmt_Name` = '',
    '$new_Mgmt_Name',
    `Mgmt_Name`) as `Mgmt_Name`,
    if(`Mgmt_Signature` is null
    or `Mgmt_Signature` = '',
    '$new_Mgmt_Signature',
    `Mgmt_Signature`) as `Mgmt_Signature`
	from
		`papa`.`S_Worker_Intake_Assess`
	where
		`Res_ID` = $ID;";
		
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$Assess_Date = $n['Assess_Date'];
			$Res_ID = $n['Res_ID'];
			$Enq_ID = $n['Enq_ID'];			
		$_SESSION['enqid'] = $Enq_ID;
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
			$Employed_Desc = $n['EmployedDesc'];			
			$Drug_of_Choice_1 = $n['Drug_of_Choice_1'];			
			$Drug_of_Choice_1_ID = $n['Drug_of_Choice_1_ID'];			
			$Drug_of_Choice_2 = $n['Drug_of_Choice_2'];			
			$Drug_of_Choice_2_ID = $n['Drug_of_Choice_2_ID'];			
			$Other_Addictions = $n['Other_Addictions'];
			$PsychEval = $n['PsychEval'];
			$Current_Medical_Cond = $n['Current_Medical_Cond'];
			$Legal_Desc = $n['Legal_Desc'];
			$Criminal_Record = $n['Criminal_Record'];
			$Education = $n['Education'];
			$Age_Experiment = $n['Age_Experiment'];
			$Why_Start = $n['Why_Start'];			
			$Family_Addiction = $n['Family_Addiction'];			
			$Stop_Query = $n['Stop_Query'];			
			$Previous = $n['Previous'];			
			$Hospital_Query = $n['Hospital_Query'];			
			$Psych_Previous = $n['Psych_Previous'];			
			$Family_History = $n['Family_History'];			
			$School_Work_History = $n['School_Work_History'];			
			$Previous_Treatment = $n['Previous_Treatment'];			
			$Criminal_History = $n['Criminal_History'];			
			$Trauma_History = $n['Trauma_History'];	
			$Home_Life_to_papa = $n['Home_Life_to_papa'];			
			$Eating_Desc = $n['Eating_Desc'];			
			$Depression = $n['Depression'];			
			$Strengths = $n['Strengths'];			
			$Goals_Achieve = $n['Goals_Achieve'];			
			$Immediate_Concerns = $n['Immediate_Concerns'];			
			$Substance_Sleeping = $n['Substance_Sleeping'];			
			$Risk_Assessment = $n['Risk_Assessment'];
			$General_Comments = $n['General_Comments'];
			$Treatment_Recommendation_Goals = $n['Treatment_Recommendation_Goals'];
			$Eligible = $n['Eligible'];			
			$Assessments_Complete = $n['Assessments_Complete'];			
			$History_Allergy_Desc = $n['History_Allergy_Desc'];			
			$Mood_Anxiety = $n['Mood_Anxiety'];			
			$Mood_Suicidal = $n['Mood_Suicidal'];			
			$Sleep_Patterns = $n['Sleep_Patterns'];			
			$Mood_Suicidal_Attempt = $n['Mood_Suicidal_Attempt'];			
			$Mood_Cutting = $n['Mood_Cutting'];			
			$Psych_Diagnosed = $n['Psych_Diagnosed'];			
			$Previous_Psychiatrist = $n['Previous_Psychiatrist'];			
			$Previous_Psychiatric = $n['Previous_Psychiatric'];			
			$Psych_Suffered = $n['Psych_Suffered'];			
			$Infect_High_Risk = $n['Infect_High_Risk'];			
			$Infect_HIV_Require_Test = $n['Infect_HIV_Require_Test'];			
			$Infect_HIV_Require_Test_ID = $n['Infect_HIV_Require_Test_ID'];			
			$Infect_Hep_Previous = $n['Infect_Hep_Previous'];			
			$Infect_Hep_Require_Test = $n['Infect_Hep_Require_Test'];			
			$Infect_Hep_Require_Test_ID = $n['Infect_Hep_Require_Test_ID'];			
			$Infect_STD_Previous = $n['Infect_STD_Previous'];			
			$Infect_STD_Require_Test = $n['Infect_STD_Require_Test'];			
			$Infect_STD_Require_Test_ID = $n['Infect_STD_Require_Test_ID'];			
			$Sign_Date = $n['Sign_Date'];
			$SW_Name = $n['SW_Name'];
			$SW_Signature = $n['SW_Signature'];
			$Mgmt_Name = $n['Mgmt_Name'];
			$Mgmt_Signature = $n['Mgmt_Signature'];

}
?>
<!DOCTYPE html>
<html>
<head>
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
  padding: 45px;
  background-color: grey;
}
.ptext {
	padding: 25px;
	color: orange;
}
.rtext {
	padding: 25px;
	color: red;
}
.ltext {
	padding: 25px;
}
.ntext {
	color: orange;
}
 #Gender {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:60px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Gender:focus {
    background-color:lightblue;
    color: grey;
    width:75px;
    height:20px;
    font-size:12px;
}
 #Marital {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:75px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Marital:focus {
    background-color:lightblue;
    color: grey;
    width:60px;
    height:20px;
    font-size:12px;
}
 #Mgmt_Name {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:75px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Mgmt_Name:focus {
    background-color:lightblue;
    color: grey;
    width:60px;
    height:20px;
    font-size:12px;
}
 #Drug_of_Choice_1 {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Drug_of_Choice_1:focus {
    background-color:lightblue;
    color: grey;
    width:125px;
    height:20px;
    font-size:12px;
}
 #Drug_of_Choice_2 {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Drug_of_Choice_2:focus {
    background-color:lightblue;
    color: grey;
    width:125px;
    height:20px;
    font-size:12px;
}
 #Age {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:50px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Age:focus {
    background-color:lightblue;
    color: grey;
    width:50px;
    height:20px;
    font-size:12px;
}
 #Children {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:50px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Children:focus {
    background-color:lightblue;
    color: grey;
    width:50px;
    height:20px;
    font-size:12px;
}
 #Criminal_Record {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Criminal_Record:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Employed_Desc {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Employed_Desc:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #PsychEval {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#PsychEval:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Psych_Previous {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Psych_Previous:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Infect_High_Risk {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Infect_High_Risk:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Infect_HIV_Require_Test {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:75px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Infect_HIV_Require_Test:focus {
    background-color:lightblue;
    color: grey;
    width:60px;
    height:20px;
    font-size:12px;
}
 #Infect_Hep_Previous {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Infect_Hep_Previous:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Infect_Hep_Require_Test {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:75px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Infect_Hep_Require_Test:focus {
    background-color:lightblue;
    color: grey;
    width:60px;
    height:20px;
    font-size:12px;
}
 #Infect_STD_Previous {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Infect_STD_Previous:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Infect_STD_Require_Test {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:75px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Infect_STD_Require_Test:focus {
    background-color:lightblue;
    color: grey;
    width:60px;
    height:20px;
    font-size:12px;
}
 #Mood_Anxiety {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Mood_Anxiety:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Depression {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Depression:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Mood_Suicidal {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Mood_Suicidal:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Sleep_Patterns {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Sleep_Patterns:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Eating_Desc {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Eating_Desc:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Substance_Sleeping {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Substance_Sleeping:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Mood_Cutting {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Mood_Cutting:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Strengths {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Strengths:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Goals_Achieve {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Goals_Achieve:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Immediate_Concerns {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Immediate_Concerns:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Risk_Assessment {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Risk_Assessment:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #General_Comments {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#General_Comments:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Treatment_Recommendation_Goals {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Treatment_Recommendation_Goals:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Eligible {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Eligible:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Assessments_Complete {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Assessments_Complete:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Family_History {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:650px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Family_History:focus {
    background-color:lightblue;
    color: grey;
    width:650px;
    height:160px;
    font-size:12px;
}
 #School_Work_History {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:650px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#School_Work_History:focus {
    background-color:lightblue;
    color: grey;
    width:650px;
    height:100px;
    font-size:12px;
}
 #Previous_Treatment {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:650px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Previous_Treatment:focus {
    background-color:lightblue;
    color: grey;
    width:650px;
    height:80px;
    font-size:12px;
}
 #Criminal_History {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:650px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Criminal_History:focus {
    background-color:lightblue;
    color: grey;
    width:650px;
    height:80px;
    font-size:12px;
}
 #Trauma_History {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:650px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Trauma_History:focus {
    background-color:lightblue;
    color: grey;
    width:650px;
    height:160px;
    font-size:12px;
}
 #Home_Life_to_papa {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:650px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Home_Life_to_papa:focus {
    background-color:lightblue;
    color: grey;
    width:650px;
    height:160px;
    font-size:12px;
}
 #Legal_Desc {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Legal_Desc:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Age_Experiment {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Age_Experiment:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Why_Start {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Why_Start:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Previous {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Previous:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Stop_Query {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Stop_Query:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Family_Addiction {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Family_Addiction:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Education {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Education:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Hospital_Query {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:450px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Hospital_Query:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #History_Allergy_Desc {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#History_Allergy_Desc:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Current_Medical_Cond {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Current_Medical_Cond:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Other_Addictions {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:250px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Other_Addictions:focus {
    background-color:lightblue;
    color: grey;
    width:400px;
    height:40px;
    font-size:12px;
}
 #Dependents_Desc {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:175px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Dependents_Desc:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:20px;
    font-size:12px;
}
  #adate {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:120px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#adate:focus {
    background-color:lightgrey;
    width:120px;
    height:20px;
    font-size:12px;
}
  #Sign_Date {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:120px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Sign_Date:focus {
    background-color:lightgrey;
    width:120px;
    height:20px;
    font-size:12px;
}
  #DOB {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:120px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#DOB:focus {
    background-color:lightgrey;
    width:120px;
    height:20px;
    font-size:12px;
}


</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Social Worker Intake) - "));
</script>
	<script src="../enquiry/js/jquery.min.js"></script>
	<script src="../enquiry/js/condition.js"></script>
	<script src="./js/onchange.js"></script>

<link rel="stylesheet" href="bootstrap.min.css" type='text/css' />
<!-- <link rel="stylesheet" href="/enquiry/css/sw_intake_assess_comp.css" type='text/css' /> -->

 <link rel="shortcut icon" href="../papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="../papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="Social_Worker_Intake_Assess_Server.php" >
 			<font color="blue" size="6">Hi <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Please Complete the Social Worker Intake Assessment.</font></br>
<p>
        <a href="/papa/call_papa_menu.php" class="btn btn-primary btn-sm">Menu</a>

 		<?php include("../papa/database.php"); ?>
        		<?php if ($update == true): ?>
<a class="btn btn-warning btn-sm" href="Social_Worker_Intake_Assess.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>
    <a class="btn btn-info btn-sm" href="/papa/php_pages/ITP06.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
		<?php else: ?>
		<font color="lightgreen" size="4px">Please select a Resident - <i>(use <b>'Ctrl + F'</b> to search)</i>
		<?php endif ?>
 <container>
			<?php if ($update == true): ?>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Patient Details</th>
                </tr>
            </thead>
	<tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Patient Name:</strong></a></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong> Admission Date: </strong></label></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong> Assessment Date: </strong></label></td></tr>
<tr></font>
<td></label><a class="ltext"><font size="2" color="yellow"><?php echo " " . $FirstName . " " . $LastName . " ";?></font></td>
<td><font size="2" color="yellow"><?php echo " " . $A_Date . " ";?></font></td>
<td>
<input type="date" id="adate" name="adate" required onchange="saveAssessment_Date(this);" value="<?php echo $Assess_Date; ?>"></td>
</tr><tr>

<td><label><a class="ptext"><font size="3" color="orange"><strong>Date of Birth:</strong></label></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Gender:</strong></label></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Age:</strong></label></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Relationship:</strong></label></td></tr>
<tr>
<td><input type="date"name="DOB" id="DOB" onchange="saveDOB(this);"  value="<?php echo $DOB; ?>"></td>
               	<td><select id="Gender" name="Gender" required onchange="saveGender(this);">
                                 <option value="<?php echo $Gender; ?>" ><?php echo $Gender; ?></option> 
                    <?php
                    $sql="select ID, Gender from YNU where ID < 4 order by Gender;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Gender']}\" " . ($amenu == $row['Gender'] ? " selected" : "") . ">{$row['Gender']}</option>");
                                }
                                ?>
                            </select></td>
<td><input type="number" id="Age" name="Age"  min="10" max="100" step="1" onchange="saveAge(this);" value="<?php echo $Age; ?>"></td>
               	<td><select id="Marital" name="Marital" onchange="saveMarital(this);">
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
<td><label><a class="ptext"><font size="3" color="orange"><strong>Children:</strong></label></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Age & Gender:</strong></label></td></tr>
<tr>
<td><input type="number" id="Children" name="Children" min="0" max="10" step="1" onchange="saveChildren(this);" value="<?php echo $Children; ?>"></td>
<td><input type="text" id="Dependents_Desc" name="Dependents_Desc"  onchange="saveDependents_Desc(this);" value="<?php echo $Dependents_Desc; ?>"></td></tr>
                            <tr>
		<td>  <label for="Drug_of_Choice_1"><a class="ptext"><font size="3" color="orange"><strong>Primary Drug of Choice</strong></label></td>
		<td>  <label for="Drug_of_Choice_2"><a class="ptext"><font size="3" color="orange"><strong>Secondary Drug of Choice</strong></i></label></td>
		<td><label for="Other_Addictions"><a class="ptext"><font size="3" color="orange"><strong>Other Addictions:</strong></label></td></tr><tr>
             	<td><select id="Drug_of_Choice_1" name="Drug_of_Choice_1" onchange="saveDOCone(this);">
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
             	<td><select id="Drug_of_Choice_2" name="Drug_of_Choice_2" onchange="saveDOCtwo(this);">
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
		<td><textarea id="Other_Addictions" name="Other_Addictions" onchange="saveDOCother(this);" value=""><?php echo $Other_Addictions; ?>
		</textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Diagnosed Psychiatric condition:</strong></label></td>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Any outstanding legal matters:</strong></label></td>
<tr>
<td colspan="2"><textarea id="PsychEval" name="PsychEval" onchange="savePsychEval(this);" value=""><?php echo $PsychEval; ?></textarea></td>
<td colspan="2"><textarea id="Legal_Desc" name="Legal_Desc" onchange="saveLegal_Desc(this);" value=""><?php echo $Legal_Desc; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Criminal Record:</strong></label></td>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Occupation:</strong></label></td>
</tr>
<tr>
<td colspan="2"><textarea id="Criminal_Record" name="Criminal_Record" onchange="saveCriminal_Record(this);" value=""><?php echo $Criminal_Record; ?></textarea></td>
<td colspan="2"><textarea id="Employed_Desc" name="Employed_Desc"  onchange="saveEmployed_Desc(this);" value=""><?php echo $Employed_Desc; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Education:</strong></label></td></tr>
<tr>
<td colspan="2"><textarea id="Education" name="Education"  onchange="saveEducation(this);" value=""><?php echo $Education; ?></textarea></td>
</tr>
                            </table>
                            </div>
                            </fieldset>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Current Medical Conditions</th>
                </tr>
            </thead>
	<tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Allergies:</strong></label></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Current Medication:</strong></label></td></tr>
<tr>
<td><textarea id="History_Allergy_Desc" name="History_Allergy_Desc" onchange="saveHistory_Allergy_Desc(this);" value=""><?php echo $History_Allergy_Desc; ?></textarea></td>
<td><textarea id="Current_Medical_Cond" name="Current_Medical_Cond" onchange="saveCurrent_Medical_Cond(this);" value=""><?php echo $Current_Medical_Cond; ?></textarea></td></tr>
                            </table>
                            </div>
                            </fieldset>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Substance Use History</th>
                </tr>
            </thead>
	<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>At what age did you first experiment with alcohol and/or substances?</strong></label></tr>
<tr>
<td colspan="2"><textarea id="Age_Experiment" name="Age_Experiment" onchange="saveAge_Experiment(this);" value=""><?php echo $Age_Experiment; ?></textarea></td></tr>
</table>
	</div>
		</fieldset>
<!-- *** DROP DOWN SUBSTANCES START *** -->
<?php
$sql = "select 
	(select
		`Drug`
	from
		`Drug_of_Choice`
    where
		`Drug_of_Choice`.`ID` = `Substance`) as `Substance` ,
	`started` ,
	`Last_Year`,
	`How_Often`,
    `id`
    from `Substance_Used` where `Res_ID` = $Res_ID;";
echo "<div class='row'>";
echo "<div class='col-md-6 head'>";
echo "<div class = 'ptext'><font face='Arial, sans-serif'><font size='3' color='orange'><strong>What substances have you tried in your lifetime?<div class='float-right'>";
echo "<a href='edit.php?function=new&resid=$Res_ID' class='btn btn-success btn-xs'><i class='plus'></i> Add Substance</a>";
echo "</div>
        </div>";
echo "<table class='table table-sm table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th><font size='2'><strong>Substance</th>
                    <th><font size='2'>Age  you started?</th>
                    <th><font size='2'>In the past year?</th>
                    <th><font size='2'>How often?</th>
                    <th colspan='2'><font size='2'><i>Action</i></th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 4; $j++) { // we're expecting three attributes
          echo "<td><font size='2'>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><font size='2'><a href='edit.php?function=edit&id=$row[4]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a></td>";
     echo "  <td><font size='2'><a href='delete.php?function=delete&id=$row[4]&resid=$Res_ID' class='btn btn-danger btn-sm'>Delete</a></td>";
     echo "</tr>";
}
echo "</table>";

?>
<!-- *** DROP DOWN SUBSTANCES END *** -->
	<tr>
		</div>
                            </div>
                            </fieldset>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
	<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Why did you first start using substances and/or alcohol?</strong></label></tr>
<tr>
<td colspan="2"><textarea id="Why_Start" name="Why_Start" onchange="saveWhy_Start(this);" value=""><?php echo $Why_Start; ?></textarea></td></tr>
	<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Does anyone in your family abuse alcohol or substances?</strong></label></tr>
<tr>
<td colspan="2"><textarea id="Family_Addiction" name="Family_Addiction" onchange="saveFamily_Addiction(this);" value=""><?php echo $Family_Addiction; ?></textarea></td></tr>
	<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Do you want to stop and why?</strong></label></tr>
<tr>
<td colspan="2"><textarea id="Stop_Query" name="Stop_Query" onchange="saveStop_Query(this);" value=""><?php echo $Stop_Query; ?></textarea></td></tr>

                            </table>
                            </div>
                            </fieldset>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Substance abuse and Psychiatric Treatment History</th>
                </tr>
            </thead>
	<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Have you attempted treatment before? If yes, when and where?</strong></label></tr>
<tr>
<td colspan="2"><textarea id="Previous" name="Previous" onchange="savePrevious(this);" value=""><?php echo $Previous; ?></textarea></td></tr>
	<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever been hospitalised for addiction related or psychiatric problems?</strong></label></tr>
<tr>
<td colspan="2"><textarea id="Hospital_Query" name="Hospital_Query" onchange="saveHospital_Query(this);" value=""><?php echo $Hospital_Query; ?></textarea></td></tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Have you seen a psychiatrist or psychologist before, if yes, why?</strong></label></tr>
<tr>
<td><label><a class="ptext"><font size="2" color="orange"><strong><i> Diagnosed</strong></a></td>
<td><label><a class="ptext"><font size="2" color="orange"><strong><i>  Psychiatrist </strong></label></td>
<td><label><a class="ptext"><font size="2" color="orange"><strong><i>  Prescribed </strong></label></td>
<td><label><a class="ptext"><font size="2" color="orange"><strong><i>  Suffered </strong></i></label></td></tr>
<tr></font>
<td></label><a class="ltext"><font size="2" color="yellow"><?php echo " " . $Psych_Diagnosed . " ";?></font></td>
<td></label><a class="ltext"><font size="2" color="yellow"><?php echo " " . $Previous_Psychiatrist . " ";?></font></td>
<td></label><a class="ltext"><font size="2" color="yellow"><?php echo " " . $Previous_Psychiatric . " ";?></font></td>
<td></label><a class="ltext"><font size="2" color="yellow"><?php echo " " . $Psych_Suffered . " ";?></font></td></tr>
<tr>
<td colspan="2"><textarea id="Psych_Previous" name="Psych_Previous" onchange="savePsych_Previous(this);" value=""><?php echo $Psych_Previous; ?></textarea></td></tr>

                            </table>
                            </div>
                            </fieldset>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Family History:</th>
                </tr>
            </thead>
	<tr>
<td colspan="2"><textarea id="Family_History" name="Family_History" onchange="saveFamily_History(this);" value=""><?php echo $Family_History; ?></textarea></td></tr>


                            </table>
                            </div>
                            </fieldset>

    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">School and Work History:</th>
                </tr>
            </thead>
	<tr>
<td colspan="2"><textarea id="School_Work_History" name="School_Work_History" onchange="saveSchool_Work_History(this);" value=""><?php echo $School_Work_History; ?></textarea></td></tr>


                            </table>
                            </div>
                            </fieldset>

    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">History of previous Treatment:</th>
                </tr>
            </thead>
	<tr>
<td colspan="2"><textarea id="Previous_Treatment" name="Previous_Treatment" onchange="savePrevious_Treatment(this);" value=""><?php echo $Previous_Treatment; ?></textarea></td></tr>


                            </table>
                            </div>
                            </fieldset>

    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Criminal History:</th>
                </tr>
            </thead>
	<tr>
<td colspan="2"><textarea id="Criminal_History" name="Criminal_History" onchange="saveCriminal_History(this);" value=""><?php echo $Criminal_History; ?></textarea></td></tr>


                            </table>
                            </div>
                            </fieldset>

    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">History of Trauma:</th>
                </tr>
            </thead>
	<tr>
<td colspan="2"><textarea id="Trauma_History" name="Trauma_History" onchange="saveTrauma_History(this);" value=""><?php echo $Trauma_History; ?></textarea></td></tr>


                            </table>
                            </div>
                            </fieldset>

    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Describe your current home life and describe what brought you to papa:</th>
                </tr>
            </thead>
	<tr>
<td colspan="2"><textarea id="Home_Life_to_papa" name="Home_Life_to_papa" onchange="saveHome_Life_to_papa(this);" value=""><?php echo $Home_Life_to_papa; ?></textarea></td></tr>


                            </table>
                            </div>
                            </fieldset>

    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">High Risk Behaviour:</th>
                </tr>
            </thead>
	<tr>

<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Have you engaged in any high risk behaviour that could have placed you in danger of contracting HIV?</strong></label></tr>
<td colspan="2"><textarea id="Infect_High_Risk" name="Infect_High_Risk" onchange="saveInfect_High_Risk(this);" value=""><?php echo $Infect_High_Risk; ?></textarea></td></tr>
<tr>
<td><label><strong>Would you like to be facilitated in taking and HIV test in the near future?</strong></label>
               	<td><select id="Infect_HIV_Require_Test" name="Infect_HIV_Require_Test" onchange="saveInfect_HIV_Require_Test(this);">
                                 <option value="<?php echo $Infect_HIV_Require_Test_ID; ?>" ><?php echo $Infect_HIV_Require_Test; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID = 1 or ID = 3 order by ID;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Have you been diagnosed with Hepatitis? If so, when and where?</strong></label></tr>
<td colspan="2"><textarea id="Infect_Hep_Previous" name="Infect_Hep_Previous" onchange="saveInfect_Hep_Previous(this);" value=""><?php echo $Infect_Hep_Previous; ?></textarea></td></tr>
<tr>
<td><label><strong>Would you like to be screened for Hepatitis?</strong></label>
               	<td><select id="Infect_Hep_Require_Test" name="Infect_Hep_Require_Test" onchange="saveInfect_Hep_Require_Test(this);">
                                 <option value="<?php echo $Infect_Hep_Require_Test_ID; ?>" ><?php echo $Infect_Hep_Require_Test; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID = 1 or ID = 3 order by ID;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever struggled with an STI?</strong></label></tr>
<td colspan="2"><textarea id="Infect_STD_Previous" name="Infect_STD_Previous" onchange="saveInfect_STD_Previous(this);" value=""><?php echo $Infect_STD_Previous; ?></textarea></td></tr>
<tr>
<td><label><strong>Would you like to be screened for STI's?</strong></label>
               	<td><select id="Infect_STD_Require_Test" name="Infect_STD_Require_Test" onchange="saveInfect_STD_Require_Test(this);">
                                 <option value="<?php echo $Infect_STD_Require_Test_ID; ?>" ><?php echo $Infect_STD_Require_Test; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, YNU FROM papa.YNU where ID = 1 or ID = 3 order by ID;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<tr>
                            </table>
                            </div>
                            </fieldset>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Assessment of current mood routines</th>
                </tr>
            </thead>
	<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever struggled with anxiety or panic attacks - please describe?</strong></label></tr>
<td colspan="2"><textarea id="Mood_Anxiety" name="Mood_Anxiety" onchange="saveMood_Anxiety(this);" value=""><?php echo $Mood_Anxiety; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever struggled with depression - please describe?</strong></label></tr>
<td colspan="2"><textarea id="Depression" name="Depression" onchange="saveDepression(this);" value=""><?php echo $Depression; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever attempted or thought about suicide?</strong></label></tr>
<td colspan="2"><textarea id="Mood_Suicidal" name="Mood_Suicidal" onchange="saveMood_Suicidal(this);" value=""><?php echo $Mood_Suicidal; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>What are your general sleeping patterns like?</strong></label></tr>
<td colspan="2"><textarea id="Sleep_Patterns" name="Sleep_Patterns" onchange="saveSleep_Patterns(this);" value=""><?php echo $Sleep_Patterns; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Do you or have you ever struggled with an eating disorder?</strong></label></tr>
<td colspan="2"><textarea id="Eating_Desc" name="Eating_Desc" onchange="saveEating_Desc(this);" value=""><?php echo $Eating_Desc; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever abused sleeping medication?</strong></label></tr>
<td colspan="2"><textarea id="Substance_Sleeping" name="Substance_Sleeping" onchange="saveSubstance_Sleeping(this);" value=""><?php echo $Substance_Sleeping; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever engaged in cutting or other self-harm behaviour?</strong></label></tr>
<td colspan="2"><textarea id="Mood_Cutting" name="Mood_Cutting" onchange="saveMood_Cutting(this);" value=""><?php echo $Mood_Cutting; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>What are your strengths?</strong></label></tr>
<td colspan="2"><textarea id="Strengths" name="Strengths" onchange="saveStrengths(this);" value=""><?php echo $Strengths; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>What would you like to achieve while at papa?</strong></label></tr>
<td colspan="2"><textarea id="Goals_Achieve" name="Goals_Achieve" onchange="saveGoals_Achieve(this);" value=""><?php echo $Goals_Achieve; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Any concerns or traumas that need attention immediately?</strong></label></tr>
<td colspan="2"><textarea id="Immediate_Concerns" name="Immediate_Concerns" onchange="saveImmediate_Concerns(this);" value=""><?php echo $Immediate_Concerns; ?></textarea></td></tr>
<tr>

                            </table>
                            </div>
                            </fieldset>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-dark'>
                <tr>
                    <th style="width: 100%" colspan="5">TO BE COMPLETED BY SOCIAL WORKER</th>
                </tr>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Risk Assessment</th>
                </tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange">Based on your assessment do you feel the patient is currently sitting in any high risk situation?</label></tr>
<td colspan="2"><textarea id="Risk_Assessment" name="Risk_Assessment" onchange="saveRisk_Assessment(this);" value=""><?php echo $Risk_Assessment; ?></textarea></td></tr>
<td><font size="3" color="red">If <b><i><u>'Yes'</b></i></u> please contact management immediately and continue to the risk assessment for:</b></i></u></font></a></td></tr>
<tr>
                            </table>
	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">General Comments:</th>
                </tr>
<td colspan="2"><textarea id="General_Comments" name="General_Comments" onchange="saveGeneral_Comments(this);" value=""><?php echo $General_Comments; ?></textarea></td></tr>
<tr>
                            </table>
	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Treatment Recommendaton/Goals:</th>
                </tr>
<td colspan="2"><textarea id="Treatment_Recommendation_Goals" name="Treatment_Recommendation_Goals" onchange="saveTreatment_Recommendation_Goals(this);" value=""><?php echo $Treatment_Recommendation_Goals; ?></textarea></td></tr>
<tr>
                            </table>
	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Are you satisfied that the patient is eligible for papa Treatment Centre?</th>
                </tr>
<td colspan="2"><textarea id="Eligible" name="Eligible" onchange="saveEligible(this);" value=""><?php echo $Eligible; ?></textarea></td></tr>
<tr>
                            </table>
	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Have all other assessments been done to your satisfaction:</th>
                </tr>
<td colspan="2"><textarea id="Assessments_Complete" name="Assessments_Complete" onchange="saveAssessments_Complete(this);" value=""><?php echo $Assessments_Complete; ?></textarea></td></tr>
<tr>
				</table>
                            </div>
                            </fieldset>
	<input type="hidden" name="Res_ID" value="<?php echo $Res_ID; ?>">
	<input type="hidden" name="Enq_ID" value="<?php echo $Enq_ID; ?>">
	<input type="hidden" name="SW_Name" value="<?php echo $SW_Name; ?>">
	<input type="hidden" name="SW_Signature" value="<?php echo $SW_Signature; ?>">
	<input type="hidden" name="Mgmt_Name" value="<?php echo $Mgmt_Name; ?>">
	<input type="hidden" name="Mgmt_Signature" value="<?php echo $Mgmt_Signature; ?>">

<!--			<button class="btn btn-info btn-sm" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button> -->
			<a class="btn btn-warning btn-sm" href="Social_Worker_Intake_Assess.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>

    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
	<tr>
		<td><label for="Sign_Date"><strong>Signed on:</strong></label></td>
		<td><input type="date" id="Sign_Date" name="Sign_Date" required onchange="saveSign_Date(this);" value="<?php echo $Sign_Date; ?>"></td>
		</tr><tr>
 		<td><label for="SW_Name"><strong>Social Worker Name:</strong></label></td>
 		<td><label for="SW_Signature"><strong>Signature:</strong></label></td></tr>
 		<tr>
<td></label><a class="ltext"><font size="3" color="yellow"><?php echo $SW_Name;?></font></td><td><a id="SW_Signature" name="SW_Signature" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $SW_Signature; ?>" width="215" height="30" alt=""></td>
<tr>

</tr>

 	<?php if ($swstatus == 99): ?>
<tr>
 		<td><label for="Mgmt_Name"><strong>Management:</strong></label></td>
 		<td><label for="Mgmt_Signature"><strong>Management Signature:</strong></label></td></tr>
<td></label><a class="ltext"><font size="3" color="yellow"><?php echo $Mgmt_Name;?></font></td><td><a id="Mgmt_Signature" name="Mgmt_Signature" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $Mgmt_Signature; ?>" width="215" height="30" alt=""></td></tr>
	<?php endif ?>
<tr>

</table></div></fieldset>
	
		<?php else: ?>
       <a href="/papa/call_papa_menu.php" class="btn btn-primary btn-sm">Menu</a>

		<?php endif ?>
</p>
  </form>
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
		`Residents`.`Res_ID` = `S_Worker_Intake_Assess`.`Res_ID`) as `FirstName`,
    (select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `S_Worker_Intake_Assess`.`Res_ID`) as `LastName`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `S_Worker_Intake_Assess`.`Enq_ID`) as `ID_Res_ID`,
    date_format((select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `S_Worker_Intake_Assess`.`Res_ID`), '%d-%m-%Y') as `A_Date`,
ifnull(date_format(`Assess_Date`,  '%d-%m-%Y'), 'Not Assessed') as `Assess_Date`
	from
		`papa`.`S_Worker_Intake_Assess`
	order by 
	(select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `S_Worker_Intake_Assess`.`Res_ID`) desc;"); ?>

<table class="table table-sm table-striped table-bordere">
	<thead class="thead-light" size="2" color="red">
		<tr>
			<th style="width: 20%" colspan="2"><strong><i><font size="2px">Name</th>
			<th style="width: 12%"><strong><i><font size="2px">File Number & Status</th>
			<th style="width: 10%"><strong><i><font size="2px">Admitted</th>
			<th style="width: 10%"><strong><i><font size="2px">Assessed</th>
			<th  style="width: 10%"colspan="2"><strong><i><font size="2px">Edit</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><font size="2px"><?php echo $row['FirstName']; ?></td>
			<td><font size="2px"><?php echo $row['LastName']; ?></td>
			<td><font size="2px"><?php echo $row['ID_Res_ID']; ?></td>
			<td><font size="2px"><?php echo $row['A_Date']; ?></td>
			<td><font size="2px"><?php echo $row['Assess_Date']; ?></td>
			<td>
			<td>
				<a href="Social_Worker_Intake_Assess.php?edit=<?php echo $row['Res_ID']; ?>" class="btn btn-warning btn-sm" >Edit</a>
			</td>
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

