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
		`Enq_ID`,
	(select
		`Clr_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Process_Notes_SW`.`Res_ID`) as `Note_Case_Manager_ID`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Process_Notes_SW`.`Enq_ID`) as `ID_Res_ID`,
	(select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Process_Notes_SW`.`Res_ID`) as `FirstName`,
	(select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Process_Notes_SW`.`Res_ID`) as `LastName`,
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
			`Residents`.`Res_ID` = `Process_Notes_SW`.`Res_ID`)) as `Note_Case_Manager`,
		`Note_Date`,
		`Note_Time`,
		`Individual_Session`,
		`Group_Interaction`,
		`Additional_Tasking`,
		`Family_Contact`,
		(select
			`Signature`
		from
			`Counsellors`
		where
			`Process_Notes_SW`.`Clr_ID` = `Counsellors`.`ID`) as `Note_Case_Manager_Signature`,
	case when
    `Attach_File` is null
    or `Attach_File` = ''
    then
		'No_Attachment.png'
	else
		`Attach_File`
	end as `Attach_File`
				from
		`papa`.`Process_Notes_SW`
	where
		`Process_Notes_SW`.`ID` = $ID";
		
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$Res_ID = $n['Res_ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$Enq_ID = $n['Enq_ID'];			
			$Note_Case_Manager_ID = $n['Note_Case_Manager_ID'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$AdmName = $n['AdmName'];
			$Note_Case_Manager = $n['Note_Case_Manager'];
			$Note_Date = $n['Note_Date'];
			$Note_Time = $n['Note_Time'];
			$Individual_Session = $n['Individual_Session'];
			$Group_Interaction = $n['Group_Interaction'];
			$Additional_Tasking = $n['Additional_Tasking'];
			$Family_Contact = $n['Family_Contact'];
			$Note_Case_Manager_Signature = $n['Note_Case_Manager_Signature'];
			$Attach_File = mysqli_real_escape_string($db, $n['Attach_File']);
	}

$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

$sql="SELECT CFName, CLName, SW_Reg_No, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$SW_Reg_No = $n['SW_Reg_No'];
			$Signature = $n['Signature'];
			
$process_attach = "process_attach.jpg";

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
  #Individual_Session {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Individual_Session:focus {
    background-color:lightblue;
    width:750px;
    height:75px;
    font-size:12px;
}
  #Group_Interaction {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Group_Interaction:focus {
    background-color:lightblue;
    width:500px;
    height:40px;
    font-size:12px;
}
  #Additional_Tasking {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Additional_Tasking:focus {
    background-color:lightblue;
    width:500px;
    height:40px;
    font-size:12px;
}
  #Family_Contact {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Family_Contact:focus {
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
.buttonattach {
  background-color: black;
  border: none;
  color: yellow;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonattach:hover {
  background-color: yellow;
 color: black;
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
}(" - PAPA - Social Worker Process Note - "));
</script>
	<script src="js/jquery.min.js"></script>
<script>
		$(function() {
		$("#Patient").change(function() {
			  $("#Note_Case_Manager").load("getclr.php?patient=" + $("#Patient").val());
			});
			
		$("#Patient").change(function() {
			  $("#Note_Case_Manager_Signature").load("getclrsig.php?patient=" + $("#Patient").val());
			});
			
});
</script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="processnoteswserver.php" >
    <h1><?php echo " " . $thisname . "'s Monthly Assessments Reg."; ?> </h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>
<a class="buttonmenu" value="Return to previous page" onClick="javascript:history.go(-1)">Previous Page</a>
 		<?php include('../papa/database.php'); ?>

        		<?php if ($update == true): ?>
    <a class="buttonmenu" href="/papa/php_pages/ITP12.php?edit=<?php echo $ID; ?>" target="_self">View Form</a>
   <font face="Arial, sans-serif">
			<font size="4" style="font-size: 12pt color: blue">Admission Name:<b><?php echo " " . $FirstName . " " . $LastName . ". File: " . $ID_Res_ID; ?></b></font></a>
<container>
		<td><label for="Note_Case_Manager"><strong>Case Manager:</strong></label></td>
 		<td><input type="text" id="Note_Case_Manager" name="Note_Case_Manager"  readonly value="<?php echo $Note_Case_Manager; ?>"></td>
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
	function saveIndividual_Session(object){   
    $.ajax({
        url: '/enquiry/Ajax/process_notes_sw/Individual_Session.php',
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
		<td><label for="Individual_Session"><strong>Individual Session </strong></label></td>
		<td><textarea id="Individual_Session" name="Individual_Session" onchange="saveIndividual_Session(this);" value="<?php echo $Individual_Session ?>"><?php echo $Individual_Session ?></textarea></td>
<td>
<!--<a href=<?php echo "../Social_Worker/upload/$Attach_File" ?>>
<b><img src=<?php echo "../Social_Worker/upload/$Attach_File" ?> alt=<?php echo "'Attached File: $Attach_File'" ?> width='90' height='90'>
</td> -->
		<div class='photo'>
			<div class='image'><a href=<?php echo "../Social_Worker/upload/$Attach_File" ?>><img title=<?php echo "$Attach_File" ?> src=<?php echo "../Social_Worker/upload/$process_attach" ?> href=<?php echo "../Social_Worker/upload/$Attach_File" ?> alt="Attachment" width='125' height='75'></a></div>
			<div class='photo-name'><?php echo "$Attach_File" ?></div>
	</tr>
	<tr>
	<script>
	function saveGroup_Interaction(object){   
    $.ajax({
        url: '/enquiry/Ajax/process_notes_sw/Group_Interaction.php',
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
		<td><label for="Group_Interaction"><strong>Group Interaction </strong></label></td>
		<td><textarea id="Group_Interaction" name="Group_Interaction" onchange="saveGroup_Interaction(this);" value="<?php echo $Group_Interaction ?>"><?php echo $Group_Interaction ?></textarea></td>
	</tr>
	<tr>
	<script>
	function saveAdditional_Tasking(object){   
    $.ajax({
        url: '/enquiry/Ajax/process_notes_sw/Additional_Tasking.php',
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
		<td><label for="Additional_Tasking"><strong>Additional Tasking </strong></i>(if applicable)</i></label></td>
		<td><textarea id="Additional_Tasking" name="Additional_Tasking" onchange="saveAdditional_Tasking(this);" value="<?php echo $Additional_Tasking ?>" ><?php echo $Additional_Tasking ?></textarea></td>
	</tr>
	<tr>
	<script>
	function saveFamily_Contact(object){   
    $.ajax({
        url: '/enquiry/Ajax/process_notes_sw/Family_Contact.php',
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
		<td><label for="Family_Contact"><strong>Contact with Family</strong></i>(if applicable)</i></label></td>
		<td><textarea id="Family_Contact" name="Family_Contact" onchange="saveFamily_Contact(this);" value="<?php echo $Family_Contact ?>" ><?php echo $Family_Contact ?></textarea></td>
	</tr>
</table></div></fieldset>
   <fieldset>
	<div class="input-group">
  <font face="Arial, sans-serif">

	<table>
	<tr>
		<td><label for="Note_Case_Manager_Signature"><strong>Case Manager Signature:</strong></label></td>	
		<td><label for="Note_Case_Manager_Sig_ID"><strong>Social Worker Signature:</strong></label></td>	
		</tr><tr>
		<td><a id="Note_Case_Manager_Signature" name="Note_Case_Manager_Signature" ><img src="<?php echo '/enquiry/Clr_Signatures/' . $Note_Case_Manager_Signature; ?>" width="200" height="20" alt=""></td>
		<td><img src="<?php echo '/enquiry/Clr_Signatures/' . $Signature; ?>" width="200" height="20" alt=""></td>
		</tr>
</table></div></fieldset>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
		<?php if ($update == true): ?>
			<button class="btn" type="submit" id="update" name="update" style="background: #556B2F;" >Update</button><a class="buttonstep" href="process_notes_sw.php" target="_self">Reset</a>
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
                                 <option value="<?php echo $Res_ID; ?>" ><?php echo "Select"; ?></option> 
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
		<td><input type="time" id="Note_Time" name="Note_Time" required value="<?php echo $Note_Time; ?>"></td><td><button class="buttonstep" type="submit" id="save" name="save" >New Note</button></td><td><button class="buttonattach" type="submit" id="attach" name="attach" >Attach file(s)</button></td>
				</tr><tr>
</table>

		<?php endif ?>





<!-- start list -->

<?php $results = mysqli_query($db, "SELECT 
		`ID`,
		`Res_ID`,
		`Enq_ID`,
        `Clr_ID` as `Note_Case_Manager_ID`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Process_Notes_SW`.`Enq_ID`) as `ID_Res_ID`,
	(select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Process_Notes_SW`.`Res_ID`) as `FirstName`,
	(select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Process_Notes_SW`.`Res_ID`) as `LastName`,
		(select
			`CFName`
		from
			`Counsellors`
		where
			`Process_Notes_SW`.`Clr_ID` = `Counsellors`.`ID`) as `Note_Case_Manager`,
		`Note_Date`,
		`Note_Time`,
		`Individual_Session`,
		`Group_Interaction`,
		`Additional_Tasking`,
		`Family_Contact`,
		(select
			`Signature`
		from
			`Counsellors`
		where
			`Process_Notes_SW`.`Clr_ID` = `Counsellors`.`ID`) as `Note_Case_Manager_Signature`
				from
		`papa`.`Process_Notes_SW`
		where
		`Process_Notes_SW`.`SW_ID` = $operator
		order by 
	(select
		`FirstName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Process_Notes_SW`.`Res_ID`),
	(select
		`LastName`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `Process_Notes_SW`.`Res_ID`)"); ?>

<table>
	<thead>
		<tr>
			<th colspan="2">Name</th>
			<th>File Number & Status</th>
			<th colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['FirstName']; ?></td>
			<td><?php echo $row['LastName']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td>
				<a href="process_notes_sw.php?edit=<?php echo $row['ID']; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
	<a href="processnoteswserver.php?del=<?php echo $row['ID']; ?>" class="delbtn" onclick="return confirm('This will delete the Note Data permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

