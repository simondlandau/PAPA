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

if ($update == true) { 	
$sig="select 
`Res_ID`, 
	case
		when
        (`Clr_Name` is null OR `Clr_Name` = '')
	THEN
		'Unsigned'
	ELSE
		`Clr_Name`
	END as `Clr_Name`,
	case
		when
        (`SW_Name` is null OR `SW_Name` = '')
	THEN
		'Unsigned'
	ELSE
		`SW_Name`
	END as `SW_Name`,
	case
		when
        (`Clr_Signature` is null OR `Clr_Signature` = '')
	THEN
		'unsigned.png'
	ELSE
		`Clr_Signature`
	END as `Clr_Signature`,
	case
		when
        (`SW_Signature` is null OR `SW_Signature` = '')
	THEN
		'unsigned.png'
	ELSE
		`SW_Signature`
	END as `SW_Signature`
from
`Clr_Intake_Assess` where `Res_ID` = $ID;";
		$oldsigs = mysqli_query($db,$sig);
			$n = mysqli_fetch_array($oldsigs);
			$oldclrname = $n['Clr_Name'];
			$oldclrsignature = $n['Clr_Signature'];
			$oldswname = $n['SW_Name'];
			$oldswsignature = $n['SW_Signature'];

 	        if ($swstatus == 10) {
 	        	$new_SW_Name = $cfname;
 	        	$new_SW_Signature = $Signature;
 	        	$old_Clr_Name = $oldclrname;
 	        	$old_Clr_Signature = $oldclrsignature;
 	        	}
 	
 	        if ($swstatus == 9 or $operator = 1) {
 	        	$new_Clr_Name = $cfname;
 	        	$new_Clr_Signature = $Signature;
 	        	$old_SW_Name = $oldswname;
 	        	$old_SW_Signature = $oldswsignature;
 	        	}

		$sql="SELECT 
		`Assess_Date` as `Assess_Date`,
		`Res_ID`,
		`Enq_ID`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Clr_Intake_Assess`.`Enq_ID`) as `ID_Res_ID`,
    (select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Clr_Intake_Assess`.`Res_ID`) as `FirstName`,
    (select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Clr_Intake_Assess`.`Res_ID`) as `LastName`,
concat((select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Clr_Intake_Assess`.`Res_ID`), ' ', (select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Clr_Intake_Assess`.`Res_ID`)) as `Res_Name`,
	case
		when
        (`Res_Signature` is null OR `Res_Signature` = '')
	THEN
		'unsigned.png'
	ELSE
		`Res_Signature`
	END as `Res_Signature`,
date_format((select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Clr_Intake_Assess`.`Res_ID`), '%d-%m-%Y') as `A_Date`,
    (select
		`ID_No`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) as `ID_No`,
    (select
		`DOB`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) as `DOB`,
	(select
		`Age`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) as `Age`,
	(select
		`Male_Female`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) as `Gender`,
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
				`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`)) as `Marital`,
			(select
				`Marital`
			from
				`Enquiry`
			where
				`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) as `Marital_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Support_Group`)
		 as `Support_Group`,
	`Support_Group` as `Support_Group_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Twelve_Step`)
		 as `Twelve_Step`,
	`Twelve_Step` as `Twelve_Step_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Stop_Query`)
		 as `Stop_Query`,
	`Stop_Query` as `Stop_Query_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Habit_Criticism`)
		 as `Habit_Criticism`,
	`Habit_Criticism` as `Habit_Criticism_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Guilt`)
		 as `Guilt`,
	`Guilt` as `Guilt_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Morning_Use`)
		 as `Morning_Use`,
	`Morning_Use` as `Morning_Use_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Arrest_History`)
		 as `Arrest_History`,
	`Arrest_History` as `Arrest_History_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Dts`)
		 as `Dts`,
	`Dts` as `Dts_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Blackouts`)
		 as `Blackouts`,
	`Blackouts` as `Blackouts_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Injected_Drugs`)
		 as `Injected_Drugs`,
	`Injected_Drugs` as `Injected_Drugs_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Hospital_Prior`)
		 as `Hospital_Prior`,
	`Hospital_Prior` as `Hospital_Prior_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Psychiatrist_Prior`)
		 as `Psychiatrist_Prior`,
	`Psychiatrist_Prior` as `Psychiatrist_Prior_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Psych_Previous`)
		 as `Psych_Previous`,
	`Psych_Previous` as `Psych_Previous_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Psychiatric_Medication`)
		 as `Psychiatric_Medication`,
	`Psychiatric_Medication` as `Psychiatric_Medication_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Psychiatric_Medication_Abuse`)
		 as `Psychiatric_Medication_Abuse`,
	`Psychiatric_Medication_Abuse` as `Psychiatric_Medication_Abuse_ID`,
	`Birthplace`,
	`Father_Status`,
	`Father_Age`,
	`Father_Cause`,
	`Father_Yourage`,
	`Mother_Status`,
	`Mother_Age`,
	`Mother_Cause`,
	`Mother_Yourage`,
	(select
		`Parents`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Parents_Closest`)
		 as `Parents_Closest`,
	`Parents_Closest` as `Parents_Closest_ID`,
	`Parents_Together`as `Parents_Together`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Parents_Divorced`)
		 as `Parents_Divorced`,
	`Parents_Divorced`as `Parents_Divorced_ID`,
	`Divorce_Yourage`,
	(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Parents_Remarried`)
		 as `Parents_Remarried`,
	`Parents_Remarried` as `Parents_Remarried_ID`,
	`Remarried_Yourage`,
	`Marriages_Count`,
	`Spouse`,
		(select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Partner`)
		 as `Partner`,
	`Partner` as `Partner_ID`,
	`Partner_Duration`,
	`Partner_Name`,
	(select
		`Previous`
	from
		`papa`.`Medical`
	where
		`Clr_Intake_Assess`.`Enq_ID` = `Medical`.`Enq_ID`) 
	as `Previous`,
	if ((select
			`Employed`
			from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) = 1, 'Yes', 'No') as `Employed`,
(select
			`Employed`
			from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) 
		as `Employed_ID`,
	case
		when
        ((select
		`EmployedDesc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) is null
	OR
    (select
		`EmployedDesc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) = '')
	THEN
		'Unemployed'
	ELSE
		(select
		`EmployedDesc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) 
	END as `EmployedDesc`,
        	case
		when
        ((select
		`Employer`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) is null
	OR
    (select
		`Employer`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) = '')
	THEN
		'Unknown'
	ELSE
		(select
		`Employer`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) 
	END as `Employer`,
	`Job_History`,
	`Job_Enjoy`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Jailed`) as `Jailed`,
	`Jailed` as `Jailed_ID`,
	`Court_Ordered`,
	`Religion_Now`,
	`Religion_Childhood`,
	ifnull((select
		`Children`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`), '0') as `Children`,
	if((select
		`Dependents_Desc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) is null
	or 
    (select
		`Dependents_Desc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`) = '',
	'No Information',
	(select
		`Dependents_Desc`
	from
		`Enquiry`
	where
		`Enquiry`.`ID` = `Clr_Intake_Assess`.`Enq_ID`)) as `Dependents_Desc`,
	`Education`,
	`Military_History`,
	`Special_Training`,
	`Hobbies`,
	`Talents`,
    
    -- ***INSERT PROCEDURE SUBSTANCE_USED*** 
    
    
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Family_Addiction`) as `Family_Addiction`,
    `Family_Addiction` as `Family_Addiction_ID`,
	(select
		`Psych_Diagnosed`
	from
		`papa`.`Medical_Intake_Assess`
	where
		`Clr_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Psych_Diagnosed`,
	(select
		`Psych_Suffered`
	from
		`papa`.`Medical_Intake_Assess`
	where
		`Clr_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Psych_Suffered`,
	(select
		`Psych_Treated`
	from
		`papa`.`Medical_Intake_Assess`
	where
		`Clr_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Previous_Psychiatrist`,
	(select
		`Psych_Prescribed`
	from
		`papa`.`Medical_Intake_Assess`
	where
		`Clr_Intake_Assess`.`Enq_ID` = `Medical_Intake_Assess`.`Enq_ID`) as `Previous_Psychiatric`,
	`Family_History`,
	`Family_Treatment`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Violence_Home`) as `Violence_Home`,
	`Violence_Home` as `Violence_Home_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Violence_Relationship`) as `Violence_Relationship`,
	`Violence_Relationship` as `Violence_Relationship_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Abuse_Sexual`) as `Abuse_Sexual`,
	`Abuse_Sexual` as `Abuse_Sexual_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Violence_Crime`) as `Violence_Crime`,
	`Violence_Crime` as `Violence_Crime_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Near_Death`) as `Near_Death`,
	`Near_Death` as `Near_Death_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Clr_Intake_Assess`.`Accident_Vehicle`) as `Accident_Vehicle`,
	`Accident_Vehicle` as `Accident_Vehicle_ID`,
	`Jailed_When`,
	`Jailed_Why`,
	`Trauma_Other`,
    `Sign_Date`
    	from
		`papa`.`Clr_Intake_Assess`
	where
		`Res_ID` = $ID;";
		
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$Res_ID = $n['Res_ID'];
			$Enq_ID = $n['Enq_ID'];			
		$_SESSION['enqid'] = $Enq_ID;
			$Assess_Date = $n['Assess_Date'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$FirstName = $n['FirstName'];			
			$LastName = $n['LastName'];			
			$Res_Name = $n['Res_Name'];			
			$Res_Signature = $n['Res_Signature'];			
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
			$Psych_Previous = $n['Psych_Previous'];			
			$Psych_Previous_ID = $n['Psych_Previous_ID'];			
			$Stop_Query = $n['Stop_Query'];			
			$Stop_Query_ID = $n['Stop_Query_ID'];			
			$Employed = $n['Employed'];			
			$Employed_ID = $n['Employed_ID'];			
			$Employer = $n['Employer'];			
			$Job_History = $n['Job_History'];			
			$Job_Enjoy = $n['Job_Enjoy'];			
			$Support_Group = $n['Support_Group'];			
			$Support_Group_ID = $n['Support_Group_ID'];			
			$Twelve_Step = $n['Twelve_Step'];			
			$Twelve_Step_ID = $n['Twelve_Step_ID'];			
			$Habit_Criticism = $n['Habit_Criticism'];			
			$Habit_Criticism_ID = $n['Habit_Criticism_ID'];			
			$Guilt = $n['Guilt'];			
			$Guilt_ID = $n['Guilt_ID'];			
			$Morning_Use = $n['Morning_Use'];			
			$Morning_Use_ID = $n['Morning_Use_ID'];			
			$Arrest_History = $n['Arrest_History'];			
			$Arrest_History_ID = $n['Arrest_History_ID'];			
			$Dts = $n['Dts'];			
			$Dts_ID = $n['Dts_ID'];			
			$Blackouts = $n['Blackouts'];			
			$Blackouts_ID = $n['Blackouts_ID'];			
			$Injected_Drugs = $n['Injected_Drugs'];			
			$Injected_Drugs_ID = $n['Injected_Drugs_ID'];			
			$Birthplace = $n['Birthplace'];
			$Father_Status = $n['Father_Status'];
			$Father_Age = $n['Father_Age'];
			$Father_Cause = $n['Father_Cause'];
			$Father_Yourage = $n['Father_Yourage'];
			$Mother_Status = $n['Mother_Status'];
			$Mother_Age = $n['Mother_Age'];
			$Mother_Cause = $n['Mother_Cause'];
			$Mother_Yourage = $n['Mother_Yourage'];
			$Parents_Together = $n['Parents_Together'];
			$Parents_Divorced = $n['Parents_Divorced'];
			$Divorce_Yourage = $n['Divorce_Yourage'];
			$Parents_Remarried = $n['Parents_Remarried'];
			$Remarried_Yourage = $n['Remarried_Yourage'];
			$Parents_Closest = $n['Parents_Closest'];
			$Parents_Closest_ID = $n['Parents_Closest_ID'];
			$Marriages_Count = $n['Marriages_Count'];
			$Spouse = $n['Spouse'];
			$Partner = $n['Partner'];
			$Partner_ID = $n['Partner_ID'];
			$Partner_Duration = $n['Partner_Duration'];
			$Partner_Name = $n['Partner_Name'];
			$Jailed = $n['Jailed'];
			$Jailed_ID = $n['Jailed_ID'];
			$Court_Ordered = $n['Court_Ordered'];
			$Religion_Now = $n['Religion_Now'];
			$Religion_Childhood = $n['Religion_Childhood'];
			$Education = $n['Education'];
			$Military_History = $n['Military_History'];
			$Special_Training = $n['Special_Training'];
			$Hobbies = $n['Hobbies'];
			$Talents = $n['Talents'];
			$Family_Addiction = $n['Family_Addiction'];			
			$Family_Addiction_ID = $n['Family_Addiction_ID'];			
			$Previous = $n['Previous'];			
			$Hospital_Prior = $n['Hospital_Prior'];			
			$Hospital_Prior_ID = $n['Hospital_Prior_ID'];			
			$Psychiatrist_Prior = $n['Psychiatrist_Prior'];			
			$Psychiatrist_Prior_ID = $n['Psychiatrist_Prior_ID'];			
			$Psychiatric_Medication = $n['Psychiatric_Medication'];			
			$Psychiatric_Medication_ID = $n['Psychiatric_Medication_ID'];			
			$Psychiatric_Medication_Abuse = $n['Psychiatric_Medication_Abuse'];			
			$Psychiatric_Medication_Abuse_ID = $n['Psychiatric_Medication_Abuse_ID'];			
			$Family_History = $n['Family_History'];			
			$Family_Treatment = $n['Family_Treatment'];			
			$Jailed_When = $n['Jailed_When'];			
			$Jailed_Why = $n['Jailed_Why'];			
			$Violence_Home = $n['Violence_Home'];	
			$Violence_Home_ID = $n['Violence_Home_ID'];	
			$Violence_Relationship = $n['Violence_Relationship'];	
			$Violence_Relationship_ID = $n['Violence_Relationship_ID'];	
			$Abuse_Sexual = $n['Abuse_Sexual'];	
			$Abuse_Sexual_ID = $n['Abuse_Sexual_ID'];	
			$Violence_Crime = $n['Violence_Crime'];	
			$Violence_Crime_ID = $n['Violence_Crime_ID'];	
			$Near_Death = $n['Near_Death'];	
			$Near_Death_ID = $n['Near_Death_ID'];	
			$Accident_Vehicle = $n['Accident_Vehicle'];	
			$Accident_Vehicle_ID = $n['Accident_Vehicle_ID'];	
			$Trauma_Other = $n['Trauma_Other'];	
			$Psych_Diagnosed = $n['Psych_Diagnosed'];			
			$Previous_Psychiatrist = $n['Previous_Psychiatrist'];			
			$Previous_Psychiatric = $n['Previous_Psychiatric'];			
			$Psych_Suffered = $n['Psych_Suffered'];			
			$Sign_Date = $n['Sign_Date'];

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
.btext {
	padding: 25px;
	color: black;
	background-color: lightgrey;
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
 #Employed {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:125px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Employed:focus {
    background-color:lightblue;
    color: grey;
    width:125px;
    height:20px;
    font-size:12px;
}
 #Religion_Now {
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
#Religion_Now:focus {
    background-color:lightblue;
    color: grey;
    width:250px;
    height:20px;
    font-size:12px;
}
 #Religion_Childhood {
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
#Religion_Childhood:focus {
    background-color:lightblue;
    color: grey;
    width:250px;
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
 #Father_Age {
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
#Father_Age:focus {
    background-color:lightblue;
    color: grey;
    width:50px;
    height:20px;
    font-size:12px;
}
 #Father_Yourage {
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
#Father_Yourage:focus {
    background-color:lightblue;
    color: grey;
    width:50px;
    height:20px;
    font-size:12px;
}
 #Mother_Age {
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
#Mother_Age:focus {
    background-color:lightblue;
    color: grey;
    width:50px;
    height:20px;
    font-size:12px;
}
 #Mother_Yourage {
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
#Mother_Yourage:focus {
    background-color:lightblue;
    color: grey;
    width:50px;
    height:20px;
    font-size:12px;
}
 #Father_Cause {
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
#Father_Cause:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Mother_Cause {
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
#Mother_Cause:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Divorce_Yourage {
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
#Divorce_Yourage:focus {
    background-color:lightblue;
    color: grey;
    width:50px;
    height:20px;
    font-size:12px;
}
 #Remarried_Yourage {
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
#Remarried_Yourage:focus {
    background-color:lightblue;
    color: grey;
    width:50px;
    height:20px;
    font-size:12px;
}
 #Parents_Closest {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:100px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Parents_Closest:focus {
    background-color:lightblue;
    color: grey;
    width:100px;
    height:20px;
    font-size:12px;
}
 #Spouse {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:100px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Spouse:focus {
    background-color:lightblue;
    color: grey;
    width:100px;
    height:20px;
    font-size:12px;
}
 #Partner {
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
#Partner:focus {
    background-color:lightblue;
    color: grey;
    width:60px;
    height:20px;
    font-size:12px;
}
 #Partner_Name {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:100px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Partner_Name:focus {
    background-color:lightblue;
    color: grey;
    width:100px;
    height:20px;
    font-size:12px;
}
 #Marriages_Count {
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
#Marriages_Count:focus {
    background-color:lightblue;
    color: grey;
    width:50px;
    height:20px;
    font-size:12px;
}
 #Partner_Duration {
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
#Partner_Duration:focus {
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
#Job_History {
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
#Job_History:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
#Birthplace {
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
#Birthplace:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 {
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
#Job_Enjoy:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Job_Enjoy {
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
 #Family_History {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    padding: 0, 0;
    width:100px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Family_History:focus {
    background-color:lightblue;
    color: grey;
    width:450px;
    height:40px;
    font-size:12px;
}
 #Family_Treatment {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:100px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Family_Treatment:focus {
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
    height:60px;
    font-size:12px;
}
 #Jailed_When {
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
#Jailed_When:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Jailed_Why {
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
#Jailed_Why:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Trauma_Other {
    background-color:black;
    color:white;
    border: black;
    outline:1;
    width:300px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Trauma_Other:focus {
    background-color:lightblue;
    color: grey;
    width:300px;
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
 #Family_Addiction {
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
#Family_Addiction:focus {
    background-color:lightblue;
    color: grey;
    width:50px;
    height:20px;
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
 #Military_History {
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
#Military_History:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Special_Training {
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
#Special_Training:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Hobbies {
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
#Hobbies:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Talents {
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
#Talents:focus {
    background-color:lightblue;
    color: grey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Employer {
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
#Employer:focus {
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
}(" - PAPA - Counsellor Intake) - "));
</script>
	<script src="../enquiry/js/jquery.min.js"></script>
	<script src="../enquiry/js/condition_clr.js"></script>

<link rel="stylesheet" href="bootstrap.min.css" type='text/css' />
<!-- <link rel="stylesheet" href="/enquiry/css/sw_intake_assess_comp.css" type='text/css' /> -->

 <link rel="shortcut icon" href="../papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="../papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="Clr_Intake_Assess_Server.php" >
 			<font color="blue" size="6">Hi <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Please Complete the Counsellor Intake Assessment.</font></br>
<p>
        <a href="/papa/call_papa_menu.php" class="btn btn-primary btn-sm">Menu</a>

 		<?php include("../papa/database.php"); ?>
        		<?php if ($update == true): ?>
<a class="btn btn-warning btn-sm" href="Clr_Intake_Assess.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>
    <a class="btn btn-info btn-sm" href="/papa/php_pages/ITP07.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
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
                    <th style="width: 100%" colspan="5">Demographic Information</th>
                </tr>
            </thead>
	<tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Patient Name:</strong></a></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong> Admission Date: </strong></label></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong> Assessment Date: </strong></label></td></tr>
<tr></font>
<td></label><a class="ltext"><font size="2" color="yellow"><?php echo " " . $FirstName . " " . $LastName . " ";?></font></td>
<td><font size="2" color="yellow"><?php echo " " . $A_Date . " ";?></font></td>
	<script>
	function saveAssessment_Date(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Assessment_Date.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td>
<input type="date" id="adate" name="adate" required onchange="saveAssessment_Date(this);" value="<?php echo $Assess_Date; ?>"></td>
</tr><tr>

<td><label><a class="ptext"><font size="3" color="orange"><strong>Date of Birth:</strong></label></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Gender:</strong></label></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Age:</strong></label></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Relationship:</strong></label></td></tr>
<tr>
	<script>
	function saveDOB(object){   
    $.ajax({
        url: '/Counsellor/Ajax/DOB.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td><input type="date"name="DOB" id="DOB" onchange="saveDOB(this);" value="<?php echo $DOB; ?>"></td>
	<script>
	function saveGender(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Gender.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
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
	<script>
	function saveAge(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Age.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td><input type="number" id="Age" name="Age"  min="10" max="100" step="1" onchange="saveAge(this);" value="<?php echo $Age; ?>"></td>
	<script>
	function saveMarital(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Marital.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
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
	<script>
	function saveChildren(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Children.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td><input type="number" id="Children" name="Children" min="0" max="10" step="1" onchange="saveChildren(this);" value="<?php echo $Children; ?>"></td>
	<script>
	function saveDependents_Desc(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Dependents_Desc.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td><input type="text" id="Dependents_Desc" name="Dependents_Desc"  onchange="saveDependents_Desc(this);" value="<?php echo $Dependents_Desc; ?>"></td></tr>
                            <tr>
		<td>  <label for="Employed"><a class="ptext"><font size="3" color="orange"><strong>Employed?</strong></label></td>
		<td>  <label for="Employed_Desc"><a class="ptext"><font size="3" color="orange"><strong>Occupation:</strong></i></label></td>
		<td><label for="Employer"><a class="ptext"><font size="3" color="orange"><strong>Employer:</strong></label></td></tr><tr>
	<script>
	function saveEmployed(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Employed.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td><select id="Employed" name="Employed" onchange="saveEmployed(this);">
                      <option value="<?php echo $Employed_ID; ?>" ><?php echo $Employed; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` between 1 and 3
                     order by `YNU` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
	<script>
	function saveEmployed_Desc(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Employed_Desc.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td ><textarea id="Employed_Desc" name="Employed_Desc" onchange="saveEmployed_Desc(this);" value=""><?php echo $Employed_Desc; ?></textarea></td>
<script>
	function saveEmployer(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Employer.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td><textarea id="Employer" name="Employer" onchange="saveEmployer(this);" value=""><?php echo $Employer; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>How long in this job?</strong></label></td>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Do you enjoy your job?</strong></label></td>
<tr>
<script>
	function saveJob_History(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Job_History.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td colspan="2"><textarea id="Job_History" name="Job_History" onchange="saveJob_History(this);" value=""><?php echo $Job_History; ?></textarea></td>
<script>
	function saveJob_Enjoy(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Job_Enjoy.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td colspan="2"><textarea id="Job_Enjoy" name="Job_Enjoy" onchange="saveJob_Enjoy(this);" value=""><?php echo $Job_Enjoy; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Education Level:</strong></label></td></tr>
<tr>
<script>
	function saveEducation(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Education.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td colspan="2"><textarea id="Education" name="Education" onchange="saveEducation(this);" value=""><?php echo $Education; ?></textarea></td>
</tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Military Background</strong></label></td>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Special Training</strong></label></td>
<tr>
<script>
	function saveMilitary(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Military.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td colspan="2"><textarea id="Military_History" name="Military_History" onchange="saveMilitary(this);" value=""><?php echo $Military_History; ?></textarea></td>
<script>
	function saveSpecial_Training(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Special_Training.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td colspan="2"><textarea id="Special_Training" name="Special_Training" onchange="saveSpecial_Training(this);" value=""><?php echo $Special_Training; ?></textarea></td></tr>
<tr>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Hobbies</strong></label></td>
<td colspan="2"><label><a class="ptext"><font size="3" color="orange"><strong>Talents</strong></label></td>
<tr>
<script>
	function saveHobbies(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Hobbies.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td colspan="2"><textarea id="Hobbies" name="Hobbies" onchange="saveHobbies(this);" value=""><?php echo $Hobbies; ?></textarea></td>
<script>
	function saveTalents(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Talents.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td colspan="2"><textarea id="Talents" name="Talents" onchange="saveTalents(this);" value=""><?php echo $Talents; ?></textarea></td></tr>
<tr>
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
	`started`,
	`Last_Year`,
	`How_Often`,
    `id`
    from `Substance_Used` where `Res_ID` = $Res_ID;";
echo "<div class='row'>";
echo "<div class='col-md-6 head'>";
echo "<div class = 'btext'><font face='Arial, sans-serif'><font size='3'><strong>Chemical Dependency Data<div class='float-right'>";
echo "<a href='edit.php?function=new&resid=$Res_ID' class='btn btn-success btn-xs'><i class='plus'></i> Add Substance</a>";
echo "</div>
        </div>";
echo "<table class='table table-sm table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th><font size='2'><strong>Substance</th>
                    <th><font size='2'>Age you started?</th>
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
<td><label><a class="ptext"><font size="3" color="orange"><strong>Previous Treatment?</strong></label>
<script>
	function savePrevious(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Previous.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td colspan="2"><textarea id="Previous" name="Previous" onchange="savePrevious(this);" value=""><?php echo $Previous; ?></textarea></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you attended Support Group meetingss?</strong></label>
<script>
	function saveSupport_Group(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Support_Group.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Support_Group" name="Support_Group" onchange="saveSupport_Group(this);">
                      <option value="<?php echo $Support_Group_ID; ?>" ><?php echo $Support_Group; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?><tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you completed a 12 Step program?</strong></label>
<script>
	function saveTwelve_Step(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Twelve_Step.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Twelve_Step" name="Twelve_Step" onchange="saveTwelve_Step(this);">
                      <option value="<?php echo $Twelve_Step_ID; ?>" ><?php echo $Twelve_Step; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever felt you needed to cut down?</strong></label>
<script>
	function saveStop_Query(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Stop_Query.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Stop_Query" name="Stop_Query" onchange="saveStop_Query(this);">
                      <option value="<?php echo $Stop_Query_ID; ?>" ><?php echo $Stop_Query; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have people criticised your drinking/drug use?</strong></label>
<script>
	function saveHabit_Criticism(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Habit_Criticism.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Habit_Criticism" name="Habit_Criticism" onchange="saveHabit_Criticism(this);">
                      <option value="<?php echo $Habit_Criticism_ID; ?>" ><?php echo $Habit_Criticism; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever felt guilty about your drinking or drug use?</strong></label>
<script>
	function saveGuilt(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Guilt.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Guilt" name="Guilt" onchange="saveGuilt(this);">
                      <option value="<?php echo $Guilt_ID; ?>" ><?php echo $Guilt; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever used drugs or alcohol in the morning?</strong></label>
<script>
	function saveMorning_Use(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Morning_Use.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Morning_Use" name="Morning_Use" onchange="saveMorning_Use(this);">
                      <option value="<?php echo $Morning_Use_ID; ?>" ><?php echo $Morning_Use; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you been arrested?</strong></label>
<script>
	function saveArrest_History(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Arrest_History.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Arrest_History" name="Arrest_History" onchange="saveArrest_History(this);">
                      <option value="<?php echo $Arrest_History_ID; ?>" ><?php echo $Arrest_History; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Havou ever had DT's?</strong></label>
<script>
	function saveDts(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Dts.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Dts" name="Dts" onchange="saveDts(this);">
                      <option value="<?php echo $Dts_ID; ?>" ><?php echo $Dts; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you had any blackouts?</strong></label>
<script>
	function saveBlackouts(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Blackouts.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Blackouts" name="Blackouts" onchange="saveBlackouts(this);">
                      <option value="<?php echo $Blackouts_ID; ?>" ><?php echo $Blackouts; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you injected drugs?</strong></label>
<script>
	function saveInjected_Drugs(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Injected_Drugs.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Injected_Drugs" name="Injected_Drugs" onchange="saveInjected_Drugs(this);">
                      <option value="<?php echo $Injected_Drugs_ID; ?>" ><?php echo $Injected_Drugs; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
                </table>
                </div>
                </fieldset>
	<tr>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Psychiatric History:</th>
                </tr>
            </thead>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever been into psychiatric hospital?</strong></label>
<script>
	function saveHospital_Prior(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Hospital_Prior.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Hospital_Prior" name="Hospital_Prior" onchange="saveHospital_Prior(this);">
                      <option value="<?php echo $Hospital_Prior_ID; ?>" ><?php echo $Hospital_Prior; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever been to a psychiatrist?</strong></label>
<script>
	function savePsychiatrist_Prior(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Psychiatrist_Prior.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Psychiatrist_Prior" name="Psychiatrist_Prior" onchange="savePsychiatrist_Prior(this);">
                      <option value="<?php echo $Psychiatrist_Prior_ID; ?>" ><?php echo $Psychiatrist_Prior; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever been diagnosed with a psychiatric condition?</strong></label>
<script>
	function savePsych_Previous(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Psych_Previous.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Psych_Previous" name="Psych_Previous" onchange="savePsych_Previous(this);">
                      <option value="<?php echo $Psych_Previous_ID; ?>" ><?php echo $Psych_Previous; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever been on psychiatric medication?</strong></label>
<script>
	function savePsychiatric_Medication(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Psychiatric_Medication.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Psychiatric_Medication" name="Psychiatric_Medication" onchange="savePsychiatric_Medication(this);">
                      <option value="<?php echo $Psychiatric_Medication_ID; ?>" ><?php echo $Psychiatric_Medication; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever abused psychiatric medication?</strong></label>
<script>
	function savePsychiatric_Medication_Abuse(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Psychiatric_Medication_Abuse.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Psychiatric_Medication_Abuse" name="Psychiatric_Medication_Abuse" onchange="savePsychiatric_Medication_Abuse(this);">
                      <option value="<?php echo $Psychiatric_Medication_Abuse_ID; ?>" ><?php echo $Psychiatric_Medication_Abuse; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
                            </table>
                            </div>
                            </fieldset>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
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
                            </table>
                            </div>
                            </fieldset>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Family Data:</th>
                </tr>
            </thead>
	<tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Birthplace:</strong></label>
<script>
	function saveBirthplace(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Birthplace.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td colspan="2"><textarea id="Birthplace" name="Birthplace" onchange="saveBirthplace(this);" value=""><?php echo $Birthplace; ?></textarea></tr>
		<td><a class="ptext"><font size="3" color="orange">  <label for="Father_Status"><strong>FATHER </strong><i>(living or deceased)</i></label></td>
<script>
	function saveFather_Status(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Father_Status.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td>
		<select id="Father_Status" name="Father_Status" onchange="saveFather_Status(this);">
   <option value="0"><?php echo $Father_Status; ?></option>       
   <option value="1"<?php if($Father_Status == '1'){echo("selected");}?>>Living</option>
   <option value="2"<?php if($Father_Status == '2'){echo("selected");}?>>Deceased</option>
</select>

<div id="stat1">
<label for="Father_Age"><strong>Current Age</strong></label>
<script>
	function saveFather_Age(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Father_Age.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<input type="number" id="Father_Age" name="Father_Age"  min="20" max="100" step="1" onchange="saveFather_Age(this);" value="<?php echo $Father_Age; ?>">
</div>
<div id="stat2">
<label for="Father_Age"><strong>Age at death</strong></label>
	<input type="number" id="Father_Age" name="Father_Age"  min="20" max="100" step="1" onchange="saveFather_Age(this);" value="<?php echo $Father_Age; ?>">
<label for="Father_Cause"><strong>Cause of death</strong></label>
<script>
	function saveFather_Cause(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Father_Cause.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<textarea id="Father_Cause" name="Father_Cause" onchange="saveFather_Cause(this);" value=""><?php echo $Father_Cause; ?></textarea>
<label for="Father_Yourage"><strong>Your age then</strong></label>
<script>
	function saveFather_Yourage(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Father_Yourage.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<input type="number" id="Father_Yourage" name="Father_Yourage"  min="1" max="100" step="1" onchange="saveFather_Yourage(this);" value="<?php echo $Father_Yourage; ?>"></tr>
		<td><a class="ptext"><font size="3" color="orange">  <label for="Mother_Status"><strong>MOTHER </strong><i>(living or deceased)</i></label></td>
<script>
	function saveMother_Status(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Mother_Status.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td>
		<select id="Mother_Status" name="Mother_Status" onchange="saveMother_Status(this);" >
   <option value="0"><?php echo $Mother_Status; ?></option>       
   <option value="1"<?php if($Mother_Status == '1'){echo("selected");}?>>Living</option>
   <option value="2"<?php if($Mother_Status == '2'){echo("selected");}?>>Deceased</option>
</select>

<div id="mom1">
<label for="Mother_Age"><strong>Current Age</strong></label>
<script>
	function saveMother_Age(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Mother_Age.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<input type="number" id="Mother_Age" name="Mother_Age"  min="20" max="100" step="1" onchange="saveMother_Age(this);" value="<?php echo $Mother_Age; ?>">
</div>
<div id="mom2">
<label for="Mother_Age"><strong>Age at death</strong></label>
	<input type="number" id="Mother_Age" name="Mother_Age"  min="20" max="100" step="1" onchange="saveMother_Age(this);" value="<?php echo $Mother_Age; ?>">
<label for="Mother_Cause"><strong>Cause of death</strong></label>
<script>
	function saveMother_Cause(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Mother_Cause.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<textarea id="Mother_Cause" name="Mother_Cause" onchange="saveMother_Cause(this);" value=""><?php echo $Mother_Cause; ?></textarea>
<label for="Mother_Yourage"><strong>Your age then</strong></label>
<script>
	function saveMother_Yourage(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Mother_Yourage.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<input type="number" id="Mother_Yourage" name="Mother_Yourage"  min="1" max="100" step="1" onchange="saveMother_Yourage(this);" value="<?php echo $Mother_Yourage; ?>">
</tr>
		<td><a class="ptext"><font size="3" color="orange">  <label for="Parents_Together"><strong>Do your Parents live together?</strong></label></td>
<script>
	function saveParents_Together(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Parents_Together.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td>
		<select id="Parents_Together" name="Parents_Together" onchange="saveParents_Together(this);">
   <option value="0"><?php echo $Parents_Together; ?></option>       
   <option value="1"<?php if($Parents_Together == '1'){echo("selected");}?>>Yes</option>
   <option value="2"<?php if($Parents_Together == '2'){echo("selected");}?>>No</option>
</select>

<div id="together1">
	</div>
<div id="together2">
<label for="Parents_Divorced"><strong>Are your Parents divorced?</strong></label>
<script>
	function saveParents_Divorced(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Parents_Divorced.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>

		<select id="Parents_Divorced" name="Parents_Divorced" onchange="saveParents_Divorced(this);" >
	   <option value="0"><?php echo $Parents_Divorced; ?></option>       
   	<option value="1"<?php if($Parents_Divorced == '1')				{echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Parents_Divorced == '3'){echo("selected");}?>>No</option>
</select>

<div id="divorced1">
<label for="Divorce_Yourage"><strong>Your age at divorce?</strong></label>	
<script>
	function saveDivorce_Yourage(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Divorce_Yourage.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<input type="number" id="Divorce_Yourage" name="Divorce_Yourage"  min="1" max="100" step="1" onchange="saveDivorce_Yourage(this);" value="<?php echo $Divorce_Yourage; ?>">
<label for="Parents_Remarried"><strong>Are your Parents remarried?</strong></label>
<script>
	function saveParents_Remarried(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Parents_Remarried.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
		<select id="Parents_Remarried" name="Parents_Remarried" onchange="saveParents_Remarried(this);"
	   <option value="0"><?php echo $Parents_Remarried; ?></option>       
   	<option value="1"<?php if($Parents_Remarried == '1')				{echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Parents_Remarried == '3'){echo("selected");}?>>No</option>
</select>

<div id="remarried1">
<label for="Remarried_Yourage"><strong>Your age at remarriage?</strong></label>	
<script>
	function saveRemarried_Yourage(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Remarried_Yourage.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<input type="number" id="Remarried_Yourage" name="Remarried_Yourage"  min="1" max="100" step="1" onchange="saveRemarried_Yourage(this);" value="<?php echo $Remarried_Yourage; ?>">
</div>
<div id="remarried2">
	</div>

</div>
<div id="divorced2">
</div>
</td></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Which Parent are you closest to?</strong></label>
<script>
	function saveParents_Closest(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Parents_Closest.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td width="100"><select id="Parents_Closest" name="Parents_Closest" onchange="saveParents_Closest(this);">
                      <option value="<?php echo $Parents_Closest_ID; ?>" ><?php echo $Parents_Closest; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `Parents` FROM papa.YNU
                    where
                    `ID` between 1 and 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Parents']}</option>");
                                }
                                ?></tr>

</div>
<div id="divorced2">
</div>
</td></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Your marital status:</strong></label>
</label><a class="ltext"><font size="2" color="yellow"><?php echo " " . $Marital . " ";?></font></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>No of marriages:</strong></label>
<script>
	function saveMarriages_Count(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Marriages_Count.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<input type="number" id="Marriages_Count" name="Marriages_Count"  min="0" max="10" step="1" onchange="saveMarriages_Count(this);" value="<?php echo $Marriages_Count; ?>"></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Spouse name:</strong></label>
<script>
	function saveSpouse(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Spouse.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<input type="text" id="Spouse" name="Spouse" onchange="saveSpouse(this);" value="<?php echo $Spouse; ?>"></td>
</tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Living with a partner?</strong></label>
<script>
	function savePartner(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Partner.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
               	<select id="Partner" name="Partner" onchange="savePartner(this);">
                                 <option value="<?php echo $Partner_ID; ?>" ><?php echo $Partner; ?></option> 
                    <?php
                    $sql="select ID, YNU from YNU where ID =1 or ID = 3 order by ID;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($amenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>How long?</strong></label>
<script>
	function savePartner_Duration(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Partner_Duration.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<input type="number" id="Partner_Duration" name="Partner_Duration"  min="0" max="100" step="0.1" onchange="savePartner_Duration(this);" value="<?php echo $Partner_Duration; ?>"></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Partner name:</strong></label>
<script>
	function savePartner_Name(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Partner_Name.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<input type="text" id="Partner_Name" name="Partner_Name" onchange="savePartner_Name(this);" value="<?php echo $Partner_Name; ?>"></td>
</tr>
                            </table>
                            </div>
                            </fieldset>

<!-- *** DROP DOWN CHILDREN START *** -->
<?php
$sql = "select 
	`Child_Name`,
	(select
		`Gender`
	from
		`YNU`
    where
		`Child`.`Child_Gender` = `YNU`.`ID`) as `Gender` ,
	`Child_Age`,
    `ID`
    from `Child` where `Res_ID` = $Res_ID;";
echo "<div class='row'>";
echo "<div class='col-md-6 head'>";
echo "<div class = 'btext'><font face='Arial, sans-serif'><font size='3'><strong>Children<div class='float-right'>";
echo "<a href='childedit.php?function=new&resid=$Res_ID' class='btn btn-success btn-xs'><i class='plus'></i> Add Child</a>";
echo "</div>
        </div>";
echo "<table class='table table-sm table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th><font size='2'><strong>Name</th>
                    <th><font size='2'>Gender</th>
                    <th><font size='2'>Age</th>
                    <th colspan='2'><font size='2'><i>Action</i></th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 3; $j++) { // we're expecting three attributes
          echo "<td><font size='2'>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><font size='2'><a href='childedit.php?function=edit&id=$row[3]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a>";
     echo "  <font size='2'><a href='childdelete.php?function=delete&id=$row[3]&resid=$Res_ID' class='btn btn-danger btn-sm'>Delete</a></td>";
     echo "</tr>";
}
echo "</table>";

?>
<!-- *** DROP DOWN CHILDREN END *** -->

<!-- *** DROP DOWN SIBLING START *** -->
<?php
$sql = "select 
	`Sibling_Name`,
	(select
		`Gender`
	from
		`YNU`
    where
		`Sibling`.`Sibling_Gender` = `YNU`.`ID`) as `Gender` ,
	`Sibling_Age`,
	(select
		`YNU`
	from
		`YNU`
    where
		`Sibling`.`Sibling_Deceased` = `YNU`.`ID`) as `Sibling_Deceased` ,
    `ID`
    from `Sibling` where `Res_ID` = $Res_ID;";
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "<div class = 'btext'><font face='Arial, sans-serif'><font size='3'><strong>Siblings<div class='float-right'>";
echo "<a href='siblingedit.php?function=new&resid=$Res_ID' class='btn btn-success btn-xs'><i class='plus'></i> Add Sibling</a>";
echo "</div>
        </div>";
echo "<table class='table table-sm table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th style='width: 20%' colspan='1'><font size='2'><strong>Name</th>
                    <th style='width: 20%' colspan='1'><font size='2'>Gender</th>
                    <th style='width: 20%' colspan='1'><font size='2'>Age</th>
                    <th style='width: 20%' colspan='1'><font size='2' color='red'>Deceased</font></th>
                    <th style='width: 20%' colspan='2><font size='2'><i>Action</i></th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 4; $j++) { // we're expecting three attributes
if ($row[3] == 'Yes'):
          echo "<td><font size='2' color='red'>".$row[$j]."</font></td>"; // gives the current item of the current attribute
else:
          echo "<td><font size='2'>".$row[$j]."</td>";
endif;
     }
     echo "  <td><font size='2'><a href='siblingedit.php?function=edit&id=$row[4]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a>";
     echo "  <font size='2'><a href='siblingdelete.php?function=delete&id=$row[4]&resid=$Res_ID' class='btn btn-danger btn-sm'>Delete</a></td>";
     echo "</tr>";
}?>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Is there a history of substance or alcohol abuse?</strong></label>
<script>
	function saveFamily_Addiction(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Family_Addiction.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
               	<select id="Family_Addiction" name="Family_Addiction" onchange="saveFamily_Addiction(this);">
                                 <option value="<?php echo $Family_Addiction_ID; ?>" ><?php echo $Family_Addiction; ?></option> 
                    <?php
                    $sql="select ID, YNU from YNU where ID =1 or ID = 3 order by ID;";
                    $result = dbQuery($sql);
                                
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($amenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Which family members?</strong></label>
<script>
	function saveFamily_History(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Family_History.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<input type="text" id="Family_History" name="Family_History" onchange="saveFamily_History(this);" value="<?php echo $Family_History; ?>"></td>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have any family members been for treatment?</strong></label>
<script>
	function saveFamily_Treatment(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Family_Treatment.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<input type="text" id="Family_Treatment" name="Family_Treatment" onchange="saveFamily_Treatment(this);" value="<?php echo $Family_Treatment; ?>"></td>
</tr><tr>
<?php
echo "</table>";

?>
<!-- *** DROP DOWN SIBLING END *** -->

    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Trauma and Abuse History</th>
                </tr>
            </thead>
	<tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Has there been a history of violence in the home?</strong></label>
<script>
	function saveViolence_Home(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Violence_Home.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td><select id="Violence_Home" name="Violence_Home" onchange="saveViolence_Home(this);">
                      <option value="<?php echo $Violence_Home_ID; ?>" ><?php echo $Violence_Home; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?><tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever been in an abusive relationship?</strong></label>
<script>
	function saveViolence_Relationship(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Violence_Relationship.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td><select id="Violence_Relationship" name="Violence_Relationship" onchange="saveViolence_Relationship(this);">
                      <option value="<?php echo $Violence_Relationship_ID; ?>" ><?php echo $Violence_Relationship; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever been sexually abused?</strong></label>
<script>
	function saveAbuse_Sexual(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Abuse_Sexual.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td><select id="Abuse_Sexual" name="Abuse_Sexual" onchange="saveAbuse_Sexual(this);">
                      <option value="<?php echo $Abuse_Sexual_ID; ?>" ><?php echo $Abuse_Sexual; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever been a victim of violent crime?</strong></label>
<script>
	function saveViolence_Crime(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Violence_Crime.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td><select id="Violence_Crime" name="Violence_Crime" onchange="saveViolence_Crime(this);">
                      <option value="<?php echo $Violence_Crime_ID; ?>" ><?php echo $Violence_Crime; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you had a near death experience?</strong></label>
<script>
	function saveNear_Death(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Near_Death.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td><select id="Near_Death" name="Near_Death" onchange="saveNear_Death(this);">
                      <option value="<?php echo $Near_Death_ID; ?>" ><?php echo $Near_Death; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you been in a vehicle accident?</strong></label>
<script>
	function saveAccident_Vehicle(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Accident_Vehicle.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
             	<td><select id="Accident_Vehicle" name="Accident_Vehicle" onchange="saveAccident_Vehicle(this);">
                      <option value="<?php echo $Accident_Vehicle_ID; ?>" ><?php echo $Accident_Vehicle; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU
                    where
                    `ID` = 1 or ID = 3
                     order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Is there anything else you experienced as traumatic?</strong></label></td>
<script>
	function saveTrauma_Other(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Trauma_Other.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td><textarea id="Trauma_Other" name="Trauma_Other" onchange="saveTrauma_Other(this);" value=""><?php echo $Trauma_Other; ?></textarea></tr>
                            </table>
                            </div>
                            </fieldset>

    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Legal Data:</th>
                </tr>
            </thead>
	<tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Have you ever been in jail?</strong></label></td>
<script>
	function saveJailed(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Jailed.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<td><select id="Jailed" name="Jailed" onchange="saveJailed(this);">
   <option value="0"><?php echo $Jailed; ?></option>       
   <option value="1"<?php if($Jailed == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Jailed == '3'){echo("selected");}?>>No</option>
</select>

<div id="jail1">
<label for="Jailed_When"><strong>When?</strong></label>
<script>
	function saveJailed_When(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Jailed_When.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<input type="date" id="Jailed_When" name="Jailed_When"  onchange="saveJailed_When(this);" value="<?php echo $Jailed_When; ?>"><br>
<label for="Jailed_Why"><strong>For what?</strong></label>
<script>
	function saveJailed_Why(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Jailed_Why.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<textarea id="Jailed_Why" name="Jailed_Why" onchange="saveJailed_Why(this);" value=""><?php echo $Jailed_Why; ?></textarea><div>
<div id="jail2">
</div>
<tr><td><label><a class="ptext"><font size="3" color="orange"><strong>Are you here on court order?</strong></label></td>
<script>
	function saveCourt_Ordered(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Court_Ordered.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
	<td><select id="Court_Ordered" name="Court_Ordered" onchange="saveCourt_Ordered(this);">
   <option value="0"><?php echo $Court_Ordered; ?></option>       
   <option value="1"<?php if($Court_Ordered == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Court_Ordered == '3'){echo("selected");}?>>No</option>
</select>
</tr>
</tr><tr>
</table></div></fieldset>
	<tr>
	
	<tr>
    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
<thead class='thead-light'>
                <tr>
                    <th style="width: 100%" colspan="5">Religious Data:</th>
                </tr>
            </thead>
<td><label><a class="ptext"><font size="3" color="orange"><strong>Current Religious practice?</strong></label></td>
<script>
	function saveReligion_Now(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Religion_Now.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td><input type="text" id="Religion_Now" name="Religion_Now"  onchange="saveReligion_Now(this);" value="<?php echo $Religion_Now; ?>"></td></tr>
<td><label><a class="ptext"><font size="3" color="orange"><strong>In childhood?</strong></label></td>
<script>
	function saveReligion_Childhood(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Religion_Childhood.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
<td><input type="text" id="Religion_Childhood" name="Religion_Childhood" onchange="saveReligion_Childhood(this);" value="<?php echo $Religion_Childhood; ?>"></td></tr>

                            </table>
                            </div>
                            </fieldset>

<!-- *** DROP DOWN Strengths START *** -->
<?php
$sql = "select 
    `Strength`,
    `Res_ID`,
    `ID`
    from `Strengths` where `Res_ID` = $Res_ID;";
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "<div class = 'btext'><font face='Arial, sans-serif'><font size='3'><strong>Strengths<div class='float-right'>";
echo "<a href='strengthedit.php?function=new&resid=$Res_ID' class='btn btn-success btn-xs'><i class='plus'></i><b> Add Strength </b><i>(list three)</i></a>";
echo "</div>
        </div>";
echo "<table class='table table-sm table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th><font size='2'><strong>Strength</th>
                    <th colspan='2'><font size='2'><i>Action</i></th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 1; $j++) { // we're expecting three attributes
          echo "<td><font size='2'>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><font size='2'><a href='strengthedit.php?function=edit&id=$row[2]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a>";
     echo "  <font size='2'><a href='strengthdelete.php?function=delete&id=$row[2]&resid=$Res_ID' class='btn btn-danger btn-sm'>Delete</a></td>";
     echo "</tr>";
}
echo "</table>";

?>
<!-- *** DROP DOWN Strengths END *** -->
<!-- *** DROP DOWN Weaknesses START *** -->
<?php
$sql = "select 
    `Weakness`,
    `Res_ID`,
    `ID`
    from `Weaknesses` where `Res_ID` = $Res_ID;";
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "<div class = 'btext'><font face='Arial, sans-serif'><font size='3'><strong>Weaknesses<div class='float-right'>";
echo "<a href='weaknessedit.php?function=new&resid=$Res_ID' class='btn btn-success btn-xs'><i class='plus'></i><b> Add Weakness </b><i>(list three)</i></a>";
echo "</div>
        </div>";
echo "<table class='table table-sm table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th><font size='2'><strong>Weakness</th>
                    <th colspan='2'><font size='2'><i>Action</i></th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 1; $j++) { // we're expecting three attributes
          echo "<td><font size='2'>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><font size='2'><a href='weaknessedit.php?function=edit&id=$row[2]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a>";
     echo "  <font size='2'><a href='weaknessdelete.php?function=delete&id=$row[2]&resid=$Res_ID' class='btn btn-danger btn-sm'>Delete</a></td>";
     echo "</tr>";
}
echo "</table>";

?>
<!-- *** DROP DOWN Weaknesses END *** -->
<!-- *** DROP DOWN Support START *** -->
<?php
$sql = "select 
    `Support`,
    `Res_ID`,
    `ID`
    from `Support` where `Res_ID` = $Res_ID;";
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "<div class = 'btext'><font face='Arial, sans-serif'><font size='3'><strong>Support Structures<div class='float-right'>";
echo "<a href='supportedit.php?function=new&resid=$Res_ID' class='btn btn-success btn-xs'><i class='plus'></i><b> Add Support </b><i>(list three)</i></a>";
echo "</div>
        </div>";
echo "<table class='table table-sm table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th><font size='2'><strong>Support Structure</th>
                    <th colspan='2'><font size='2'><i>Action</i></th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 1; $j++) { // we're expecting three attributes
          echo "<td><font size='2'>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><font size='2'><a href='supportedit.php?function=edit&id=$row[2]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a>";
     echo "  <font size='2'><a href='supportdelete.php?function=delete&id=$row[2]&resid=$Res_ID' class='btn btn-danger btn-sm'>Delete</a></td>";
     echo "</tr>";
}
echo "</table>";

?>
<!-- *** DROP DOWN Support END *** -->
<div id="goalsmark" name="goalsmark" class="hiddenRow">
<!-- *** DROP DOWN Personal Goals START *** -->
<?php
$sql = "select 
    `Goals_Personal`,
    `Res_ID`,
    `ID`
    from `Goals_Personal` where `Res_ID` = $Res_ID;";
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "<div class = 'btext'><font face='Arial, sans-serif'><font size='3'><strong>Resident personal goals on admission <div class='float-right'>";
echo "<a href='goalspersonaledit.php?function=new&resid=$Res_ID' class='btn btn-success btn-xs'><i class='plus'></i><b> Add Goal </b></a>";
echo "</div>
        </div>";
echo "<table class='table table-sm table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th><font size='2'><strong>Personal Goals</th>
                    <th colspan='2'><font size='2'><i>Action</i></th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 1; $j++) { // we're expecting three attributes
          echo "<td><font size='2'>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><font size='2'><a href='goalspersonaledit.php?function=edit&id=$row[2]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a>";
     echo "  <font size='2'><a href='goalspersonaldelete.php?function=delete&id=$row[2]&resid=$Res_ID' class='btn btn-danger btn-sm'>Delete</a></td>";
     echo "</tr>";
}
echo "</table>";

?>
<!-- *** DROP DOWN Personal Goals END *** -->
<!-- *** DROP DOWN Therapeutic Goals START *** -->
<?php
$sql = "select 
    `Goals_Therapeutic`,
    `Res_ID`,
    `ID`
    from `Goals_Therapeutic` where `Res_ID` = $Res_ID;";
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "<div class = 'btext'><font face='Arial, sans-serif'><font size='3'><strong>Identified Therapeutic goals on admission <div class='float-right'>";
echo "<a href='goalstherapeuticedit.php?function=new&resid=$Res_ID' class='btn btn-success btn-xs'><i class='plus'></i><b> Add Goal </b></a>";
echo "</div>
        </div>";
echo "<table class='table table-sm table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th><font size='2'><strong>Therapeutic Goals</th>
                    <th colspan='2'><font size='2'><i>Action</i></th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 1; $j++) { // we're expecting three attributes
          echo "<td><font size='2'>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><font size='2'><a href='goalstherapeuticedit.php?function=edit&id=$row[2]&resid=$Res_ID' class='btn btn-warning btn-sm'>Edit</a>";
     echo "  <font size='2'><a href='goalstherapeuticdelete.php?function=delete&id=$row[2]&resid=$Res_ID' class='btn btn-danger btn-sm'>Delete</a></td>";
     echo "</tr>";
}
echo "</table>";

?>
<!-- *** DROP DOWN Therapeutic Goals END *** -->
	<input type="hidden" name="Res_ID" value="<?php echo $Res_ID; ?>">
	<input type="hidden" name="Enq_ID" value="<?php echo $Enq_ID; ?>">
	<input type="hidden" name="SW_Name" value="<?php echo $new_SW_Name; ?>">
	<input type="hidden" name="SW_Signature" value="<?php echo $new_SW_Signature; ?>">
	<input type="hidden" name="Clr_Name" value="<?php echo $new_Clr_Name; ?>">
	<input type="hidden" name="Clr_Signature" value="<?php echo $new_Clr_Signature; ?>">

			<button class="btn btn-info btn-sm" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button>
			<a class="btn btn-warning btn-sm" href="Clr_Intake_Assess.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>

    <fieldset>
	<div class="input-group"> 
  <font face="Arial, sans-serif">

	<table class="table table-sm table-striped table-bordered">
	<tr>
<?php if ($swstatus == 10) { ?>
		<td><label for="Sign_Date">Signed on: </strong></label></td>
<script>
	function saveSign_Date(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Sign_Date.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
		<td><input type="date" id="Sign_Date" name="Sign_Date" required onchange="saveSign_Date(this);" value="<?php echo $Sign_Date; ?>"></td>
		</tr><tr>
 		<td><label for="Clr_Name"><strong>Counsellor Name:</strong></label></td>
 		<td><label for="Clr_Signature"><strong>Signature:</strong></label></td></tr>
 		<tr>
<td></label><a class="ltext"><font size="3" color="yellow"><?php echo $old_Clr_Name;?></font></td><td><a id="SW_Signature" name="SW_Signature" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $old_Clr_Signature; ?>" width="215" height="30" alt=""></td>
<tr>

<tr>
 		<td><label for="Res_Name"><strong>Resident Name:</strong></label></td>
 		<td><label for="Res_Signature"><strong>Signature:</strong></label></td></tr>
 		<tr>
<td></label><a class="ltext"><font size="3" color="yellow"><?php echo $Res_Name;?></font></td><td><a id="Res_Signature" name="Res_Signature" ><img src="<?php echo '/enquiry/' . $Res_Signature; ?>" width="215" height="30" alt=""><a class="btn btn-info btn-xs" href="pad/assess_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self'>Sign</a>
</td></tr>
</td>
<tr>

 		<td><label for="SW_Name"><strong>Social Worker Name:</strong></label></td>
 		<td><label for="SW_Signature"><strong>Signature:</strong></label></td></tr>
 		<tr>
<td></label><a class="ltext"><font size="3" color="yellow"><?php echo $new_SW_Name;?></font></td><td><a id="SW_Signature" name="SW_Signature" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $new_SW_Signature; ?>" width="215" height="30" alt=""></td>
<?php } ?>
<!-- </table></div></fieldset> -->

<tr>
	
<?php if ($swstatus == 9) { ?>
		<td><label for="Sign_Date">Signed on:</strong></label></td>
<script>
	function saveSign_Date(object){   
    $.ajax({
        url: '/Counsellor/Ajax/Sign_Date.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
		<td><input type="date" id="Sign_Date" name="Sign_Date" required onchange="saveSign_Date(this);" value="<?php echo $Sign_Date; ?>"></td>
		</tr><tr>
 		<td><label for="Clr_Name"><strong>Counsellor Name:</strong></label></td>
 		<td><label for="Clr_Signature"><strong>Signature:</strong></label></td></tr>
 		<tr>
<td></label><a class="ltext"><font size="3" color="yellow"><?php echo $new_Clr_Name;?></font></td><td><a id="Clr_Signature" name="Clr_Signature" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $new_Clr_Signature; ?>" width="215" height="30" alt=""></td>
<tr>

<tr>
 		<td><label for="Res_Name"><strong>Resident Name:</strong></label></td>
 		<td><label for="Res_Signature"><strong>Signature:</strong></label></td></tr>
 		<tr>
<td></label><a class="ltext"><font size="3" color="yellow"><?php echo $Res_Name;?></font></td><td><a id="Res_Signature" name="Res_Signature" ><img src="<?php echo '/enquiry/' . $Res_Signature; ?>" width="215" height="30" alt=""><a class="btn btn-info btn-xs" href="/enquiry/pad/assess_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self'>Sign</a>
</td></tr>
</td>
<tr>

		<td><label for="SW_Name"><strong>Social Worker Name:</strong></label></td>
 		<td><label for="SW_Signature"><strong>Signature:</strong></label></td></tr>
 		<tr>
<td></label><a class="ltext"><font size="3" color="yellow"><?php echo $old_SW_Name;?></font></td><td><a id="SW_Signature" name="SW_Signature" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $old_SW_Signature; ?>" width="215" height="30" alt=""></td>
<?php } ?>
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
		`Residents`.`Res_ID` = `Clr_Intake_Assess`.`Res_ID`) as `FirstName`,
    (select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Clr_Intake_Assess`.`Res_ID`) as `LastName`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Clr_Intake_Assess`.`Enq_ID`) as `ID_Res_ID`,
    date_format((select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Clr_Intake_Assess`.`Res_ID`), '%d-%m-%Y') as `A_Date`,
ifnull(date_format(`Assess_Date`,  '%d-%m-%Y'), 'Not Assessed') as `Assess_Date`
	from
		`papa`.`Clr_Intake_Assess`
	order by 
	(select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Clr_Intake_Assess`.`Res_ID`) desc;"); ?>

<table class="table table-sm table-striped table-bordere">
	<thead class="thead-light" size="2" color="blue">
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
				<a href="Clr_Intake_Assess.php?edit=<?php echo $row['Res_ID']; ?>" class="btn btn-warning btn-sm" >Edit</a>
			</td>
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

