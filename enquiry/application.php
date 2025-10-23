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
include('../papa/mysqli_connect.php');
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
    `ID_No`,

-- Medical File ---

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
		`Signature_Clr`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Clr`,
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
			$Signature_Clr_Date = $n['Signature_Clr_Date'];
			$Signature_Clr_Place = $n['Signature_Clr_Place'];

	}

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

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
  background-image: url("<?php echo "uploads/" . $image ?>");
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

.input-group
  #Other_Addictions {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Other_Addictions:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Eating_Desc {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Eating_Desc:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Previous {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Previous:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #PsychEval {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#PsychEval:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Medication {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Medication:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Allergies {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    font-size:12px;
    height:20px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Allergies:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Chronic_Conditions {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Chronic_Conditions:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Chronic_Meds {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Chronic_Meds:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
#Meds_72_Hrs {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Meds_72_Hrs:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
#Hospital_12_Months_Notes {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Hospital_12_Months_Notes:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Notes {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Notes:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Reoccurring {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Reoccurring:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
 #Disability {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Disability:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
 #Treatment_Before {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Treatment_Before:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
.input-group input
{ background-color: transparent;}

.buttonstep {
  background-color: lightblue;
  border: none;
  color: grey;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonstep:hover {
  background-color: blue;
 color: white;
}

.buttonmenu {
  background-color: #C1F0D8;
  border: none;
  color: #0A522D;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonmenu:hover {
  background-color: #0A522D;
 color: #C1F0D8;
}

.btn {
  background-color: grey;
  border: none;
  color: blue;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.btn:hover {
  background-color: cyan;
 color: grey;
}
.delbtn {
  background-color: orange;
  border: none;
  color: white;
  padding: 1px 2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.delbtn:hover {
  background-color: red;
 color: grey;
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
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Application, Add & Amend - "));
</script>
	<script src="js/jquery.min.js"></script>
<script>
		$(function() {
		$("#Country").change(function() {
			  $("#Region").load("getarea.php?country=" + $("#Country").val());
			});

		$("#Region").change(function() {
			  $("#Town").load("gettown.php?region=" + $("#Region").val());
			});
});
	</script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="applicationserver.php" class="container">
    <h1>Application Form. </h1><a class="buttonstep" href="/papa/call_papa_menu.php" target="_self">Menu</a>
 
    		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM04.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
		<?php else: ?>
		<?php endif ?>

    <font face="Comic Sans MS">
			<font size="4" style="font-size: 10pt">Enquiry Name:<b><?php echo " " . $AdmName . ". "; ?></b>File Number:<b><?php echo " " . $ID_Res_ID . ". "; ?></b></font></a>
<container>
<font face="Comic Sans MS">
			<font size="4" style="font-size: 10pt">
     <fieldset>
	<div class="input-group">
	<table> 
	<tr>
		<td width="500" ><label for="EnqDate"><strong>Admission Date:</strong></label>
		<input type="date" id="EnqDate" name="EnqDate" required value="<?php echo $EnqDate; ?>"></td>
		</tr><tr>
		<td><label for="FirstName"><strong>First Name:</strong></label>
		<input type="text" id="FirstName" name="FirstName" value="<?php echo $FirstName; ?>">
		<label for="LastName"><strong>Last Name:</strong></label>
		<input type="text" id="LastName" name="LastName" value="<?php echo $LastName; ?>"></td>
		<td><label for="ID_No"><strong>SA ID / Passport No:</strong></label>
		<input type="text" id="ID_No" name="ID_No" value="<?php echo $ID_No; ?>"></td>
		<td><label for="Gender"><strong>Gender:</strong></label>
               <select id="Gender" name="Gender" >
                          <option value="<?php echo $Gender_ID; ?>" ><?php echo $Gender; ?></option> 
                    <?php
                    $sql="select ID, Gender from YNU where ID < 4 order by Gender;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Gender']}\" " . ($amenu == $row['Gender'] ? " selected" : "") . ">{$row['Gender']}</option>");
                                }
                                ?>
                            </select></td>
		<td><label for="Age"><strong>Age:</strong></label>
		<input type="number" id="Age" name="Age" min="18" max="100" step="1" value="<?php echo $Age; ?>"></td>
</tr><tr>
		<td>  <label for="Marital"><strong>Marital:</strong></label>
             	<select id="Marital" name="Marital" >
                      <option value="<?php echo $Marital_ID; ?>" ><?php echo $Marital; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `Marital` FROM `papa`.`YNU` where `ID` < 6 order by `ID`;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Marital']}</option>");
                                }
                                ?>
                            </select></td><td>
		<label for="Children"><strong>Children:</strong></label>
		<input type="number" id="Children" name="Children" min="0" max="10" step="1" value="<?php echo $Children; ?>"></td>
		</tr><tr>
		<td>  <label for="Drug_of_Choice_1"><strong>Primary Drug of Choice</strong><i>(Select:)</i></label></td>
		<td>  <label for="Drug_of_Choice_2"><strong>Secondary Drug of Choice</strong><i>(Select:)</i></label></td>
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
		<td><textarea id="Other_Addictions" name="Other_Addictions" value=""><?php echo $Other_Addictions; ?>
		</textarea></td>
 </table></div></fieldset>
     <fieldset>
	<div class="input-group">
	<table>
		<td>  <label for="Previous"><strong>Previous Psychiatric Treatment / Diagnosis: <strong></label></td><td>
		<td>  <label for="Previous_Doctor"><strong>Doctor: <strong></label></td><td>
		<td>  <label for="Previous_Date"><strong>Date: <strong></label></td></tr><tr>
		<td><textarea id="Previous" name="Previous" value=""><?php echo $Previous; ?>
		</textarea></td><td>
		<td><input type="text" id="Previous_Doctor" name="Previous_Doctor" value="<?php echo $Previous_Doctor; ?>"></td><td>
		<td><input type="date" id="Previous_Date" name="Previous_Date" value="<?php echo $Previous_Date; ?>"></td>
</tr><tr>
		<td>  <label for="PsychEval"><strong>Current Psychiatric Treatment: <strong></label></td><td>
		<td>  <label for="Medication"><strong>Medication: <strong></label></td></tr><tr>
		<td><textarea id="PsychEval" name="PsychEval" value=""><?php echo $PsychEval; ?>
		</textarea></td><td>
		<td><textarea id="Medication" name="Medication" value=""><?php echo $Medication; ?>
		</textarea></td><td>
 </table></div></fieldset>
     <fieldset>
	<div class="input-group">
	<table>
		<td>  <label for="Allergies"><strong>Allergies: <strong></label></td><td>
		<td>  <label for="Eating_Desc"><strong>Food Allergies: <strong></label></td>
		<td>  <label for="Chronic_Conditions"><strong>Chronic Conditions: <strong></label></td><td>
		<td>  <label for="Chronic_Meds"><strong>Chronic Medication: <strong></label></td></tr><tr>
		<td><textarea id="Allergies" name="Allergies" value=""><?php echo $Allergies; ?>
		</textarea></td><td>
		<td><textarea id="Eating_Desc" name="Eating_Desc" value=""><?php echo $Eating_Desc; ?>
		</textarea></td><td>
		<td><textarea id="Chronic_Conditions" name="Chronic_Conditions" value=""><?php echo $Chronic_Conditions; ?>
		</textarea></td><td>
		<td><textarea id="Chronic_Meds" name="Chronic_Meds" value=""><?php echo $Chronic_Meds; ?>
		</textarea></td><td>
		</tr><tr>
				<td>  <label for="Meds_72_Hrs"><strong>Medication in the past 72 Hours: <strong></label></td><td>
		<td>  <label for="Hospital_12_Months"><strong>Hospital Admission in the past 24 Months: <strong></label></td><td><td>
		<td>  <label for="Hospital_12_Months_Notes"><strong>Details (if yes): <strong></label></td></tr><tr>
		<td><textarea id="Meds_72_Hrs" name="Meds_72_Hrs" value=""><?php echo $Meds_72_Hrs; ?>
		</textarea></td><td><td>
             	<td><select id="Hospital_12_Months" name="Hospital_12_Months" >
                      <option value="<?php echo $Hospital_12_Months_ID; ?>" ><?php echo $Hospital_12_Months; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td><td>
		<td><textarea id="Hospital_12_Months_Notes" name="Hospital_12_Months_Notes" value=""><?php echo $Hospital_12_Months_Notes; ?>
		</textarea></td><td>
</tr><tr>

				<td>  <label for="Reoccurring"><strong>Reoccurring Pain / Migraines: <strong></label></td><td>
		<td>  <label for="Siezures_24_Months"><strong>Siezures in the past 24 Months: <strong></label></td>
		<td>  <label for="Siezures_No"><strong>How Many: <strong></label><td>
		<td>  <label for="Siezures_Date"><strong>Date of Last Siezure: <strong></label></td></tr><tr>
		<td><textarea id="Reoccurring" name="Reoccurring" value=""><?php echo $Reoccurring; ?>
		</textarea></td><td>
             	<td><select id="Siezures_24_Months" name="Siezures_24_Months" >
                      <option value="<?php echo $Siezures_24_Months_ID; ?>" ><?php echo $Siezures_24_Months; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td><td>
		<input type="number" id="Siezures_No" name="Siezures_No" min="1" max="100" step="1" value="<?php echo $Siezures_No; ?>"><td><td>
		<input type="date" id="Siezures_Date" name="Siezures_Date" value="<?php echo $Siezures_Date; ?>"></td>
		</textarea></td>
</tr><tr>
				<td>  <label for="Disability"><strong>Physical Disabilities: <strong></label><td>
		<td>  <label for="Med_Aid_Desc"><strong>Medical Aid: <strong></label>
		<td>  <label for="Med_Aid_No"><strong>Number: <strong></label>
		<td>  <label for="Med_Aid_Main"><strong>Member: <strong></label></td>
		<td>  <label for="Med_Aid_Dependent"><strong>Dep: <strong></label></td></tr><tr>
		<td><textarea id="Disability" name="Disability" value=""><?php echo $Disability; ?>
		</textarea></td><td>
 		<td><input type="text" id="Med_Aid_Desc" name="Med_Aid_Desc" value="<?php echo $Med_Aid_Desc; ?>">
		<td><input type="text" id="Med_Aid_No" name="Med_Aid_No" value="<?php echo $Med_Aid_No; ?>"></td>
		<td><input type="text" id="Med_Aid_Main" name="Med_Aid_Main" value="<?php echo $Med_Aid_Main; ?>"></td>
		<td><input type="number" id="Med_Aid_Dependent" name="Med_Aid_Dependent" min="1" max="100" step="1" value="<?php echo $Med_Aid_Dependent; ?>"><td><td>
<</table></div></fieldset>
     <fieldset>
	<div class="input-group">
	<table>
		<td>  <label for="Addiction_Duration"><strong>How many years have you been using substances? <strong></label></td><td>
		<td>  <label for="Addiction_Age"><strong>From What Age? <strong></label></td>
		<td>  <label for="Treatment_Before"><strong>Previous Treatment Facilities? <strong></label></td><td><td>
		<td>  <label for="MaxCleanTime"><strong>The Longest you have stayed clean outside a Facility? <strong></label></tr><tr>
		<td><input type="number" id="Addiction_Duration" name="Addiction_Duration" min="1" max="100" step="1" value="<?php echo $Addiction_Duration; ?>"><td>
		<td><input type="number" id="Addiction_Age" name="Addiction_Age" min="1" max="100" step="1" value="<?php echo $Addiction_Age; ?>">
		<td><textarea id="Treatment_Before" name="Treatment_Before" value=""><?php echo $Treatment_Before; ?>
		</textarea></td><td><td>
		<td><input type="number" id="MaxCleanTime" name="MaxCleanTime" min="1" max="100" step="1" value="<?php echo $MaxCleanTime; ?>"><td><td></tr>
</table></div></fieldset>

    <fieldset>
	<div class="input-group">
	<table>
             	<td><select id="Ack_Accurate" name="Ack_Accurate" >
                      <option value="<?php echo $Ack_Accurate_ID; ?>" ><?php echo $Ack_Accurate; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
			<td>  <label for="Ack_Accurate"><i>I, the Resident, acknowledge that all information provided above is accurate to the best of my knowledge and understand that I am required to be entirely honest with the Centre, to ensure my safety, specifically acknowledging that my addiction has potentially compromised my medical health and fitness. </i></label></td></tr>

             	<td><select id="Ack_Code" name="Ack_Code" >
                      <option value="<?php echo $Ack_Code_ID; ?>" ><?php echo $Ack_Code; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
			<td>  <label for="Ack_Code"><i>I, the Resident, agree and commit to completing the treatment process, to abiding by the Code-Of-Conduct of the Centre and to giving my full cooperation to the treatment staff. I acknowledge that should I become aggressive or break any of the conditions of the Code-Of-Conduct that I will be subjected to disciplinary action, which could include the involvement of the police, dependant on the severity of my transgression. </i></label></td></tr>

             	<td><select id="Ack_Agree" name="Ack_Agree" >
                      <option value="<?php echo $Ack_Agree_ID; ?>" ><?php echo $Ack_Agree; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
			<td>  <label for="Ack_Agree"><i>I, the Resident, have read, understood and agreed to the terms outlined within the indemnity form and indemnify the Centre, it’s staff and shareholders against any claim whatsoever that may arise during the treatment process. </i></label></td></tr>
<tr>
		<td><label for="Signature_Res"><strong>Signature </strong><i>(Resident): </i></label>
		<a id="Signature_Res" name="Signature_Res" readonly><img src="<?php echo '/enquiry/' . $Signature_Res; ?>" width="215" height="30" alt="">
<a class="btn btn-info btn-xs" href="pad/application_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>>" target='_self'>Sign</a>
		<label for="Signature_Res_Date"><strong>Date: </strong><i>(Resident): </i></label>
				<input type="date" id="Signature_Res_Date" name="Signature_Res_Date" value="<?php echo $Signature_Res_Date; ?>">
</td></tr>
		<td><label for="Signature_Witness"><strong>Signature </strong><i>(Witness): </i></label>
		<a id="Signature_Witness" name="Signature_Witness" readonly><img src="<?php echo '/enquiry/' . $Signature_Witness; ?>" width="215" height="30" alt="">
<a class="btn btn-info btn-xs" href="pad/application_Witness_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>>" target='_self'>Sign</a>
	<label for="Signature_Witness_Date"><strong>Date </strong><i>(Witness): </i></label>	
				<input type="date" id="Signature_Witness_Date" name="Signature_Witness_Date" value="<?php echo $Signature_Witness_Date; ?>"></td>

</tr><tr>

</tr><tr>
</table></div></fieldset>

     <fieldset>
	<div class="input-group">
	<table> 
	<tr>
		<td><label for="SName"><strong>Sponsor Name:</strong></label>
		<input type="text" id="SName" name="SName" value="<?php echo $SName; ?>"></tr>
		<td><label for="SRelation"><strong>Relation:</strong></label>
		<input type="text" id="SRelation" name="SRelation" value="<?php echo $SRelation; ?>"><td>
		<label for="SEmail"><strong>EMail:</strong></label>
		<input type="text" id="SEmail" name="SEmail" value="<?php echo $SEmail; ?>"><td>
		<td><label for="SMobile"><strong>Mobile:</strong></label>
		<input type="text" id="SMobile" name="SMobile" value="<?php echo $SMobile; ?>"><td>
		<td><label for="SNumber"><strong>Alternate:</strong></label>
		<input type="text" id="SNumber" name="SNumber" value="<?php echo $SNumber; ?>"></td>


</table></div></fieldset>

     <fieldset>
	<div class="input-group">
	<table> 
	<tr>
		<td><label for="KinName"><strong>Next of Kin Name:</strong></label>
		<input type="text" id="KinName" name="KinName" value="<?php echo $KinName; ?>"></tr>
		<td><label for="KinRelation"><strong>Relation:</strong></label>
		<input type="text" id="KinRelation" name="KinRelation" value="<?php echo $KinRelation; ?>"><td>
		<label for="KinEmail"><strong>EMail:</strong></label>
		<input type="text" id="KinEmail" name="KinEmail" value="<?php echo $KinEmail; ?>"><td>
		<td><label for="KinMobile"><strong>Mobile:</strong></label>
		<input type="text" id="KinMobile" name="KinMobile" value="<?php echo $KinMobile; ?>"><td>
		<td><label for="KinNumber"><strong>Alternate:</strong></label>
		<input type="text" id="KinNumber" name="KinNumber" value="<?php echo $KinNumber; ?>"></td>


</table></div></fieldset>

     <fieldset>
	<div class="input-group">
	<table> 
	<tr>
		<td><label for="CallName"><strong>Primary Contact Name:</strong><i>(if different to Sponsor above)</i></label>
		<input type="text" id="CallName" name="CallName" value="<?php echo $CallName; ?>"></tr><tr>
		<tr><td><label for="CallRelation"><strong>Relation:</strong></label>
		<input type="text" id="CallRelation" name="CallRelation" value="<?php echo $CallRelation; ?>"><td>
		<label for="CallEmail"><strong>EMail:</strong></label>
		<input type="text" id="CallEmail" name="CallEmail" value="<?php echo $CallEmail; ?>"><td>
		<td><label for="CallMobile"><strong>Mobile:</strong></label>
		<input type="text" id="CallMobile" name="CallMobile" value="<?php echo $CallMobile; ?>"><td>
		<td><label for="CallNumber"><strong>Alternate:</strong></label>
		<input type="text" id="CallNumber" name="CallNumber" value="<?php echo $CallNumber; ?>"></td>


</table></div></fieldset>

    <fieldset>
	<div class="input-group">
	<table>
             	<td><select id="Ack_Cost" name="Ack_Cost" >
                      <option value="<?php echo $Ack_Cost_ID; ?>" ><?php echo $Ack_Cost; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
			<td>  <label for="Ack_Cost"><i>I, the Sponsor, have read and understood the fee structure as outlined in the welcome letter of ZAR 20,000.00 per month (including VAT) for a minimum period of 6 months and commit to covering any and all medical and tuckshop expenses incurred by the resident during their treatment.  </i></label></td></tr>

             	<td><select id="Ack_Indemnity" name="Ack_Indemnity" >
                      <option value="<?php echo $Ack_Indemnity_ID; ?>" ><?php echo $Ack_Indemnity; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
			<td>  <label for="Ack_Indemnity"><i>I, the Sponsor, have read, understood and agreed to the terms outlined within the indemnity form and indemnify the Centre, it’s staff and shareholders against any claim whatsoever that may arise during the treatment process. </i></label></td></tr>

	<div class="input-group">
	<table>

		<td><label for="Signature_Sponsor"><strong>Signature </strong><i>(Sponsor): </i></label></td>
		<td><a id="Signature_Sponsor" name="Signature_Sponsor" readonly><img src="<?php echo '/enquiry/' . $Signature_Sponsor; ?>" width="215" height="30" alt=""></td>
		<td><a class="btn btn-info btn-xs" href="pad/application_Sponsor_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>>" target='_self'>Sign</a></td>
		</td>
		<td><label for="Signature_Witness_2"><strong>Signature </strong><i>(Witness): </i></label><td>
		<td><a id="Signature_Witness_2" name="Signature_Witness_2" readonly><img src="<?php echo '/enquiry/' . $Signature_Witness_2; ?>" width="215" height="30" alt=""></td>
		<td><a class="btn btn-info btn-xs" href="pad/application_Witness_2_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>>" target='_self'>Sign</a>

		<td><label for="Signature_Clr"><strong>Signature </strong><i>(JTC): </i></label><td>
		<td><a id="Signature_Clr" name="Signature_Clr" readonly><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature; ?>" width="215" height="30" alt=""></td>
<!--		<td><a class="btn btn-info btn-xs" href="pad/application_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>>" target='_self'>Sign</a></td> -->
</tr><tr>

		<td><label for="Signature_Sponsor_Date"><strong>Date: </strong><i>(Sponsor): </i></label><td>
				<input type="date" id="Signature_Sponsor_Date" name="Signature_Sponsor_Date" value="<?php echo $Signature_Sponsor_Date; ?>">
	<td><label for="Signature_Witness_Date_2"><strong>Date </strong><i>(Witness): </i></label><td>	
				<input type="date" id="Signature_Witness_Date_2" name="Signature_Witness_Date_2" value="<?php echo $Signature_Witness_Date_2; ?>">
	<td><label for="Signature_Clr_Date"><strong>Date </strong><i>(JTC): </i></label><td>
				<input type="date" id="Signature_Clr_Date" name="Signature_Clr_Date" value="<?php echo $Signature_Clr_Date; ?>"></td>
</tr><tr>
		<td><label for="Signature_Sponsor_Place"><strong>Place: </strong><i>(Sponsor): </i></label><td>
				<input type="text" id="Signature_Sponsor_Place" name="Signature_Sponsor_Place" value="<?php echo $Signature_Sponsor_Place; ?>">
	<td><label for="Signature_Witness_Place"><strong>Place </strong><i>(Witness): </i></label><td>	
				<input type="text" id="Signature_Witness_Place" name="Signature_Witness_Place" value="<?php echo $Signature_Witness_Place; ?>">
	<td><label for="Signature_Clr_Place"><strong>Place </strong><i>(JTC): </i></label><td>	
				<input type="text" id="Signature_Clr_Place" name="Signature_Clr_Place" value="<?php echo $Signature_Clr_Place; ?>"></td>
</tr><tr>
</table></div></fieldset>


 
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
	<input type="hidden" name="Clr_Signature" value="<?php echo $Signature; ?>">
	<input type="hidden" name="operator" value="<?php echo $operator; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="application.php" target="_self">Reset</a>
		<?php else: ?>
			<button class="btn" type="submit" id="save" name="save" >Save</button>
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
-- Enquiries File ---
	`ID`, 
    (Case
		When
			isnull(`Resident_Number`)
		Then
			concat('Enq/',mid(date(now()),3,2),'/',`ID`)
		Else
			(Case
				When
					isnull((select
								`D_Date`
							from
								`Residents`
							where
								`Residents`.`Res_ID` = `Enquiry`.`Resident_Number`))
				Then
					concat('CR/',mid(date(now()),3,2),'/',`Resident_Number`)
				Else
					concat('ER/',mid(date(now()),3,2),'/',`Resident_Number`)
				End)
			End) as `ID_Res_ID`,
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
		`papa`.`Medical`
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
		`Desc`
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
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Med_AidIMain`,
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
	(select
		`Signature_Res`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Res`,
	(select
		`Signature_Res_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Res_Date`,
	(select
		`Signature_Witness`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Witness`,
	(select
		`Signature_Witness_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Witness_Date`,
	(select
		`Signature_Witness_2`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Witness_2`,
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
	(select
		`Signature_Sponsor`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor`,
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
		`Signature_Clr`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Clr`,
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
where isnull(Resident_Number)
order by `ID` desc limit 10"); ?>

<table>
	<thead>
		<tr>
			<th>Date</th>
			<th>Sponsor</th>
			<th>Contact No, email</th>
			<th>Admission</th>
			<th colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['EDate']; ?></td>
			<td><?php echo $row['CallName']; ?></td>
			<td><?php echo $row['FullContact']; ?></td>
			<td><?php echo $row['AdmName']; ?></td>
			<td>
				<a href="application.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="applicationserver.php?del=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="delbtn" onclick="return confirm('This will delete the Enquiry Data permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

