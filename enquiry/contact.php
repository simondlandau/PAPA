<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php 
include('../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$operator=$_GET['operator'];
		$update = true;
		$sql="SELECT 
	`ID` as `CI_ID`,
	`Enq_ID` as `ID`, 
(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Contact_Information`.`Enq_ID`) as `ID_Res_ID`,
-- Auto Update from Enquiry
    ifnull(`Cont1_Name`, 'None Filed') as `CallName`,  -- Contact Name
    ifnull(`Cont1_MNumber`, 'None Filed') as `ContNumber`, -- Contact Number
    ifnull(`Cont1_LLNumber`, 'None Filed') as `Cont1_LLNumber`, -- Home Number
    `Cont1_EMail`, -- Contact Email
    ifnull(`Cont2_Name`, 'None Filed') as `SName`, -- Sponsor Name
    ifnull(`Cont2_Relation`, 'None Filed') as `Cont2_Relation`, -- Sponsor Relation
	(select
		`FirstName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Contact_Information`.`Enq_ID`) as `FirstName`,
	(select
		`LastName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Contact_Information`.`Enq_ID`) as `LastName`,
	concat((select
		`FirstName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Contact_Information`.`Enq_ID`), ' ',
        (select
		`LastName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Contact_Information`.`Enq_ID`)) as `AdmName`,
    -- Start Contact Information Available Selections
    ifnull(`Cont1_Relation`, 'None Filed') as `Cont1_Relation`, -- Caller/Contact 1 Relation
    ifnull(`Cont1_WNumber`, 'None Filed') as `Cont1_WNumber`, -- Caller/Contact 1 Work No
    ifnull(`Address_Res1`, 'No Residential Address on File') as `Address_Res1`, -- Residential Address 1
    ifnull(`Address_Post1`, 'No Postal Address on File') as `Address_Post1`, -- Postal Address 1
	if(`Cont1_Consent` = '' or `Cont1_Consent` is null,
		'Signatures/unsigned.png',
		`Cont1_Consent`) as `Cont1_Consent`,
    ifnull(`Cont2_MNumber`, 'None Filed') as `Cont2_MNumber`, -- Sponsor Mobile
    ifnull(`Cont2_WNumber`, 'None Filed') as `Cont2_WNumber`, -- Sponsor Work No
    ifnull(`Cont2_LLNumber`, 'None Filed') as `Cont2_LLNumber`, -- Sponsor LL No
    `Cont2_EMail`, -- Sponsor Email
    ifnull(`Address_Res2`, 'No Residential Address on File') as `Address_Res2`, -- Residential Address 2
    ifnull(`Address_Post2`, 'No Postal Address on File') as `Address_Post2`, -- Postal Address 2
	if((select
		`Signature_Sponsor_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Contact_Information`.`Enq_ID`) = ''
	or
	(select
		`Signature_Sponsor_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` =  `Contact_Information`.`Enq_ID`) is null, 'Signatures/unsigned.png',
	(select
		`Signature_Sponsor_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` =  `Contact_Information`.`Enq_ID`)) as `Cont2_Consent`,
    ifnull(`Cont3_Name`, 'None Filed') as `Cont3_Name`, -- Contact 3 Name
    ifnull(`Cont3_Relation`, 'None Filed') as `Cont3_Relation`, -- Contact 3 Relation
    ifnull(`Cont3_LLNumber`, 'None Filed') as `Cont3_LLNumber`, -- Contact 3 LL
    ifnull(`Cont3_WNumber`, 'None Filed') as `Cont3_WNumber`, -- Contact 3 Work No
    ifnull(`Cont3_MNumber`, 'None Filed') as `Cont3_MNumber`, -- Contact 3 Mobile
    `Cont3_EMail`, -- Contact 3 Email
    ifnull(`Address_Res3`, 'No Residential Address on File') as `Address_Res3`, -- Residential Address 3
    ifnull(`Address_Post3`, 'No Postal Address on File') as `Address_Post3`, -- Postal Address 3
		if(`Cont3_Consent` = '' or `Cont3_Consent` is null,
		'Signatures/unsigned.png',
		`Cont3_Consent`) as `Cont3_Consent`

FROM `Contact_Information`
where `Enq_ID` = $ID;";
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$CI_ID = $n['CI_ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$CallName = $n['CallName'];
			$ContNumber = $n['ContNumber'];
			$Cont1_LLNumber = $n['Cont1_LLNumber'];
			$Cont1_EMail = $n['Cont1_EMail'];
			$Address_Res1 = $n['Address_Res1'];
			$Address_Post1 = $n['Address_Post1'];
			$SName = $n['SName'];
			$Cont2_Relation = $n['Cont2_Relation'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$AdmName = $n['AdmName'];
			$Cont1_Relation = $n['Cont1_Relation'];
			$Cont1_WNumber = $n['Cont1_WNumber'];
			$Cont1_Consent = $n['Cont1_Consent'];
			$Cont2_MNumber = $n['Cont2_MNumber'];
			$Cont2_WNumber = $n['Cont2_WNumber'];
			$Cont2_LLNumber = $n['Cont2_LLNumber'];
			$Cont2_EMail = $n['Cont2_EMail'];
			$Address_Res2 = $n['Address_Res2'];
			$Address_Post2 = $n['Address_Post2'];
			$Cont2_Consent = $n['Cont2_Consent'];
			$Cont3_Name = $n['Cont3_Name'];
			$Cont3_Relation = $n['Cont3_Relation'];
			$Cont3_LLNumber = $n['Cont3_LLNumber'];
			$Cont3_MNumber = $n['Cont3_MNumber'];
			$Cont3_WNumber = $n['Cont3_WNumber'];
			$Cont3_EMail = $n['Cont3_EMail'];
			$Address_Res3 = $n['Address_Res3'];
			$Address_Post3 = $n['Address_Post3'];
			$Cont3_Consent = $n['Cont3_Consent'];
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
}(" - Contact Information, Add & Amend - "));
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
  <form class="form" method = "post" action="contactserver.php" class="container">
    <h1>Contact Information. </h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a><a class="buttonhead" href="" target="_self"><font face="Comic Sans MS">
			<font size="4" style="font-size: 10pt">Admission Name:<b><?php echo " " . $AdmName; ?></b></a>
			    		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM02.php?edit=<?php echo $ID; ?>" target="_self">View Form</font></a>
		<?php else: ?>
		<?php endif ?>


<container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
		<td><label for="CallName"><strong>Name:</strong></label></td>
		<td><input type="text" id="CallName" name="CallName" value="<?php echo $CallName; ?>"></td>
		<td><label for="Cont1_Relation"><strong>Relation:</strong></label></td>
		<td><input type="text" id="Cont1_Relation" name="Cont1_Relation" value="<?php echo $Cont1_Relation; ?>"></td>
		<td><label for="ContNumber"><strong>Contact Number:</strong></label></td>
		<td><input type="text" id="ContNumber" name="ContNumber" value="<?php echo $ContNumber; ?>"></td>
		<td><p class="heading1" id="heading1" name="heading1"><font face="Comic Sans MS"> Caller </class></td>
		</tr><tr>
		<td><label for="Cont1_LLNumber"><strong>Home Number:</strong></label></td>
		<td><input type="text" id="Cont1_LLNumber" name="Cont1_LLNumber" value="<?php echo $Cont1_LLNumber; ?>"></td>
		<td><label for="Cont1_WNumber"><strong>Work Number:</strong></label></td>
		<td><input type="text" id="Cont1_WNumber" name="Cont1_WNumber" value="<?php echo $Cont1_WNumber; ?>"></td>
		<td><label for="Cont1_EMail"><strong>Email:</strong></label></td>
		<td><input type="email" id="Cont1_EMail" name="Cont1_EMail" value="<?php echo $Cont1_EMail; ?>"></td>
		</tr><tr>
		<td><label for="Address_Res1"><strong>Res. Address:</strong></label></td>
		<td><textarea id="Address_Res1" name="Address_Res1" value=""><?php echo $Address_Res1; ?>
		</textarea></td>
		<td><label for="Address_Post1"><strong>Postal Address:</strong></label></td>
		<td><textarea id="Address_Post1" name="Address_Post1" value=""><?php echo $Address_Post1; ?>
		</textarea></td>
		<td><label for="Cont1_Consent"><strong>Signature:</strong></label><a id="Cont1_Consent" name="Cont1_Consent" ><img src="<?php echo '/enquiry/' . $Cont1_Consent; ?>" width="215" height="30" alt=""></td><td>
<a class="btn btn-info btn-xs" href="pad/cont1_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self'>Sign</a></td></tr><tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
		<td><label for="SName"><strong>Name:</strong></label></td>
		<td><input type="text" id="SName" name="SName" value="<?php echo $SName; ?>"></td>
		<td><label for="Cont2_Relation"><strong>Relation:</strong></label></td>
		<td><input type="text" id="Cont2_Relation" name="Cont2_Relation" value="<?php echo $Cont2_Relation; ?>"></td>
		<td><label for="Cont2_MNumber"><strong>Contact Number:</strong></label></td>
		<td><input type="text" id="Cont2_MNumber" name="Cont2_MNumber" value="<?php echo $Cont2_MNumber; ?>"></td>
		<td><p class="heading2" id="heading2" name="heading2"><font face="Comic Sans MS"> Sponsor </class></td>
		</tr><tr>
		<td><label for="Cont2_LLNumber"><strong>Home Number:</strong></label></td>
		<td><input type="text" id="Cont2_LLNumber" name="Cont2_LLNumber" value="<?php echo $Cont2_LLNumber; ?>"></td>
		<td><label for="Cont2_WNumber"><strong>Work Number:</strong></label></td>
		<td><input type="text" id="Cont2_WNumber" name="Cont2_WNumber" value="<?php echo $Cont2_WNumber; ?>"></td>
		<td><label for="Cont2_EMail"><strong>Email:</strong></label></td>
		<td><input type="email" id="Cont2_EMail" name="Cont2_EMail" value="<?php echo $Cont2_EMail; ?>"></td>
		</tr><tr>
		<td><label for="Address_Res2"><strong>Res. Address:</strong></label></td>
		<td><textarea id="Address_Res2" name="Address_Res2" value=""><?php echo $Address_Res2; ?>
		</textarea></td>
		<td><label for="Address_Post2"><strong>Postal Address:</strong></label></td>
		<td><textarea id="Address_Post2" name="Address_Post2" value=""><?php echo $Address_Post2; ?>
		</textarea></td>
		<td><label for="Cont2_Consent"><strong>Signature:</strong></label><a id="Cont2_Consent" name="Cont2_Consent" ><img src="<?php echo '/enquiry/' . $Cont2_Consent; ?>" width="215" height="30" alt=""></td><td>
<a class="btn btn-info btn-xs" href="pad/cont2_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self'>Sign</a></td></tr><tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">

	<table>
	<tr>
		<td><label for="Cont3_Name"><strong>Name:</strong></label></td>
		<td><input type="text" id="Cont3_Name" name="Cont3_Name" value="<?php echo $Cont3_Name; ?>"></td>
		<td><label for="Cont3_Relation"><strong>Relation:</strong></label></td>
		<td><input type="text" id="Cont3_Relation" name="Cont3_Relation" value="<?php echo $Cont3_Relation; ?>"></td>
		<td><label for="Cont3_MNumber"><strong>Contact Number:</strong></label></td>
		<td><input type="text" id="Cont3_MNumber" name="Cont3_MNumber" value="<?php echo $Cont3_MNumber; ?>"></td>
		<td><p class="heading3" id="heading3" name="heading3"><font face="Comic Sans MS"> Contact Three </class></td>
		</tr><tr>
		<td><label for="Cont3_LLNumber"><strong>Home Number:</strong></label></td>
		<td><input type="text" id="Cont3_LLNumber" name="Cont3_LLNumber" value="<?php echo $Cont3_LLNumber; ?>"></td>
		<td><label for="Cont3_WNumber"><strong>Work Number:</strong></label></td>
		<td><input type="text" id="Cont3_WNumber" name="Cont3_WNumber" value="<?php echo $Cont3_WNumber; ?>"></td>
		<td><label for="Cont3_EMail"><strong>Email:</strong></label></td>
		<td><input type="email" id="Cont3_EMail" name="Cont3_EMail" value="<?php echo $Cont3_EMail; ?>"></td>
		</tr><tr>
		<td><label for="Address_Res3"><strong>Res. Address:</strong></label></td>
		<td><textarea id="Address_Res3" name="Address_Res3" value=""><?php echo $Address_Res3; ?>
		</textarea></td>
		<td><label for="Address_Post3"><strong>Postal Address:</strong></label></td>
		<td><textarea id="Address_Post3" name="Address_Post3" value=""><?php echo $Address_Post3; ?>
		</textarea></td>
		<td><label for="Cont3_Consent"><strong>Signature:</strong></label><a id="Cont3_Consent" name="Cont3_Consent" ><img src="<?php echo '/enquiry/' . $Cont3_Consent; ?>" width="215" height="30" alt=""></td><td>
<a class="btn btn-info btn-xs" href="pad/cont3_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self'>Sign</a></td>
</tr></table></div></fieldset>

	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
	<input type="hidden" name="Clr_Signature" value="<?php echo $Cont1_Consent; ?>">
	<input type="hidden" name="operator" value="<?php echo $operator; ?>">
	<input type="hidden" name="CI_ID" value="<?php echo $CI_ID; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="contact.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>
		<?php else: ?>
<!--			<button class="btn" type="submit" id="save" name="save" >Save</button> -->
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
	`ID` as `CI_ID`,
	`Enq_ID` as `ID`, 
(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Contact_Information`.`Enq_ID`) as `ID_Res_ID`,
-- Auto Update from Enquiry
    ifnull(`Cont1_Name`, 'None Filed') as `CallName`,  -- Contact Name
    ifnull(`Cont1_MNumber`, 'None Filed') as `ContNumber`, -- Contact Number
    ifnull(`Cont1_LLNumber`, 'None Filed') as `Cont1_LLNumber`, -- Home Number
    `Cont1_EMail`, -- Contact Email
    ifnull(`Cont2_Name`, 'None Filed') as `SName`, -- Sponsor Name
    ifnull(`Cont2_Relation`, 'None Filed') as `Cont2_Relation`, -- Sponsor Relation
	(select
		`FirstName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Contact_Information`.`Enq_ID`) as `FirstName`,
	(select
		`LastName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Contact_Information`.`Enq_ID`) as `LastName`,
	concat((select
		`FirstName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Contact_Information`.`Enq_ID`), ' ',
        (select
		`LastName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Contact_Information`.`Enq_ID`)) as `AdmName`,
    -- Start Contact Information Available Selections
    ifnull(`Cont1_Relation`, 'None Filed') as `Cont1_Relation`, -- Caller/Contact 1 Relation
    ifnull(`Cont1_WNumber`, 'None Filed') as `Cont1_WNumber`, -- Caller/Contact 1 Work No
    ifnull(`Address_Res1`, 'No Residential Address on File') as `Address_Res1`, -- Residential Address 1
    ifnull(`Address_Post1`, 'No Postal Address on File') as `Address_Post1`, -- Postal Address 1
    ifnull(`Cont2_MNumber`, 'None Filed') as `Cont2_MNumber`, -- Sponsor Mobile
    ifnull(`Cont2_WNumber`, 'None Filed') as `Cont2_WNumber`, -- Sponsor Work No
    ifnull(`Cont2_LLNumber`, 'None Filed') as `Cont2_LLNumber`, -- Sponsor LL No
    `Cont2_EMail`, -- Sponsor Email
    ifnull(`Address_Res2`, 'No Residential Address on File') as `Address_Res2`, -- Residential Address 2
    ifnull(`Address_Post2`, 'No Postal Address on File') as `Address_Post2`, -- Postal Address 2
    ifnull(`Cont3_Name`, 'None Filed') as `Cont3_Name`, -- Contact 3 Name
    ifnull(`Cont3_Relation`, 'None Filed') as `Cont3_Relation`, -- Contact 3 Relation
    ifnull(`Cont3_LLNumber`, 'None Filed') as `Cont3_LLNumber`, -- Contact 3 LL
    ifnull(`Cont3_WNumber`, 'None Filed') as `Cont3_WNumber`, -- Contact 3 Work No
    ifnull(`Cont3_MNumber`, 'None Filed') as `Cont3_MNumber`, -- Contact 3 Mobile
    `Cont3_EMail`, -- Contact 3 Email
    ifnull(`Address_Res3`, 'No Residential Address on File') as `Address_Res3`, -- Residential Address 3
    ifnull(`Address_Post3`, 'No Postal Address on File') as `Address_Post3`, -- Postal Address 3
	ifnull(`Cont3_Consent`, 'Unsigned') as `Cont3_Consent` -- Consent for Contact 3
    
FROM `Contact_Information` where not isnull(`Enq_ID`)
order by ID desc"); ?>

<table>
	<thead>
		<tr>
			<th>Name</th>
			<th>Caller</th>
			<th>Contact No, email</th>
			<th>Sponsor</th>
			<th colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['AdmName']; ?></td>
			<td><?php echo $row['CallName']; ?></td>
			<td><?php echo $row['ContNumber'] . ", " . $row['Cont1_EMail']; ?></td>
			<td><?php echo $row['SName']; ?></td>
			<td>
				<a href="contact.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="contactserver.php?del=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="delbtn" onclick="return confirm('This will delete the Data permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

