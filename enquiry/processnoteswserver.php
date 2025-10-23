<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
	include('/var/www/html/papa/mysqli_connect.php');
	// initialize variables

$operator=$_SESSION["id"];
	$update = false;
	if (isset($_POST['save'])) {
			$Res_ID = mysqli_real_escape_string($db, $_POST['Patient']);
//			$Note_Case_Manager = mysqli_real_escape_string($db, $_POST['Note_Case_Manager']);
			$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
			$Note_Time = mysqli_real_escape_string($db, $_POST['Note_Time']);
			
				$sql = "INSERT INTO Process_Notes_SW 
(Res_ID, Enq_ID, SW_ID, Clr_ID, Note_Date, Note_Time)
VALUES
('$Res_ID', (select
`Enq_ID`
from
`Residents`
where
`Residents`.`Res_ID` = '$Res_ID'), '$operator', 
(select
`Clr_ID`
from
`Residents`
where
`Residents`.`Res_ID` = '$Res_ID'),
'$Note_Date', '$Note_Time');";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Process Note Saved" . "</i>"; 
//echo $sql;
$sqlmax="select max(ID)
from `Process_Notes_SW` 
where 
`Res_ID` = '$Res_ID'
and
`SW_ID` = '$operator';";
	
		$headerback = mysqli_query($db,$sqlmax);
$rowid = $headerback->fetch_array()['max(ID)'] ?? '';
//if (count($headerback) == 1 ) {
//			$n = mysqli_fetch_array($headerback);
//			$rowid = $n['max(ID)'];
//	}

//	 echo $sqlmax; ?></br><?php
		header('location: /enquiry/process_notes_sw.php?edit='.$rowid.'#Individual_Session');

	}



	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$Res_ID = mysqli_real_escape_string($db, $_POST['Patient']);
			$Note_Case_Manager = mysqli_real_escape_string($db, $_POST['Note_Case_Manager']);
			$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
			$Note_Time = mysqli_real_escape_string($db, $_POST['Note_Time']);

	$sql="UPDATE Process_Notes_SW SET 
	Note_Date = '$Note_Date', 
	Note_Time= '$Note_Time'
	WHERE Process_Notes_SW.ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Process Note Updated!" . "</i>"; 
//		echo $sql;
		header('location: /enquiry/process_notes_sw.php?edit='.$ID.'#Individual_Session');

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];

$sqlunlink="select 
		`Attach_File`
from `Process_Notes_SW` 
where 
`ID` = '$ID';";
	
		$imagename = mysqli_query($db,$sqlunlink);
$delimage = $imagename->fetch_array()['Attach_File'] ?? '';
echo $delimage;
if (!unlink("../Social_Worker/upload/$delimage")) {
    echo ("$delimage cannot be deleted due to an error");
}
else {
    echo ("$delimage has been deleted");
}

	mysqli_query($db, "DELETE FROM Process_Notes_SW WHERE ID='$ID'");
	$_SESSION['message'] = "<i>" . "Item deleted!" . "</i>"; 
		header('location: /enquiry/process_notes_sw.php');
}



if(isset($_POST['attach'])){
			$Res_ID = mysqli_real_escape_string($db, $_POST['Patient']);
//			$Note_Case_Manager = mysqli_real_escape_string($db, $_POST['Note_Case_Manager']);
			$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
			$Note_Time = mysqli_real_escape_string($db, $_POST['Note_Time']);
			
				$sql = "INSERT INTO Process_Notes_SW 
(Res_ID, Enq_ID, SW_ID, Clr_ID, Note_Date, Note_Time)
VALUES
('$Res_ID', (select
`Enq_ID`
from
`Residents`
where
`Residents`.`Res_ID` = '$Res_ID'), '$operator', 
(select
`Clr_ID`
from
`Residents`
where
`Residents`.`Res_ID` = '$Res_ID'),
'$Note_Date', '$Note_Time');";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Process Note Saved" . "</i>"; 
//echo $sql;
$sqlmax="select max(ID)
from `Process_Notes_SW` 
where 
`Res_ID` = '$Res_ID'
and
`SW_ID` = '$operator';";
	
		$headerback = mysqli_query($db,$sqlmax);
$rowid = $headerback->fetch_array()['max(ID)'] ?? '';
//echo "<br> row " . $rowid;
$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
$sql="SELECT CFName, CLName, SW_Reg_No, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
$sql="SELECT concat(FirstName,' ', LastName) as Patient from Residents where Res_ID = $Res_ID"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$Patient = $n['Patient'];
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
  #Individual_Session {
    background-color:lightgrey;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Social Worker File Upload - "));
</script>
	<script src="js/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
<form class="form" method='post' action='' enctype='multipart/form-data'>
    <h1><?php echo "Upload " . $cfname . "'s Process Notes on Disk." ?></h1>
			<font size="4" style="font-size: 12pt color: blue"><?php echo "Select file for: <b>" . $Patient . "</b></font></a>" ?>

 <input type="file" name="file[]" id="file" multiple>
<input type="hidden" name="Note_Date" value="<?php echo $Note_Date; ?>">

<input type="hidden" name="Note_Time" value="<?php echo $Note_Time; ?>">
<input type="hidden" name="rowid" value="<?php echo $rowid; ?>">
<input type='submit' name='submitattach' value='Upload'>
</form>
<div style="width:300px; margin:auto;">
		<div class='photo'>
			<div class='image'><a href="/Social_Worker/upload/cloud_loop.gif"><img title="" src="/Social_Worker/upload/cloud_loop.gif" alt="Upload" width='375' height='225'></a></div>
			<div class='photo-name'></div>
		</div>
</div>
</div>
</body>
<?php }

if(isset($_POST['submitattach'])){
$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
$Note_Time = mysqli_real_escape_string($db, $_POST['Note_Time']);
$rowid = $_POST['rowid'];
    $countfiles = count($_FILES['file']['name']);
    for($i=0;$i<$countfiles;$i++){
        $file_name = $_FILES['file']['name'][$i];
	$filename = str_replace(' ', '', $file_name);
        $sqlattach = "UPDATE Process_Notes_SW SET
        Attach_File = '$filename', 
	Note_Date = '$Note_Date', 
	Note_Time= '$Note_Time'
	WHERE Process_Notes_SW.ID='$rowid'";
//echo "query " . $sqlattach;
        mysqli_query($db, $sqlattach);
        move_uploaded_file($_FILES['file']['tmp_name'][$i],'../Social_Worker/upload/'.$filename);
    }
		header('location: /enquiry/process_notes_sw.php?edit='.$rowid.'#Individual_Session');
}
	$results = mysqli_query($db, "SELECT * FROM Process_Notes_SW");

?>
