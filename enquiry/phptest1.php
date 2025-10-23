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
<HTML>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="apply_web_css.css"> 
  <link rel="stylesheet/less" type="text/css" href="../multi/formwiz.less" />
<script src="/enquiry/css/less@4.1.1" ></script>
  <script src="/enquiry/js/jquery-2.1.3.min.js"></script>

<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - papa Application - "));
</script>
<!--	<script src="js/jquery.min.js"></script> -->

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>

<form id="signup" action="somewhere" method="POST">
    <ul id="section-tabs">
      <li class="current active"><span>1.</span> Patient Information</li>
      <li><span>2.</span> Deets</li>
      <li><span>3.</span> Settings</li>
      <li><span>4.</span> Last Words</li>
    </ul>
  <div id="fieldsets">
  <fieldset class="current">
    <label for="email">Email:</label>
    <input name="email" type="email" class="required email" />
    <label name="password" for="password">Password:</label>
    <input type="password" minlength="10" class="required">
  </fieldset>
  <fieldset class="next">
    <label for="interests">Basic Interests:</label>
    <textarea name="bio"></textarea>
    <p>Receive newsletter?<br>
      <input type="radio" name="newsletter" value="yes"><label for="newsletter">yes</label>
      <input type="radio" name="newsletter" value="no"><label for="newsletter">no</label>
    </p>
  </fieldset>
  <fieldset class="next">
<label for="Ack_Accurate"><i>I, the Resident, acknowledge that all information provided above is accurate to the best of my knowledge and understand that I am required to be entirely honest with the Centre, to ensure my safety, specifically acknowledging that my addiction has potentially compromised my medical health and fitness. </i></label></br>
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
                            </select></br>
<label for="Ack_Code"><i>I, the Resident, agree and commit to completing the treatment process, to abiding by the Code-Of-Conduct of the Centre and to giving my full cooperation to the treatment staff. I acknowledge that should I become aggressive or break any of the conditions of the Code-Of-Conduct that I will be subjected to disciplinary action, which could include the involvement of the police, dependent on the severity of my transgression. </i></label></br>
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
                            </select></br>
	<label for="Signature_Res"><strong>Signature </strong><i>(Resident): </i></label></br>
<p id="Signature_Res" name="Signature_Res" readonly><img src="<?php echo '/enquiry/' . $Signature_Res; ?>" width="215" height="30" alt="">
<button class="residentbtn" type="submit" id="resident" name="resident" >Resident Sign</button></br>

<label for="Signature_Res_Date"><strong>Date: </strong><i>(Resident): </i></label></br>
	<input type="date" id="Signature_Res_Date" name="Signature_Res_Date" value="<?php echo $Signature_Res_Date; ?>"></br>
	<td><label for="Signature_Witness"><strong>Signature </strong><i>(Witness): </i></label></br>
<p id="Signature_Witness" name="Signature_Witness" readonly><img src="<?php echo '/enquiry/' . $Signature_Witness; ?>" width="215" height="30" alt="">
<button class="witnessbtn" type="submit" id="witness" name="witness" >Witness Sign</button></br>

	<label for="Signature_Witness_Date"><strong>Date: </strong><i>(Witness): </i></label></br>
	<input type="date" id="Signature_Witness_Date" name="Signature_Witness_Date" value="<?php echo $Signature_Witness_Date; ?>"></br>
<label for="Ack_Cost"><i>I, the Sponsor, have read and understood the fee structure as outlined in the welcome letter of ZAR 20,000.00 per month (including VAT) for a minimum period of 6 months and commit to covering any and all medical and tuckshop expenses incurred by the resident during their treatment.  </i></label></br>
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
                            </select></br>
<label for="Ack_Indemnity"><i>I, the Sponsor, have read, understood and agreed to the terms outlined within the indemnity form and indemnify the Centre, it’s staff and shareholders against any claim whatsoever that may arise during the treatment process. </i></label></br>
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
                            </select></br>
	<label for="Signature_Sponsor"><strong>Signature </strong><i>(Sponsor): </i></label></br>
<a id="Signature_Sponsor" name="Signature_Sponsor" readonly><img src="<?php echo '/enquiry/' . $Signature_Sponsor; ?>" width="215" height="30" alt="">
<button class="sponsorbtn" type="submit" id="sponsor" name="sponsor" >Sponsor Sign</button></br>
	<label for="Signature_Sponsor_Date"><strong>Date: </strong><i>(Sponsor): </i></label></br>
	<input type="date" id="Signature_Sponsor_Date" name="Signature_Sponsor_Date" value="<?php echo $Signature_Sponsor_Date; ?>"></br>
	<label for="Signature_Sponsor_Place"><strong>Signed at Place: </strong><i>(Sponsor): </i></label></br>
	<input type="text" id="Signature_Sponsor_Place" name="Signature_Sponsor_Place" value="<?php echo $Signature_Sponsor_Place; ?>"></br>
	<label for="Signature_Witness_2"><strong>Signature </strong><i>(Witness): </i></label></br>
	<a id="Signature_Witness_2" name="Signature_Witness_2" readonly><img src="<?php echo '/enquiry/' . $Signature_Witness_2; ?>" width="215" height="30" alt="">
<button class="witness2btn" type="submit" id="witness2" name="witness2" >Witness Sign</button>
	<label for="Signature_Witness_Date_2"><strong>Date </strong><i>(Witness): </i></label></br>
<input type="date" id="Signature_Witness_Date_2" name="Signature_Witness_Date_2" value="<?php echo $Signature_Witness_Date_2; ?>"></br>
<label for="Signature_Witness_Place"><strong>Signed at Place </strong><i>(Witness): </i></label</br>>
<input type="text" id="Signature_Witness_Place" name="Signature_Witness_Place" value="<?php echo $Signature_Witness_Place; ?>"></br>
<label for="Signature_Clr"><strong>Signature </strong><i>(JTC): </i></label></br>
<a id="Signature_Clr" name="Signature_Clr" readonly><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature_Clr; ?>" width="215" height="30" alt=""></br>
<label for="Signature_Clr_Date"><strong>Date </strong><i>(JTC): </i></label></br>
<input type="date" id="Signature_Clr_Date" name="Signature_Clr_Date" readonly value="<?php echo $Signature_Clr_Date; ?>"></br>
<label for="Signature_Sponsor_Place"><strong>Signed at Place: </strong><i>(JTC): </i></label></br>
<label> <strong>papa Treatment Centre<br>Hoedspruit </strong></label></br>


	
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
  </fieldset>
  <fieldset class="next">
    <label for="referrer">Referred by:</label>
    <input type="text" name="referrer">
    <label for="phone">Daytime Phone:</label>
    <input type="tel" name="phone">
  </fieldset>
  <a class="btn" id="next">next Section ▷</a>
  <input type="submit" class="btn">
  </div>
</form>
<script>
$("body").on("keyup", "form", function(e){
  if (e.which == 13){
    if ($("#next").is(":visible") && $("fieldset.current").find("input, textarea").valid() ){
      e.preventDefault();
      nextSection();
      return false;
    }
  }
});
 
 
$("#next").on("click", function(e){
  console.log(e.target);
  nextSection();
});
 
$("form").on("submit", function(e){
  if ($("#next").is(":visible") || $("fieldset.current").index() < 3){
    e.preventDefault();
  }
});
 
function goToSection(i){
  $("fieldset:gt("+i+")").removeClass("current").addClass("next");
  $("fieldset:lt("+i+")").removeClass("current");
  $("li").eq(i).addClass("current").siblings().removeClass("current");
  setTimeout(function(){
    $("fieldset").eq(i).removeClass("next").addClass("current active");
      if ($("fieldset.current").index() == 3){
        $("#next").hide();
        $("input[type=submit]").show();
      } else {
        $("#next").show();
        $("input[type=submit]").hide();
      }
  }, 80);
 
}
 
function nextSection(){
  var i = $("fieldset.current").index();
  if (i < 3){
    $("li").eq(i+1).addClass("active");
    goToSection(i+1);
  }
}
 
$("li").on("click", function(e){
  var i = $(this).index();
  if ($(this).hasClass("active")){
    goToSection(i);
  } else {
    alert("Please complete previous sections first.");
  }
});
 
 

 </script>

</html>
