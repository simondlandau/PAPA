<?php 
	session_start();
	include('../papa/database.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('../papa/server.php');
$operator=$_SESSION["id"];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$update = true;
		$sql="SELECT 
	`ID`, 
	DATE(`EDate`) as `EnqDate`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Enquiry`.`ID`) as `ID_Res_ID`,
	ifnull(`ID_No`, 'Not Supplied') as `ID_No`,
    DATE_FORMAT(`EDate`, '%d/%m/%y') as `EDate`,
    DATE((select
    			`A_Date`
    		from
    			`Residents`
    		where
    			`Residents`.`Enq_ID` = `Enquiry`.`ID`)) as `A_Date`,
    (select
		`Cont1_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `CallName`,
    (select
		`Cont1_MNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `ContNumber`,
    (select
		`Cont1_Email`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SEMail`,
    (select
		`Cont1_LLNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SLLNumber`,
    concat(ifnull((select
					`Cont1_MNumber`
				from
					`Contact_Information`
				where
					`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'none'), ' ',
			ifnull((select
					`Cont1_LLNumber`
				from
					`Contact_Information`
				where
					`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'none'), ' ',
			ifnull((select
					`Cont1_EMail`
				from
					`Contact_Information`
				where
					`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'none')) as `FullContact`,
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
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `Relation`,
	`Referred`,
    (select
		`Platform`
	from
		`Marketing_Platform`
	where
		`Marketing_Platform` = `Marketing_Platform`.`Platform_ID`) as `Marketing`,
	`Marketing_Platform` as `Marketing_Platform` ,
	(select
		`Country`
	from
		`papa`.`Country`
	where
		`Country`.`Country_ID` = `Enquiry`.`Country`) as `Country`,
		`Country` as `Country_ID`,
	(select
		`Region`
	from
		`papa`.`Region`
	where
		`Region`.`Region_ID` = `Enquiry`.`Area`) as `Region`,
	`Area` as `Area`,
	(select
		`Town`
	from
		`papa`.`Town`
	where
		`Town`.`ID` = `Enquiry`.`Town`) as `Town`,
	`Town` as `Town_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`DocSent`) as `DocSent`,
	`DocSent` as `DocSent_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`ProgDesc`) as `ProgDesc`,
	`ProgDesc` as `ProgDescID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`FeesCom`) as `FeesCom`,
	`FeesCom` as `FeesComID`,
	(select
		`Fees`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Fee_Quote`) as `FeesQuote`,
	`Fee_Quote` as `FeesQuoteID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`FinProb`) as `FinProb`,
	    (select
		`Mediastyle`
	from
		`papa`.`Mediastyle`
	where
		`P_Type` = `Mediastyle`.`ID`) as `Program`,
	`P_Type` as `P_Type`,
		`Male_Female`, 
	`FirstName`, `LastName`, `Age`,
	DATE(`DOB`) as `DOB`,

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
		`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Sponsor_Sig`,


	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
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
		`PsychEval`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `PsychEval`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`MedAid`) as `MedAid`,
	`MedAid` as `MedAid_ID`,
	(select
		`MedAidDesc`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as`MedProvider`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Psych`) as `Psych`,
	`Psych` as `Psych_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Persistence`) as `Persistence`,
	`Persistence` as `Persistence_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Social`) as `Social`,
	`Social` as `Social_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Taking_Meds`) as `Taking_Meds`,
	`Taking_Meds` as `Taking_Meds_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Eating`) as `Eating`,
	`Eating` as `Eating_ID`,
	(select
		`Eating_Desc`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as  `EatDesc`, 
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Detox`) as `Detox`,
	`Detox` as `Detox_ID`,
	`DetoxDesc` as `DetoxDesc`, 
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Employed`) as `Employed`,
	`Employed` as `Employed_ID`,
	`EmployedDesc` as `EmpDetail`, 
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`LegalAction`) as `Legal`,
	`LegalAction` as `Legal_ID`,
	`LegalActionDesc` as `LegalDetail`, 
    	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Keep`) as `Keep`,
	`Keep` as `Keep_ID`,
    	(select
		`Disposition`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Disposition`) as `Disposition`,
	`Disposition` as `Disposition_ID`,
	(select
		`Notes`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Notes`,
    ifnull(`Children`,'Unknown') as `Children`,
    `Marital` as `Marital_ID`,
    	(select
		`Marital`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Marital`) as `Marital`,
    	(select
		`CFName`
	from
		`papa`.`Counsellors`
	where
		`Counsellors`.`ID` = `Enquiry`.`Enq_Officer`) as `Enq_Officer`,
    `Enq_Officer` as `Enq_Officer_ID`        
FROM `Enquiry`
where `ID` = $ID;";
		$record = mysqli_query($db,$sql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$ID_No = $n['ID_No'];
			$Sponsor_Sig = $n['Sponsor_Sig'];
			$EDate = $n['EDate'];
			$EnqDate = $n['EnqDate'];
			$A_Date = $n['A_Date'];
			$CallName = $n['CallName'];
			$ContNumber = $n['ContNumber'];
			$SLLNumber = $n['SLLNumber'];
			$SEMail = $n['SEMail'];
			$SName = $n['SName'];
			$Relation = $n['Relation'];
			$Referred = $n['Referred'];
			$Marketing = $n['Marketing'];
			$Marketing_Platform = $n['Marketing_Platform'];
			$Country = $n['Country'];
			$Country_ID = $n['Country_ID'];
			$Region = $n['Region'];
			$Region_ID = $n['Area'];
			$Town = $n['Town'];
			$Town_ID = $n['Town_ID'];
			$DocSent = $n['DocSent'];
			$DocSent_ID = $n['DocSent_ID'];
			$ProgDesc = $n['ProgDesc'];
			$ProgDescID = $n['ProgDescID'];
			$FeesCom = $n['FeesCom'];
			$FeesComID = $n['FeesComID'];
			$FeesQuote = $n['FeesQuote'];
			$FeesQuoteID = $n['FeesQuoteID'];
			$FinProb = $n['FinProb'];
			$Program = $n['Program'];
			$P_Type = $n['P_Type'];
			$Male_Female = $n['Male_Female'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$Age = $n['Age'];
			$DOB = $n['DOB'];
			$Drug_of_Choice_1 = $n['Drug_of_Choice_1'];
			$Drug_of_Choice_1_ID = $n['Drug_of_Choice_1_ID'];
			$Drug_of_Choice_2 = $n['Drug_of_Choice_2'];
			$Drug_of_Choice_2_ID = $n['Drug_of_Choice_2_ID'];
			$Other_Addictions = $n['Other_Addictions'];
			$Previous = $n['Previous'];
			$PsychEval = $n['PsychEval'];
			$MedAid = $n['MedAid'];
			$MedAid_ID = $n['MedAid_ID'];
			$MedProvider = $n['MedProvider'];
			$Psych = $n['Psych'];
			$Psych_ID = $n['Psych_ID'];
			$Persistence = $n['Persistence'];
			$Persistence_ID = $n['Persistence_ID'];
			$Social = $n['Social'];
			$Social_ID = $n['Social_ID'];
			$Taking_Meds = $n['Taking_Meds'];
			$Taking_Meds_ID = $n['Taking_Meds_ID'];
			$Eating = $n['Eating'];
			$Eating_ID = $n['Eating_ID'];
			$EatDesc = $n['EatDesc'];
			$Detox = $n['Detox'];
			$Detox_ID = $n['Detox_ID'];
			$DetoxDetail = $n['DetoxDesc'];
			$Employed = $n['Employed'];
			$Employed_ID = $n['Employed_ID'];
			$EmpDetail = $n['EmpDetail'];
			$Legal = $n['Legal'];
			$Legal_ID = $n['Legal_ID'];
			$LegalDetail = $n['LegalDetail'];
			$Keep = $n['Keep'];
			$Keep_ID = $n['Keep_ID'];
			$Disposition = $n['Disposition'];
			$Disposition_ID = $n['Disposition_ID'];
			$Notes = $n['Notes'];
			$Marital_ID = $n['Marital_ID'];
			$Marital = $n['Marital'];
			$Enq_Officer = $n['Enq_Officer'];
			$Enq_Officer_ID = $n['Enq_Officer_ID'];
			$Children = $n['Children'];
		}

	}

$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
	}

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);

		if (count($logby) == 1 ) {
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];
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

#wrapper {
	width: 100px;
	margin: 0 auto;
	background: #fff;
	padding: 20px;
	border: 10px solid #aaa;
	border-radius: 15px;
	background-clip: padding-box;
	text-align: center;
}

.button {
	font-family: Helvetica, Arial, sans-serif;
	font-size: 13px;
	padding: 5px 10px;
	border: 1px solid #aaa;
	background-color: #eee;
	background-image: linear-gradient(top, #fff, #f0f0f0);
	border-radius: 2px;
	box-shadow: 0 1px 3px rgba(0,0,0,0.15);
	color: #666;
	text-decoration: none;
	text-shadow: 0 1px 0 #fff;
	cursor: pointer;
	transition: all 0.2s ease-out;
  &:hover {
    border-color: #999;
    box-shadow: 0 1px 3px rgba(0,0,0,0.25);
  }
  &:active {
    box-shadow: 0 1px 3px rgba(0,0,0,0.25) inset;
  }
}

.overlay {
	position: absolute;
	top: 0;
	bottom: 0;
  left: 0;
  right: 0;
  background: rgba(0,0,0,0.5);
	transition: opacity 200ms;
  visibility: hidden;
	opacity: 0;
	&.light {
    background: rgba(255,255,255,0.5);
  }
  .cancel {
    position: absolute;
    width: 100%;
    height: 100%;
    cursor: default;
  }
  &:target {
    visibility: visible;
    opacity: 1;
  }
}

.popup {
	margin: 75px auto;
	padding: 20px;
	background: #fff;
	border: 1px solid #666;
	width: 300px;
	box-shadow: 0 0 50px rgba(0,0,0,0.5);
	position: relative;
  .light & {
    border-color: #aaa;
    box-shadow: 0 2px 10px rgba(0,0,0,0.25);
  }
  .close {
    position: absolute;
    width: 20px;
    height: 20px;
    top: 20px;
    right: 20px;
    opacity: 0.8;
    transition: all 200ms;
    font-size: 24px;
    font-weight: bold;
    text-decoration: none;
    color: #666;
    &:hover {
      opacity: 1;
    }
  }
  .content {
    max-height: 400px;
    overflow: auto;
  }
  p {
    margin: 0 0 1em;
    &:last-child {
      margin: 0;
    }
  }
}


.bg-img {
  /* The image used */
  background-image: url("<?php echo "/papa/login/uploads/" . $image ?>");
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
  #EnqDate {
    background-color:salmon;
    color:blue;
    border: black;
    outline:2;
  padding: 2px;
  box-shadow: 3px 3px 3px 2px rgba(0, 0, 0, 0.5);
  border-radius: 5px;
    width:125px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#EnqDate:focus {
    background-color:lightblue;
    color:blue;
    width:150px;
    height:20px;
    font-size:12px;
}
  #CallName {
    background-color:salmon;
    color:blue;
    border: black;
    outline:2;
  padding: 2px;
  box-shadow: 3px 3px 3px 2px rgba(0, 0, 0, 0.5);
  border-radius: 5px;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#CallName:focus {
    background-color:lightblue;
    color:blue;
    width:125px;
    height:20px;
    font-size:12px;
}
  #ContNumber {
    background-color:salmon;
    color:blue;
    border: black;
    outline:2;
  padding: 2px;
  box-shadow: 3px 3px 3px 2px rgba(0, 0, 0, 0.5);
  border-radius: 5px;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#ContNumber:focus {
    background-color:lightblue;
    color:blue;
    width:125px;
    height:20px;
    font-size:12px;
}
  #SEMail {
    background-color:salmon;
    color:blue;
    border: black;
    outline:2;
  padding: 2px;
  box-shadow: 3px 3px 3px 2px rgba(0, 0, 0, 0.5);
  border-radius: 5px;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#SEMail:focus {
    background-color:lightblue;
    color:blue;
    width:125px;
    height:20px;
    font-size:12px;
}
  #Male_Female {
    background-color:salmon;
    color:blue;
    border: black;
    outline:2;
  padding: 2px;
  box-shadow: 3px 3px 3px 2px rgba(0, 0, 0, 0.5);
  border-radius: 5px;
    width:75px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Male_Female:focus {
    background-color:lightblue;
    color:blue;
    width:75px;
    height:20px;
    font-size:12px;
}
  #Age {
    background-color:salmon;
    color:blue;
    border: black;
    outline:2;
  padding: 2px;
  box-shadow: 3px 3px 3px 2px rgba(0, 0, 0, 0.5);
  border-radius: 5px;
    width:75px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Age:focus {
    background-color:lightblue;
    color:blue;
    width:75px;
    height:20px;
    font-size:12px;
}
  #FirstName {
    background-color:salmon;
    color:blue;
    border: black;
    outline:2;
  padding: 2px;
  box-shadow: 3px 3px 3px 2px rgba(0, 0, 0, 0.5);
  border-radius: 5px;
    width:175px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#FirstName:focus {
    background-color:lightblue;
    color:blue;
    width:175px;
    height:20px;
    font-size:12px;
}
  #LastName {
    background-color:salmon;
    color:blue;
    border: black;
    outline:2;
  padding: 2px;
  box-shadow: 3px 3px 3px 2px rgba(0, 0, 0, 0.5);
  border-radius: 5px;
    width:175px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#LastName:focus {
    background-color:lightblue;
    color:blue;
    width:175px;
    height:20px;
    font-size:12px;
}
  #Enq_Officer {
    background-color:salmon;
    color:blue;
    border: black;
    outline:2;
  padding: 2px;
  box-shadow: 3px 3px 3px 2px rgba(0, 0, 0, 0.5);
  border-radius: 5px;
    width:90px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Enq_Officer:focus {
    background-color:lightblue;
    color:blue;
    width:90px;
    height:20px;
    font-size:12px;
}
  #Other_Addictions {
    background-color:lightgrey;
    color:blue;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Other_Addictions:focus {
    background-color:lightblue;
    color:blue;
    width:250px;
    height:40px;
    font-size:12px;
}
  #EatDesc {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#EatDesc:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Previous {
    background-color:#D9E3DA;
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
    color:black;
    width:250px;
    height:40px;
    font-size:12px;
}
  #PsychEval {
    background-color:#D9E3DA;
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
    width:450px;
    height:40px;
    font-size:12px;
}
  #DetoxDetail {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#DetoxDetail:focus {
    background-color:lightgrey;
    width:450px;
    height:40px;
    font-size:12px;
}
  #EmpDetail {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:150px;
    font-size:12px;
    height:20px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#EmpDetail:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #LegalDetail {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#LegalDetail:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Notes {
    background-color:#D9E3DA;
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
}(" - Enquiries, Add & Amend - "));
</script>
	<script src="js/jquery.min.js"></script>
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
<script>
$(document).ready(function() {
  $.viewMap = {
    '0' : $([]),
    '1' : $('#1'),
    '2' : $('#2'),
    '3' : $('#3')
  };

  $('#MedAid').change(function() {
    // hide all
    $.each($.viewMap, function() { $(this).hide(); });
    // show current
    $.viewMap[$(this).val()].show();
  }).change();
});
</script>
<script>
$(document).ready(function() {
  $.newMap = {
    '0' : $([]),
    '1' : $('#one'),
    '2' : $('#two'),
    '3' : $('#three')
  };

  $('#Detox').change(function() {
    // hide all
    $.each($.newMap, function() { $(this).hide(); });
    // show current
    $.newMap[$(this).val()].show();
  }).change();
});
</script>
<script>
$(document).ready(function() {
  $.subMap = {
    '0' : $([]),
    '1' : $('#sub1'),
    '2' : $('#sub2'),
    '3' : $('#sub3')
  };

  $('#Psych').change(function() {
    // hide all
    $.each($.subMap, function() { $(this).hide(); });
    // show current
    $.subMap[$(this).val()].show();
  }).change();
});
</script>
<script>
$(document).ready(function() {
  $.legMap = {
    '0' : $([]),
    '1' : $('#leg1'),
    '2' : $('#leg2'),
    '3' : $('#leg3')
  };

  $('#Legal').change(function() {
    // hide all
    $.each($.legMap, function() { $(this).hide(); });
    // show current
    $.legMap[$(this).val()].show();
  }).change();
});
</script>
<script>
$(document).ready(function() {
  $.empMap = {
    '0' : $([]),
    '1' : $('#emp1'),
    '2' : $('#emp2'),
    '3' : $('#emp3')
  };

  $('#Employed').change(function() {
    // hide all
    $.each($.empMap, function() { $(this).hide(); });
    // show current
    $.empMap[$(this).val()].show();
  }).change();
});
</script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>

<h1>Popup/Modal Windows without JavaScript</h1>
<div id="wrapper">
  <p><a class="button" href="#popup1">Click Me</a></p>
	<p><a class="button" href="#popup2">Click Me Too</a></p>
</div>

<div id="popup1" class="overlay">
	<div class="popup">
		<h2>Info box</h2>
		<a class="close" href="#">&times;</a>
		<div class="content">
			<p>This is done totally without JavaScript. Just HTML and CSS.</p>
		</div>
	</div>
</div>

<div id="popup2" class="overlay light">
	<a class="cancel" href="#"></a>
	<div class="popup">
		<h2>What the what?</h2>
		<div class="content">
      <p>Click outside the popup to close.</p>
		</div>
	</div>
</div>

  <form class="form" method = "post" action="server.php" class="container">
    <h1>Enquiries Admissions & Amendments. Welcome  <?php echo " " . $cfname . "."; ?></h1><a class="buttonstep" href="/papa/login/login.php" target="_self">Menu</a>
    		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM01.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
    <a class="editbtn" href="/enquiry/admission_emails/sendemail.php?edit=<?php echo $ID; ?>" target="_self">Send Email 📨 </a>
      	<?php if (isset($_SESSION['mailmessage'])): ?>
	<!--	<div class="msg"> -->
			<?php 
				echo $_SESSION['mailmessage']; 
				unset($_SESSION['mailmessage']);
			?>
	<!--	</div> -->
	<?php endif ?>

		<?php else: ?>
		<?php endif ?>
<container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
		<td><label for="EnqDate"><strong>Enq. Date:</strong></label></td>
		<td><input type="date" id="EnqDate" name="EnqDate" required value="<?php echo $EnqDate; ?>"></td></tr><tr>
    		<?php if ($A_Date !== null): ?>
		<td><label for="A_Date"><strong>Adm. Date:</strong></label></td>
		<td><input type="date" id="A_Date" name="A_Date" required value="<?php echo $A_Date; ?>"></td>
		</tr><tr>
		<?php else: ?>
		<?php endif ?>
		<td><label for="CallName"><strong>Caller's Name:</strong></label></td>
		<td><input type="text" id="CallName" name="CallName" required value="<?php echo $CallName; ?>"></td>
		<td><label for="ContNumber"><strong>Contact Number:</strong></label></td>
		<td><input type="text" id="ContNumber" name="ContNumber" required value="<?php echo $ContNumber; ?>"></td>
		</tr><tr>
		<td><label for="SEMail"><strong>Email:</strong></label></td>
		<td><input type="email" id="SEMail" name="SEMail" required value="<?php echo $SEMail; ?>"></td>
		<td><label for="SLLNumber"><strong>Home Number:</strong></label></td>
		<td><input type="text" id="SLLNumber" name="SLLNumber" value="<?php echo $SLLNumber; ?>"></td>
		</tr><tr>
		<td><label for="FirstName"><strong>FirstName:</strong></label></td>
		<td><input type="text" id="FirstName" required name="FirstName" value="<?php echo $FirstName; ?>"></td>
		<td><label for="LastName"><strong>Last Name:</strong></label></td>
		<td><input type="text" id="LastName" required name="LastName" value="<?php echo $LastName; ?>"></td>
		<td> <label for="Male_Female"><strong>Gender:</strong></label></td>
		<td><select id="Male_Female" name="Male_Female" required>
                                 <option value="<?php echo $Male_Female; ?>" ><?php echo $Male_Female; ?></option> 
                    <?php
                    $sql="select ID, Gender from YNU where ID < 4 order by Gender;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Gender']}\" " . ($amenu == $row['Gender'] ? " selected" : "") . ">{$row['Gender']}</option>");
                                }
                                ?>
                    </select></td>
		<td><label for="Age"><strong>Age:</strong></label></td>
		<td><input type="number" id="Age" name="Age" min="10" max="100" step="1" required value="<?php echo $Age; ?>"></td>
		</tr><tr>
		<td><label for="DOB"><strong>DOB:</strong></label></td>
		<td><input type="date" id="DOB" name="DOB" value="<?php echo $DOB; ?>"></td>
		<td><label for="ID_No"><strong>ID or Passport No.:</strong></label></td>
		<td><input type="text" id="ID_No" name="ID_No" value="<?php echo $ID_No; ?>"></td>
		<td>  <label for="Marital"><strong>Marital:</strong></label></td>
             	<td><select id="Marital" name="Marital" >
                      <option value="<?php echo $Marital_ID; ?>" ><?php echo $Marital; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `Marital` FROM `papa`.`YNU` where `ID` < 6 order by `ID`;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Marital']}</option>");
                                }
                                ?>
                            </select></td>
		<td><label for="Children"><strong>Children:</strong></label></td>
		<td><input type="number" id="Children" name="Children" min="0" max="10" step="1" value="<?php echo $Children; ?>"></td>
		</tr><tr>
 <!--     STARTS LOCATION SCRIPTS -->
		<td>  <label for="Country"><strong>Country:</strong></label></td>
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

		<td>  <label for="Region"><strong>Region:</strong></label></td>
		<td><select id="Region" name="Region" >
                                 <option value="<?php echo $Region_ID; ?>" ><?php echo $Region; ?></option> 
		</select></td>

		<td>  <label for="Town"><strong>Town:</strong></label></td>
		<td><select id="Town" name="Town">
                                 <option value="<?php echo $Town_ID; ?>" ><?php echo $Town; ?></option> 
		</select></td>
 <!--     ENDS LOCATION SCRIPTS -->
 	</tr><tr>
		<td>  <label for="DocSent"><strong>Docs. Sent:</strong></label></td>
             	<td><select id="DocSent" name="DocSent" >
                      <option value="<?php echo $DocSent_ID; ?>" ><?php echo $DocSent; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
		<td>  <label for="Program"><strong>Program:</strong></label></td>
             	<td><select id="Program" name="Program" >
                      <option value="<?php echo $P_Type; ?>" ><?php echo $Program; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `Mediastyle` FROM `papa`.`Mediastyle` where `ID` between 18 and 19 order by `ID` asc;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Mediastyle']}</option>");
                                }
                                ?>
                            </select></td>
		</tr><tr>
		<td>  <label for="ProgDesc"><strong>Prog. Desc.:</strong></label></td>
             	<td><select id="ProgDesc" name="ProgDesc" >
                      <option value="<?php echo $ProgDescID; ?>" ><?php echo $ProgDesc; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
		<td>  <label for="FeesCom"><strong>Fees Advised:</strong></label></td>
             	<td><select id="FeesCom" name="FeesCom" >
                      <option value="<?php echo $FeesComID; ?>" ><?php echo $FeesCom; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
		<td>  <label for="FeesQuote"><strong>Fee Quoted:</strong></label></td>
            	<td><select id="FeesQuote" name="FeesQuote" >
                      <option value="<?php echo $FeesQuoteID; ?>" ><?php echo $FeesQuote; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `Fees` FROM papa.YNU where `ID` < 3 order by `ID`;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Fees']}</option>");
                                }
                                ?>
                            </select></td>

		<td>  <label for="MedAid"><strong>Medical Aid:</strong></label></td>
<td>
<select id="MedAid" name="MedAid">
   <option value="0"><?php echo $MedAid; ?></option>       
   <option value="1" <?php if($MedAid_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($MedAid_ID == '3'){echo("selected");}?>>No</option>
   <option value="2"<?php if($MedAid_ID == '2'){echo("selected");}?>>Unknown</option>
</select>

<div id="1">
<label for="MedProvider"><strong>Provider:</strong></label>
		<input type="text" id="MedProvider" name="MedProvider" value="<?php echo $MedProvider; ?>">
</div>
<div id="2">
<div id="3">
</div>

</td>

		</tr><tr>

		
		<td><label for="SName"><strong>Sponsor's Name:</strong></label></td>
		<td><input type="text" id="SName" name="SName" value="<?php echo $SName; ?>"></td>
		<td><label for="Relation"><strong>Relation:</strong></label></td>
		<td><input type="text" id="Relation" name="Relation" value="<?php echo $Relation; ?>"></td>
		<td><label for="Referred"><strong>Referred:</strong></label></td>
		<td><input type="text" id="Referred" name="Referred" value="<?php echo $Referred; ?>"></td>
		<td>  <label for="Marketing"><strong>Marketing:</strong></label></td>
                <td><select id="Marketing" name="Marketing" 
                                 <option value="<?php echo $Marketing_Platform; ?>" ><?php echo $Marketing; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT MIN(papa.Marketing_Platform.Platform_ID) as `Platform_ID`, papa.Marketing_Platform.Platform 
FROM papa.Marketing_Platform
group by papa.Marketing_Platform.Platform;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Marketing_Platform
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Platform_ID']}\" " . ($bmenu == $row['Platform_ID'] ? " selected" : "") . ">{$row['Platform']}</option>");
                                }
                                ?>
                            </select></td>
                            </tr><tr>

		<?php if ($update == true): ?>
		<td><label for="Sponsor_Sig"><strong>Sponsor's Signature:</strong></label></td>	
		<td><a id="Sponsor_Sig" name="Sponsor_Sig" readonly><img src="<?php echo '/enquiry/' . $Sponsor_Sig; ?>" width="200" height="20" alt=""></td>
		<td><a class="btn btn-info btn-xs" href="pad/Sponsor_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self'>Sign</a></td>
		<?php endif ?>

</tr><tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
	<table>
<tr>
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
		<td><textarea id="Other_Addictions" name="Other_Addictions" value=""><?php echo $Other_Addictions; ?></textarea></td>
		</tr>
		<tr>
		<td><label for="Previous"><strong>Previous Treatment:</strong></label></td>
		<td>  <label for="Detox"><strong>Detox:</strong></label></td></tr>
		<tr>
		<td><textarea id="Previous" name="Previous" value=""><?php echo $Previous; ?></textarea></td>
             	<td>
             	<select id="Detox" name="Detox" >
   <option value="0"><?php echo $Detox; ?></option>       
   <option value="1" <?php if($Detox_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Detox_ID == '3'){echo("selected");}?>>No</option>
   <option value="2"<?php if($Detox_ID == '2'){echo("selected");}?>>Unknown</option>
</select>

<div id="one">
<label for="DetoxDetail"><strong>Details:</strong></label>
		<textarea id="DetoxDetail" name="DetoxDetail" value=""><?php echo $DetoxDetail; ?></textarea>
</div>
<div id="two">
<div id="three">
</div>
</td>
</tr><tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
	<table>
		<td>  <label for="Taking_Meds"><strong>Taking Meds:</strong></label></td>
             	<td><select id="Taking_Meds" name="Taking_Meds" >
                      <option value="<?php echo $Taking_Meds_ID; ?>" ><?php echo $Taking_Meds; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
		<td>  <label for="Psych"><strong>Psych. Diagnosis:</strong></label></td>
<td>
		<select id="Psych" name="Psych" >
   <option value="0"><?php echo $Psych; ?></option>       
   <option value="1" <?php if($Psych_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Psych_ID == '3'){echo("selected");}?>>No</option>
   <option value="2"<?php if($Psych_ID == '2'){echo("selected");}?>>Unknown</option>
</select>

<div id="sub1">
<label for="PsychEval"><strong>Description:</strong></label>
		<textarea id="PsychEval" name="PsychEval" value=""><?php echo $PsychEval; ?></textarea>
</div>
<div id="sub2">
<div id="sub3">
</div>
</td>
</tr><tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
	<table>
		<td>  <label for="Eating"><strong>Eating Disorder:</strong></label></td>
             	<td><select id="Eating" name="Eating" >
                      <option value="<?php echo $Eating_ID; ?>" ><?php echo $Eating; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></select></td>
                                
		<td><label for="EatDesc"><strong>Disorder Details:</strong></label></td>
		<td><textarea id="EatDesc" name="EatDesc" value=""><?php echo $EatDesc; ?></textarea></td>

		<td>  <label for="Legal"><strong>Pending Legal:</strong></label></td>
<td>
		<select id="Legal" name="Legal" >
   <option value="0"><?php echo $Legal; ?></option>       
   <option value="1"<?php if($Legal_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Legal_ID == '3'){echo("selected");}?>>No</option>
   <option value="2"<?php if($Legal_ID == '2'){echo("selected");}?>>Unknown</option>
</select>

<div id="leg1">
<label for="LegalDetail"><strong>Legal Details:</strong></label>
	<textarea id="LegalDetail" name="LegalDetail" value=""><?php echo $LegalDetail; ?></textarea>
</div>
<div id="leg2">
<div id="leg3">
</div>
</td>

		<td>  <label for="Employed"><strong>Employed:</strong></label></td>
<td>
             	<select id="Employed" name="Employed" >
   <option value="0"><?php echo $Employed; ?></option>       
   <option value="1" <?php if($Employed_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Employed_ID == '3'){echo("selected");}?>>No</option>
   <option value="2"<?php if($Employed_ID == '2'){echo("selected");}?>>Unknown</option>
</select>

<div id="emp1">
<label for="EmpDetail"><strong>Employment Details:</strong></label>
	<textarea id="EmpDetail" name="EmpDetail" value=""><?php echo $EmpDetail; ?></textarea>
</div>
<div id="sub2">
<div id="sub3">
</div>
</td>
		</tr><tr>
		<td>  <label for="Keep"><strong>Keep Notifying:</strong></label></td>
             	<td><select id="Keep" name="Keep" >
                      <option value="<?php echo $Keep_ID; ?>" ><?php echo $Keep; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM `papa`.`YNU` where `ID` = 1 or `ID` = 3 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . (1== $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
		<td>  <label for="Disposition"><strong>Disposition:</strong></label></td>
             	<td><select id="Disposition" name="Disposition" >
                      <option value="<?php echo $Disposition_ID; ?>" ><?php echo $Disposition; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `Disposition` FROM papa.YNU where `ID` < 5 order by `Disposition` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Disposition']}</option>");
                                }
                                ?></select></td>
		<td><label for="Notes"><strong>Notes:</strong></label></td>
		<td><textarea id="Notes"name="Notes"value=""><?php echo $Notes; ?></textarea></td>
		<td>  <label for="Enq_Officer"><strong>Enquiry Officer:</strong></label></td>
             	<td><select id="Enq_Officer" name="Enq_Officer" required>
                      <option value="<?php echo $Enq_Officer_ID; ?>" ><?php echo $Enq_Officer; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `CFName` FROM `papa`.`Counsellors` where isnull(`L_Date` and (`Status` between 9 and 11 or `ID` = 1)) order by `CFName`, `CLName` asc;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($operator == $row['ID'] ? " selected" : "") . ">{$row['CFName']}</option>");
                                }
                                ?></select></td>
		
</tr></table></div></fieldset>	
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
	<input type="hidden" name="Clr_Signature" value="<?php echo $Signature; ?>">
	<input type="hidden" name="operator" value="<?php echo $operator; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="index.php" target="_self">Reset</a>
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
	`ID`, 
	DATE(`EDate`) as `EnqDate`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Enquiry`.`ID`) as `ID_Res_ID`,
	ifnull(`ID_No`, 'Not Supplied') as `ID_No`,
    DATE_FORMAT(`EDate`, '%d/%m/%y') as `EDate`,
    DATE((select
    			`A_Date`
    		from
    			`Residents`
    		where
    			`Residents`.`Enq_ID` = `Enquiry`.`ID`)) as `A_Date`,
    (select
		`Cont1_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `CallName`,
    (select
		`Cont1_MNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `ContNumber`,
    (select
		`Cont1_Email`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SEMail`,
    (select
		`Cont1_LLNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SLLNumber`,
    concat(ifnull((select
					`Cont1_MNumber`
				from
					`Contact_Information`
				where
					`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'none'), ' ',
			ifnull((select
					`Cont1_LLNumber`
				from
					`Contact_Information`
				where
					`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'none'), ' ',
			ifnull((select
					`Cont1_EMail`
				from
					`Contact_Information`
				where
					`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'none')) as `FullContact`,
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
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `Relation`,
	`Referred`,
    (select
		`Platform`
	from
		`Marketing_Platform`
	where
		`Marketing_Platform` = `Marketing_Platform`.`Platform_ID`) as `Marketing`,
	`Marketing_Platform` as `Marketing_Platform` ,
	(select
		`Country`
	from
		`papa`.`Country`
	where
		`Country`.`Country_ID` = `Enquiry`.`Country`) as `Country`,
		`Country` as `Country_ID`,
	(select
		`Region`
	from
		`papa`.`Region`
	where
		`Region`.`Region_ID` = `Enquiry`.`Area`) as `Region`,
	`Area` as `Area`,
	(select
		`Town`
	from
		`papa`.`Town`
	where
		`Town`.`ID` = `Enquiry`.`Town`) as `Town`,
	`Town` as `Town_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`DocSent`) as `DocSent`,
	`DocSent` as `DocSent_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`ProgDesc`) as `ProgDesc`,
	`ProgDesc` as `ProgDescID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`FeesCom`) as `FeesCom`,
	`FeesCom` as `FeesComID`,
	(select
		`Fees`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Fee_Quote`) as `FeesQuote`,
	`Fee_Quote` as `FeesQuoteID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`FinProb`) as `FinProb`,
	    (select
		`Mediastyle`
	from
		`papa`.`Mediastyle`
	where
		`P_Type` = `Mediastyle`.`ID`) as `Program`,
	`P_Type` as `P_Type`,
		`Male_Female`, 
	`FirstName`, `LastName`, `Age`,
	DATE(`DOB`) as `DOB`,
	IF((select
		`Signature`
	from
		`papa`.`signatures`
	where
		`signatures`.`is_res_sig` = 2 
        and
		`signatures`.`Enq_ID` = `Enquiry`.`ID`) IS NULL 
        or 
        (select
		`Signature`
	from
		`papa`.`signatures`
	where
		`signatures`.`is_res_sig` = 2 
        and
		`signatures`.`Enq_ID` = `Enquiry`.`ID`) = '', 
        IF((select
		`Signature_Sponsor`
	from
		`papa`.`Application`
	where
		`Application`.`Enq_ID` = `Enquiry`.`ID`) IS NULL 
        or 
        (select
		`Signature_Sponsor`
	from
		`papa`.`Application`
	where
		`Application`.`Enq_ID` = `Enquiry`.`ID`) = '', 'Signatures/unsigned.png', (select
		`Signature_Sponsor`
	from
		`papa`.`Application`
	where
		`Application`.`Enq_ID` = `Enquiry`.`ID`)),
        (select
		`Signature`
	from
		`papa`.`signatures`
	where
		`signatures`.`is_res_sig` = 2 
        and
		`signatures`.`Enq_ID` = `Enquiry`.`ID`)) as `Sponsor_Sig`,
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
	(select
		`Previous`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Previous`,
	(select
		`PsychEval`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `PsychEval`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`MedAid`) as `MedAid`,
	`MedAid` as `MedAid_ID`,
	(select
		`MedAidDesc`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as`MedProvider`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Psych`) as `Psych`,
	`Psych` as `Psych_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Persistence`) as `Persistence`,
	`Persistence` as `Persistence_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Social`) as `Social`,
	`Social` as `Social_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Taking_Meds`) as `Taking_Meds`,
	`Taking_Meds` as `Taking_Meds_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Eating`) as `Eating`,
	`Eating` as `Eating_ID`,
	(select
		`Eating_Desc`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as  `EatDesc`, 
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Detox`) as `Detox`,
	`Detox` as `Detox_ID`,
	`DetoxDesc` as `DetoxDesc`, 
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Employed`) as `Employed`,
	`Employed` as `Employed_ID`,
	`EmployedDesc` as `EmpDetail`, 
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`LegalAction`) as `Legal`,
	`LegalAction` as `Legal_ID`,
	`LegalActionDesc` as `LegalDetail`, 
    	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Keep`) as `Keep`,
	`Keep` as `Keep_ID`,
    	(select
		`Disposition`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Disposition`) as `Disposition`,
	`Disposition` as `Disposition_ID`,
	(select
		`Notes`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Notes`,
    ifnull(`Children`,'Unknown') as `Children`,
    `Marital` as `Marital_ID`,
    	(select
		`Marital`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Marital`) as `Marital`,
    	(select
		`CFName`
	from
		`papa`.`Counsellors`
	where
		`Counsellors`.`ID` = `Enquiry`.`Enq_Officer`) as `Enq_Officer`,
    `Enq_Officer` as `Enq_Officer_ID`        
FROM `Enquiry`
-- where isnull(Resident_Number)
order by `ID` desc;"); ?>

<table>
	<thead>
		<tr>
			<th>Date</th>
			<th>Caller</th>
			<th>Officer</th>
			<th>Contact No, email</th>
			<th>Admission</th>
			<th colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['EAD_Date']; ?></td>
			<td><?php echo $row['CallName']; ?></td>
			<td><?php echo $row['Enq_Officer']; ?></td>
			<td><?php echo $row['FullContact']; ?></td>
			<td><?php echo $row['AdmName']; ?></td>
			<td>
				<a href="index.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="server.php?del=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="delbtn" onclick="return confirm('This will delete the Enquiry Data permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
</body>

