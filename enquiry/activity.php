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
	`FirstName`, 
    `LastName`, 
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,

-- Medical File ---

	(select
		`ID_No`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `ID_No`,
	(select
		`Res_Contact_No`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Res_Contact_No`,
	(select
		`Res_EMail`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Res_EMail`,

-- Contact Information File ---

    (select
		`Cont2_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SName`,
    (select
		`Cont2_ID_No`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `S_ID_No`,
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

-- Code_of_Conduct File ---
(select
	`Consent`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Consent`,
(select
	`Acknowledgement`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Acknowledgement`,
(select
	`Indemnity`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Indemnity`,

-- Consent_Release File ---
if((select
	`Signature_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) = ''
	or
	 (select
	`Signature_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) is null,  'Signatures/unsigned.png',
	(select
	`Signature_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Resident_Activity`,
(select
	`Date_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Resident_Activity`,
(select
	`Place_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Place_Resident_Activity`,
if((select
	`Signature_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) = ''
	or
	 (select
	`Signature_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) is null,  'Signatures/unsigned.png',
	(select
	`Signature_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Sponsor_Activity`,
(select
	`Date_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Sponsor_Activity`,
(select
	`Place_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Place_Sponsor_Activity`,
	(select
		`Signature`
	from
		`papa`.`Counsellors`
	where
		`Counsellors`.`ID` = `Enquiry`.`Enq_Officer`) as `Signature_Clr`,
(select
	`Signature_Staff_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Staff_Activity`,
(select
	`Date_Staff_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Staff_Activity`,
(select
	`Place_Staff_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Place_Staff_Activity`

FROM `Enquiry`
where ID = $ID";
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$EnqDate = $n['EnqDate'];
			$AdmName = $n['AdmName'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$ID_No = $n['ID_No'];
			$Res_Contact_No = $n['Res_Contact_No'];
			$Res_EMail = $n['Res_EMail'];
			$SName = $n['SName'];
			$S_ID_No = $n['S_ID_No'];
			$SEmail = $n['SEmail'];
			$SMobile = $n['SMobile'];
			$Res_EMail = $n['SNumber'];
			$Consent = $n['Consent'];
			$Acknowledgement = $n['Acknowledgement'];
			$Indemnity = $n['Indemnity'];
			$Signature_Resident_Activity = $n['Signature_Resident_Activity'];
			$Date_Resident_Activity = $n['Date_Resident_Activity'];
			$Place_Resident_Activity = $n['Place_Resident_Activity'];
			$Signature_Sponsor_Activity = $n['Signature_Sponsor_Activity'];
			$Date_Sponsor_Activity = $n['Date_Sponsor_Activity'];
			$Place_Sponsor_Activity = $n['Place_Sponsor_Activity'];
			$Signature_Clr = $n['Signature_Clr'];
			$Signature_Staff_Activity = $n['Signature_Staff_Activity'];
			$Date_Staff_Activity = $n['Date_Staff_Activity'];
			$Place_Staff_Activity = $n['Place_Staff_Activity'];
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
  #Consent {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:200px;
    height:15px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Consent:focus {
    background-color:lightgrey;
    width:950px;
    height:210px;
    font-size:12px;
}
  #Acknowledgement {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:200px;
    height:15px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Acknowledgement:focus {
    background-color:lightgrey;
    width:1024px;
    height:95px;
    font-size:12px;
}
  #Indemnity {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:200px;
    height:15px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Indemnity:focus {
    background-color:lightgrey;
    width:1075px;
    height:200px;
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
}(" - PAPA - Activities Indemnity - "));
</script>
	<script src="js/jquery.min.js"></script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="activityserver.php" class="container">
    <h1>Activities Indemnity </h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
    
        		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM10.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
   <font face="Arial, sans-serif"><font size="4" style="font-size: 10pt">Admission Name:<b><?php echo " " . $AdmName; ?></b></font></a>
		<?php else: ?>
		<?php endif ?>

<container>
     <fieldset>
	<div class="input-group">
   <font face="Arial, sans-serif"><font size="4" style="font-size: 10pt">
	<table>
	<tr>
		<td><label for="SName"><strong>I, The Sponsor:</strong></label></td>
		<td><input type="text" id="SName" name="SName" readonly value="<?php echo $SName; ?>"></td>
		<td><label for="S_ID_No"><strong>ID Number:</strong></label></td>
		<td><input type="text" id="S_ID_No" name="S_ID_No"  readonly value="<?php echo $S_ID_No; ?>"></td>
	</tr>
	<tr>
		<td><label for="SEmail"><strong>Email:</strong></label></td>
		<td><input type="email" id="SEmail" name="SEmail" readonly value="<?php echo $SEmail; ?>"></td>
		<td><label for="SMobile"><strong>Cell:</strong></label></td>
		<td><input type="text" id="SMobile" name="SMobile"  readonly value="<?php echo $SMobile; ?>"></td>
		<td><label for="SNumber"><strong>Other No.</strong></label></td>
		<td><input type="text" id="SNumber" name="SNumber" readonly value="<?php echo $SNumber; ?>"></td>
	</tr>
<font face="Arial, sans-serif"><font size="2" style="font-size: 8pt"><i>(Person responsible for payment of accounts)</i>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
   <font face="Arial, sans-serif"><font size="4" style="font-size: 10pt">	<table>
	<tr>
		<td><label for="FirstName"><strong>I, the Resident:</strong></label></td>
		<td><input type="text" id="FirstName" name="FirstName" readonly value="<?php echo $FirstName; ?>"></td>
		<td><label for="LastName"><strong>Last Name:</strong></label></td>
		<td><input type="text" id="LastName" name="LastName" readonly value="<?php echo $LastName; ?>"></td>
		<td><label for="ID_No"><strong>ID Number:</strong></label></td>
		<td><input type="text" id="ID_No" name="ID_No" readonly value="<?php echo $ID_No; ?>"></td>
	</tr>
	<tr>
		<td><label for="Res_EMail"><strong>Email:</strong></label></td>
		<td><input type="email" id="Res_EMail" name="Res_EMail" readonly value="<?php echo $Res_EMail; ?>"></td>
		<td><label for="Res_Contact_No"><strong>Contact No.</strong></label></td>
		<td><input type="text" id="Res_Contact_No" name="Res_Contact_No"  readonly value="<?php echo $Res_Contact_No; ?>"></td>
	</tr>
<font face="Arial, sans-serif"><font size="2" style="font-size: 8pt"><i>(Person receiving treatment at papa Treatment Centre)</i>
	<tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
<font face="Arial, sans-serif"><font size="2" style="font-size: 12pt"></br>
&MediumSpace;  &MediumSpace;  do hereby: acknowledge that I have read, understood and consent to the terms as set out in clause 1 on page 2; acknowledge the terms</br>
&MediumSpace;  &MediumSpace;  as more fully set out in clause 2 on page 2 and 3 and irrevocably indemnify and hold harmless the Centre, it’s staff and shareholders as</br>
&MediumSpace;  &MediumSpace;  more fully set out in clause 3 on page 3. I further acknowledge that I have read and understood the rights and responsibilities as set out</br>
&MediumSpace;  &MediumSpace;  in clause 4.</br>
</font></a>
<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">
	<table>
	<tr>
		<td><label for="Consent"><strong>Consent:</strong></label></td>
		<td><textarea id="Consent" name="Consent" value="" readonly><?php echo $Consent; ?>
		</textarea></td>
	</tr>
	<tr>
		<td><label for="Acknowledgement"><strong>Acknowledgement:</strong></label></td>
		<td><textarea id="Acknowledgement" name="Acknowledgement" value="" readonly><?php echo $Acknowledgement; ?>
		</textarea></td>
	</tr>
	<tr>
		<td><label for="Indemnity"><strong>Indemnity:</strong></label></td>
		<td><textarea id="Indemnity" name="Indemnity" value="" readonly><?php echo $Indemnity; ?>
		</textarea></td>
	</tr>
</table>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
		<td><label for="Date_Sponsor_Activity"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Date_Sponsor_Activity" name="Date_Sponsor_Activity" required value="<?php echo $Date_Sponsor_Activity; ?>"></td>
		<td><label for="Place_Sponsor_Activity"><strong>At Place:</strong></label></td>
		<td><input type="text" id="Place_Sponsor_Activity" name="Place_Sponsor_Activity" required value="<?php echo $Place_Sponsor_Activity ?>"></td>
		<td><label for="Signature_Sponsor_Activity"><strong>Sponsor Signature:</strong></label></td>	
		<td>
			<a id="Signature_Sponsor_Activity" name="Signature_Sponsor_Activity" ><img src="<?php echo '/enquiry/' . $Signature_Sponsor_Activity; ?>" width="215" height="30" alt="">
<button class="sponsoractivitybtn" type="submit" id="sponsoractivity" name="sponsoractivity" >Sponsor Sign</button> </td></tr>

	<tr>
		<td><label for="Date_Resident_Activity"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Date_Resident_Activity" name="Date_Resident_Activity" required value="<?php echo $Date_Resident_Activity; ?>"></td>
		<td><label for="Place_Resident_Activity"><strong>At Place:</strong></label></td>
		<td><input type="text" id="Place_Resident_Activity" name="Place_Resident_Activity" required value="<?php echo $Place_Resident_Activity ?>"></td>
		<td><label for="Signature_Resident_Activity"><strong>Resident Signature:</strong></label></td>	
		<td>
			<a id="Signature_Resident_Activity" name="Signature_Resident_Activity" ><img src="<?php echo '/enquiry/' . $Signature_Resident_Activity; ?>" width="215" height="30" alt="">
<button class="residentactivitybtn" type="submit" id="residentactivity" name="residentactivity" >Resident Sign</button></td></tr>

	<tr>
		<td><label for="Date_Staff_Activity"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Signature_Clr_Date" name="Signature_Clr_Date" readonly value="<?php echo $EnqDate; ?>"></td>
		<td><label for="Place_Staff_Activity"><strong>At Place:</strong></label></td>
		<td><p> <strong>J.T.C.<br>Hoedspruit </strong></p></td>
		<td><label for="Signature_Staff_Activity"><strong>JTC Signature:</strong></label></td>	
		<td>
			<a id="Signature_Clr" name="Signature_Clr" readonly><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature_Clr; ?>" width="215" height="30" alt=""> </td>
			</tr>
</table></div></fieldset>


	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="activity.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>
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
(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Enquiry`.`ID`) as `ID_Res_ID`,
	`FirstName`, 
    `LastName`, 
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,

-- Medical File ---

	(select
		`ID_No`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `ID_No`,
	(select
		`Res_Contact_No`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Res_Contact_No`,
	(select
		`Res_EMail`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Res_EMail`,

-- Contact Information File ---

    (select
		`Cont2_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SName`,
    (select
		`Cont2_ID_No`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `S_ID_No`,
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

-- Code_of_Conduct File ---
(select
	`Consent`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Consent`,
(select
	`Acknowledgement`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Acknowledgement`,
(select
	`Indemnity`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Indemnity`,

-- Consent_Release File ---
(select
	`Signature_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Resident_Activity`,
(select
	`Date_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Resident_Activity`,
(select
	`Place_Resident_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Place_Resident_Activity`,
(select
	`Signature_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor_Activity`,
(select
	`Date_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Sponsor_Activity`,
(select
	`Place_Sponsor_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Place_Sponsor_Activity`,
(select
	`Signature_Staff_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Staff_Activity`,
(select
	`Date_Staff_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Date_Staff_Activity`,
(select
	`Place_Staff_Activity`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Place_Staff_Activity`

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
				<a href="activity.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="activityserver.php?del=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="delbtn" onclick="return confirm('This will delete the Data permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

