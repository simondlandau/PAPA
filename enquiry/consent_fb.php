<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('/var/www/html/papa/database.php');
$operator=$_SESSION["id"];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$operator=$_GET['operator'];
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

-- Consent_Release File ---
(select
	`Consent_1_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Consent_1_FB_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Consent_1_FB`
					from
					`papa`.`Consent_Release`
					where
					`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Consent_1_FB`,
(select
	`Consent_2_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Consent_2_FB_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Consent_2_FB`
					from
					`papa`.`Consent_Release`
					where
					`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Consent_2_FB`,
(select
	`Consent_3_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Consent_3_FB_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Consent_3_FB`
					from
					`papa`.`Consent_Release`
					where
					`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Consent_3_FB`,
(select
	`Consent_4_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Consent_4_FB_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Consent_4_FB`
					from
					`papa`.`Consent_Release`
					where
					`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Consent_4_FB`,
(select
	`Signature_Sponsor_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor_FB`,
(select
	`Date_Sponsor_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Sponsor_FB`,
(select
	`Signature_Resident_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Resident_FB`,
(select
	`Date_Resident_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Resident_FB`,
(select
	`Signature_Staff_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Staff_FB`,
(select
	`Date_Staff_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Staff_FB`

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
			$Consent_1_FB = $n['Consent_1_FB'];
			$Consent_1_FB_ID = $n['Consent_1_FB_ID'];
			$Consent_2_FB = $n['Consent_2_FB'];
			$Consent_2_FB_ID = $n['Consent_2_FB_ID'];
			$Consent_3_FB = $n['Consent_3_FB'];
			$Consent_3_FB_ID = $n['Consent_3_FB_ID'];
			$Consent_4_FB = $n['Consent_4_FB'];
			$Consent_4_FB_ID = $n['Consent_4_FB_ID'];
			$Signature_Sponsor_FB = $n['Signature_Sponsor_FB'];
			$Date_Sponsor_FB = $n['Date_Sponsor_FB'];
			$Signature_Resident_FB = $n['Signature_Resident_FB'];
			$Date_Resident_FB = $n['Date_Resident_FB'];
			$Signature_Staff_FB = $n['Signature_Staff_FB'];
			$Date_Staff_FB = $n['Date_Staff_FB'];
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
}(" - Facebook Consent - "));
</script>
	<script src="js/jquery.min.js"></script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="consent_fbserver.php" class="container">
    <h1>Consent to release photos & videos online</h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
    
        		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM08.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
   <font face="Arial, sans-serif">
			<font size="4" style="font-size: 10pt">Admission Name:<b><?php echo " " . $AdmName; ?></b></font></a>
		<?php else: ?>
		<?php endif ?>

<container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
<td>  <font face="Arial, sans-serif">
			<font size="4" style="font-size: 12pt"><font face="Arial, sans-serif">I, <strong><?php echo " " . $AdmName . " "; ?></strong>hereby authorize papa Treatment Centre to:</font></td><tr>
<td><font size="4" color="blue" style="font-size: 12pt"><b><u><i>Please select the appropriate response to each option</b></u></i></font></td>
</tr><tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
<td>  <label for="Consent_1_FB"><font face="Arial, sans-serif"><font size="2" style="font-size: 12pt">Take photos and videos of myself during therapeutic and day-to-day activities</label></td>
             	<td><select id="Consent_1_FB" name="Consent_1_FB" >
                      <option value="<?php echo $Consent_1_FB_ID; ?>" ><?php echo $Consent_1_FB; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
<tr><tr><tr><tr><tr><tr><tr><tr>
		<td>  <label for="Consent_2_FB"><font face="Arial, sans-serif"><font size="2" style="font-size: 12pt">To release such photos and videos onto the papa Treatment Centre Website</label></td>
             	<td><select id="Consent_2_FB" name="Consent_2_FB" >
                      <option value="<?php echo $Consent_2_FB_ID; ?>" ><?php echo $Consent_2_FB; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
<tr><tr><tr><tr><tr><tr><tr><tr>
		<td>  <label for="Consent_3_FB"><font face="Arial, sans-serif"><font size="2" style="font-size: 12pt">To release such photos and videos onto the papa Treatment Centre Facebook page</label></td>
             	<td><select id="Consent_3_FB" name="Consent_3_FB" >
                      <option value="<?php echo $Consent_3_FB_ID; ?>" ><?php echo $Consent_3_FB; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
<tr><tr><tr><tr><tr><tr><tr><tr>
		<td>  <label for="Consent_4_FB"><font face="Arial, sans-serif"><font size="2" style="font-size: 12pt">To use such photos and video for any promotional brochure, online advertisement or community project</label></td>
             	<td><select id="Consent_4_FB" name="Consent_4_FB" >
                      <option value="<?php echo $Consent_4_FB_ID; ?>" ><?php echo $Consent_4_FB; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where (`ID` = 1 or `ID` = 3) order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select></td>
</tr>

</table></div></fieldset>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
		<td><label for="Date_Resident_FB"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Date_Resident_FB" name="Date_Resident_FB" required value="<?php echo $Date_Resident_FB; ?>"></td>
 		<td><label for="Signature_Res"><strong>Resident Signature:</strong></label></td>	
<td><a id="Signature_Resident_FB" name="Signature_Resident_FB" ><img src="<?php echo '/enquiry/' . $Signature_Resident_FB; ?>" width="215" height="30" alt=""></td>			
<td>
<a class="editbtn" href="pad/consentFB_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self' >Get Signature</a>
			</td>

</tr><tr>
		<td><label for="Date_Sponsor_FB"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Date_Sponsor_FB" name="Date_Sponsor_FB" required value="<?php echo $Date_Sponsor_FB; ?>"></td>
		<td><label for="Signature_Sponsor_FB"><strong>Sponsor Signature:</strong></label></td>	
<td><a id="Signature_Sponsor_FB" name="Signature_Sponsor_FB" ><img src="<?php echo '/enquiry/' . $Signature_Sponsor_FB; ?>" width="215" height="30" alt=""></td>			
<td>
<a class="editbtn" href="pad/consentFB_Sponsor_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self' >Get Signature</a>
			</td>

</tr><tr>
		<td><label for="Date_Staff_FB"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Date_Staff_FB" name="Date_Staff_FB" required value="<?php echo $Date_Staff_FB; ?>"></td>
		<td><label for="Signature_Staff_FB"><strong>JTC Signature:</strong></label></td>	
<td>
<a id="Signature_Clr" name="Signature_Clr" readonly><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature; ?>" width="200" height="30" alt=""></td>
 </td>
</table></div></fieldset>	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
	<input type="hidden" name="operator" value="<?php echo $operator; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="consent_fb.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>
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

-- Consent_Release File ---
(select
	`Consent_1_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Consent_1_FB_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Consent_1_FB`
					from
					`papa`.`Consent_Release`
					where
					`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Consent_1_FB`,
(select
	`Consent_2_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Consent_2_FB_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Consent_2_FB`
					from
					`papa`.`Consent_Release`
					where
					`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Consent_2_FB`,
(select
	`Consent_3_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Consent_3_FB_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Consent_3_FB`
					from
					`papa`.`Consent_Release`
					where
					`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Consent_3_FB`,
(select
	`Consent_4_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Consent_4_FB_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Consent_4_FB`
					from
					`papa`.`Consent_Release`
					where
					`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Consent_4_FB`,
(select
	`Signature_Sponsor_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor_FB`,
(select
	`Date_Sponsor_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Sponsor_FB`,
(select
	`Signature_Resident_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Resident_FB`,
(select
	`Date_Resident_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Resident_FB`,
(select
	`Signature_Staff_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Staff_FB`,
(select
	`Date_Staff_FB`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Staff_FB`

FROM `Enquiry`order by ID desc"); ?>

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
				<a href="consent_fb.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="consent_fbserver.php?del=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="delbtn">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

