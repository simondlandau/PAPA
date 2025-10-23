<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php 
include('/var/www/html/papa/mysqli_connect.php');
$operator=$_SESSION["id"];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$operator=$_GET['operator'];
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
	`FirstName`, 
    `LastName`, 
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,

-- Code_of_Conduct File ---
(select
	`Routine`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Routine`,
(select
	`Behaviour`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Behaviour`,
(select
	`Hygiene`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Hygiene`,
(select
	`Meals`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as  `Meals`,
(select
	`Contravention`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as  `Contravention`,

-- Consent_Release File ---

	IF((select
		`Signature_Resident_CoC`
	from
		`papa`.`Consent_Release`
	where
		`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) IS NULL 
        or 
        (select
		`Signature_Resident_CoC`
	from
		`papa`.`Consent_Release`
	where
		`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) = '', 'Signatures/unsigned.png', (select
		`Signature_Resident_CoC`
	from
		`papa`.`Consent_Release`
	where
		`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Resident_CoC`,
	IF((select
		`Signature_Staff_CoC`
	from
		`papa`.`Consent_Release`
	where
		`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) IS NULL 
        or 
        (select
		`Signature_Staff_CoC`
	from
		`papa`.`Consent_Release`
	where
		`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) = '', 'Signatures/unsigned.png', (select
		`Signature_Staff_CoC`
	from
		`papa`.`Consent_Release`
	where
		`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`)) as `Signature_Staff_CoC`,

(select
	`Signature_Date_CoC`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Date_CoC`

FROM `Enquiry`
where ID = $ID";
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$AdmName = $n['AdmName'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$Routine = $n['Routine'];
			$Behaviour = $n['Behaviour'];
			$Hygiene = $n['Hygiene'];
			$Meals = $n['Meals'];
			$Contravention = $n['Contravention'];
			$Signature_Resident_CoC = $n['Signature_Resident_CoC'];
			$Signature_Staff_CoC = $n['Signature_Staff_CoC'];
			$Signature_Date_CoC = $n['Signature_Date_CoC'];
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
  #Routine {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:300px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Routine:focus {
    background-color:lightgrey;
    width:1050px;
    height:625px;
    font-size:12px;
}
  #Behaviour {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:300px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Behaviour:focus {
    background-color:lightgrey;
    width:1050px;
    height:625px;
    font-size:12px;
}
  #Hygiene {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:300px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Hygiene:focus {
    background-color:lightgrey;
    width:1050px;
    height:165px;
    font-size:12px;
}
  #Meals {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:300px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Meals:focus {
    background-color:lightgrey;
    width:1050px;
    height:350px;
    font-size:12px;
}
  #Contravention {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:300px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Contravention:focus {
    background-color:salmon;
    color:yellow;
    width:1025px;
    height:70px;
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
}(" - Code of Conduct - "));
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
  <form class="form" method = "post" action="codeofconductserver.php" class="container">
    <h1>Code of Conduct </h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
    
        		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM09.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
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
		<td><label for="Routine"><strong>Routine & Duties:</strong></label></td>
		<td><textarea id="Routine" name="Routine" value="" readonly><?php echo $Routine; ?>
		</textarea></td>
	</tr>
	<tr>
		<td><label for="Behaviour"><strong>Behaviour:</strong></label></td>
		<td><textarea id="Behaviour" name="Behaviour" value="" readonly><?php echo $Behaviour; ?>
		</textarea></td>
	</tr>
	<tr>
		<td><label for="Hygiene"><strong>Personal Hygiene:</strong></label></td>
		<td><textarea id="Hygiene" name="Hygiene" value="" readonly><?php echo $Hygiene; ?>
		</textarea></td>
	</tr>
	<tr>
		<td><label for="Meals"><strong>Meals:</strong></label></td>
		<td><textarea id="Meals" name="Meals" value="" readonly><?php echo $Meals; ?>
		</textarea></td>
	</tr>
	<tr>
		<td><label for="Contravention"><strong>Contravention of Code of Conduct:</strong></label></td>
		<td><textarea id="Contravention" name="Contravention" value="" readonly><?php echo $Contravention; ?>
		</textarea></td>
	</tr>
</table></div></fieldset>
   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
	<tr>
		<td><label for="Signature_Date_CoC"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Signature_Date_CoC" name="Signature_Date_CoC" required value="<?php echo $Signature_Date_CoC; ?>"></td>
		</tr><tr>
		<td><label for="Signature_Resident_CoC"><strong>Resident Signature:</strong></label></td>	
		<td>
<td>
<input type="image" id="Signature_Resident_CoC" name="Signature_Resident_CoC"src="<?php echo $Signature_Resident_CoC ?>" alt="Submit" width="215" height="30">
 </td><td>
<a class="btn btn-info btn-xs" href="pad/coc_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self'>Sign</a></td>
		</tr><tr>
		<td><label for="Signature_Staff_CoC"><strong>Staff Signature:</strong></label></td>	
<td></td><td>
<input type="image" id="Signature_Staff_CoC" name="Signature_Staff_CoC"src="<?php echo $Signature_Staff_CoC ?>" alt="Submit" width="215" height="30" value="<?php echo $Signature_Staff_CoC ?>"><td>
<a class="btn btn-info btn-xs" href="pad/coc_Staff_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self'>Sign</a></td>
 </td>
</table></div></fieldset>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
	<input type="hidden" name="operator" value="<?php echo $operator; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="Code_of_Conduct.php?operator=<?php echo $operator; ?>" target="_self">Reset</a>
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
	`FirstName`, 
    `LastName`, 
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,

-- Code_of_Conduct File ---
(select
	`Routine`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Routine`,
(select
	`Behaviour`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Behaviour`,
(select
	`Hygiene`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as `Hygiene`,
(select
	`Meals`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as  `Meals`,
(select
	`Contravention`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1) as  `Contravention`,

-- Consent_Release File ---
(select
	`Signature_Resident_CoC`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Resident_CoC`,
(select
	`Signature_Staff_CoC`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Staff_CoC`,
(select
	`Signature_Date_CoC`
from
	`Consent_Release`
where
	`Consent_Release`.`Enq_ID` = `Enquiry`.`ID`) as `Signature_Date_CoC`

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
				<a href="Code_of_Conduct.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="codeofconductserver.php?del=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="delbtn" onclick="return confirm('This will delete the Data permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

