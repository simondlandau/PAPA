<?php 
	session_start();

include('../papa/mysqli_connect.php');
include('../papa/database.php');

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];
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
<link rel="stylesheet" href="../Medical/bootstrap.min.css" type='text/css' />
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<style>
footer {
  height: 25px; /* the footer's total height */
    background:#CCB76C;
    text-align: center;
    color: blue;
}
</style>
<?php
$resid = $_GET["resid"];
?>
<div class="container">
<div class="col-md-12 head"><div class="float-centre"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="Amend_Res_Details.php?resid=<?php echo $resid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-warning">Alter Data - This will overwrite the existing values in the <b><i>Original</i></b> forms.</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$medical_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='amend.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "SELECT 
	`Res_ID`, 
	`A_Date`,
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`) as `ID_Res_ID`,	
	`FirstName`,
	`LastName`,
	ifnull((select
		`ID_No`
		from
    `Enquiry`
		where
	`Enquiry`.`Resident_Number` = `Residents`.`Res_ID`), 'Not Supplied') as `ID_No`,
	ifnull((select
		`Children`
		from
    `Enquiry`
		where
	`Enquiry`.`Resident_Number` = `Residents`.`Res_ID`), 'Unknown') as `Children`,
	(select
		`Marital`
		from
    `Enquiry`
		where
	`Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) as `Marital_ID`,
    (select
		`Marital`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = (select
					`Marital`
					from
					`Enquiry`
					where
					`Enquiry`.`Resident_Number` = `Residents`.`Res_ID`)) as `Marital`,
	DATE((select
			`DOB`
		from
			`Enquiry`
		where
			`Enquiry`.`Resident_Number` = `Residents`.`Res_ID`)) as `DOB`,
	ifnull((select
		`Age`
		from
    `Enquiry`
		where
	`Enquiry`.`Resident_Number` = `Residents`.`Res_ID`), 'Unknown') as `Age`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $medical_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
$Tdate = date("Y-m-d\TH:i:s", strtotime($row[1]));
echo "<tr>";
echo "  <td>Admission Date</td>";
echo "  <td><input type='datetime-local' name='edited_A_Date' value='".$Tdate."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>First Name</td>";
echo "  <td><input type='text' name='edited_FirstName' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Last Name</td>";
echo "  <td><input type='text' name='edited_LastName' value='".$row[4]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>ID No</td>";
echo "  <td><input type='text' name='edited_IDNo' value='".$row[5]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Age</td>";
echo "  <td><input type='number' name='edited_Age' min='16' max='100' step='1' value='".$row[10]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>DOB</td>";
echo "  <td><input type='date' name='edited_DOB' value='".$row[9]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Marital</td>";
?>
             	<td><select id="edited_Marital" name="edited_Marital" >
                      <option value="<?php echo $row[7]; ?>" ><?php echo $row[8]; ?></option> 
                    <?php
                    $insql="SELECT `ID`, `Marital` FROM `papa`.`YNU` where `ID` < 6 order by `ID`;";
                    $inresult = dbQuery($insql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($inrow = dbFetchAssoc($inresult)) {
                                    echo ("<option value=\"{$inrow['ID']}\" " . ($bmenu == $inrow['ID'] ? " selected" : "") . ">{$inrow['Marital']}</option>");
                                }
                                ?>
                            </select></td>
<?php
echo "<tr>";
echo "  <td>Children</td>";
echo "  <td><input type='text' name='edited_Children' value='".$row[6]."'/></td>"; // changeable
echo "</tr>";

echo "</tr>";
echo "</table>";

}
echo "</table>";
echo "<input name='medical_id' value='$medical_id' type='hidden'/>";
echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "edited") {
$resid = $_POST["resid"];
$edited_A_Date = $_POST["edited_A_Date"];
$edited_FirstName = $_POST["edited_FirstName"];
$edited_LastName = $_POST["edited_LastName"];
$edited_IDNo = $_POST["edited_IDNo"];
$edited_Age = $_POST["edited_Age"];
$edited_DOB = $_POST["edited_DOB"];
$edited_Marital = $_POST["edited_Marital"];
$edited_Children = $_POST["edited_Children"];
$medical_id = $_POST["medical_id"];
$edited_A_Date = !empty($edited_A_Date) ? "$edited_A_Date" : "NULL";
$edited_DOB = !empty($edited_DOB) ? "$edited_DOB" : "NULL";
$sql = "update `Residents` set `A_Date` = '$edited_A_Date',  `FirstName` = '$edited_FirstName', `LastName` = '$edited_LastName' where Res_ID = $medical_id;";
mysqli_query($db, $sql);
//echo $sql . "<br>";

$sqle = "update `Enquiry` set `ID_No` = '$edited_IDNo', `Age`='$edited_Age', `DOB` = '$edited_DOB', `Marital` = '$edited_Marital', `Children` = '$edited_Children' where `Resident_Number` = $resid;";
mysqli_query($db, $sqle);
//echo $sqle . "resid " . $resid;


 header('Location: Amend_Res_Details.php?resid=' . $resid);
}



?>
