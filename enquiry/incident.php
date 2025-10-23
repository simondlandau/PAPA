<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('mysqli_connect.php');
$operator=$_SESSION["id"];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$update = true;
		$sql="SELECT 
		`ID`,
		`Enq_ID`,
		`Incident_Date`,
		`Incident`,
		`Staff_ID`,
		(select
			`FirstName`
		from
			`Enquiry`
		where
			`Enquiry`.`ID` = `Incident`.`Enq_ID`) as `FName`,
		(select
			`LastName`
		from
			`Enquiry`
		where
			`Enquiry`.`ID` = `Incident`.`Enq_ID`) as `LName`,
		(select
			`CFName`
		from
			`Counsellors`
		where
			`Counsellors`.`ID` = `Incident`.`Staff_ID`) as `Staff_Name`,
		(select
			`Signature`
		from
			`Counsellors`
		where
			`Counsellors`.`ID` = `Incident`.`Staff_ID`) as `Staff_Signature`
				from
		`papa`.`Incident`
	where
		`Incident`.`ID` = $ID";
		
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$Enq_ID = $n['Enq_ID'];
			$FName = $n['FName'];
			$LName = $n['LName'];
			$Incident_Date = $n['Incident_Date'];
			$Incident = $n['Incident'];
			$Staff_ID = $n['Staff_ID'];
			$Staff_Name = $n['Staff_Name'];
			$Staff_Signature = $n['Staff_Signature'];
			

	}

$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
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
/*  #Incident {
    background-color:lightgrey;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Incident:focus {
    background-color:lightblue;
    width:500px;
    height:200px;
    font-size:12px;
}*/
textarea#Incident {
    width: 450px;
    height: 100px;
    padding: 0 0 0 20px;
    line-height: 30px;
    background: #fff url("../Stepwork/Documents/Pictures/notepad.jpg") no-repeat -75px -160px
}
textarea#Incident:focus {
    width: 490px;
    height: 600px;
    padding: 0 0 0 20px;
    line-height: 30px;
    background: #fff url("../Stepwork/Documents/Pictures/notepad.jpg") no-repeat -75px -160px
}
  #Previous {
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
#Previous:focus {
    background-color:lightgrey;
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
  #Staff_Name {
    background-color:transparent;
    color:white;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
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
}(" - PAPA - Incident Report - "));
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
  <form class="form" method = "post" action="incidentserver.php" class="container">
    <h1>Incident Report</h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>
 		<?php include('/var/www/html/papa/database.php'); ?>
    		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM13.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
   <font face="Arial, sans-serif"><font size="4" style="font-size: 12pt">Admission Name:<b><?php echo " " . $FName . " " . $LName; ?></b></font></a>
<container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
                            		<td><label for="Staff_Name"><strong>Staff Name:</strong></label></td>	
		<td><input type="text" id="Staff_Name" name="Staff_Name" readonly value="<?php echo $Staff_Name; ?>"></td>
		<td>
		<td><label for="Staff_Signature"><strong>Staff Signature:</strong></label></td>	
    <td width="135" readonly><img src="<?php echo '/enquiry/Clr_Signatures/' . $Staff_Signature; ?>" width="135" height="25" alt=""></td>

		<?php else: ?>
<container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
	<tr>
		<td>  <label for="Enq_ID"><strong>Patient:</strong></label></td>
                <td><select id="Enq_ID" name="Enq_ID" >
                                 <option required value="<?php echo $Enq_ID; ?>" ><?php echo $FName; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT MIN(papa.Enquiry.ID) as `Enq_ID`, papa.Enquiry.FirstName as `FName`
FROM papa.Enquiry
group by papa.Enquiry.FirstName;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Enquiry
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Enq_ID']}\" " . ($bmenu == $row['Enq_ID'] ? " selected" : "") . ">{$row['FName']}</option>");
                                }
                                ?>
                            </select></td>
                            </tr><tr>

		<?php endif ?>

		<td><label for="Incident_Date"><strong>Date:</strong></label></td>
		<td><input type="date" id="Incident_Date" name="Incident_Date" required value="<?php echo $Incident_Date; ?>"></td>
		<td><label for="Incident"><strong>Incident:</strong></label></td>
		<td><textarea id="Incident" name="Incident" value=""><?php echo $Incident; ?></textarea></td>
</tr><tr>
</table></div></fieldset>	
<!--	<input type="hidden" name="Enq_ID" value="<?php echo $Enq_ID; ?>"> -->
 	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="/enquiry/incident.php" target="_self">Reset</a>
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
		`Enq_ID`,
		DATE_FORMAT(`Incident_Date`, '%d/%m/%y') as `Incident_Date`,
		`Incident`,
		`Staff_ID`,
		(select
			`FirstName`
		from
			`Enquiry`
		where
			`Enquiry`.`ID` = `Incident`.`Enq_ID`) as `FName`,
		(select
			`LastName`
		from
			`Enquiry`
		where
			`Enquiry`.`ID` = `Incident`.`Enq_ID`) as `LName`,
		(select
			`CFName`
		from
			`Counsellors`
		where
			`Counsellors`.`ID` = `Incident`.`Staff_ID`) as `Staff_Name`,
		(select
			`Signature`
		from
			`Counsellors`
		where
			`Counsellors`.`ID` = `Incident`.`Staff_ID`) as `Staff_Signature`
				from
		`papa`.`Incident`
		order by `ID` desc"); ?>

<table>
	<thead>
		<tr>
			<th colspan="2">Name</th>
			<th>Date</th>
			<th>Incident</th>
			<th colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['FName']; ?></td>
			<td><?php echo $row['LName']; ?></td>
			<td><?php echo $row['Incident_Date']; ?></td>
			<td><?php echo $row['Incident']; ?></td>
			<td>
				<a href="incident.php?edit=<?php echo $row['ID']; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="incidentserver.php?del=<?php echo $row['ID']; ?>" class="delbtn" onclick="return confirm('This will delete the Incident permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

