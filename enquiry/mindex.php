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
	`Fee_Quote` as `FeesQuote`,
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
	ifnull(`DOB`, 'Not Supplied') as `DOB`,
	ifnull((select
		`signature`
	from
		`papa`.`signatures`
	where
		`signatures`.`is_res_sig` = 2 
        and
		`signatures`.`Enq_ID` = `Enquiry`.`ID`), 'Signatures/unsigned.png') as `Sponsor_Sig`,
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
	(select
		`Desc`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `EDesc`,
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
		`YNU`.`ID` = `Enquiry`.`Substance`) as `Substance`,
	`Substance` as `Substance_ID`,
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
		`YNU`.`ID` = `Enquiry`.`Insanity`) as `Obsessive`,
	`Insanity` as `Insanity_ID`,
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
		`YNU`.`ID` = `Enquiry`.`Marital`) as `Marital`
FROM `Enquiry`
where `ID` = $ID";
		$record = mysqli_query($db,$sql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$Sponsor_Sig = $n['Sponsor_Sig'];
			$EDate = $n['EDate'];
			$EnqDate = $n['EnqDate'];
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
			$FinProb = $n['FinProb'];
			$Program = $n['Program'];
			$P_Type = $n['P_Type'];
			$Male_Female = $n['Male_Female'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$Age = $n['Age'];
			$EDesc = $n['EDesc'];
			$Previous = $n['Previous'];
			$PsychEval = $n['PsychEval'];
			$MedAid = $n['MedAid'];
			$MedAid_ID = $n['MedAid_ID'];
			$MedProvider = $n['MedProvider'];
			$Substance = $n['Substance'];
			$Substance_ID = $n['Substance_ID'];
			$Persistence = $n['Persistence'];
			$Persistence_ID = $n['Persistence_ID'];
			$Social = $n['Social'];
			$Social_ID = $n['Social_ID'];
			$Obsessive = $n['Obsessive'];
			$Obsessive_ID = $n['Insanity_ID'];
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
  #EDesc {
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
#EDesc:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Age {
    background-color:yellow;
    color:black;
    border: black;
    outline:1;
    width:95px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Age:focus {
    background-color:black;
    color:yellow;
    width:95px;
    height:20px;
    font-size:12px;
    }
  #EatDesc {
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
#EatDesc:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Previous {
    background-color:yellow;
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
    background-color:black;
    color:yellow;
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
  #DetoxDetail {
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
#DetoxDetail:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #EmpDetail {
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
#EmpDetail:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #LegalDetail {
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
#LegalDetail:focus {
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

		$("#Region").change(function() {
			  $("#Town").load("gettown.php?region=" + $("#Region").val());
			});
});
	</script>

<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<link rel="stylessheet" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" type="text/css" />
<script>$(document).ready(function() {
    $('#example').DataTable();
} );
</script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="server.php" class="container">
    <h1>Enquiries Admissions & Amendments. Welcome  <?php echo " " . $cfname . "."; ?></h1><a class="buttonstep" href="/papa/login/login.php" target="_self">Menu</a><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>
    		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM01.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
		<?php else: ?>
		<?php endif ?>

<container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
		<td><label for="EnqDate"><strong>Enquiry Date:</strong></label></td>
		<td><input type="date" id="EnqDate" name="EnqDate" required value="<?php echo $EnqDate; ?>"></td>
		<td><label for="CallName"><strong>Caller's Name:</strong></label></td>
		<td><input type="text" id="CallName" name="CallName" value="<?php echo $CallName; ?>"></td>
		<td><label for="ContNumber"><strong>Contact Number:</strong></label></td>
		<td><input type="text" id="ContNumber" name="ContNumber" value="<?php echo $ContNumber; ?>"></td>
		<td><label for="SLLNumber"><strong>Home Number:</strong></label></td>
		<td><input type="text" id="SLLNumber" name="SLLNumber" value="<?php echo $SLLNumber; ?>"></td>
		<td><label for="SEMail"><strong>Email:</strong></label></td>
		<td><input type="email" id="SEMail" name="SEMail" value="<?php echo $SEMail; ?>"></td>
		</tr><tr>
		
		<td><label for="SName"><strong>Sponsor's Name:</strong></label></td>
		<td><input type="text" id="SName" name="SName" value="<?php echo $SName; ?>"></td>
		<td><label for="Relation"><strong>Relation:</strong></label></td>
		<td><input type="text" id="Relation" name="Relation" value="<?php echo $Relation; ?>"></td>
		<td><label for="Referred"><strong>Referred:</strong></label></td>
		<td><input type="text" id="Referred" name="Referred" value="<?php echo $Referred; ?>"></td>
		<td>  <label for="Marketing"><strong>Marketing:</strong></label></td>
                <td><select id="Marketing" name="Marketing" required>
                                 <option value="<?php echo $Marketing_Platform; ?>" ><?php echo $Marketing; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ANY_VALUE(papa.Marketing_Platform.Platform_ID) as `Platform_ID`, papa.Marketing_Platform.Platform 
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
		<td><select id="Region" name="Region">
                                 <option value="<?php echo $Region_ID; ?>" ><?php echo $Region; ?></option> 
		</select></td>

		<td>  <label for="Town"><strong>Town:</strong></label></td>
		<td><select id="Town" name="Town">
                                 <option value="<?php echo $Town_ID; ?>" ><?php echo $Town; ?></option> 
		</select></td>
 <!--     ENDS LOCATION SCRIPTS -->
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
		</tr><tr>

		<td>  <label for="ProgDesc"><strong>Prog. Desc.:</strong></label></td>
<!--		<td><input type="checkbox" id="ProgDesc" name="ProgDesc" value="<?php echo $ProgDesc; ?>" <?php echo $ProgDesc; ?>></td>  -->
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
<!--		<td><input type="checkbox" id="FeesCom" name="FeesCom" value="<?php echo $FeesCom; ?>" <?php echo $FeesComSet; ?>></td> -->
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
		<td><input type="number" id="FeesQuote" name="FeesQuote" min="1" step="any" required value="<?php echo $FeesQuote; ?>" <?php echo $FeesQuoteSet; ?>></td>
<!--		<td>  <label for="FinProb"><strong>Finance Prob.:</strong></label></td>
		<td><input type="checkbox" id="FinProb" name="FinProb" value="<?php echo $FinProb; ?>" <?php echo $FinProbSet; ?>></td> -->
		</tr><tr>

		<td>  <label for="Program"><strong>Program:</strong></label></td>
             	<td><select id="Program" name="Program" required >
                      <option value="<?php echo $P_Type; ?>" ><?php echo $Program; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `Mediastyle` FROM `papa`.`Mediastyle` where `ID` between 18 and 21 order by `ID` desc;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Mediastyle']}</option>");
                                }
                                ?>
                            </select></td>
 <td> <label for="Male_Female"><strong>Gender:</strong></label></td>
<td>                                                       <select id="Male_Female" name="Male_Female" required>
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
		<td><input type="number" id="Age" name="Age" min="18" max="100" step="1" required value="<?php echo $Age; ?>"></td>

		<td>  <label for="Marital"><strong>Marital:</strong></label></td>
             	<td><select id="Marital" name="Marital" required>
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
		<td><input type="number" id="Children" name="Children" min="0" max="10" step="1" required value="<?php echo $Children; ?>"></td>
		</tr><tr>
		<td><label for="FirstName"><strong>FirstName:</strong></label></td>
		<td><input type="text" id="FirstName" name="FirstName" value="<?php echo $FirstName; ?>"></td>
		<td><label for="LastName"><strong>Last Name:</strong></label></td>
		<td><input type="text" id="LastName" name="LastName" value="<?php echo $LastName; ?>"></td>
		<td><label for="Sponsor_Sig"><strong>Sponsor's Signature:</strong></label></td>	

		<td><a id="Sponsor_Sig" name="Sponsor_Sig" readonly><img src="<?php echo '/enquiry/' . $Sponsor_Sig; ?>" width="200" height="20" alt=""></td>

</tr><tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
		<table>
		<td><label for="EDesc"><strong>Behaviours:</strong></label></td>
		<td><textarea id="EDesc" name="EDesc" value=""><?php echo $EDesc; ?>
		</textarea></td>
		<td><label for="Previous"><strong>Previous:</strong></label></td>
		<td><textarea id="Previous" name="Previous" value=""><?php echo $Previous; ?>
		</textarea></td>
		<td><label for="PsychEval"><strong>Evaluation:</strong></label></td>
		<td><textarea id="PsychEval" name="PsychEval" value=""><?php echo $PsychEval; ?>
		</textarea></td>
<!--		<td>  <label for="Medaid"><strong>Medical Aid:</strong></label></td>
		<td><input type="checkbox" id="Medaid" name="Medaid" value="<?php echo $Medaid; ?>" <?php echo $MedAidSet; ?>></td> -->
		<td>  <label for="MedAid"><strong>Medical Aid:</strong></label></td>
             	<td><select id="MedAid" name="MedAid" >
                      <option value="<?php echo $MedAid_ID; ?>" ><?php echo $MedAid; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM `papa`.`YNU` where (`ID` = 1 or `ID` = 3) order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
		<td><label for="MedProvider"><strong>Provider:</strong></label></td>
		<td><input type="text" id="MedProvider" name="MedProvider" value="<?php echo $MedProvider; ?>"></td>
</tr><tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
		<table>
		<td>  <label for="Substance"><strong>Substance/Cravings:</strong></label></td>
             	<td><select id="Substance" name="Substance" >
                      <option value="<?php echo $Substance_ID; ?>" ><?php echo $Substance; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
		<td>  <label for="Persistence"><strong>Persistence:</strong></label></td>
             	<td><select id="Persistence" name="Persistence" >
                      <option value="<?php echo $Persistence_ID; ?>" ><?php echo $Persistence; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
		<td>  <label for="Social"><strong>Loss of Control:</strong></label></td>
             	<td><select id="Social" name="Social" >
                      <option value="<?php echo $Social_ID; ?>" ><?php echo $Social; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
		<td>  <label for="Obsessive"><strong>Obsessive/Compulsive:</strong></label></td>
             	<td><select id="Obsessive" name="Obsessive" >
                      <option value="<?php echo $Obsessive_ID; ?>" ><?php echo $Obsessive; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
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
		<td><textarea id="EatDesc" name="EatDesc" value=""><?php echo $EatDesc; ?>
		</textarea></td>

		<td>  <label for="Detox"><strong>Detox:</strong></label></td>
             	<td><select id="Detox" name="Detox" >
                      <option value="<?php echo $Detox_ID; ?>" ><?php echo $Detox; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM `papa`.`YNU` where (`ID` = 1 or `ID` = 3) order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></select></td>

		<td><label for="DetoxDetail"><strong>Detox Details:</strong></label></td>
		<td><textarea id="DetoxDetail" name="DetoxDetail" value=""><?php echo $DetoxDetail; ?>
		</textarea></td>
		</tr><tr>

		<td>  <label for="Employed"><strong>Employed:</strong></label></td>
             	<td><select id="Employed" name="Employed" >
                      <option value="<?php echo $Employed_ID; ?>" ><?php echo $Employed; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></select></td>

		<td><label for="EmpDetail"><strong>Employment Details:</strong></label></td>
		<td><textarea id="EmpDetail" name="EmpDetail" value=""><?php echo $EmpDetail; ?>
		</textarea></td>

		<td>  <label for="Legal"><strong>Pending Legal:</strong></label></td>
             	<td><select id="Legal" name="Legal" >
                      <option value="<?php echo $Legal_ID; ?>" ><?php echo $Legal; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?></select></td>

		<td><label for="LegalDetail"><strong>Legal Details:</strong></label></td>
		<td><textarea id="LegalDetail" name="LegalDetail" value=""><?php echo $LegalDetail; ?>
		</textarea></td>
		</tr><tr>
<!--		<td>  <label for="Keep"><strong>Keep Notifying:</strong></label></td>
		<td><input type="checkbox" id="Keep" name="Keep" value="<?php echo $Keep; ?>" <?php echo $KeepSet; ?>></td> -->
		<td>  <label for="Keep"><strong>Keep Notifying:</strong></label></td>
             	<td><select id="Keep" name="Keep" >
                      <option value="<?php echo $Keep_ID; ?>" ><?php echo $Keep; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM `papa`.`YNU` where `ID` < 4 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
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
		<td><textarea id="Notes" name="Notes" value=""><?php echo $Notes; ?>
		</textarea></td>
		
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
	</div>
<?php $results = mysqli_query($db, "SELECT 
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
	`Fee_Quote` as `FeesQuote`,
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
	ifnull(`DOB`, 'Not Supplied') as `DOB`,
	(select
		`Signature_Sponsor`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Sponsor_Sig`,
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
	(select
		`Desc`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `EDesc`,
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
	(select
		`MedAid`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `MedAid_ID`,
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
		`YNU`.`ID` = `Enquiry`.`Substance`) as `Substance`,
	`Substance` as `Substance_ID`,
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
		`YNU`.`ID` = `Enquiry`.`Insanity`) as `Obsessive`,
	`Insanity` as `Insanity_ID`,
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
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Keep`) as `Keep`,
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
		`YNU`.`ID` = `Enquiry`.`Marital`) as `Marital`
FROM `Enquiry`
-- where isnull(Resident_Number)
order by `ID` desc"); ?>

	<table id="example" class="display" style="width:100%">
	<thead>
		<tr>
			<th>Date</th>
			<th>Caller</th>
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
				<a href="index.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="server.php?del=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="delbtn">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

