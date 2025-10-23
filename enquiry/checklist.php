<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php 
include('../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$update = true;
		$sql="SELECT 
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
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,

-- Admission_Checklist File ---
(select
	`A_Date`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `A_Date`,
(select
	`Accompanied_By`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Accompanied_By`,
(select
	`Contact_No`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_No`,
(select
	`Intake_Screen`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Intake_Screen_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Intake_Screen`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Intake_Screen`,
(select
	`Admission_Docs`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Admission_Docs_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Admission_Docs`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Admission_Docs`,
(select
	`ID_Copied`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `ID_Copied_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`ID_Copied`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `ID_Copied`,
(select
	`Med_Aid_Copied`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Med_Aid_Copied_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Med_Aid_Copied`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Med_Aid_Copied`,
(select
	`Rights_Explained`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Rights_Explained_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Rights_Explained`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Rights_Explained`,
(select
	`Treatment_Discussed`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Treatment_Discussed_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Treatment_Discussed`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Treatment_Discussed`,
(select
	`Contact_Discussed`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_Discussed_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Contact_Discussed`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Contact_Discussed`,
(select
	`Consent_Form`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Consent_Form_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Consent_Form`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Consent_Form`,
(select
	`MDT_Result`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `MDT_Result_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`MDT_Result`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `MDT_Result`,
(select
	`Bag_Search`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Bag_Search_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Bag_Search`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Bag_Search`,
(select
	`Safekeeping`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Safekeeping_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Safekeeping`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Safekeeping`,
(select
	`Handover`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Handover_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Handover`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Handover`,
(select
	`Doctor_Appointment`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Doctor_Appointment_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Doctor_Appointment`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Doctor_Appointment`,
ifnull((select
	`Signature_Name`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`),
	(select
		`CFname`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = $operator)) as `Signature_Name`,
IF((select
	`Signature_Staff`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) = ''
    or
    (select
	`Signature_Staff`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) is null, 
	(select
		`Signature`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = $operator),
        (select
	`Signature_Staff`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Staff`,
(select
	`Signature_Date`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Date`

FROM `Enquiry`
where ID = $ID";
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$A_Date = $n['A_Date'];
			$AdmName = $n['AdmName'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$Accompanied_By = $n['Accompanied_By'];
			$Contact_No = $n['Contact_No'];
			$Intake_Screen = $n['Intake_Screen'];
			$Intake_Screen_ID = $n['Intake_Screen_ID'];
			$Admission_Docs = $n['Admission_Docs'];
			$Admission_Docs_ID = $n['Admission_Docs_ID'];
			$ID_Copied = $n['ID_Copied'];
			$ID_Copied_ID = $n['ID_Copied_ID'];
			$Med_Aid_Copied = $n['Med_Aid_Copied'];
			$Med_Aid_Copied_ID = $n['Med_Aid_Copied_ID'];
			$Rights_Explained = $n['Rights_Explained'];
			$Rights_Explained_ID = $n['Rights_Explained_ID'];
			$Treatment_Discussed = $n['Treatment_Discussed'];
			$Treatment_Discussed_ID = $n['Treatment_Discussed_ID'];
			$Contact_Discussed = $n['Contact_Discussed'];
			$Contact_Discussed_ID = $n['Contact_Discussed_ID'];
			$Consent_Form = $n['Consent_Form'];
			$Consent_Form_ID = $n['Consent_Form_ID'];
			$MDT_Result = $n['MDT_Result'];
			$MDT_Result_ID = $n['MDT_Result_ID'];
			$Bag_Search = $n['Bag_Search'];
			$Bag_Search_ID = $n['Bag_Search_ID'];
			$Safekeeping = $n['Safekeeping'];
			$Safekeeping_ID = $n['Safekeeping_ID'];
			$Handover = $n['Handover'];
			$Handover_ID = $n['Handover_ID'];
			$Doctor_Appointment = $n['Doctor_Appointment'];
			$Doctor_Appointment_ID = $n['Doctor_Appointment_ID'];
			$Signature_Name = $n['Signature_Name'];
			$Signature_Staff = $n['Signature_Staff'];
			$Signature_Date = $n['Signature_Date'];
}

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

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
  #Address_Res1 {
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
#Address_Res1:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Address_Post1 {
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
#Address_Post1:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}

  #Address_Res2 {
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
#Address_Res2:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Address_Post2 {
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
#Address_Post2:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}

  #Address_Res3 {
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
#Address_Res3:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Address_Post3 {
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
#Address_Post3:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
#heading1 { 
    width:   50px; 
    height:  25px; 
    padding: 0.1em; 
    color: blue;
    background-color: lightblue;
    float:   center; 
    margin:  10px;
    cursor:  pointer ;
     }
#heading2 { 
    width:   70px; 
    height:  25px; 
    padding: 0.1em; 
    color: blue;
    background-color: lightblue;
    float:   center; 
    margin:  10px;
    cursor:  pointer ;
     }
#heading3 { 
    width:   115px; 
    height:  25px; 
    padding: 0.1em; 
    color: blue;
    background-color: lightblue;
    float:   center; 
    margin:  10px;
    cursor:  pointer ;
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

.buttonhead {
  background-color: lightgreen;
  border: none;
  color: grey;
  padding: 2px 4px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 2px 1px;
  cursor: pointer;
  border-radius: 16px;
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
}(" - Admission Checklist - "));
</script>
	<script src="js/jquery.min.js"></script>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Admission Checklist - "));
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
  <form class="form" method = "post" action="checklistserver.php" class="container">
    <h1>Admission Checklist. </h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
    
        		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM07.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
   <font face="Arial, sans-serif">
			<font size="4" style="font-size: 10pt">Admission Name:<b><?php echo " " . $AdmName; ?></b></font></a>
		<?php else: ?>
		<?php endif ?>

<container>

     <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">
	<table>
	<tr>
		<td><label for="FirstName"><strong>Name:</strong></label></td>
		<td><input type="text" id="FirstName" name="FirstName" required value="<?php echo $FirstName; ?>"></td>
		<td><label for="LastName"><strong>Surname:</strong></label></td>
		<td><input type="text" id="LastName" name="LastName"  required value="<?php echo $LastName; ?>"></td>
		<td><label for="A_Date"><strong>Date:</strong></label></td>
		<td><input type="date" id="A_Date" name="A_Date"  required value="<?php echo $A_Date; ?>"></td>
	</tr>
	<tr>
		<td><label for="Accompanied_By"><strong>Accompanied by:</strong></label></td>
		<td><input type="Accompanied_By" id="Accompanied_By" name="Accompanied_By" value="<?php echo $Accompanied_By; ?>"></td>
		<td><label for="Contact_No"><strong>Contact No.</strong></label></td>
		<td><input type="text" id="Contact_No" name="Contact_No"  value="<?php echo $Contact_No; ?>"></td>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">
			<font size="4" color="blue" style="font-size: 9pt"><b><u><i>All Checks are Mandatory</b></u></i></font></a></br></br>
	<table>
<tr>
		<td>  <label for="Intake_Screen"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Intake Screening Done </label></td>
             	<td><select id="Intake_Screen" name="Intake_Screen" >
                      <option value="<?php echo $Intake_Screen_ID; ?>" ><?php echo $Intake_Screen; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>

		<td>  <label for="Admission_Docs"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Admission Documents Signed and initialled</label></td>
             	<td><select id="Admission_Docs" name="Admission_Docs" >
                      <option value="<?php echo $Admission_Docs_ID; ?>" ><?php echo $Admission_Docs; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>

		<td>  <label for="ID_Copied"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Copy of Identity Document on file</label></td>
             	<td><select id="ID_Copied" name="ID_Copied" >
                      <option value="<?php echo $ID_Copied_ID; ?>" ><?php echo $ID_Copied; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>

		<td>  <label for="Med_Aid_Copied"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Copy of Medical Aid card on file </label></td>
             	<td><select id="Med_Aid_Copied" name="Med_Aid_Copied" >
                      <option value="<?php echo $Med_Aid_Copied_ID; ?>" ><?php echo $Med_Aid_Copied; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<tr><tr>

		<td>  <label for="Rights_Explained"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Patient rights and code-of-conduct explained</label></td>
             	<td><select id="Rights_Explained" name="Rights_Explained" >
                      <option value="<?php echo $Rights_Explained_ID; ?>" ><?php echo $Rights_Explained; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
                            
		<td>  <label for="Treatment_Discussed"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Overview of treatment discussed</label></td>
             	<td><select id="Treatment_Discussed" name="Treatment_Discussed" >
                      <option value="<?php echo $Treatment_Discussed_ID; ?>" ><?php echo $Treatment_Discussed; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>

		<td>  <label for="Contact_Discussed"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Family contact and visitation discussed</label></td>
             	<td><select id="Contact_Discussed" name="Contact_Discussed" >
                      <option value="<?php echo $Contact_Discussed_ID; ?>" ><?php echo $Contact_Discussed; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>

		<td>  <label for="Consent_Form"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Consent form signed </label></td>
             	<td><select id="Consent_Form" name="Consent_Form" >
                      <option value="<?php echo $Consent_Form_ID; ?>" ><?php echo $Consent_Form; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<tr><tr>

		<td>  <label for="MDT_Result"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Drug Screening test conducted</label></td>
             	<td><select id="MDT_Result" name="MDT_Result" >
                      <option value="<?php echo $MDT_Result_ID; ?>" ><?php echo $MDT_Result; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` between 4 and 6) order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
                            
		<td>  <label for="Bag_Search"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Thorough search of patient and patient belongings conducted</label></td>
             	<td><select id="Bag_Search" name="Bag_Search" >
                      <option value="<?php echo $Bag_Search_ID; ?>" ><?php echo $Bag_Search; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>

		<td>  <label for="Safekeeping"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Valuables and Medication logged and put in safe</label></td>
             	<td><select id="Safekeeping" name="Safekeeping" >
                      <option value="<?php echo $Safekeeping_ID; ?>" ><?php echo $Safekeeping; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>

		<td>  <label for="Handover"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Patient handed over to volunteer staff </label></td>
             	<td><select id="Handover" name="Handover" >
                      <option value="<?php echo $Handover_ID; ?>" ><?php echo $Handover; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<tr><tr>

		<td>  <label for="Doctor_Appointment"><font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Doctors appointment secured for within 8 – 24 hours </label></td>
             	<td><select id="Doctor_Appointment" name="Doctor_Appointment" >
                      <option value="<?php echo $Doctor_Appointment_ID; ?>" ><?php echo $Doctor_Appointment; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<tr><tr>

</table></div></fieldset>
     <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">
			<font size="4" style="font-size: 12pt"><b><u>JTC Authority:</b></u></font></a>
	<table>
	<tr>
		<td><label for="Signature_Date"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Signature_Date" name="Signature_Date" required value="<?php echo $Signature_Date; ?>"></td>
		<td><label for="Signature_Name"><strong>Name:</strong></label></td>
		<td><input type="text" id="Signature_Name" name="Signature_Name" value="<?php echo $Signature_Name; ?>"></td>
		<td><label for="Signature_Staff"><strong>JTC Signature:</strong></label></td>	
		<td><a id="Signature_Staff" name="Signature_Staff" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature_Staff; ?>" width="200" height="20" alt=""></td>
</table></div></fieldset>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
	<input type="hidden" name="operator" value="<?php echo $operator; ?>">
	<input type="hidden" name="sigstaff" value="<?php echo $Signature_Staff; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="checklist.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>
		<?php else: ?>
<a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>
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
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,

-- Admission_Checklist File ---
(select
	`A_Date`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `A_Date`,
(select
	`Accompanied_By`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Accompanied_By`,
(select
	`Contact_No`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_No`,
(select
	`Intake_Screen`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Intake_Screen_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Intake_Screen`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Intake_Screen`,
(select
	`Admission_Docs`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Admission_Docs_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Admission_Docs`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Admission_Docs`,
(select
	`ID_Copied`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `ID_Copied_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`ID_Copied`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `ID_Copied`,
(select
	`Med_Aid_Copied`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Med_Aid_Copied_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Med_Aid_Copied`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Med_Aid_Copied`,
(select
	`Rights_Explained`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Rights_Explained_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Rights_Explained`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Rights_Explained`,
(select
	`Treatment_Discussed`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Treatment_Discussed_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Treatment_Discussed`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Treatment_Discussed`,
(select
	`Contact_Discussed`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_Discussed_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Contact_Discussed`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Contact_Discussed`,
(select
	`Consent_Form`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Consent_Form_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Consent_Form`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Consent_Form`,
(select
	`MDT_Result`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `MDT_Result_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`MDT_Result`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `MDT_Result`,
(select
	`Bag_Search`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Bag_Search_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Bag_Search`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Bag_Search`,
(select
	`Safekeeping`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Safekeeping_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Safekeeping`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Safekeeping`,
(select
	`Handover`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Handover_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Handover`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Handover`,
(select
	`Doctor_Appointment`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Doctor_Appointment_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Doctor_Appointment`
					from
					`papa`.`Admission_Checklist`
					where
					`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`)) as `Doctor_Appointment`,
(select
	`Signature_Name`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Name`,
ifnull((select
	`Signature_Staff`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`), 'unsigned.png')  as `Signature_Staff`,
(select
	`Signature_Date`
from
	`Admission_Checklist`
where
	`Admission_Checklist`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Date`

FROM `Enquiry`
order by ID desc"); ?>

<table>
	<thead>
		<tr>
			<th>Name</th>
			<th>File Number & Status</th>
			<th colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['AdmName']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td>
				<a href="checklist.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="checklistserver.php?del=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="delbtn" onclick="return confirm('This will delete the Data permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

