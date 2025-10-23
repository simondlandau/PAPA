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
//include('server.php');
		$operator=$_SESSION["id"];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$operator=$_GET['operator'];
		$update = true;
		$sql="SELECT 
	`ID`, 
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Enquiry`.`ID`) as `ID_Res_ID`,
	`FirstName`,
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
	ifnull(`Resident_Number`, (null)) as `Res_ID`,
	ifnull((select
				`Consent_1`
			from
				`papa`.`Consent_Release`
			where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`), 'Unspecified') as `Consent_1`,
	ifnull((select
				`Consent_2`
			from
				`papa`.`Consent_Release`
			where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`), 'Unspecified') as `Consent_2`,
	ifnull((select
				`Consent_3`
			from
				`papa`.`Consent_Release`
			where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`), 'Unspecified') as `Consent_3`,
	ifnull((select
				`Consent_4`
			from
				`papa`.`Consent_Release`
			where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`), 'Unspecified') as `Consent_4`,
	(select
		`Contact_1`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_1`,
	(select
		`Email_1`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Email_1`,
	(select
		`Contact_2`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_2`,
	(select
		`Email_2`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Email_2`,
	(select
		`Contact_3`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_3`,
	(select
		`Email_3`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Email_3`,
	(select
		`Contact_4`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_4`,
	(select
		`Email_4`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Email_4`,
    (select
		`YNU`
	from
		`YNU`
	where
		`YNU`.`ID` = 
		(select
			`Notes_ID`
		from
			`papa`.`Consent_Release`
		where
			`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Notes`,
 		(select
			`Notes_ID`
		from
			`papa`.`Consent_Release`
		where
			`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Notes_ID`,
		(select
			`Notes`
		from
			`papa`.`Consent_Release`
		where
			`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Notes_Desc`,
	(select
		`Sign_Date_Clr`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Sign_Date_Clr`,
	(select
		`Sign_Date_Res`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Sign_Date_Res`,
	IF((select
		`Signature_Res`
	from
		`papa`.`Consent_Release`
	where
		`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) is null
		or
	(select
		`Signature_Res`
	from
		`papa`.`Consent_Release`
	where
		`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) = '', 'Signatures/unsigned.png',
			(select
		`Signature_Res`
	from
		`papa`.`Consent_Release`
	where
		`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Res`
FROM `Enquiry`
where `ID` = $ID";
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$FirstName = $n['FirstName'];
			$AdmName = $n['AdmName'];
			$Res_ID = $n['Res_ID'];
			$Consent_1 = $n['Consent_1'];
			$Contact_1 = $n['Contact_1'];
			$Email_1 = $n['Email_1'];
			$Consent_2 = $n['Consent_2'];
			$Contact_2 = $n['Contact_2'];
			$Email_2 = $n['Email_2'];
			$Consent_3 = $n['Consent_3'];
			$Contact_3 = $n['Contact_3'];
			$Email_3 = $n['Email_3'];
			$Consent_4 = $n['Consent_4'];
			$Contact_4 = $n['Contact_4'];
			$Email_4 = $n['Email_4'];
			$Notes = $n['Notes'];
			$Notes_ID = $n['Notes_ID'];
			$Notes_Desc = $n['Notes_Desc'];
			$Sign_Date_Clr = $n['Sign_Date_Clr'];
			$Sign_Date_Res = $n['Sign_Date_Res'];
			$Signature_Res = $n['Signature_Res'];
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
			$Signature_Clr = $n['Signature'];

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
  #Notes_Desc{
    background-color:lightgrey;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Notes_Desc:focus {
    background-color:lightblue;
    color: blue;
    width:425px;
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
  background-color: lightblue;
  border: none;
  color: blue;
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
  <form class="form" method = "post" action="consentserver.php" class="container">
    <h1>Consent to Release  Information. </h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a><a class="buttonhead" href="" target="_self">
</a>    
        		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM03.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
    <font face="Comic Sans MS">
			<font size="4" style="font-size: 10pt">Admission Name:<b><?php echo " " . $AdmName; ?></b></font></a>

		<?php else: ?>
		<?php endif ?>

<container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
		<td><label for="Consent_1"><strong>Name:</strong></label></td>
		<td><input type="text" id="Consent_1" name="Consent_1" value="<?php echo $Consent_1; ?>"></td>
		<td><label for="Contact_1"><strong>Contact No.</strong></label></td>
		<td><input type="text" id="Contact_1" name="Contact_1" value="<?php echo $Contact_1; ?>"></td>
		<td><label for="Email_1"><strong>Email:</strong></label></td>
		<td><input type="email" id="Email_1" name="Email_1" value="<?php echo $Email_1; ?>"></td>
		</tr><tr>
		<td><label for="Consent_2"><strong>Name:</strong></label></td>
		<td><input type="text" id="Consent_2" name="Consent_2" value="<?php echo $Consent_2; ?>"></td>
		<td><label for="Contact_1"><strong>Contact No.</strong></label></td>
		<td><input type="text" id="Contact_2" name="Contact_2" value="<?php echo $Contact_2; ?>"></td>
		<td><label for="Email_2"><strong>Email:</strong></label></td>
		<td><input type="email" id="Email_2" name="Email_2" value="<?php echo $Email_2; ?>"></td>
		</tr><tr>
		<td><label for="Consent_3"><strong>Name:</strong></label></td>
		<td><input type="text" id="Consent_3" name="Consent_3" value="<?php echo $Consent_3; ?>"></td>
		<td><label for="Contact_3"><strong>Contact No.</strong></label></td>
		<td><input type="text" id="Contact_3" name="Contact_3" value="<?php echo $Contact_3; ?>"></td>
		<td><label for="Email_3"><strong>Email:</strong></label></td>
		<td><input type="email" id="Email_3" name="Email_3" value="<?php echo $Email_3; ?>"></td>
		</tr><tr>
		<td><label for="Consent_4"><strong>Name:</strong></label></td>
		<td><input type="text" id="Consent_4" name="Consent_4" value="<?php echo $Consent_4; ?>"></td>
		<td><label for="Contact_4"><strong>Contact No.</strong></label></td>
		<td><input type="text" id="Contact_4" name="Contact_4" value="<?php echo $Contact_4; ?>"></td>
		<td><label for="Email_4"><strong>Email:</strong></label></td>
		<td><input type="email" id="Email_4" name="Email_4" value="<?php echo $Email_4; ?>"></td>
</tr><tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
<td><label><strong>Extra Notes</strong></label><!-- </td>
               	<td> -->
<select id="Notes" name="Notes">
   <option value="2"><?php echo $Notes; ?></option>       
   <option value="1" <?php if($Notes_ID == '1'){echo("selected");}?>>Yes</option>
   <option value="3"<?php if($Notes_ID == '3'){echo("selected");}?>>No</option>
</select>

<div id="1">
		<textarea id="Notes_Desc" name="Notes_Desc" value=""><?php echo $Notes_Desc; ?></textarea></td>
</div>
<div id="3">
</div>
</td>
</tr><tr>
</table></div></fieldset>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
		<td><label for="Sign_Date_Clr"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Sign_Date_Clr" name="Sign_Date_Clr" required value="<?php echo $Sign_Date_Clr; ?>"></td>
		<td><label for="Signature_Clr"><strong>Counsellor Signature:</strong></label></td>	
		<td><a id="Signature_Clr" name="Signature_Clr" readonly><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature_Clr; ?>" width="200" height="30" alt=""></td>
</tr>
	<tr>
		<td><label for="Sign_Date_Res"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Sign_Date_Res" name="Sign_Date_Res" required value="<?php echo $Sign_Date_Res; ?>"></td>
 		<td><label for="Signature_Res"><strong>Resident Signature:</strong></label></td>	
<td><a id="Signature_Res" name="Signature_Res" ><img src="<?php echo '/enquiry/' . $Signature_Res; ?>" width="215" height="30" alt=""></td>			
<td>
<a class="editbtn" href="pad/consent_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self' >Get Signature</a>
			</td>

</tr><tr>
</table></div></fieldset>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
	<input type="hidden" name="Res_ID" value="<?php echo $Res_ID; ?>">
	<input type="hidden" name="Signature_Clr" value="<?php echo $Signature_Clr; ?>">
	<input type="hidden" name="firstname" value="<?php echo $FirstName; ?>">
	<input type="hidden" name="operator" value="<?php echo $operator; ?>">
<!--		<?php if ($update == true): ?> -->
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="consent_release.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>
		<?php else: ?>
<!--			<button class="btn" type="submit" id="save" name="save" >Save</button>-->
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
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
	ifnull((select
				`Consent_1`
			from
				`papa`.`Consent_Release`
			where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`), 'Unspecified') as `Consent_1`,
	ifnull((select
				`Consent_2`
			from
				`papa`.`Consent_Release`
			where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`), 'Unspecified') as `Consent_2`,
	ifnull((select
				`Consent_3`
			from
				`papa`.`Consent_Release`
			where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`), 'Unspecified') as `Consent_3`,
	ifnull((select
				`Consent_4`
			from
				`papa`.`Consent_Release`
			where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`), 'Unspecified') as `Consent_4`,
	(select
		`Contact_1`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_1`,
	(select
		`Email_1`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Email_1`,
	(select
		`Contact_2`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_2`,
	(select
		`Email_2`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Email_2`,
	(select
		`Contact_3`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_3`,
	(select
		`Email_3`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Email_3`,
	(select
		`Contact_4`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Contact_4`,
	(select
		`Email_4`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Email_4`,
	(select
		`Sign_Date_Clr`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Sign_Date_Clr`,
	(select
		`Signature_Clr`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Clr`,
	(select
		`Sign_Date_Res`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Sign_Date_Res`,
	(select
		`Signature_Res`
	from
		`papa`.`Consent_Release`
	where
				`papa`.`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Res`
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
				<a href="consent_release.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="consentserver.php?del=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="delbtn" onclick="return confirm('This will delete the Data permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  <script>
  $(document).ready(function() {
  $.viewMap = {
    '0' : $([]),
    '1' : $('#1'),
    '3' : $('#3')
  };
  $('#Notes').change(function() {
    // hide all
    $.each($.viewMap, function() { $(this).hide(); });
    // show current
    $.viewMap[$(this).val()].show();
  }).change();
});
</script>
  </div>
 </body>

