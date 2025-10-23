<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('../papa/server.php');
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
	(select
		`ID`
	from
		`Enquiry`
	where
		`Enquiry`.`Resident_Number` = `monthly_progress_clr`.`Res_ID`) as `Enq_ID`,
	(select
		`Signature`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `monthly_progress_clr`.`Clr_ID`) as `Counsellor_Signature`,
		`monthly_progress_clr`.`Clr_ID` as `Note_Case_Manager_ID`,
		(select
			`CFName`
		from
			`Counsellors`
		where
			`monthly_progress_clr`.`Clr_ID` = `Counsellors`.`ID`) as `Note_Case_Manager`,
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
				`monthly_progress_clr`.`Res_ID` = `Residents`.`Res_ID`)) as `Note_Name`,
    (select
		`ID`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `monthly_progress_clr`.`SW_ID`) as `Social_Worker_ID`,
    ifnull((select
		`Signature`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `monthly_progress_clr`.`SW_ID`), 'unsigned.png') as `Social_Worker_Signature`,
    (select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `monthly_progress_clr`.`SW_ID`) as `Social_Worker_Name`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `monthly_progress_clr`.`Enq_ID`) as `ID_Res_ID`,
	(select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`) as `FirstName`,
	(select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`) as `LastName`,
		`Note_Date`,
        monthname(`Note_Date`) as `Month_name`,
		`Strengths`,
		`General_Progress`,
		`Achievements`,
(select 
`Title`
	from 
		`Media`        
where
	`Media`.`ID` =
(select 
	`Media_ID`
from 
	`Loan` 
where
	(`Loan`.`Resident_ID` = `monthly_progress_clr`.`Res_ID`
	and
	`Loan`.`Loan_Date` = 
		(select
			`Loan_Date`
		from
			`Stepwork_Group_Date`
        where
			`Stepwork_Group_Date`.`Resident_ID` = `monthly_progress_clr`.`Res_ID`)))) as `Stepwork_current`,
		`Step_Work`,
		`Complications`,
		`Disciplinary`,
		`New_therapy_Goals`,
		`New_month_Goals`,
		`Family_Involvement`,
		`Medical_Treatment`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Publish`) as `Publish`,
	`Publish` as `Publish_ID`
				from
		`papa`.`monthly_progress_clr`
	where
		`monthly_progress_clr`.`ID` = $ID";
		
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
			$Month_name = $n['Month_name'];
			$Note_Time = $n['Note_Time'];
			$Strengths = $n['Strengths'];
			$General_Progress = $n['General_Progress'];
			$Achievements = $n['Achievements'];
			$Stepwork_current = $n['Stepwork_current'];
			$Step_Work = $n['Step_Work'];
			$Complications = $n['Complications'];
			$Disciplinary = $n['Disciplinary'];
			$New_therapy_Goals = $n['New_therapy_Goals'];
			$New_month_Goals = $n['New_month_Goals'];
			$Family_Involvement = $n['Family_Involvement'];
			$Medical_Treatment = $n['Medical_Treatment'];
			$Publish = $n['Publish'];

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
  #Strengths {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Strengths:focus {
    background-color:lightblue;
    width:450px;
    height:55px;
    font-size:12px;
}
  #General_Progress {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#General_Progress:focus {
    background-color:lightblue;
    width:450px;
    height:55px;
    font-size:12px;
}
  #Achievements {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Achievements:focus {
    background-color:lightblue;
    width:450px;
    height:55px;
    font-size:12px;
}
  #Step_Work {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Step_Work:focus {
    background-color:lightblue;
    width:450px;
    height:55px;
    font-size:12px;
}
  #Complications {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Complications:focus {
    background-color:lightblue;
    width:450px;
    height:55px;
    font-size:12px;
}
  #Disciplinary {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Disciplinary:focus {
    background-color:lightblue;
    width:450px;
    height:55px;
    font-size:12px;
}
  #New_therapy_Goals {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#New_therapy_Goals:focus {
    background-color:lightblue;
    width:450px;
    height:55px;
    font-size:12px;
}
  #New_month_Goals {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#New_month_Goals:focus {
    background-color:lightblue;
    width:450px;
    height:55px;
    font-size:12px;
}
  #Family_Involvement {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Family_Involvement:focus {
    background-color:lightblue;
    width:450px;
    height:55px;
    font-size:12px;
}
  #Medical_Treatment {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Medical_Treatment:focus {
    background-color:lightblue;
    width:450px;
    height:55px;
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
}(" - PAPA - Monthly Progress Assessment - "));
</script>
	<script src="js/jquery.min.js"></script>
<script>
		$(function() {
			
		$("#Social_Worker").change(function() {
			  $("#Social_Worker_Signature").load("getswsig.php?swid=" + $("#Social_Worker").val());
			});
			
});
</script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="monthlyprogressclrserver.php" >
    <h1><?php echo " " . $thisname . "'s Monthly Progress Assessments."; ?> </h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>
<a class="buttonmenu" value="Return to previous page" onClick="javascript:history.go(-1)">Previous Page</a>
 		<?php include('../papa/database.php'); ?>

        		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ITP14.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
   <font face="Arial, sans-serif">
			<font size="4" style="font-size: 12pt color: blue">Admission Name:<b><?php echo " " . $FirstName . " " . $LastName . ". File: " . $ID_Res_ID; ?></b></font></a>
		<td><label for="Note_Case_Manager"><strong>Case Manager:</strong></label></td>
        		<?php if ($swStatus != 10): ?>
		<td><input type="text" id="Note_Case_Manager" name="Note_Case_Manager"  readonly value="<?php echo $Note_Name; ?>"></td>
		<?php else: ?>
               	<td><select id="Note_Case_Manager" name="Note_Case_Manager" >
                                 <option value="<?php echo $Note_Case_Manager_ID; ?>" ><?php echo $Note_Case_Manager; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, CFName FROM papa.Counsellors where isnull(L_Date) and (Status = 9 or Status = 10) order by CFName;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Town
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['CFName']}</option>");
                                }
                                ?>
                            </select></td>
		<?php endif ?>                            	
<container>

   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
<!-- start exist process -->
		<td><label for="Note_Date"><strong>Date of Assessment:</strong></label></td>
		<td><input type="date" id="Note_Date" name="Note_Date" required value="<?php echo $Note_Date; ?>"></td>
		<td><label for="Note_Time"><strong>Month of Assessment: </strong></label></td>
		<td><?php echo $Month_name; ?></td>

				</tr><tr>
</table>
</div>
</fieldset>
     <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">
	<table>
	<tr>
		<td><label for="Strengths"><strong>Patient's Strengths </strong></label></td><td><label for="General_Progress"><strong>General Progress </strong></label>
		</td></tr>
	<script>
	function saveStrengths(object){   
    $.ajax({
        url: '/enquiry/Ajax/Strengths.php',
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
		<td><textarea id="Strengths" name="Strengths" onchange="saveStrengths(this);" value="<?php echo $Strengths ?>"><?php echo $Strengths ?></textarea></td>
	<script>
	function saveGeneral_Progress(object){   
    $.ajax({
        url: '/enquiry/Ajax/General_Progress.php',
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
		
		<td><textarea id="General_Progress" name="General_Progress" onchange="saveGeneral_Progress(this);" value="<?php echo $General_Progress ?>"><?php echo $General_Progress ?></textarea></td>
	</tr>
	<tr>
		<td><label for="Achievements"><strong>Goal Achievement from last assessment</strong></label></td>
		<td><label for="Step_Work"><strong>Step work progress to date</strong></label></td></tr>
	<script>
	function saveAchievements(object){   
    $.ajax({
        url: '/enquiry/Ajax/Achievements.php',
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
		<td><textarea id="Achievements" name="Achievements" onchange="saveAchievements(this);" value="<?php echo $Achievements ?>"><?php echo $Achievements ?></textarea></td>
	<script>
	function saveStep_Work(object){   
    $.ajax({
        url: '/enquiry/Ajax/Step_Work.php',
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
		
		<td><textarea id="Step_Work" name="Step_Work" onchange="saveStep_Work(this);" value="<?php echo $Step_Work ?>"><?php echo $Step_Work ?></textarea></td>
	</tr>
	<tr>
		<td><label for="Complications"><strong>Any Complications to treatment Plan</strong></label></td><td><label for="Disciplinary"><strong>Any Disciplinary action taken</strong></label></td></tr>
	<script>
	function saveComplications(object){   
    $.ajax({
        url: '/enquiry/Ajax/Complications.php',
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
		<td><textarea id="Complications" name="Complications" onchange="saveComplications(this);" value="<?php echo $Complications ?>"><?php echo $Achievements ?></textarea></td>
	<script>
	function saveDisciplinary(object){   
    $.ajax({
        url: '/enquiry/Ajax/Disciplinary.php',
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
		
		<td><textarea id="Disciplinary" name="Disciplinary" onchange="saveDisciplinary(this);" value="<?php echo $Disciplinary ?>"><?php echo $Disciplinary ?></textarea></td>
	</tr>
	<tr>
		<td><label for="New_therapy_Goals"><strong>Newly identified therapeutic goals</strong></label></td><td><label for="New_month_Goals"><strong>Goals for the next four weeks</strong></label></td></tr>
	<script>
	function saveNew_therapy_Goals(object){   
    $.ajax({
        url: '/enquiry/Ajax/New_therapy_Goals.php',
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
		<td><textarea id="New_therapy_Goals" name="New_therapy_Goals" onchange="saveNew_therapy_Goals(this);" value="<?php echo $New_therapy_Goals ?>"><?php echo $New_therapy_Goals ?></textarea></td>
	<script>
	function saveNew_month_Goals(object){   
    $.ajax({
        url: '/enquiry/Ajax/New_month_Goals.php',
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
		
		<td><textarea id="New_month_Goals" name="New_month_Goals" onchange="saveNew_month_Goals(this);" value="<?php echo $New_month_Goals ?>"><?php echo $New_month_Goals ?></textarea></td>
	</tr>
	<tr>
		<td><label for="Family_Involvement"><strong>Family Involvement</strong></label></td><td><label for="Medical_Treatment"><strong>Medical Treatment</strong></label></td></tr>
	<script>
	function saveFamily_Involvement(object){   
    $.ajax({
        url: '/enquiry/Ajax/Family_Involvement.php',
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
		<td><textarea id="Family_Involvement" name="New_therapy_Goals" onchange="saveFamily_Involvement(this);" value="<?php echo $Family_Involvement ?>"><?php echo $Family_Involvement ?></textarea></td>
	<script>
	function saveMedical_Treatment(object){   
    $.ajax({
        url: '/enquiry/Ajax/Medical_Treatment.php',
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
		
		<td><textarea id="Medical_Treatment" name="Medical_Treatment" onchange="saveMedical_Treatment(this);" value="<?php echo $Medical_Treatment ?>"><?php echo $Medical_Treatment ?></textarea></td>
	</tr>
	<tr>
 	<?php if ($swStatus != 10): ?>
             	<td><select id="Publish" name="Publish" required>
                      <option value="<?php echo $Publish_ID; ?>" ><?php echo $Publish; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `YNU` FROM papa.YNU where `ID` = 1 or `ID` = 3 order by `YNU` desc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['YNU']}</option>");
                                }
                                ?>
                            </select>
			<td>  <label for="Publish"><font face="Arial, sans-serif"><font size="2" style="font-size: 11pt">Please confirm release for signature. </label></td></tr>
	<?php endif ?>
</table></div></fieldset>
   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
	<tr>
		<td><label for="Social_Worker"><strong>Social Worker Signature: </strong></label></td>	
                <td><select id="Social_Worker" name="Social_Worker" >
                                 <option value="<?php echo $Social_Worker_ID; ?>" ><?php echo $Social_Worker_Name; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT papa.Counsellors.ID as `Social_Worker_ID`, papa.Counsellors.CFName, papa.Counsellors.CLName, concat(papa.Counsellors.CFName, ' ', papa.Counsellors.CLName) as ClrName
FROM papa.Counsellors
where
isnull(L_Date)
and
`Status` = 10
and 
((select
	`Status`
from
	`Counsellors`
where
	`Counsellors`.`ID` = $operator) = 10
	and
`Counsellors`.`ID` = $operator)
order by papa.Counsellors.CFName, papa.Counsellors.CLName;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Counsellors
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Social_Worker_ID']}\" " . ($bmenu == $row['Social_Worker_ID'] ? " selected" : "") . ">{$row['CFName']}</option>");
                                }
                                ?>
                            </select></td>
		<td><label for="Counsellor_Signature"><strong>Counsellor Signature:</strong></label></td>	
		</tr><tr>
		<td><a id="Social_Worker_Signature" name="Social_Worker_Signature" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $Social_Worker_Signature; ?>" width="200" height="20" alt=""></td>
		<td></td>
		<td><a id="Counsellor_Signature" name="Counsellor_Signature" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $Counsellor_Signature; ?>" width="200" height="20" alt=""></td>
		</tr>
</table></div></fieldset>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="monthly_progress_clr.php" target="_self">Reset</a>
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

		<td><label for="Note_Date"><strong>Date of Assessment:</strong></label></td>
		<td><input type="date" id="Note_Date" name="Note_Date" required value="<?php echo $Note_Date; ?>"></td><td><button class="buttonstep" type="submit" id="save" name="save" >New Note</button></td>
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
					`Counsellors`.`ID` = `monthly_progress_clr`.`SW_ID`)
			end) as `Signed`,
	(select
		`Signature`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `monthly_progress_clr`.`Clr_ID`) as `Counsellor_Signature`,
		`monthly_progress_clr`.`Clr_ID` as `Note_Case_Manager_ID`,
		(select
			`CFName`
		from
			`Counsellors`
		where
			`monthly_progress_clr`.`Clr_ID` = `Counsellors`.`ID`) as `Note_Case_Manager`,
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
				`monthly_progress_clr`.`Res_ID` = `Residents`.`Res_ID`)) as `Note_Name`,
    (select
		`ID`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `monthly_progress_clr`.`SW_ID`) as `Social_Worker_ID`,
    ifnull((select
		`Signature`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `monthly_progress_clr`.`SW_ID`), 'unsigned.png') as `Social_Worker_Signature`,
    (select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `monthly_progress_clr`.`SW_ID`) as `Social_Worker_Name`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `monthly_progress_clr`.`Enq_ID`) as `ID_Res_ID`,
	(select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`) as `FirstName`,
	(select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`) as `LastName`,
		`Note_Date`,
        monthname(`Note_Date`) as `Month_name`,
		`Strengths`,
		`General_Progress`,
		`Achievements`,
(select 
`Title`
	from 
		`Media`        
where
	`Media`.`ID` =
(select 
	`Media_ID`
from 
	`Loan` 
where
	(`Loan`.`Resident_ID` = `monthly_progress_clr`.`Res_ID`
	and
	`Loan`.`Loan_Date` = 
		(select
			`Loan_Date`
		from
			`Stepwork_Group_Date`
        where
			`Stepwork_Group_Date`.`Resident_ID` = `monthly_progress_clr`.`Res_ID`)))) as `Stepwork_current`,
		`Step_Work`,
		`Complications`,
		`Disciplinary`,
		`New_therapy_Goals`,
		`New_month_Goals`,
		`Family_Involvement`,
		`Medical_Treatment`
				from
		`papa`.`monthly_progress_clr`
	where
		(`monthly_progress_clr`.`Clr_ID` = $operator
        and
        isnull(`SW_ID`))
		or
		((isnull(`SW_ID`)
		and
		(`monthly_progress_clr`.`Publish` = 1
		and
		(select
	`Status`
from
	`Counsellors`
where
	`Counsellors`.`ID` = $operator) = 10)))
		order by 
    `Signed` desc,
    `Note_Date`,
	(select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`),
	(select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`)"); ?>

<table>
	<thead>
		<tr>
			<th colspan="2">Name</th>
			<th>File Number & Status</th>
			<th>Note Dated</th>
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
				<a href="monthly_progress_clr.php?edit=<?php echo $row['ID']; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="monthlyprogressclrserver.php?del=<?php echo $row['ID']; ?>" class="delbtn" onclick="return confirm('This will delete the Assessment Data permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

