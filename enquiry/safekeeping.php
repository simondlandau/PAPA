<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$uname=$_SESSION["username"];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$update = true;
		$sql="SELECT 
-- Safekeeping File ---
		`ID`,
		`Enq_ID`,
		`Date_In`,
		`Item`,
		
	IF(`Signature_Resident_Safekeeping_In` IS NULL 
        or 
		`Signature_Resident_Safekeeping_In` = '', 'Signatures/unsigned.png',
   		`Signature_Resident_Safekeeping_In`) AS `Signature_Resident_Safekeeping_In`,

	IF(`Signature_Staff_Safekeeping` IS NULL 
        or 
		`Signature_Staff_Safekeeping` = '', 'unsigned.png',
   		`Signature_Staff_Safekeeping`) AS `Signature_Staff_Safekeeping`,

		`Date_Out`,

	IF(`Signature_Resident_Safekeeping_Out` IS NULL 
        or 
		`Signature_Resident_Safekeeping_Out` = '', 'Signatures/unsigned.png',
   		`Signature_Resident_Safekeeping_Out`) AS `Signature_Resident_Safekeeping_Out`,

		(select
			`FirstName`
		from
			`Enquiry`
		where
			`Enquiry`.`ID` = `Safekeeping`.`Enq_ID`) as `FName`,
		(select
			`LastName`
		from
			`Enquiry`
		where
			`Enquiry`.`ID` = `Safekeeping`.`Enq_ID`) as `LName`
				from
		`papa`.`Safekeeping`
	where
		`Safekeeping`.`ID` = $ID;";
		
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$Enq_ID = $n['Enq_ID'];
			$Date_In = $n['Date_In'];
			$Item = $n['Item'];
			$Signature_Resident_Safekeeping_In = $n['Signature_Resident_Safekeeping_In'];
			$Signature_Staff_Safekeeping = $n['Signature_Staff_Safekeeping'];
			$Signature_Resident_Safekeeping_Out = $n['Signature_Resident_Safekeeping_Out'];
			$Date_Out = $n['Date_Out'];
			$FName = $n['FName'];
			$LName = $n['LName'];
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
  #Item {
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
#Item:focus {
    background-color:lightblue;
    width:250px;
    height:40px;
    font-size:12px;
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
.input-group input
{ background-color: transparent;}

.signbtn {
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


.signbtn:hover {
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

.buttonview {
  background-color: grey;
  border: white;
  color: white;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonview:hover {
  background-color: white;
 color: grey;
}

.btn {
  background-color: lightgreen;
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
.buttonstep {
  background-color: lightblue;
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


.buttonstep:hover {
  background-color: blue;
 color: white;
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
}(" - PAPA - Safekeeping Register - "));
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
  <form class="form" method = "post" action="safekeepingserver.php" class="container">
    <h1>Safekeeping Register</h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>
 		<?php include('../papa/database.php'); ?>
    		<?php if ($update == true): ?>
    <a class="buttonview" href="/papa/php_pages/ADM18.php?edit=<?php echo $Enq_ID; ?>" target="_self">View Form</a>
   <font face="Arial, sans-serif"><font size="4" style="font-size: 12pt">Admission Name:<b><?php echo " " . $FName . " " . $LName; ?></b></font></a>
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
                                 <option value="<?php echo $Enq_ID; ?>" ><?php echo $FName; ?></option> 
                    <?php
                    $sql="SELECT distinctrow
Enq_ID,
	concat(FirstName, ' ', LastName) as ResName
 FROM papa.Residents
 where
 isnull(D_Date)
 and
 (Status = 3 or
 Status = 4 or
 Status = 28 or
 Status = 29 or
 Status = 34)
 order by FirstName, LastName;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Enquiry
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Enq_ID']}\" " . ($bmenu == $row['Enq_ID'] ? " selected" : "") . ">{$row['ResName']}</option>");
                                }
                                ?>
                            </select></td>
                            </tr><tr>

		<?php endif ?>
<?php 
	if (isset($_GET['edit'])):
?>
		<td><label for="Date_In"><strong>Date In:</strong></label></td>
		<td><input type="date" id="Date_In" name="Date_In" readonly value="<?php echo $Date_In; ?>"></td>
		<td><label for="Item"><strong>Item:</strong></label></td>
		<td><textarea id="Item" name="Item" value=""><?php echo $Item; ?></textarea></td>
		<?php else: ?>
		<td><label for="Date_In"><strong>Date In:</strong></label></td>
		<td><input type="date" id="Date_In" name="Date_In" required value="<?php echo $Date_In; ?>"></td>
		<td><label for="Item"><strong>Item:</strong></label></td>
		<td><textarea id="Item" name="Item" value=""><?php echo $Item; ?></textarea></td>
		<?php endif  ?>
<?php 
	if (isset($_GET['edit'])) {
?>
		<td><label for="Signature_Resident_Safekeeping_In"><strong>Resident Signature <i>(in)</i>:</strong></label></td>	
<td>
<img title="Signature - <?php echo $FName;?>" src="<?php echo $Signature_Resident_Safekeeping_In;?>" style="width:125px;height:30px" />
</td>	</tr><tr>
	</tr><tr>

		<td><label for="Date_Out"><strong>Date Out:</strong></label></td>
		<td><input type="date" id="Date_Out" name="Date_Out" value="<?php echo $Date_Out; ?>"></td>
<td></td><td></td>
		<td><label for="Signature_Resident_Safekeeping_Out"><strong>Resident Signature <i>(out)</i>:</strong></label></td>	
<td>
<img title="Signature - <?php echo $FName;?>" src="<?php echo $Signature_Resident_Safekeeping_Out;?>" style="width:125px;height:30px" />
</td>	</tr><tr>

		<td><label for="Signature_Staff_Safekeeping"><strong>Staff Signature:</strong></label></td>	
		<td>
<img title="Staff Member" src="<?php echo "Clr_Signatures/" . $Signature_Staff_Safekeeping;?>" style="width:125px;height:30px" />
</td>
</td>	
<?php } ?>
</td>	
		
</tr></table></div></fieldset>	
	<input type="hidden" name="clrsig" value="<?php echo $Signature; ?>">
 	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
		<?php if ($update == true): ?>
	<input type="hidden" name="Enq_ID" value="<?php echo $Enq_ID; ?>">
			<button class="btn" type="submit" id="update" name="update"  >Update</button><a class="buttonstep" href="/enquiry/safekeeping.php" target="_self">Reset</a>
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
-- Safekeeping File ---
		`ID`,
		`Enq_ID`,
		`Date_In`,
		`Item`,
		`Signature_Resident_Safekeeping_In`,
		`Signature_Staff_Safekeeping`,
		`Date_Out`,
		`Signature_Resident_Safekeeping_Out`,
		(select
			`FirstName`
		from
			`Enquiry`
		where
			`Enquiry`.`ID` = `Safekeeping`.`Enq_ID`) as `FName`,
		(select
			`LastName`
		from
			`Enquiry`
		where
			`Enquiry`.`ID` = `Safekeeping`.`Enq_ID`) as `LName`
				from
		`papa`.`Safekeeping`
		order by `Date_In` desc"); ?>

<table>
	<thead>
		<tr>
			<th colspan="2">Name</th>
			<th>Date In</th>
			<th>Item</th>
			<th>Date Out</th>
			<th colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['FName']; ?></td>
			<td><?php echo $row['LName']; ?></td>
			<td><?php echo $row['Date_In']; ?></td>
			<td><?php echo $row['Item']; ?></td>
			<td><?php echo $row['Date_Out']; ?></td>
			<td>
				<a href="safekeeping.php?edit=<?php echo $row['ID']; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="safekeepingserver.php?del=<?php echo $row['ID']; ?>&sigin=<?php echo $row['Signature_Resident_Safekeeping_In']; ?>&sigout=<?php echo $row['Signature_Resident_Safekeeping_Out']; ?>" class="delbtn" onclick="return confirm('This will delete the Data permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

