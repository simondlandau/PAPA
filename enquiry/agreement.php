<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
	include('../papa/database.php');
?>
<?php 
include('../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$thisname=$_SESSION["username"];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$update = true;
		$sql="SELECT 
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
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
	(select
		`ID_No`
	from
		`Medical`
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

	if((select
		`Signature_Resident_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) = ''
	or
	(select
		`Signature_Resident_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) is null, 'Signatures/unsigned.png',
	(select
		`Signature_Resident_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Resident_Agree`,
	(select
		`Signature_Resident_Agree_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Resident_Agree_Date`,
	(select
		`Signature_Resident_Agree_Place`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Resident_Agree_Place`,

	if((select
		`Signature_Sponsor_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) = ''
	or
	(select
		`Signature_Sponsor_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) is null, 'Signatures/unsigned.png',
	(select
		`Signature_Sponsor_Agree`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Sponsor_Agree`,
	(select
		`Signature_Sponsor_Agree_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor_Agree_Date`,
	(select
		`Signature_Sponsor_Agree_Place`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor_Agree_Place`,
	(select
		`Signature_Clr_Agree_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Clr_Agree_Date`,
	(select
		`Signature_Clr_Agree_Place`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Clr_Agree_Place`,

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
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Over_18`
					from
					`papa`.`Medical`
					where
					`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Over_18`,
	(select
		`Over_18`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Over_18_ID`
FROM `Enquiry`
where `ID` = $ID;";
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
			$SNumber = $n['SNumber'];
			$Signature_Resident_Agree = $n['Signature_Resident_Agree'];
			$Signature_Resident_Agree_Date = $n['Signature_Resident_Agree_Date'];
			$Signature_Resident_Agree_Place = $n['Signature_Resident_Agree_Place'];
			$Signature_Sponsor_Agree = $n['Signature_Sponsor_Agree'];
			$Signature_Sponsor_Agree_Date = $n['Signature_Sponsor_Agree_Date'];
			$Signature_Sponsor_Agree_Place = $n['Signature_Sponsor_Agree_Place'];
			$Signature_Clr_Agree_Date = $n['Signature_Clr_Agree_Date'];
			$Signature_Clr_Agree_Place = $n['Signature_Clr_Agree_Place'];
			$Over_18 = $n['Over_18'];
			$Over_18_ID = $n['Over_18_ID'];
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
}(" - Consent to Release Information, Add & Amend - "));
</script>
	<script src="js/jquery.min.js"></script>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Admission Agreement - "));
</script>
	<script src="js/jquery.min.js"></script>
<script>
		$(function() {
			
		$("#Signature_Clr_Agree_Name").change(function() {
			  $("#Signature_Clr_Agree").load("getclragreesig.php?clragree=" + $("#Signature_Clr_Agree_Name").val());
			});
			
});
</script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="agreementserver.php" class="container">
    <h1>Admission Agreement. </h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
    
        		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM05.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
    <font face="Comic Sans MS">
			<font size="4" style="font-size: 10pt">Admission Name:<b><?php echo " " . $AdmName . ". "; ?></b>File Number:<b><?php echo " " . $ID_Res_ID . ". "; ?></b></font></a>
		<?php else: ?>
		<?php endif ?>

<container>

     <fieldset>
	<div class="input-group">
   <font face="Comic Sans MS">
			<font size="4" style="font-size: 12pt"><b><u>Sponsor Agreement:</b></u></font></a>
	<table>
	<tr>
		<td><label for="SName"><strong>Name:</strong></label></td>
		<td><input type="text" id="SName" name="SName" required value="<?php echo $SName; ?>"></td>
		<td><label for="S_ID_No"><strong>ID Number:</strong></label></td>
		<td><input type="text" id="S_ID_No" name="S_ID_No"  value="<?php echo $S_ID_No; ?>"></td>
	</tr>
	<tr>
		<td><label for="SEmail"><strong>Email:</strong></label></td>
		<td><input type="email" id="SEmail" name="SEmail" value="<?php echo $SEmail; ?>"></td>
		<td><label for="SMobile"><strong>Cell:</strong></label></td>
		<td><input type="text" id="SMobile" name="SMobile"  value="<?php echo $SMobile; ?>"></td>
		<td><label for="SNumber"><strong>Other No.</strong></label></td>
		<td><input type="text" id="SNumber" name="SNumber" value="<?php echo $SNumber; ?>"></td>
	</tr>
	<tr>
		<td><label for="Signature_Sponsor_Agree_Date"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Signature_Sponsor_Agree_Date" name="Signature_Sponsor_Agree_Date" required value="<?php echo $Signature_Sponsor_Agree_Date; ?>"></td>
		<td><label for="Signature_Sponsor_Agree_Place"><strong>At Place:</strong></label></td>
		<td><input type="text" id="Signature_Sponsor_Agree_Place" name="Signature_Sponsor_Agree_Place" required value="<?php echo $Signature_Sponsor_Agree_Place; ?>"></td>
		<td><label for="Signature_Sponsor_Agree"><strong>Sponsor Signature:</strong></label></td>	
<td><a id="Signature_Sponsor_Agree" name="Signature_Sponsor_Agree" ><img src="<?php echo '/enquiry/' . $Signature_Sponsor_Agree; ?>" width="215" height="30" alt=""></td><td>
<a class="btn btn-info btn-xs" href="pad/admission_Sponsor_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self'>Sign</a></td></tr><tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
   <font face="Comic Sans MS">
			<font size="4" style="font-size: 12pt"><b><u>Resident Agreement:</b></u></font></a>
	<table>
	<tr>
		<td><label for="FirstName"><strong>First Name:</strong></label></td>
		<td><input type="text" id="FirstName" name="FirstName" required value="<?php echo $FirstName; ?>"></td>
		<td><label for="LastName"><strong>Last Name:</strong></label></td>
		<td><input type="text" id="LastName" name="LastName" required value="<?php echo $LastName; ?>"></td>
		<td><label for="ID_No"><strong>ID Number:</strong></label></td>
		<td><input type="text" id="ID_No" name="ID_No" value="<?php echo $ID_No; ?>"></td>
	</tr>
	<tr>
		<td><label for="Res_EMail"><strong>Email:</strong></label></td>
		<td><input type="email" id="Res_EMail" name="Res_EMail" value="<?php echo $Res_EMail; ?>"></td>
		<td><label for="Res_Contact_No"><strong>Contact No.</strong></label></td>
		<td><input type="text" id="Res_Contact_No" name="Res_Contact_No"  value="<?php echo $Res_Contact_No; ?>"></td>
	</tr>
	<tr>
		<td><label for="Signature_Resident_Agree_Date"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Signature_Resident_Agree_Date" name="Signature_Resident_Agree_Date" required value="<?php echo $Signature_Resident_Agree_Date; ?>"></td>
		<td><label for="Signature_Resident_Agree_Place"><strong>At Place:</strong></label></td>
		<td><input type="text" id="Signature_Resident_Agree_Place" name="Signature_Resident_Agree_Place" required value="<?php echo $Signature_Resident_Agree_Place; ?>"></td>
		<td><label for="Signature_Resident_Agree"><strong>Resident Signature:</strong></label></td>	
<td><a id="Signature_Resident_Agree" name="Signature_Resident_Agree" ><img src="<?php echo '/enquiry/' . $Signature_Resident_Agree; ?>" width="215" height="30" alt=""></td><td>
<a class="btn btn-info btn-xs" href="pad/admission_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self'>Sign</a></td></tr><tr>

             	<td><select id="Over_18" name="Over_18" >
                      <option value="<?php echo $Over_18_ID; ?>" ><?php echo $Over_18; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` = 1 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
			<td>  <label for="Over_18"><font face="Arial, sans-serif"><font size="2" style="font-size: 11pt">Please confirm you are Over 18 Years of Age. </label></td></tr>


</table></div></fieldset>
     <fieldset>
	<div class="input-group">
   <font face="Comic Sans MS">
			<font size="4" style="font-size: 12pt"><b><u>JTC Authority:</b></u></font></a>
	<table>
	<tr>
		<td><label for="Signature_Clr_Agree_Date"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Signature_Clr_Date" name="Signature_Clr_Date" readonly value="<?php echo $EnqDate; ?>"></td>
		<td><label for="Signature_Clr_Agree_Place"><strong>At Place:</strong></label></td>
		<td><p> <strong>papa Treatment Centre<br>Hoedspruit </strong></p></td>
		<td><label for="Signature_Clr_Agree_Name"><strong>JTC Signature:</strong></label></td>	
		<td><a id="Signature_Clr_Agree" name="Signature_Clr_Agree" readonly><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature; ?>" width="215" height="30" alt=""></td>
		</tr>
</table></div></fieldset>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="agreement.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>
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

-- Medical File ---

	(select
		`ID_No`
	from
		`Medical`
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

	(case when
		(exists
			(select `signature`
            from `signatures`
            where `signatures`.`Enq_ID` = `Enquiry`.`ID` and `is_res_sig` = 1) = 1)
		then
			(select `signature`
            from `signatures`
            where `signatures`.`Enq_ID` = `Enquiry`.`ID` and `is_res_sig` = 1)
		else
			'Signatures/unsigned.png'
		end) as `Signature_Resident_Agree`,
	(select
		`Signature_Resident_Agree_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Resident_Agree_Date`,
	(select
		`Signature_Resident_Agree_Place`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Resident_Agree_Place`,

	(case when
		(exists
			(select `signature`
            from `signatures`
            where `signatures`.`Enq_ID` = `Enquiry`.`ID` and `is_res_sig` = 2) = 1)
		then
			(select `signature`
            from `signatures`
            where `signatures`.`Enq_ID` = `Enquiry`.`ID` and `is_res_sig` = 2)
		else
			'Signatures/unsigned.png'
		end) as `Signature_Sponsor_Agree`,
	(select
		`Signature_Sponsor_Agree_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor_Agree_Date`,
	(select
		`Signature_Sponsor_Agree_Place`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Sponsor_Agree_Place`,
	(select
		`Signature_Clr_Agree`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Clr_Agree`,
	(select
		`Signature_Clr_Agree_Date`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Clr_Agree_Date`,
	(select
		`Signature_Clr_Agree_Place`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Clr_Agree_Place`,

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
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Over_18`
					from
					`papa`.`Medical`
					where
					`Medical`.`Enq_ID` = `Enquiry`.`ID`)) as `Over_18`,
	(select
		`Over_18`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Over_18_ID`
FROM `Enquiry`
order by ID desc;"); ?>

<table>
	<thead>
		<tr>
			<th>Name</th>
			<th>File Number & Status</th>
			<th>Edit</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['AdmName']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td>
				<a href="agreement.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="editbtn" >Edit</a>
			</td>
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

