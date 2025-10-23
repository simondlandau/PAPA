<?php
  session_start();
  ini_set('display_errors',1);
error_reporting(E_ALL & ~E_NOTICE);
	include('/var/www/html/papa/database.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
$operator = $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <head>
        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
 <link rel="stylesheet" href="/w3css/w3.css">
<script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<link href="/Enqadd/css/form1.css" rel="stylesheet">
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Create Resident - "));
</script>
	<script src="/js/jquery.min.js"></script>
<link rel="shortcut icon" href="/Enqadd/images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/Enqadd/images/papaicon.ico" type="image/x-icon">
<style>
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
.buttonmore {
  background-color: lightgreen;
  border: none;
  color: white;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.buttonmore:hover {
  background-color: green;
 color: silver;
}
</style>
</head>
<body>
<div class="bg-img">
<IMG SRC="/Enqadd/images/Banner.jpg" style="width:100%;">
<div class="maindiv">
<div class="form_div">
<div class="title">
  <p>Assigned Resident</p><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a><a class="buttonmore" href="/Enqadd/Select_Enquiry.php" target="_self">More Admissions</a></div></div>
<form action="Assign_Resident.php" method="post" class="w3-container w3-card-4 w3-light-grey w3-text-blue w3-margin">

<?php $actionid = $_POST["txtId"]; ?>
<?php $NRes_ID = $_POST["maxres"]; ?>
<?php $adate = $_POST["adate"]; ?>
<?php $FName = $_POST["cfname"]; ?>
<?php $LName = $_POST["clname"]; ?>
<?php $uimage = $_POST["userimage"]; ?>

</b><i>Action : </i><b>
<?php
require '../papa/conn.php';

	$sql="INSERT IGNORE INTO `Residents` (`Res_ID`, `Enq_ID`, `Status`, `Lock`, `FirstName`, `LastName`, `Clr_ID`) VALUES ('$NRes_ID', '$actionid','34', '1',  '$FName', '$LName', '96')";
if (mysqli_query($conn, $sql)) {
    echo $_POST["FName"]. ' ' . $LName . "<strong>" . "<i>" ." Resident File Created" . "</i>" . "</strong>" . "<br>";
} else {
    echo "Error Creating Resident: " . mysqli_error($conn) . "<br>" . "<br>";
}

	$sql="Select Distinct Res_ID from Residents where Enq_ID =  '$actionid'";
if (mysqli_query($conn, $sql)) {

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
$NRes_ID = $row["Res_ID"];
    }
} else {
    echo "0 results";
}

} else {
    echo "Error Locating record: " .  mysqli_error($conn);
}

	$sql="UPDATE Residents SET A_Date = '$adate' WHERE Res_ID = '$NRes_ID'";
if (mysqli_query($conn, $sql)) {
} else {
    echo "Error updating Admission Date: " . mysqli_error($conn) . "<br>" . "<br>";
}
    echo "File Number: " . $NRes_ID . "<strong>" . "<i>" ." Admission Date Entered as " . "</i>" . "<strong>" . $adate . "</strong>" . "<br>";
// intake start
	$sql="Select Distinct ID from Medical where Enq_ID =  '$actionid'";
if (mysqli_query($conn, $sql)) {

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
$Medical_ID = $row["ID"];
    }
} else {
    echo "0 results";
}

} else {
    echo "Error Locating Medical record: " .  mysqli_error($conn);
}

	$sql="INSERT IGNORE INTO Medical_Intake_Assess (Medical_ID, Res_ID, Enq_ID) VALUES ('$Medical_ID', '$NRes_ID', '$actionid')";
if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ." Medical Assessment Record Created" . "</i>" . "</strong>" . "<br>";
} else {
    echo "Error creating Medical Assessment Record: " . mysqli_error($conn) . "<br>" . "<br>";
}

	$sql="INSERT IGNORE INTO S_Worker_Intake_Assess (Medical_ID, Res_ID, Enq_ID) VALUES ('$Medical_ID', '$NRes_ID', '$actionid')";
if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ." Social Worker Assessment Record Created" . "</i>" . "</strong>" . "<br>";
} else {
    echo "Error creating Social Worker Assessment Record: " . mysqli_error($conn) . "<br>" . "<br>";
}

	$sql="INSERT IGNORE INTO Clr_Intake_Assess (Medical_ID, Res_ID, Enq_ID) VALUES ('$Medical_ID', '$NRes_ID', '$actionid')";
if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ." Counsellor Assessment Record Created" . "</i>" . "</strong>" . "<br>";
} else {
    echo "Error creating Counsellor Assessment Record: " . mysqli_error($conn) . "<br>" . "<br>";
}

// intake end
	$sql="UPDATE Enquiry SET Resident_Number = '$NRes_ID' WHERE ID = '$actionid'";
if (mysqli_query($conn, $sql)) {
} else {
    echo "Error updating Resident No in Enquiry File: " . mysqli_error($conn) . "<br>" . "<br>";
}
    echo "File Number: " . $NRes_ID . "<strong>" . "<i>" ." Linked to Enquiry: " . "</i>" . "<strong>" . $actionid . "</strong>" . "<br>";

	$sql="select
	concat(`FirstName`, ' ', `LastName`) as `nom`,
    concat(`FirstName`, ' ', left(`LastName`, 1), '.') as `name_alias`,
    (select
		`ID_Res_ID`
	from
		`papa`.`ID_Res_ID`
	where
		`papa`.`ID_Res_ID`.`Enq_ID` = `papa`.`Residents`.`Enq_ID`) as `ID_Res_ID`
from
	`papa`.`Residents`
where
	`papa`.`Residents`.`Res_ID` = $NRes_ID;";
if (mysqli_query($conn, $sql)) {

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
$nom = $row["nom"];
$name_alias = $row["name_alias"];
$ID_Res_ID = $row["ID_Res_ID"];
    }
} else {
    echo "0 results";
}

} else {
    echo "Error Selecting Tuck record: " .  mysqli_error($conn);
}

	$sql="insert ignore into `dolibarrdebian`.`llx_societe`
(`rowid`, `nom`, `name_alias`, `entity`, `status`, `code_client`, `fk_pays`, `fk_account`, `fax`, `socialnetworks`, `client`, `tva_assuj`, `tms`, `datec`)
values
('$NRes_ID', '$nom', '$name_alias', '1', '1', '$ID_Res_ID', '205', '1', '$NRes_ID', '[]', '1', '1', '$adate', '$adate');";
if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ." Tuck Account Created" . "</i>" . "</strong>" . "<br>";
} else {
    echo "Error Creating Tuck Account: " . mysqli_error($conn) . "<br>" . "<br>";
}

	$sql="INSERT IGNORE INTO Bans (Res_ID, Phone_Priv) VALUES ('$NRes_ID', '0')";
if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ." Privileges Account Created" . "</i>" . "</strong>" . "<br>";
} else {
    echo "Error updating Privileges: " . mysqli_error($conn) . "<br>" . "<br>";
}

	$sql="INSERT IGNORE INTO Med_Acc (Res_ID, Credit, Credit_Desc) VALUES ('$NRes_ID','500', 'Opening Balance')";
if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ." Medical Account Created" . "</i>" . "</strong>" . "<br>";
} else {
    echo "Error updating Medical Account: " . mysqli_error($conn) . "<br>" . "<br>";
}

	$sql="INSERT IGNORE INTO Photo (Photo, FirstName, LastName, Res_ID) VALUES ('$uimage', '$FName', '$LName', '$NRes_ID')";
if (mysqli_query($conn, $sql)) {
    echo "<strong>" . "<i>" ." Photo Account Created" . "</i>" . "</strong>" . "<br>";
} else {
    echo "Error updating Image: " . mysqli_error($conn) . "<br>" . "<br>";
}

echo ' Accounts Linked and Updated' . "<br>";

$records = array(
    "0" => array("1"),
    "1" => array("3"),
    "2" => array("4"),
    "3" => array("5"),
    "4" => array("6"),
    "5" => array("7"),
    "6" => array("16"),
    "7" => array("33"),
    "8" => array("34"),
    "9" => array("35"),
    "10" => array("36"),
    "11" => array("37"),
    "12" => array("38"),
    "13" => array("39"),
    "14" => array("40"),
    "15" => array("41"),
    "16" => array("88"),
    "17" => array("89"),
    "28" => array("95")
);

if(is_array($records)){
    foreach ($records as $row) {
        $Media_ID = mysqli_real_escape_string($conn, $row[0]);

        $query ="INSERT IGNORE INTO `Loan` (`Resident_ID`, `Identified`, `Identified_By`, `Media_ID`) VALUES ($NRes_ID, curdate(), $operator,  '". $Media_ID."')";
        mysqli_query($conn, $query);
//echo "Query " . $query;
    }
}

$query = "update Loan set `Loan_Date` = curdate(), `Allocater` = $operator where `Resident_ID` = $NRes_ID and `Media_ID` = 1;";
        mysqli_query($conn, $query);
//echo "Query " . $query;

include("/var/www/html/papa/conn.php");
$result = mysqli_query($conn,"call New_Admission_Make_telegram()");
      $maxsize = 262144000; // 250MB
if ($result){
echo    "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> 
        Telegram sent to Group. </div>"; 
}

else {
    echo "The query failed because of: " . mysqli_error($conn); 
}

$conn->close();

header("Location: telegrammin.php");
?>
<!-- //$conn->close();
?>-->
</h2>
</form>
</body>
</html>

</body>

