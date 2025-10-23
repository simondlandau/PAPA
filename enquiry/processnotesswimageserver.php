<?php 
	session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require '../papa/mysqli_connect.php';

$operator=$_SESSION["id"];
$thisname=$_SESSION["username"];
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
	if (isset($_POST['attach'])) {
			$Res_ID = mysqli_real_escape_string($db, $_POST['Patient']);
//			$Note_Case_Manager = mysqli_real_escape_string($db, $_POST['Note_Case_Manager']);
			$Note_Date = mysqli_real_escape_string($db, $_POST['Note_Date']);
			$Note_Time = mysqli_real_escape_string($db, $_POST['Note_Time']);
			
				$sql = "INSERT INTO Process_Notes_SW 
(Res_ID, Enq_ID, SW_ID, Clr_ID, Note_Date, Note_Time)
VALUES
('$Res_ID', '$Res_ID', '$operator', 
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
//		header('location: /enquiry/process_notes_sw.php?edit='.$rowid.'#Individual_Session');

	}
if(isset($_POST['submitattach'])){
    $countfiles = count($_FILES['file']['name']);
    for($i=0;$i<$countfiles;$i++){
        $filename = $_FILES['file']['name'][$i];
        $sqlattach = "UPDATE Process_Notes_SW SET
        Attach_File = '$filename', 
	Note_Date = '$Note_Date', 
	Note_Time= '$Note_Time'
	WHERE Process_Notes_SW.ID='$rowid'";
echo "query " . $sqlattach . " file count " . $countfiles;
//if (mysqli_query($db, $sqlattach)) {
    $_SESSION['message'] = "<b><i>" . $countfiles . " File(s) saved. </b></i>";
//} else {
//    $_SESSION['message'] = "Error saving File";
//}
//        move_uploaded_file($_FILES['file']['tmp_name'][$i],'./upload/'.$filename);
    }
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
    <h1><?php echo "Manage " . $cfname . "'s Process Notes on Disk." ?></h1>
			<font size="4" style="font-size: 12pt color: blue"><?php echo "Select file(s) for: <b>" . $Patient . "</b></font></a>" ?>
<container>
<input type="file" name="file[]" id="file" multiple>
<input type='submit' name='submitattach' value='Upload'>
</form>
</container>
</div>
</body>

