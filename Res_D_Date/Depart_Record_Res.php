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
include("../papa/mysqli_connect.php");
$operator=$_SESSION["id"];
$thisname=$_SESSION["username"];

	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$_SESSION['rowid'] = $ID;
		$update = true;

		$sql="SELECT 
		`Res_ID`,
		`Enq_ID`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`) as `ID_Res_ID`,
		`FirstName`,
		`LastName`,
	(select
		`Discharge_Comment`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Discharge_Comment`,
		date_format((`A_Date`), '%d-%m-%Y') as `A_Date`,
		`D_Date`,
		date(`D_Date`) as `show_D_Date`,
	`Complete_Date`,
	(select
		concat(`CFName`, ' ', `CLName`)
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `Residents`.`Clr_ID`) as `Case_Manager`,
	ifnull((select
				`A_Diagnosis`
			from
				`Discharge`
			where
				`Residents`.`Res_ID` = `Discharge`.`Res_ID`),(select
		concat(`PsychEval`, ', ', `Desc`, ', ', `Eating_Desc`, ', ', `Notes`)
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) as `A_Diagnosis`,
	(select
		`Duration`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Duration`,
	(select
		`A_Medication`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `A_Medication`,
	(select
		`Pertinent_Medical_Ass`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Pertinent_Medical_Ass`,
	(select
		`Psych_Intervention`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Psych_Intervention`,
	(select
		`Pertinent_Medical_Int`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Pertinent_Medical_Int`,
	(select
		`D_Diagnosis`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `D_Diagnosis`,
	(select
		`D_Medication`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `D_Medication`,
		ifnull((select
				`A_History`
			from
				`Discharge`
			where
				`Residents`.`Res_ID` = `Discharge`.`Res_ID`),(select
		`Previous`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) as `A_History`,
		ifnull((select
				`MA_History`
			from
				`Discharge`
			where
				`Residents`.`Res_ID` = `Discharge`.`Res_ID`),(select
		`PsychEval`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) as `MA_History`,
	ifnull((select
		`Treatment_Summary`
	from
		`Discharge`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`),(SELECT 
`Additional_Treatment_Goals`
from `Additional_Treatment_Goals`
where 
(`Additional_Treatment_Goals`.`Res_ID` = `Residents`.`Res_ID`
and
`Additional_Treatment_Goals`.`id` = (select
max(`id`)
from `Additional_Treatment_Goals`
where 
`Additional_Treatment_Goals`.`Res_ID` = `Residents`.`Res_ID`)))) as `Treatment_Summary`,
	(select
		`Family_Involvement`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Family_Involvement`,
	(select
		`Aftercare`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Aftercare`,
	(select
		`Referral`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Referral`,
	(select
		date_format(`Med_Submit_Date`, '%d-%m-%Y')
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Med_Submit_Date`,
	(select
		`Med_Officer` 
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Med_Officer`,
	(select
		`Sign_Date`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Sign_Date`,
	ifnull((select
		`SW_Signature`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`), 'unsigned.png') as `SW_Signature`,
	ifnull((select
		`Case_Signature`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`), 'unsigned.png') as `Counsellor_Signature`
	from
		`papa`.`Residents`
	where
		`Residents`.`Res_ID` = $ID";
		
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$Res_ID = $n['Res_ID'];
			$Enq_ID = $n['Enq_ID'];			
			$ID_Res_ID = $n['ID_Res_ID'];
			$A_Date = $n['A_Date'];			
			$D_Date = $n['D_Date'];	
			$show_D_Date = $n['show_D_Date'];	
			$Complete_Date = $n['Complete_Date'];
			$Duration = $n['Duration'];	
			$FirstName = $n['FirstName'];			
			$LastName = $n['LastName'];			
			$Case_Manager = $n['Case_Manager'];			
			$Discharge_Comment = $n['Discharge_Comment'];			
			$A_Diagnosis = $n['A_Diagnosis'];			
			$A_Medication = $n['A_Medication'];			
			$Pertinent_Medical_Ass = $n['Pertinent_Medical_Ass'];			
			$Psych_Intervention = $n['Psych_Intervention'];			
			$Pertinent_Medical_Int = $n['Pertinent_Medical_Int'];			
			$D_Diagnosis = $n['D_Diagnosis'];			
			$D_Medication = $n['D_Medication'];			
			$A_History = $n['A_History'];			
			$MA_History = $n['MA_History'];			
			$Treatment_Summary = $n['Treatment_Summary'];			
			$Family_Involvement = $n['Family_Involvement'];			
			$Aftercare = $n['Aftercare'];			
			$Referral = $n['Referral'];			
			$Med_Officer = $n['Med_Officer'];									
			$Med_Submit_Date = $n['Med_Submit_Date'];			
			$Sign_Date = $n['Sign_Date'];			
			$SW_Signature = $n['SW_Signature'];			
			$Counsellor_Signature = $n['Counsellor_Signature'];			

$sql="SELECT
	`Res_ID`,
	case when
			`Treatment_Goals`
	is not null
	then
			`Treatment_Goals`
	else
		case when
			`Res_ID` not in
				(select
					`Res_ID` 
				from
					`In_Return_Date`)
			then 
            'None achieved, no Stepwork complete'
            else
			(select concat
			('Last Step Work Returned: ', 
            (select `Title` from `Media` where
            `Media`.`ID` = 
            (select `Media_ID` from `Loan` where `Resident_ID` = $ID and `Return_Date` =
            (select max(`Return_Date`) from `In_Return_Date` where `Res_ID` = $ID))),
	'. On: ', date_format((select max(`Return_Date`) from `In_Return_Date` where `Res_ID` = $ID),'%d-%m-%Y')))
    end
	end AS `Treatment_Goals`
from `Discharge` 
where 
	`Res_ID` = $ID;";
		$tgoals = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($tgoals);
			$Treatment_Goals = $n['Treatment_Goals'];

					
	}else{
/*		$ID = $_POST['txtid'];*/
		$update = false;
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
			$status = $n['Status'];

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
  background-image: url("<?php echo "../enquiry/uploads/" . $image ?>");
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
  #ddate {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:120px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#ddate:focus {
    background-color:lightgrey;
    width:120px;
    height:20px;
    font-size:12px;
}
  #Duration {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:100px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Duration:focus {
    background-color:lightgrey;
    width:100px;
    height:20px;
    font-size:12px;
}
  #Discharge_Comment {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Discharge_Comment:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
  #A_Diagnosis {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#A_Diagnosis:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
  #A_Medication {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#A_Medication:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Pertinent_Medical_Ass {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Pertinent_Medical_Ass:focus {
    background-color:lightgrey;
    width:350px;
    height:70px;
    font-size:12px;
}
 #Pertinent_Medical_Int {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Pertinent_Medical_Int:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #Psych_Intervention {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Psych_Intervention:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #D_Diagnosis {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#D_Diagnosis:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
#D_Medication {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#D_Medication:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
#MA_History {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#MA_History:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
#A_History {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#A_History:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
#Treatment_Summary {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Treatment_Summary:focus {
    background-color:lightgrey;
    width:350px;
    height:70px;
    font-size:12px;
}
#Treatment_Goals {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Treatment_Goals:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
#Family_Involvement {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Family_Involvement:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
#Aftercare {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:350px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Aftercare:focus {
    background-color:lightgrey;
    width:350px;
    height:70px;
    font-size:12px;
}
#Referral {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:200px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Referral:focus {
    background-color:lightgrey;
    width:250px;
    height:20px;
    font-size:12px;
}
  #Sign_Date {
    background-color:#D9E3DA;
    color:black;
    border: black;
    outline:1;
    width:120px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Sign_Date:focus {
    background-color:lightgrey;
    width:120px;
    height:20px;
    font-size:12px;
}
#Case_Manager {
    background-color:transparent;
    color:yellow;
    border: black;
    outline:1;
    width:200px;
    height:20px;
    font-size:14px;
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
  background-color: lightgrey;
  border: none;
  color: black;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.btn:hover {
  background-color: black;
 color: lightgrey;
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
.ctext {
	padding: 400px;
	color: red;
}
.ptext {
	padding: 50px;
	color: blue;
}
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Discharge (SW) - "));
</script>
	<script src="../enquiry/js/jquery.min.js"></script>
	<script src="./js/onchange.js"></script>
<script>
		$(function() {
			
		$("#Social_Worker").change(function() {
			  $("#Social_Worker_Signature").load("getswsig.php?swid=" + $("#Social_Worker").val());
			});
			
});
</script>

 <link rel="shortcut icon" href="../papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="../papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="Depart_Res_Server.php" >
 			<font size="6">Hi <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Please Complete Social Worker Discharge Details.</font></br>

			<a class="ctext"><font size="5"><b><i><u>Private and Confidential</b></i></u></font></br></a>
        <a href="/papa/call_papa_menu.php" class="buttonmenu">Menu</a>
        <a href="dd3/Depart_Select_Res.php" class="buttonstep">New Selection</a>

 		<?php include("../papa/database.php"); ?>

    <a class="btn" href="/papa/php_pages/ITP15.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
 <container>

   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
	<tr>
<td><label><strong>Patient Name:</strong></label><td><font color="yellow"><?php echo $FirstName . " " . $LastName;?></font></td>
<td><label><strong>Admission Date:</strong></label><td><td></td><td><font color="yellow"><?php echo $A_Date;?></font></td><tr>
<td><label><strong>Please Enter Discharge Date:</strong></label></td>
<td><input type="date" id="ddate" name="ddate" onchange="saveddate(this);" value="<?php echo $show_D_Date; ?>"></td>

<td><label><strong>Time spent in treatment:</strong></label><td></td><td></td><td>
<input type="text" name="Duration" id="Duration"  onchange="saveDuration(this);" value="<?php echo $Duration; ?>"></td><tr>

<td><label><strong>Reason for Release:</strong></label>
<td><textarea id="Discharge_Comment" name="Discharge_Comment" onchange="saveDischarge_Comment(this);" value=""><?php echo $Discharge_Comment; ?></textarea></td></tr>
<td><label><strong>Case Manager on Discharge:</strong></label><td><input type="text" id="Case_Manager" name="Case_Manager"  readonly value="<?php echo $Case_Manager; ?>"></td></tr>
                            </tr>
                            </table>
                            </div>
                            </fieldset>
                            </p>
<a class="ptext"><font size="4"><b><i><u>Medical Summary</b></i></u></font></br></a>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
    
<td><label><strong>Diagnosis on Admission:</strong></label>
<td><textarea id="A_Diagnosis" name="A_Diagnosis" onchange="saveA_Diagnosis(this);" value=""><?php echo $A_Diagnosis; ?></textarea></td>
<td><label><strong>Medication on Admission:</strong></label>
<td><textarea id="A_Medication" name="A_Medication" onchange="saveA_Medication(this);" value=""><?php echo $A_Medication; ?></textarea></td>
</tr>
<tr>
<td><label><strong>Pertinent Points from Medical Assessment:</strong></label>

<td><textarea id="Pertinent_Medical_Ass" name="Pertinent_Medical_Ass" onchange="savePertinent_Medical_Ass(this);" value=""><?php echo $Pertinent_Medical_Ass; ?></textarea></td>
<td><label><strong>Psychiatric Intervention during Treatment:</strong></label>
<td><textarea id="Psych_Intervention" name="Psych_Intervention" onchange="savePsych_Intervention(this);" value=""><?php echo $Psych_Intervention; ?></textarea></td>
<tr>
<td><label><strong>Pertinent Medical Intervention during Treatment:</strong></label>
<td><textarea id="Pertinent_Medical_Int" name="Pertinent_Medical_Int" onchange="savePertinent_Medical_Int(this);" value=""><?php echo $Pertinent_Medical_Int; ?></textarea></td>
<td><label><strong>Diagnosis on Discharge:</strong></label>
<td><textarea id="D_Diagnosis" name="D_Diagnosis" onchange="saveD_Diagnosis(this);" value=""><?php echo $D_Diagnosis; ?></textarea></td><tr>
<td><label><strong>Medication on Discharge:</strong></label>
<td><textarea id="D_Medication" name="D_Medication" onchange="saveD_Medication(this);" value=""><?php echo $D_Medication; ?></textarea></td>
<td><label><strong>Patient History on Admission:</strong></label>
<td><textarea id="A_History" name="A_History" onchange="saveA_History(this);" value=""><?php echo $A_History; ?></textarea></td><tr><td><label><strong>Submitted: </strong></label></td>
<td><a id="Med_Submit_Date" name="Med_Submit_Date" readonly value=""><?php echo $Med_Submit_Date; ?>
<a id="Med_Officer" name="Med_Officer" readonly value=""><?php echo "  Medical Officer: " . $Med_Officer; ?></td>
</tr>

                            </table>
                            </div>
                            </fieldset>
                            </p>
<a class="ptext"><font size="4"><b><i><u>Counsellor Summary</b></i></u></font></br></a>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>

<td><label><strong>Patient History on Admission:</strong></label>
<td><textarea id="MA_History" name="MA_History" onchange="saveMA_History(this);" value=""><?php echo $MA_History; ?></textarea></td>
<td><label><strong>Summary of Treatment Plan & Progress:</strong></label>
<td><textarea id="Treatment_Summary" name="Treatment_Summary" onchange="saveTreatment_Summary(this);" value=""><?php echo $Treatment_Summary; ?></textarea></td><tr>
<td><label><strong>Treatment Goals Achieved:</strong></label>
<td><textarea id="Treatment_Goals" name="Treatment_Goals" onchange="saveTreatment_Goals(this);" value=""><?php echo $Treatment_Goals; ?></textarea></td>
<td><label><strong>Family Involvement & Interaction:</strong></label>
<td><textarea id="Family_Involvement" name="Family_Involvement" onchange="saveFamily_Involvement(this);" value=""><?php echo $Family_Involvement; ?></textarea></td><tr>
<td><label><strong>Recommendations & Aftercare Plan:</strong></label>
<td><textarea id="Aftercare" name="Aftercare" onchange="saveAftercare(this);" value=""><?php echo $Aftercare; ?></textarea></td>
<td><label><strong>Referral To:</strong></label></td><td>
<input type="text" name="Referral" id="Referral" onchange="saveReferral(this);" value="<?php echo $Referral; ?>"></td><tr>

                            </tr>
                            </table>
                            </div>
                            </fieldset>
   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
	<tr>
	<td></td><td><label><strong>Signed On:</strong></label></td>
<td><input type="date" id="Sign_Date" name="Sign_Date" required onchange="saveSign_Date(this);" value="<?php echo $Sign_Date; ?>"> By:</td>
<tr>
		<td><label for="Social_Worker"><strong>Social Worker Signature: </strong></label></td>	
<?php if ($status == 10): ?>
                <td><select id="Social_Worker" name="Social_Worker" >
                                 <option required value="<?php echo $Social_Worker_ID; ?>" ><?php echo $Social_Worker_Name; ?></option> 
<?php
                    $sql="SELECT DISTINCT papa.Counsellors.Signature as `Social_Worker_ID`, papa.Counsellors.CFName, papa.Counsellors.CLName, concat(papa.Counsellors.CFName, ' ', papa.Counsellors.CLName) as ClrName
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
                                    echo ("<option required value=\"{$row['Social_Worker_ID']}\" " . ($bmenu == $row['Social_Worker_ID'] ? " selected" : "") . ">{$row['CFName']}</option>");
                                }
                                ?>
                            </select></td>
		<td><label for="Counsellor_Signature"><strong>Counsellor Signature:</strong></label></td>
		<td></td>
		<td><label><strong>Please Enter Complete Date:</strong><i>(this will remove the resident from the reporting system)</i></label></td>
		</tr><tr>
		<td><a id="SW_Signature" name="SW_Signature" ><img src="<?php echo '../enquiry/Clr_Signatures/' . $SW_Signature; ?>" width="200" height="20" alt=""></td>
		<td></td>
		<td><a id="Counsellor_Signature" name="Counsellor_Signature" ><img src="<?php echo '../enquiry/Clr_Signatures/' . $Counsellor_Signature; ?>" width="200" height="20" alt=""></td>
		<td></td>
		<td><input type="date" id="cdate" name="cdate" value="<?php echo $Complete_Date; ?>"></td>
		</tr>
		<?php else: ?>
		<td></td><td><label for="Counsellor_Signature"><strong>Counsellor Signature:</strong></label></td>	
		</tr><tr>
		<td><a id="SW_Signature" name="SW_Signature" ><img src="<?php echo '../enquiry/Clr_Signatures/' . $SW_Signature; ?>" width="200" height="20" alt=""></td>
		<td></td>
		<td><a id="Counsellor_Signature" name="Counsellor_Signature" ><img src="<?php echo '../enquiry/Clr_Signatures/' . $Counsellor_Signature; ?>" width="200" height="20" alt=""></td>
		</tr>
		<?php endif ?>

</table></div></fieldset>
	<input type="hidden" name="Res_ID" value="<?php echo $ID; ?>">
	<input type="hidden" name="Enq_ID" value="<?php echo $Enq_ID; ?>">
	<input type="hidden" name="Counsellor_Signature" value="<?php echo $Counsellor_Signature; ?>">
	<input type="hidden" name="thisname" value="<?php echo $thisname; ?>">
	<input type="hidden" name="SW_Signature" value="<?php echo $SW_Signature; ?>">
	<input type="hidden" name="FirstName" value="<?php echo $FirstName; ?>">
	<input type="hidden" name="LastName" value="<?php echo $LastName; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="Depart_Record_Res.php" target="_self">Reset</a>
		<?php else: ?>
			<button class="btn" type="submit" id="save" name="save" >Discharge</button>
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
<?php 
$incomplete = "SELECT 
		`Res_ID`,
		`Enq_ID`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Discharge`.`Enq_ID`) as `ID_Res_ID`,
    (select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`) as `FirstName`,
    (select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`) as `LastName`,
		`Discharge_Comment`,
    date_format((select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`), '%d-%m-%Y') as `A_Date`,
    date_format((select
		`D_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`), '%d-%m-%Y') as `D_Date`,
    date((select
		`D_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`)) as `show_D_Date`,
	(select
		`Complete_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`) as `Complete_Date`,
	`Duration`,
    `Discharge_Comment`,
	`A_Medication`,
	`A_Diagnosis`,
	`Pertinent_Medical_Ass`,
	`Psych_Intervention`,
	`Pertinent_Medical_Int`,
	`D_Diagnosis`,
	`D_Medication`,
	`A_History`,
	`Treatment_Summary`,
	`Treatment_Goals`,
	`Family_Involvement`,
	`Aftercare`,
	`Referral`,
	date_format(`Med_Submit_Date`, '%d-%m-%Y') as `Med_Submit_Date`,
	`Med_Officer` as `Med_Officer`,
	`Sign_Date`,
	ifnull(`SW_Signature`, 'unsigned.png') as `SW_Signature`,
	ifnull(`Case_Signature`, 'unsigned.png') as `Counsellor_Signature`
	from
		`papa`.`Discharge`
	where 
		not isnull(`Med_Submit_Date`)
		and not isnull(`Sign_Date`)  
  		and isnull((select
		`Complete_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`)) 
	order by (select
		`D_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`), `FirstName`, `LastName`;";
		
$complete = "SELECT 
		`Res_ID`,
		`Enq_ID`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Discharge`.`Enq_ID`) as `ID_Res_ID`,
    (select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`) as `FirstName`,
    (select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`) as `LastName`,
		`Discharge_Comment`,
    date_format((select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`), '%d-%m-%Y') as `A_Date`,
    date_format((select
		`D_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`), '%d-%m-%Y') as `D_Date`,
    date((select
		`D_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`)) as `show_D_Date`,
	(select
		`Complete_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`) as `Complete_Date`,
	`Duration`,
    `Discharge_Comment`,
	`A_Medication`,
	`A_Diagnosis`,
	`Pertinent_Medical_Ass`,
	`Psych_Intervention`,
	`Pertinent_Medical_Int`,
	`D_Diagnosis`,
	`D_Medication`,
	`A_History`,
	`Treatment_Summary`,
	`Treatment_Goals`,
	`Family_Involvement`,
	`Aftercare`,
	`Referral`,
	date_format(`Med_Submit_Date`, '%d-%m-%Y') as `Med_Submit_Date`,
	`Med_Officer` as `Med_Officer`,
	`Sign_Date`,
	ifnull(`SW_Signature`, 'unsigned.png') as `SW_Signature`,
	ifnull(`Case_Signature`, 'unsigned.png') as `Counsellor_Signature`
	from
		`papa`.`Discharge`
	where 
		not isnull(`Med_Submit_Date`)
		and not isnull(`Sign_Date`)  
 
	order by (select
		`D_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Discharge`.`Res_ID`), `FirstName`, `LastName`;";
$function = $_GET['function'];
if ($function == "viewcomplete"):	
$results = mysqli_query($db, $complete); ?>

<table>
<form action='Depart_Record_Res.php?function=incomplete' method='POST'>
<input name='Update' value='Exclude Completed' type='submit'/>
</form>
<?php else: 
$results = mysqli_query($db, $incomplete); ?>

<table>
<form action='Depart_Record_Res.php?function=viewcomplete' method='POST'>
<input name='Update' value='Include Completed' type='submit'/>
</form>
<?php endif ?>

	<thead>
		<tr>
			<th colspan="2">Name</th>
			<th>File Number & Status</th>
			<th>Discharged</th>
			<th>Signed</th>
			<th >Edit</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['FirstName']; ?></td>
			<td><?php echo $row['LastName']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td><?php echo $row['D_Date']; ?></td>
			<td><img title="Signature - " src="<?php echo "../enquiry/Clr_Signatures/" . $row['Counsellor_Signature'];?>" style="width:75px;height:25px" /></td>
			<td>
			<td>
				<a href="Depart_Record_Res.php?edit=<?php echo $row['Res_ID']; ?>" class="editbtn" >Edit</a>
			</td>
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

