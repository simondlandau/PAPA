<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('server.php');
$operator=$_SESSION["id"];

	$pql="SELECT 
	`Content_1`,
	`Content_2`,
	`Content_3`,
	`Content_4`,
	`Content_5`,
	`Content_6`,
	`Content_7`
from
	`Code_of_Conduct`
where
	`Code_of_Conduct`.`ID` = 1";

		$precord = mysqli_query($db,$pql);
			$n = mysqli_fetch_array($precord);
			$Content_1 = $n['Content_1'];
			$Content_2 = $n['Content_2'];
			$Content_3 = $n['Content_3'];
			$Content_4 = $n['Content_4'];
			$Content_5 = $n['Content_5'];
			$Content_6 = $n['Content_6'];
			$Content_7 = $n['Content_7'];

	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$update = true;
		$sql="SELECT 
	`ID` as `ID`,
	`Enq_ID` as `Enq_ID`, 
    `Date_In`,
    `Time_In`,
	`Date_Out`,
	`Time_Out`,
    `Visitor_Name`,
    `Visitor_Contact`,
    `Visitor_Signature`,
    `Resident_Signature`,
    `Date_Signed`,
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Visits`.`Enq_ID`) as `ID_Res_ID`,
            (select
		`FirstName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Visits`.`Enq_ID`) as `FirstName`,
        	(select
		`LastName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Visits`.`Enq_ID`) as `LastName`,
	concat((select
		`FirstName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Visits`.`Enq_ID`), ' ',
        (select
		`LastName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Visits`.`Enq_ID`)) as `AdmName`
from `Visits`
where ID = $ID";
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$Enq_ID = $n['Enq_ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$AdmName = $n['AdmName'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$Date_Out = $n['Date_In'];
			$Time_In = $n['Time_In'];
			$Date_In = $n['Date_Out'];
			$Time_Out = $n['Time_Out'];
			$Visitor_Name = $n['Visitor_Name'];
			$Visitor_Contact = $n['Visitor_Contact'];
			$Visitor_Signature = $n['Visitor_Signature'];
			$Resident_Signature = $n['Resident_Signature'];
			$Date_Signed = $n['Date_Signed'];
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
  #Visitor_Name {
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
#Visitor_Name:focus {
    background-color:lightblue;
    width:250px;
    height:40px;
    font-size:12px;
    }
  #Visitor_Contact {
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
#Visitor_Contact:focus {
    background-color:lightblue;
    width:250px;
    height:40px;
    font-size:12px;
    }
  #Content_1 {
    background-color:lightgrey;
    color:white;
    border: black;
    outline:1;
    width:125px;
    height:10px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Content_1:focus {
    background-color:salmon;
    color:lightgreen;
    width:250px;
    height:30px;
    font-size:12px;
}
  #Content_2 {
    background-color:lightgrey;
    color:white;
    border: black;
    outline:1;
    width:125px;
    height:10px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Content_2:focus {
    background-color:salmon;
    color:lightgreen;
    width:250px;
    height:70px;
    font-size:12px;
}
  #Content_3 {
    background-color:lightgrey;
    color:white;
    border: black;
    outline:1;
    width:125px;
    height:10px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Content_3:focus {
    background-color:salmon;
    color:lightgreen;
    width:250px;
    height:30px;
    font-size:12px;
}
  #Content_4 {
    background-color:lightgrey;
    color:white;
    border: black;
    outline:1;
    width:125px;
    height:10px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Content_4:focus {
    background-color:salmon;
    color:lightgreen;
    width:250px;
    height:60px;
    font-size:12px;
}
  #Content_5 {
    background-color:lightgrey;
    color:white;
    border: black;
    outline:1;
    width:125px;
    height:10px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Content_5:focus {
    background-color:salmon;
    color:lightgreen;
    width:250px;
    height:45px;
    font-size:12px;
}
  #Content_6 {
    background-color:lightgrey;
    color:white;
    border: black;
    outline:1;
    width:125px;
    height:10px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Content_6:focus {
    background-color:salmon;
    color:lightgreen;
    width:250px;
    height:70px;
    font-size:12px;
}
  #Content_7 {
    background-color:lightgrey;
    color:white;
    border: black;
    outline:1;
    width:125px;
    height:10px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Content_7:focus {
    background-color:salmon;
    color:lightgreen;
    width:250px;
    height:65px;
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
}(" - PAPA - Visitation Contract - "));
</script>
	<script src="js/jquery.min.js"></script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="visitsserver.php" class="container">
    <h1>Visitation Contract </h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>
 		<?php include('/var/www/html/papa/database.php'); ?>
    		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ADM15.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
   <font face="Arial, sans-serif"><font size="4" style="font-size: 12pt">Admission Name:<b><?php echo " " . $FirstName . " " . $LastName; ?></b></font></a></p>
<container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>

		<?php else: ?>
<container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
	<tr>
		<td>  <label for="Enq_ID"><strong>Account:</strong></label></td>
                <td><select id="Enq_ID" name="Enq_ID" >
                                 <option value="<?php echo $Enq_ID; ?>" ><?php echo $FirstName; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT MIN(papa.Enquiry.ID) as `Enq_ID`, papa.Enquiry.FirstName 
FROM papa.Enquiry
group by papa.Enquiry.FirstName;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Enquiry
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Enq_ID']}\" " . ($bmenu == $row['Enq_ID'] ? " selected" : "") . ">{$row['FirstName']}</option>");
                                }
                                ?>
                            </select></td>
                            </tr><tr>
                            
		<?php endif ?>
		
		<td><label for="Visitor_Name"><strong>Visitor Name(s):</strong></label></td>
		<td><textarea id="Visitor_Name" name="Visitor_Name" value=""><?php echo $Visitor_Name; ?></textarea></td>
		<td><label for="Visitor_Contact"><strong>Visitor's Contact:</strong></label></td>
		<td><textarea id="Visitor_Contact" name="Visitor_Contact" value=""><?php echo $Visitor_Contact; ?></textarea></td>
</tr><tr>
		<td><label for="Date_Out"><strong>Start Visit Date:</strong></label></td>
		<td><input type="date" id="Date_Out" name="Date_Out" required value="<?php echo $Date_Out; ?>"></td>
		<td><label for="Time_Out"><strong>Start Visit Time:</strong></label></td>
		<td><input type="time" id="Time_Out" name="Time_Out" required value="<?php echo $Time_Out; ?>"></td>
</tr><tr>
		<td><label for="Date_In"><strong>End Visit Date:</strong></label></td>
		<td><input type="date" id="Date_In" name="Date_In" required value="<?php echo $Date_In; ?>"></td>
		<td><label for="Time_In"><strong>End Visit Time:</strong></label></td>
		<td><input type="time" id="Time_In" name="Time_In" required value="<?php echo $Time_In; ?>"></td>
</tr><tr>
</fieldset>
<fleldset>
		<td><label for="Content_1"><strong>Searches:</strong></label></td>
		<td><textarea id="Content_1" name="Content_1" value="" readonly><?php echo $Content_1; ?>
		</textarea></td>
		<td><label for="Content_2"><strong>Parcels:</strong></label></td>
		<td><textarea id="Content_2" name="Content_2" value="" readonly><?php echo $Content_2; ?>
		</textarea></td>
	</tr>
	<tr>
		<td><label for="Content_3"><strong>Return:</strong></label></td>
		<td><textarea id="Content_3" name="Content_3" value="" readonly><?php echo $Content_3; ?>
		</textarea></td>
		<td><label for="Content_4"><strong>Church:</strong></label></td>
		<td><textarea id="Content_4" name="Content_4" value="" readonly><?php echo $Content_4; ?>
		</textarea></td>
	<tr>
		<td><label for="Content_5"><strong>Drug Testing:</strong></label></td>
		<td><textarea id="Content_5" name="Content_5" value="" readonly><?php echo $Content_5; ?>
		</textarea></td>
		<td><label for="Content_6"><strong>Food & Drink:</strong></label></td>
		<td><textarea id="Content_6" name="Content_6" value="" readonly><?php echo $Content_6; ?>
		</textarea></td>
	</tr>
		<td><label for="Content_7"><strong>Overnight Visits:</strong></label></td>
		<td><textarea id="Content_7" name="Content_7" value="" readonly><?php echo $Content_7; ?>
		</textarea></td>
	</tr>
</table></div></fieldset>
   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
	<tr>
		<td><label for="Date_Signed"><strong>Date Signed:</strong></label></td>
		<td><input type="date" id="Date_Signed" name="Date_Signed" required value="<?php echo $Date_Signed; ?>"></td>
		</tr><tr>
		<td><label for="Resident_Signature"><strong>Resident's Signature:</strong></label></td>	
<td><a id="Resident_Signature" name="Resident_Signature" ><img src="<?php echo '/enquiry/' . $Resident_Signature; ?>" width="215" height="30" alt=""></td>			
<td>
<a class="editbtn" href="pad/visit_Resident_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self' >Get Signature</a>
			</td>

</tr><tr>
		</tr><tr>
		<td><label for="Visitor_Signature"><strong>Visitor's Signature:</strong></label></td>	
<td><a id="Visitor_Signature" name="Visitor_Signature" ><img src="<?php echo '/enquiry/' . $Visitor_Signature; ?>" width="215" height="30" alt=""></td>			
<td>
<a class="editbtn" href="pad/visit_Visitor_index.php?edit=<?php echo $ID; ?>&firstname=<?php echo $FirstName; ?>" target='_self' >Get Signature</a>
			</td>

</tr>
</table></div></fieldset>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="/enquiry/Visits.php" target="_self">Reset</a>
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
	`ID` as `ID`,
	`Enq_ID` as `Enq_ID`, 
    `Date_In`,
	`Date_Out`,
	`Time_In`,
	`Time_Out`,
    `Visitor_Name`,
    `Visitor_Contact`,
    `Visitor_Signature`,
    `Resident_Signature`,
    `Date_Signed`,
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Visits`.`Enq_ID`) as `ID_Res_ID`,
            (select
		`FirstName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Visits`.`Enq_ID`) as `FirstName`,
        	(select
		`LastName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Visits`.`Enq_ID`) as `LastName`,
	concat((select
		`FirstName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Visits`.`Enq_ID`), ' ',
        (select
		`LastName`
	from
		`papa`.`Enquiry`
	where
		`Enquiry`.`ID` = `Visits`.`Enq_ID`)) as `AdmName`
from `Visits` order by ID desc"); ?>

<table>
	<thead>
		<tr>
			<th colspan="2">Name</th>
			<th>Date Out</th>
			<th>Visitor</th>
			<th>Date In</th>
			<th colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['FirstName']; ?></td>
			<td><?php echo $row['LastName']; ?></td>
			<td><?php echo $row['Date_Out']; ?></td>
			<td><?php echo $row['Visitor_Name']; ?></td>
			<td><?php echo $row['Date_In']; ?></td>
			<td>
				<a href="Visits.php?edit=<?php echo $row['ID']; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="visitsserver.php?del=<?php echo $row['ID']; ?>" class="delbtn">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

