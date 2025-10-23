<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
    <?php  
include ('/var/www/html/papa/mysqli_connect.php');
$operator=$_SESSION["id"];
//$ID = $_GET["txtid"]; //Develop Only
// $ID = $_POST["txtId"]; //Enable Live

	if (isset($_GET['edit'])) {
		$ID = $_GET["txtid"]; // From Edt button
		$Res_ID = $_GET['txtid'];
		$update = true;
$sql = "SELECT 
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
		`Discharge_Comment`,
		date_format((`A_Date`), '%d-%m-%Y') as `A_Date`,
		`D_Date`,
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
	(select
		`Treatment_Summary`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Treatment_Summary`,
	(select
		`Treatment_Goals`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Treatment_Goals`,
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
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Referral_ID`,
	(select
		`Name`
	from
		`Third_Party`
	where
		(select
			`Referral`
		from
			`Discharge`
		where
			`Discharge`.`Res_ID` = `Residents`.`Res_ID`) = `Third_Party`.`ID`) as `Referral`,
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
	(select
		`Signature`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = $operator) as `Counsellor_Signature`
	from
		`papa`.`Residents`
	where
		`Residents`.`Res_ID` = $Res_ID";
// echo $sql;
if (mysqli_query($db, $sql)) {

$result = $db->query($sql);
 
if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

			$Res_ID = $row['Res_ID'];
			$Enq_ID = $row['Enq_ID'];			
			$ID_Res_ID = $row['ID_Res_ID'];
			$A_Date = $row['A_Date'];			
			$D_Date = $row['D_Date'];			
			$FirstName = $row['FirstName'];			
			$LastName = $row['LastName'];			
			$Case_Manager = $row['Case_Manager'];			
			$Discharge_Comment = $row['Discharge_Comment'];			
			$A_Diagnosis = $row['A_Diagnosis'];			
			$A_Medication = $row['A_Medication'];			
			$Pertinent_Medical_Ass = $row['Pertinent_Medical_Ass'];			
			$Psych_Intervention = $row['Psych_Intervention'];			
			$Pertinent_Medical_Int = $row['Pertinent_Medical_Int'];			
			$D_Diagnosis = $row['D_Diagnosis'];			
			$D_Medication = $row['D_Medication'];			
			$A_History = $row['A_History'];			
			$A_Diagnosis = $row['A_Diagnosis'];			
			$Treatment_Summary = $row['Treatment_Summary'];			
			$Treatment_Goals = $row['Treatment_Goals'];			
			$Family_Involvement = $row['Family_Involvement'];			
			$Aftercare = $row['Aftercare'];			
			$Referral_ID = $row['Referral_ID'];			
			$Referral = $row['Referral'];			
			$Sign_Date = $row['Sign_Date'];			
			$SW_Signature = $row['SW_Signature'];			
			$Counsellor_Signature = $row['Counsellor_Signature'];			
    }
} else {
    echo "0 results";
}

} else {
    echo "Error Locating record: " . $ID . mysqli_error($db);
}
$sssql="SELECT CFName, CLName, Status, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sssql);

		if (count($logby) == 1 ) {
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$status = $n['Status'];
			$Signature = $n['Signature'];
	}

?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA Discharge Resident- "));
</script>
	<script src="js/jquery.min.js"></script>
<script>
window.addEventListener("load", function() {
    var now = new Date();
    var utcString = now.toISOString().substring(0,19);
    var year = now.getFullYear();
    var month = now.getMonth() + 1;
    var day = now.getDate();
    var hour = now.getHours();
    var minute = now.getMinutes();
    var second = now.getSeconds();
    var localDatetime = year + "-" +
                      (month < 10 ? "0" + month.toString() : month) + "-" +
                      (day < 10 ? "0" + day.toString() : day) + "T" +
                      (hour < 10 ? "0" + hour.toString() : hour) + ":" +
                      (minute < 10 ? "0" + minute.toString() : minute) +
                      utcString.substring(16,16);
    var datetimeField = document.getElementById("ddate");
    datetimeField.value = localDatetime;
});
</script>
<script>
window.addEventListener("load", function() {
    var now = new Date();
    var utcString = now.toISOString().substring(0,19);
    var year = now.getFullYear();
    var month = now.getMonth() + 1;
    var day = now.getDate();
    var hour = now.getHours();
    var minute = now.getMinutes();
    var second = now.getSeconds();
    var localDatetime = year + "-" +
                      (month < 10 ? "0" + month.toString() : month) + "-" +
                      (day < 10 ? "0" + day.toString() : day) + "T" +
                      (hour < 10 ? "0" + hour.toString() : hour) + ":" +
                      (minute < 10 ? "0" + minute.toString() : minute) +
                      utcString.substring(16,16);
    var datetimeField = document.getElementById("Sign_Date");
    datetimeField.value = localDatetime;
});
</script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<style>
.ctext {
	padding: 400px;
	color: red;
}
.ptext {
	padding: 50px;
	color: blue;
}
.btn-warning {
  color: #212529;
  background-color: #ffc107;
  border-color: #ffc107;
}

.btn-warning:hover {
  color: #212529;
  background-color: #e0a800;
  border-color: #d39e00;
}

.btn-warning:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);
}
.btn-danger {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}

.btn-danger:hover {
  color: #fff;
  background-color: #c82333;
  border-color: #bd2130;
}

.btn-danger:focus, .btn-danger.focus {
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.5);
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
 #P_Points {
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
#P_Points:focus {
    background-color:lightgrey;
    width:350px;
    height:70px;
    font-size:12px;
}
 #P_Intervention {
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
#P_Intervention:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
 #M_Intervention {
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
#M_Intervention:focus {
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
#Plan {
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
#Plan:focus {
    background-color:lightgrey;
    width:350px;
    height:70px;
    font-size:12px;
}
#Goals {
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
#Goals:focus {
    background-color:lightgrey;
    width:350px;
    height:40px;
    font-size:12px;
}
#Family {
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
#Family:focus {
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

</style>
<?php
include('/var/www/html/papa/database.php');
?>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
     <body>
 <div class="bg-img">
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<p>
<form class="form" method = "post" action="/Res_D_Date/Depart_Res_Server.php">
			<font size="6">Hi <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Please Complete Discharge Details.</font></br>
			<a class="ctext"><font size="5"><b><i><u>Private and Confidential</b></i></u></font></br></a>

        <a href="/papa/call_papa_menu.php" class="btn btn-warning">Menu</a>
        <a href="/Res_D_Date/dd3/Depart_Select_Res.php" class="btn btn-danger">New Selection</a>
        		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ITP10.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
   <font face="Arial, sans-serif">
			<font size="4" style="font-size: 12pt color: blue">Admission Name:<b><?php echo " " . $FirstName . " " . $LastName . ". File: " . $ID_Res_ID; ?></b></font></a>
		<td><label for="Note_Case_Manager"><strong>Case Manager:</strong></label></td>
		<td><input type="text" id="Note_Case_Manager" name="Note_Case_Manager"  readonly value="<?php echo $Note_Name; ?>"></td>
<container>

   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
		<?php else: ?>
<container>

   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
	<tr>
    
<td><label><strong>Patient Name:</strong></label><td><font color="yellow"><?php echo $FirstName . " " . $LastName;?></font></td>
<td><label><strong>Admission Date:</strong></label><td><td></td><td><font color="yellow"><?php echo $A_Date;?></font></td><tr>
<td><label><strong>Please Enter Discharge Date:</strong></label></td>
<td><input type="datetime-local" class="form-control" id="ddate" name="ddate" value=""><?php echo $D_Date; ?></td>

<td><label><strong>Time spent in treatment:</strong></label><td></td><td></td><td>
<input type="text" name="Duration" id="Duration"  value=""><?php echo $Duration; ?></td><tr>

<td><label><strong>Reason for Release:</strong></label>
<td><textarea id="Discharge_Comment" name="Discharge_Comment" value=""><?php echo $Discharge_Comment; ?></textarea></td></tr>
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
<td><textarea id="A_Diagnosis" name="A_Diagnosis" value=""><?php echo $A_Diagnosis; ?></textarea></td>
<td><label><strong>Medication on Admission:</strong></label>
<td><textarea id="A_Medication" name="A_Medication" value=""><?php echo $A_Medication; ?></textarea></td>
</tr>
<tr>
<td><label><strong>Pertinent Points from Medical Assessment:</strong></label>

<td><textarea id="Pertinent_Medical_Ass" name="Pertinent_Medical_Ass" value=""><?php echo $Pertinent_Medical_Ass; ?></textarea></td>
<td><label><strong>Psychiatric Intervention during Treatment:</strong></label>
<td><textarea id="Psych_Intervention" name="Psych_Intervention" value=""><?php echo $Psych_Intervention; ?></textarea></td>
<tr>
<td><label><strong>Pertinent Medical Intervention during Treatment:</strong></label>
<td><textarea id="Pertinent_Medical_Int" name="Pertinent_Medical_Int" value=""><?php echo $Pertinent_Medical_Int; ?></textarea></td>
<td><label><strong>Diagnosis on Discharge:</strong></label>
<td><textarea id="D_Diagnosis" name="D_Diagnosis" value=""><?php echo $D_Diagnosis; ?></textarea></td><tr>
<td><label><strong>Medication on Discharge:</strong></label>
<td><textarea id="D_Medication" name="D_Medication" value=""><?php echo $D_Medication; ?></textarea></td>
<td><label><strong>Patient History on Admission:</strong></label>
<td><textarea id="A_History" name="A_History" value=""><?php echo $A_History; ?></textarea></td><tr>
<td><label><strong>Summary of Treatment Plan & Progress:</strong></label>
<td><textarea id="Treatment_Summary" name="Treatment_Summary" value=""><?php echo $Treatment_Summary; ?></textarea></td>
<td><label><strong>Treatment Goals Achieved:</strong></label>
<td><textarea id="Treatment_Goals" name="Treatment_Goals" value=""><?php echo $Treatment_Goals; ?></textarea></td><tr>
<td><label><strong>Family Involvement & Interaction:</strong></label>
<td><textarea id="Family_Involvement" name="Family_Involvement" value=""><?php echo $Family_Involvement; ?></textarea></td>
<td><label><strong>Recommendations & Aftercare Plan:</strong></label>
<td><textarea id="Aftercare" name="Aftercare" value=""><?php echo $Aftercare; ?></textarea></td>
</tr>
<td><label for="Referral"><strong>Referral To:</strong></label></td>
               	<td><select id="Referral" name="Referral" >
                                 <option value="<?php echo $Referral_ID; ?>" ><?php echo $Referral; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT ID, Name FROM papa.Third_Party order by Name;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Country
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Name']}</option>");
                                }
                                ?>
                            </select></td>

</tr>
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
<td><input type="datetime-local" id="Sign_Date" name="Sign_Date" value=""><?php echo $Sign_Date; ?> By:</td>
<tr>
		<td><label for="Social_Worker"><strong>Social Worker Signature: </strong></label></td>	
<?php if ($status == 10): ?>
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
		<td><a id="SW_Signature" name="SW_Signature" ><img src="<?php echo '../enquiry/Clr_Signatures/' . $SW_Signature; ?>" width="200" height="20" alt=""></td>
		<td></td>
		<?php else: ?>
		<td></td><td><label for="Counsellor_Signature"><strong>Counsellor Signature:</strong></label></td>	
		</tr><tr>
		<td><a id="SW_Signature" name="SW_Signature" ><img src="<?php echo '../enquiry/Clr_Signatures/' . $SW_Signature; ?>" width="200" height="20" alt=""></td>
		<td></td>
		<?php endif ?>

		<td><a id="Counsellor_Signature" name="Counsellor_Signature" ><img src="<?php echo '../enquiry/Clr_Signatures/' . $Counsellor_Signature; ?>" width="200" height="20" alt=""></td>
		</tr>
</table></div></fieldset>
	<input type="hidden" name="Res_ID" value="<?php echo $Res_ID; ?>">
	<input type="hidden" name="Enq_ID" value="<?php echo $Enq_ID; ?>">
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
<?php $results = mysqli_query($db, "SELECT 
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
		`Discharge_Comment`,
		date_format((`A_Date`), '%d-%m-%Y') as `A_Date`,
		`D_Date`,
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
	(select
		`Treatment_Summary`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Treatment_Summary`,
	(select
		`Treatment_Goals`
	from
		`Discharge`
	where
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Treatment_Goals`,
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
		`Discharge`.`Res_ID` = `Residents`.`Res_ID`) as `Referral_ID`,
	(select
		`Name`
	from
		`Third_Party`
	where
		(select
			`Referral`
		from
			`Discharge`
		where
			`Discharge`.`Res_ID` = `Residents`.`Res_ID`) = `Third_Party`.`ID`) as `Referral`,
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
	(select
		`Signature`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = $operator) as `Counsellor_Signature`
	from
		`papa`.`Residents`
	where
		`Residents`.`Res_ID` = $Res_ID"); ?>

<table>
	<thead>
		<tr>
			<th colspan="2">Name</th>
			<th>File Number & Status</th>
			<th>Discharge Date</th>
			<th>Social Worker Signed</th>
			<th colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['FirstName']; ?></td>
			<td><?php echo $row['LastName']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td><?php echo $row['D_Date']; ?></td>
			<td><img title="Signature - <?php echo $row['FirstName'];?>" src="<?php echo "../enquiry/Clr_Signatures/" . $row['SW_Signature'];?>" style="width:25px;height:25px" /></td>
			<td>
				<a href="Depart_Record_Res.php?txtid=<?php echo $row['Res_ID']; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="processnoteweeklyserver.php?del=<?php echo $row['ID']; ?>" class="delbtn">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>

<footer id="footer">
  <div id="footer-content">© 2021 papa All Rights Reserved.</div>
</footer>
    </body>
</html>

