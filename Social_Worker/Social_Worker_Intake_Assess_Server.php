<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
	include('../papa/mysqli_connect.php');
	if(isset($_POST['save'])){
    }
    
	// initialize variables
$operator=$_SESSION["id"];
	if (isset($_POST['update'])) {
			$Res_ID = $_POST['Res_ID'];
			$Enq_ID = $_POST['Enq_ID'];
			$Assess_Date = mysqli_real_escape_string($db,$_POST['adate']);
			$Age_Experiment = mysqli_real_escape_string($db, $_POST['Age_Experiment']);
			$Why_Start = mysqli_real_escape_string($db, $_POST['Why_Start']);
			$PsychEval = mysqli_real_escape_string($db, $_POST['PsychEval']);
			$Psych_Previous = mysqli_real_escape_string($db, $_POST['Psych_Previous']);
			$DOB = mysqli_real_escape_string($db, $_POST['DOB']);
			$Age = mysqli_real_escape_string($db, $_POST['Age']);
			$Home_Life_to_papa = mysqli_real_escape_string($db, $_POST['Home_Life_to_papa']);
			$Gender = mysqli_real_escape_string($db, $_POST['Gender']);
			$Marital = $_POST['Marital'];
			$Children = $_POST['Children'];
			$Dependents_Desc = mysqli_real_escape_string($db, $_POST['Dependents_Desc']);
$Education = mysqli_real_escape_string($db, $_POST['Education']);	
			$Family_Addiction = $_POST['Family_Addiction'];
			$Stop_Query = mysqli_real_escape_string($db, $_POST['Stop_Query']);
			$Hospital_Query = mysqli_real_escape_string($db, $_POST['Hospital_Query']);
			$Employed_Desc = mysqli_real_escape_string($db, $_POST['Employed_Desc']);
			$Drug_of_Choice_1 = mysqli_real_escape_string($db, $_POST['Drug_of_Choice_1']);
			$Legal_Desc = mysqli_real_escape_string($db, $_POST['Legal_Desc']);
			$Drug_of_Choice_2 = mysqli_real_escape_string($db, $_POST['Drug_of_Choice_2']);
			$Family_History = mysqli_real_escape_string($db, $_POST['Family_History']);
			$School_Work_History = mysqli_real_escape_string($db, $_POST['School_Work_History']);
			$Previous_Treatment = mysqli_real_escape_string($db, $_POST['Previous_Treatment']);
			$Criminal_History = mysqli_real_escape_string($db, $_POST['Criminal_History']);
			$Criminal_Record = mysqli_real_escape_string($db, $_POST['Criminal_Record']);
			$Trauma_History = mysqli_real_escape_string($db, $_POST['Trauma_History']);
			$Current_Medical_Cond = mysqli_real_escape_string($db, $_POST['Current_Medical_Cond']);
			$Substance_Sleeping = mysqli_real_escape_string($db, $_POST['Substance_Sleeping']);
			$Infect_High_Risk = mysqli_real_escape_string($db, $_POST['Infect_High_Risk']);
			$Infect_HIV_Require_Test = $_POST['Infect_HIV_Require_Test'];
			$Infect_Hep_Previous = mysqli_real_escape_string($db, $_POST['Infect_Hep_Previous']);
			$Infect_Hep_Require_Test = $_POST['Infect_Hep_Require_Test'];
			$Infect_STD_Previous = mysqli_real_escape_string($db, $_POST['Infect_STD_Previous']);
			$Infect_STD_Require_Test = $_POST['Infect_STD_Require_Test'];
			$Eating_Desc = mysqli_real_escape_string($db, $_POST['Eating_Desc']);
			$Mood_Anxiety = mysqli_real_escape_string($db, $_POST['Mood_Anxiety']);
			$Mood_Suicidal = mysqli_real_escape_string($db, $_POST['Mood_Suicidal']);
			$Mood_Cutting = mysqli_real_escape_string($db, $_POST['Mood_Cutting']);
			$Depression = mysqli_real_escape_string($db, $_POST['Depression']);
			$Sleep_Patterns = mysqli_real_escape_string($db, $_POST['Sleep_Patterns']);
			$General_Comments = mysqli_real_escape_string($db, $_POST['General_Comments']);
			$History_Allergy_Desc = mysqli_real_escape_string($db, $_POST['History_Allergy_Desc']);
			$Eligible = mysqli_real_escape_string($db, $_POST['Eligible']);
			$Goals_Achieve = mysqli_real_escape_string($db, $_POST['Goals_Achieve']);
			$Risk_Assessment = mysqli_real_escape_string($db, $_POST['Risk_Assessment']);
			$Immediate_Concerns = mysqli_real_escape_string($db, $_POST['Immediate_Concerns']);
			$Assessments_Complete = mysqli_real_escape_string($db, $_POST['Assessments_Complete']);
			$Treatment_Recommendation_Goals = mysqli_real_escape_string($db, $_POST['Treatment_Recommendation_Goals']);
			$Sign_Date = mysqli_real_escape_string($db, $_POST['Sign_Date']);
			$SW_Name = mysqli_real_escape_string($db, $_POST['SW_Name']);
			$SW_Signature = mysqli_real_escape_string($db, $_POST['SW_Signature']);
			$Mgmt_Name = mysqli_real_escape_string($db, $_POST['Mgmt_Name']);
			$Mgmt_Signature = mysqli_real_escape_string($db, $_POST['Mgmt_Signature']);
			$Other_Addictions = mysqli_real_escape_string($db, $_POST['Other_Addictions']);
			$Previous = mysqli_real_escape_string($db, $_POST['Previous']);

$DOB = !empty($DOB) ? "'$DOB'" : 'NULL';

}

	$sql = "UPDATE 
Medical_Intake_Assess
SET
History_Allergy_Desc ='$History_Allergy_Desc', 
Current_Medical_Cond ='$Current_Medical_Cond', 
Substance_Sleeping ='$Substance_Sleeping', 
Mood_Anxiety = '$Mood_Anxiety',
Mood_Suicidal = '$Mood_Suicidal',
Mood_Cutting = '$Mood_Cutting',
Substance_Sleeping = '$Substance_Sleeping',

Infect_High_Risk = '$Infect_High_Risk',
Infect_HIV_Require_Test = '$Infect_HIV_Require_Test',
Infect_Hep_Previous = '$Infect_Hep_Previous',
Infect_Hep_Require_Test = '$Infect_Hep_Require_Test',
Infect_STD_Previous = '$Infect_STD_Previous',
Infect_STD_Require_Test = '$Infect_STD_Require_Test'

WHERE Res_ID = '$Res_ID';";
 		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Medical Intake File Updated!" . "</i>"; 
//		echo $sql . " sql </br>"; ?><br><?php

	$sqls = "UPDATE 
S_Worker_Intake_Assess
SET
Assess_Date = '$Assess_Date', 
Age_Experiment = '$Age_Experiment', 
Why_Start = '$Why_Start', 
Psych_Previous = '$Psych_Previous', 
Family_Addiction = '$Family_Addiction', 
Stop_Query = '$Stop_Query', 
Hospital_Query = '$Hospital_Query', 
Family_History = '$Family_History', 
School_Work_History = '$School_Work_History', 
Previous_Treatment = '$Previous_Treatment', 
Sleep_Patterns = '$Sleep_Patterns', 
Education = '$Education',
Criminal_History = '$Criminal_History', 
Criminal_Record = '$Criminal_Record', 
Trauma_History = '$Trauma_History', 
Home_Life_to_papa = '$Home_Life_to_papa', 
Goals_Achieve = '$Goals_Achieve', 
Immediate_Concerns = '$Immediate_Concerns', 
Risk_Assessment = '$Risk_Assessment', 
General_Comments = '$General_Comments', 
Treatment_Recommendation_Goals = '$Treatment_Recommendation_Goals', 
Eligible = '$Eligible', 
Assessments_Complete = '$Assessments_Complete', 
Sign_Date = '$Sign_Date', 
SW_Name = '$SW_Name', 
SW_Signature = '$SW_Signature', 
Mgmt_Name = '$Mgmt_Name', 
Mgmt_Signature = '$Mgmt_Signature', 
Depression = '$Depression'

WHERE Res_ID = '$Res_ID';";

		mysqli_query($db, $sqls);
		$_SESSION['message'] = "<i>" . "Main Assessment file Updated!" . "</i>"; 
//		echo "Post " . $_POST['Legal_Desc'] . " legaldesc " . $Legal_Desc . "</br>" . $sqls . " sqls  sess " . $_SESSION['message']; ?><br><?php
//		header('location: /Medical/Med_Comp_Intake_Assess.php?edit='.$Res_ID);
 

	$sqle="UPDATE 
Enquiry 
SET
DOB = $DOB,
Age = '$Age',
Male_Female = '$Gender',
Marital = '$Marital',
LegalActionDesc = '$Legal_Desc',
EmployedDesc = '$Employed_Desc',
Children = '$Children',
Dependents_Desc = '$Dependents_Desc'

WHERE ID='$Enq_ID';";
		mysqli_query($db, $sqle);
		$_SESSION['message'] = "<i>" . "Enquiry file Updated!" . "</i>"; 
//		echo $sqle . " sqle  sess " . $_SESSION['message']; ?><br><?php
//		header('location: /Social_Worker/Social_Worker_Intake_Assess.php?edit='.$Res_ID);

	$sqlm="UPDATE 
Medical 
SET
Drug_of_Choice_1 = '$Drug_of_Choice_1',
Drug_of_Choice_2 = '$Drug_of_Choice_2',
Eating_Desc = '$Eating_Desc',
PsychEval = '$PsychEval',
Other_Addictions = '$Other_Addictions',
Previous = '$Previous'

WHERE Enq_ID='$Enq_ID'";
		mysqli_query($db, $sqlm);
		$_SESSION['message'] = "<i>" . "Medical file Updated!" . "</i>"; 
//		echo $sqlm . " sqlm  sess " . $_SESSION['message']; ?><br><?php
		header('location: /Social_Worker/Social_Worker_Intake_Assess.php?edit='.$Res_ID);


	$results = mysqli_query($db, "SELECT * FROM Social_Worker_Intake_Assess");

?>
<input type="button" value="Continue" class="homebutton" id="btnHome" 
onClick="document.location.href='/Medical/Med_Comp_Intake_Assess.php?edit=<?php echo $Res_ID; ?>'"/>
