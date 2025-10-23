<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$thisname=$_SESSION["username"];
$update = false;

	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$_SESSION['rowid'] = $ID;
		$update = true;
		$sql="SELECT 
		`ID`,
		`Res_ID`,
		`Enq_ID`,
	(select
		`Signature`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `social_monthly_assessment`.`Clr_ID`) as `Counsellor_Signature`,
		`social_monthly_assessment`.`Clr_ID` as `Note_Case_Manager_ID`,
		(select
			`CFName`
		from
			`Counsellors`
		where
			`social_monthly_assessment`.`Clr_ID` = `Counsellors`.`ID`) as `Note_Case_Manager`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = 
			(select
				`Clr_ID`
			from
				`Residents`
			where
				`social_monthly_assessment`.`Res_ID` = `Residents`.`Res_ID`)) as `Note_Name`,
    (select
		`ID`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `social_monthly_assessment`.`SW_ID`) as `Social_Worker_ID`,
    ifnull((select
		`Signature`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `social_monthly_assessment`.`SW_ID`), 'unsigned.png') as `Social_Worker_Signature`,
    (select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `social_monthly_assessment`.`SW_ID`) as `Social_Worker_Name`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `social_monthly_assessment`.`Enq_ID`) as `ID_Res_ID`,
	(select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `social_monthly_assessment`.`Res_ID`) as `FirstName`,
	(select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `social_monthly_assessment`.`Res_ID`) as `LastName`,
		`Note_Date`,
		`Note_Time`,
		`Progress_resident`,
		`Progress_sw`,
		`Recommendations`,
		`Other`

				from
		`papa`.`social_monthly_assessment`
	where
		`social_monthly_assessment`.`ID` = $ID;";
		
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$Res_ID = $n['Res_ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$Enq_ID = $n['Enq_ID'];			
			$Counsellor_Signature = $n['Counsellor_Signature'];			
			$Note_Name = $n['Note_Name'];			
			$Social_Worker_ID = $n['Social_Worker_ID'];			
			$Social_Worker_Name = $n['Social_Worker_Name'];			
			$Social_Worker_Signature = $n['Social_Worker_Signature'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$Note_Case_Manager_ID = $n['Note_Case_Manager_ID'];
			$Note_Case_Manager = $n['Note_Case_Manager'];
			$Note_Date = $n['Note_Date'];
			$Note_Time = $n['Note_Time'];
			$Progress_resident = $n['Progress_resident'];
			$Progress_sw = $n['Progress_sw'];
			$Recommendations = $n['Recommendations'];
			$Other = $n['Other'];

	}

$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

$sql="SELECT CFName, CLName, SW_Reg_No, Signature, Status from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$SW_Reg_No = $n['SW_Reg_No'];
			$Signature = $n['Signature'];
			$Note_Signature = $n['Signature'];
			$swStatus = $n['Status'];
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
  #Progress_resident {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Progress_resident:focus {
    background-color:lightblue;
    width:750px;
    height:75px;
    font-size:12px;
}
  #Progress_sw {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Progress_sw:focus {
    background-color:lightblue;
    width:500px;
    height:40px;
    font-size:12px;
}
  #Recommendations {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Recommendations:focus {
    background-color:lightblue;
    width:500px;
    height:40px;
    font-size:12px;
}
  #Other {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Other:focus {
    background-color:lightblue;
    width:500px;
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
}(" - PAPA - Social Monthly Assess - "));
</script>
	<script src="js/jquery.min.js"></script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="socialmonthlyassessmentserver.php" >
    <h1><?php echo "Social Monthly Assessment Interview."; ?> </br>
    <?php echo " " . $cfname . " " . $clname . " - " . $SW_Reg_No; ?></h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>
<a class="buttonmenu" value="Return to previous page" onClick="javascript:history.go(-1)">Previous Page</a>
 		<?php include('../papa/database.php'); ?>

        		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ITP13.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
   <font face="Arial, sans-serif">
			<font size="4" style="font-size: 12pt color: blue">Admission Name:<b><?php echo " " . $FirstName . " " . $LastName . ". File: " . $ID_Res_ID; ?></b></font></a>
		<td><label for="Note_Case_Manager"><strong>Case Manager:</strong></label></td>
               	<td><select id="Note_Case_Manager" name="Note_Case_Manager" >
                                 <option value="<?php echo $Note_Case_Manager_ID; ?>" ><?php echo $Note_Case_Manager; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, CFName FROM papa.Counsellors where isnull(L_Date) and (Status = 9 or Status = 10 or ID = 5) order by CFName;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Town
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['CFName']}</option>");
                                }
                                ?>
                            </select></td>
<container>

   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
<!-- start exist process -->
		<td><label for="Note_Date"><strong>Date:</strong></label></td>
		<td><input type="date" id="Note_Date" name="Note_Date" required value="<?php echo $Note_Date; ?>"></td>
		<td><label for="Note_Time"><strong>Time:</strong></label></td>
		<td><input type="time" id="Note_Time" name="Note_Time" required value="<?php echo $Note_Time; ?>"></td>	

				</tr><tr>
</table>
</div>
</fieldset>
     <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">
	<table>
	<tr>
	<script>
	function saveProgress_resident(object){   
    $.ajax({
        url: '/enquiry/Ajax/Progress_resident.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
		<td><label for="Progress_resident"><strong>Treatment progress - according to resident </strong></label></td>
		<td><textarea id="Progress_resident" name="Progress_resident" onchange="saveProgress_resident(this);" value="<?php echo $Progress_resident ?>"><?php echo $Progress_resident ?></textarea></td>
	</tr>
	<tr>
	<script>
	function saveProgress_sw(object){   
    $.ajax({
        url: '/enquiry/Ajax/Progress_sw.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
		<td><label for="Progress_sw"><strong>Progress Assessment - according to social worker </strong></label></td>
		<td><textarea id="Progress_sw" name="Progress_sw" onchange="saveProgress_sw(this);" value="<?php echo $Progress_sw ?>"><?php echo $Progress_sw ?></textarea></td>
	</tr>
	<tr>
	<script>
	function saveRecommendations(object){   
    $.ajax({
        url: '/enquiry/Ajax/Recommendations.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
		<td><label for="Recommendations"><strong>Treatment Recommendations </strong></label></td>
		<td><textarea id="Recommendations" name="Recommendations" onchange="saveRecommendations(this);" value="<?php echo $Recommendations ?>" ><?php echo $Recommendations ?></textarea></td>
	</tr>
	<tr>
	<script>
	function saveOther(object){   
    $.ajax({
        url: '/enquiry/Ajax/Other.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
		<td><label for="Other"><strong>Other</strong></label></td>
		<td><textarea id="Other" name="Other" onchange="saveOther(this);" value="<?php echo $Other ?>" ><?php echo $Other ?></textarea></td>
	</tr>
</table></div></fieldset>
   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
	<tr>
		<td width="200"><label for="Social_Worker"><strong>Social Worker Signature: </strong></label></td>	
		<td><td>
		<td width="200"><label for="Counsellor_Signature"><strong>Counsellor Signature:</strong></label></td>	
		</tr><tr>
		<td><a id="Social_Worker_Signature" name="Social_Worker_Signature" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $Social_Worker_Signature; ?>" width="200" height="20" alt=""></td>
		<td></td>
		<td><a id="Counsellor_Signature" name="Counsellor_Signature" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $Counsellor_Signature; ?>" width="200" height="20" alt=""></td>
		</tr>
</table></div></fieldset>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
	<input type="hidden" name="Social_Worker" value="<?php echo $Social_Worker_ID; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="social_monthly_assessment.php" target="_self">Reset</a>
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




		<?php else: ?>
<container>

   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
	<tr>
		<td>  <label for="Patient"><strong>Patient Name:</strong></label></td>
                <td><select id="Patient" name="Patient" required>
                                 <option value="<?php echo $Res_ID; ?>" ><?php echo $AdmName; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT papa.Residents.Res_ID as `Res_ID`, papa.Residents.FirstName, papa.Residents.LastName, concat(papa.Residents.FirstName, ' ', papa.Residents.LastName) as AdmName
FROM papa.Residents
where
isnull(D_Date)
and
(`Status` = 3 or
`Status` = 4 or
`Status` = 28 or
`Status` = 29 or
`Status` = 34)
order by papa.Residents.FirstName, papa.Residents.LastName;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Residents
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Res_ID']}\" " . ($bmenu == $row['Res_ID'] ? " selected" : "") . ">{$row['AdmName']}</option>");
                                }
                                ?>
                            </select></td>
                            </tr><tr>
		<td><label for="Note_Date"><strong>Date:</strong></label></td>
		<td><input type="date" id="Note_Date" name="Note_Date" required value="<?php echo $Note_Date; ?>"></td>
		<td><label for="Note_Time"><strong>Time:</strong></label></td>
		<td><input type="time" id="Note_Time" name="Note_Time" required value="<?php echo $Note_Time; ?>"></td><td><button class="buttonstep" type="submit" id="save" name="save" >New Note</button></td>
				</tr><tr>
</table>

		<?php endif ?>





<!-- start list -->

<?php $results = mysqli_query($db, "SELECT 
		`ID`,
		`Res_ID`,
		`Enq_ID`,
		(case
			when
				`SW_ID` is null
			then
				'Unsigned'
			else
				(select
					`CFName`
				from
					`Counsellors`
				where
					`Counsellors`.`ID` = `social_monthly_assessment`.`SW_ID`)
			end) as `Signed`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Res_ID` = `social_monthly_assessment`.`Res_ID`) as `ID_Res_ID`,
	(select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `social_monthly_assessment`.`Res_ID`) as `FirstName`,
	(select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `social_monthly_assessment`.`Res_ID`) as `LastName`,
		`social_monthly_assessment`.`Clr_ID` as `Note_Case_Manager_ID`,
		(select
			`CFName`
		from
			`Counsellors`
		where
			`social_monthly_assessment`.`Clr_ID` = `Counsellors`.`ID`) as `Note_Case_Manager`,
		date_format(`Note_Date`, '%d-%m-%Y') as `Note_Date`,
		`Note_Time`,
		`Progress_resident`,
		`Progress_sw`,
		`Recommendations`,
		`Other`
				from
		`papa`.`social_monthly_assessment`
		where
		`social_monthly_assessment`.`SW_ID` = $operator
		order by 
   
	(select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `social_monthly_assessment`.`Res_ID`),
	(select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `social_monthly_assessment`.`Res_ID`),
		 `Note_Date` desc"); ?>

<table>
	<thead>
		<tr>
			<th colspan="2">Name</th>
			<th>File Number & Status</th>
			<th>Interview Date</th>
			<th>Social Worker Signed</th>
			<th colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['FirstName']; ?></td>
			<td><?php echo $row['LastName']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td><?php echo $row['Note_Date']; ?></td>
			<td><?php echo $row['Signed']; ?></td>
			<td>
				<a href="social_monthly_assessment.php?edit=<?php echo $row['ID']; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="socialmonthlyassessmentserver.php?del=<?php echo $row['ID']; ?>" class="delbtn" onclick="return confirm('This will delete the Interview Data permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

