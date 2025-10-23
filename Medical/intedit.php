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
<link rel="stylesheet" href="bootstrap.min.css" type='text/css' />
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
  #edited_Reason {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:900px;
    height:60px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#edited_Reason:focus {
    background-color:white;
    color:black;
    width:900px;
    height:60px;
    font-size:12px;
}

  #new_Reason {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:900px;
    height:60px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#new_Reason:focus {
    background-color:white;
    color:black;
    width:900px;
    height:60px;
    font-size:12px;
}

</style>
<?php
$resid = $_GET["resid"];
?>
<div class="container">
<div class="col-md-12 head"><div class="float-centre"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="Medical_Intervention.php?resid=<?php echo $resid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-success">Please Enter New Information</div>
</div>
<?php
$function = $_GET["function"];
$medical_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='intedit.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
	`Int_Date`,
	`Practitioner`,
	`Reason`,
	`Script` as `Script_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`Script` = `YNU`.`ID`) as `Script`,
	`Obtained` as `Obtained_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`Obtained` = `YNU`.`ID`) as `Obtained`,
	`Follow_Up` as `Follow_Up_ID`,
	(select
		`YNU`
	from
		`YNU`
	where
		`Follow_Up` = `YNU`.`ID`) as `Follow_Up`,
	`Follow_Up_Date`,
	`ID`
from 
	`Medical_Intervention` 
where
	`ID` = $medical_id
order by 
	`Medical_Intervention`.`Int_Date`;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Date</td>";
echo "  <td><input type='date' name='edited_Int_Date' value='".$row[0]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Practitioner</td>";
echo "  <td><input type='text' name='edited_Practitioner' value='".$row[1]."'/></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Reason</td>";
echo "  <td><input type='textarea' id='edited_Reason' name='edited_Reason' value='".$row[2]."'/></textarea></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Script</td>";
?>
             	<td><select id="edited_Script" name="edited_Script" >
                      <option value="<?php echo $row[3]; ?>" ><?php echo $row[4]; ?></option> 
                    <?php
                    $insql="SELECT `ID`, `YNU` FROM `papa`.`YNU` where `ID` = 1 or `ID` = 3 order by `ID`;";
                    $inresult = dbQuery($insql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($inrow = dbFetchAssoc($inresult)) {
                                    echo ("<option value=\"{$inrow['ID']}\" " . ($bmenu == $inrow['ID'] ? " selected" : "") . ">{$inrow['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<?php

echo "<tr>";
echo "  <td>Obtained</td>";
?>
             	<td><select id="edited_Obtained" name="edited_Obtained" >
                      <option value="<?php echo $row[5]; ?>" ><?php echo $row[6]; ?></option> 
                    <?php
                    $insql="SELECT `ID`, `YNU` FROM `papa`.`YNU` where `ID` = 1 or `ID` = 3 order by `ID`;";
                    $inresult = dbQuery($insql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($inrow = dbFetchAssoc($inresult)) {
                                    echo ("<option value=\"{$inrow['ID']}\" " . ($bmenu == $inrow['ID'] ? " selected" : "") . ">{$inrow['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<?php

echo "<tr>";
echo "  <td>Follow up</td>";
?>
             	<td><select id="edited_Follow_Up" name="edited_Follow_Up" >
                      <option value="<?php echo $row[7]; ?>" ><?php echo $row[8]; ?></option> 
                    <?php
                    $insql="SELECT `ID`, `YNU` FROM `papa`.`YNU` where `ID` = 1 or `ID` = 3 order by `ID`;";
                    $inresult = dbQuery($insql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($inrow = dbFetchAssoc($inresult)) {
                                    echo ("<option value=\"{$inrow['ID']}\" " . ($bmenu == $inrow['ID'] ? " selected" : "") . ">{$inrow['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<?php

echo "<tr>";
echo "  <td>Follow up date</td>";
echo "  <td><input type='date' name='edited_Follow_Up_Date' value='".$row[9]."'/></td>"; // changeable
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
$edited_Int_Date = $_POST["edited_Int_Date"];
$edited_Practitioner = $_POST["edited_Practitioner"];
$edited_Reason = $_POST["edited_Reason"];
$edited_Script = $_POST["edited_Script"];
$edited_Obtained = $_POST["edited_Obtained"];
$edited_Follow_Up = $_POST["edited_Follow_Up"];
$edited_Follow_Up_Date = $_POST["edited_Follow_Up_Date"];
$medical_id = $_POST["medical_id"];
$edited_Int_Date = !empty($edited_Int_Date) ? "$edited_Int_Date" : "NULL";
$edited_Follow_Up_Date = !empty($edited_Follow_Up_Date) ? "'$edited_Follow_Up_Date'" : "NULL";
$sql = "update `Medical_Intervention` set `Int_Date` = '$edited_Int_Date',  `Practitioner` = '$edited_Practitioner', `Reason` = '$edited_Reason',  `Script` = '$edited_Script', `Obtained` = '$edited_Obtained', `Follow_Up` = '$edited_Follow_Up', `Follow_Up_Date` = ".$edited_Follow_Up_Date." where ID = $medical_id;";
mysqli_query($db, $sql);
//echo $sql;
header('Location: Medical_Intervention.php?resid=' . $resid);
}

if ($function == "new") {
echo "<form action='intedit.php?function=new_done' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
echo "<tr>";
echo "  <td>Practitioner</td>";
echo "  <td><input type='text' name='new_Practitioner' value=''/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Reason</td>";
echo "  <td><textarea id='new_Reason' name='new_Reason' value=''/></textarea></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td>Script</td>";
?>
             	<td><select id="new_Script" name="new_Script" >
                      <option value="<?php echo $row[3]; ?>" ><?php echo $row[4]; ?></option> 
                    <?php
                    $insql="SELECT `ID`, `YNU` FROM `papa`.`YNU` where `ID` = 1 or `ID` = 3 order by `ID`;";
                    $inresult = dbQuery($insql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($inrow = dbFetchAssoc($inresult)) {
                                    echo ("<option value=\"{$inrow['ID']}\" " . ($bmenu == $inrow['ID'] ? " selected" : "") . ">{$inrow['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<?php

echo "<tr>";
echo "  <td>Obtained</td>";
?>
             	<td><select id="new_Obtained" name="new_Obtained" >
                      <option value="<?php echo $row[5]; ?>" ><?php echo $row[6]; ?></option> 
                    <?php
                    $insql="SELECT `ID`, `YNU` FROM `papa`.`YNU` where `ID` = 1 or `ID` = 3 order by `ID`;";
                    $inresult = dbQuery($insql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($inrow = dbFetchAssoc($inresult)) {
                                    echo ("<option value=\"{$inrow['ID']}\" " . ($bmenu == $inrow['ID'] ? " selected" : "") . ">{$inrow['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<?php

echo "<tr>";
echo "  <td>Follow up</td>";
?>
             	<td><select id="new_Follow_Up" name="new_Follow_Up" >
                      <option value="<?php echo $row[7]; ?>" ><?php echo $row[8]; ?></option> 
                    <?php
                    $insql="SELECT `ID`, `YNU` FROM `papa`.`YNU` where `ID` = 1 or `ID` = 3 order by `ID`;";
                    $inresult = dbQuery($insql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($inrow = dbFetchAssoc($inresult)) {
                                    echo ("<option value=\"{$inrow['ID']}\" " . ($bmenu == $inrow['ID'] ? " selected" : "") . ">{$inrow['YNU']}</option>");
                                }
                                ?>
                            </select></td></tr>
<?php

echo "<tr>";
echo "  <td>Follow up date</td>";
echo "  <td><input type='date' name='new_Follow_Up_Date' value='".$row[9]."'/></td>"; // changeable
echo "</tr>";

echo "</tr>";
echo "</table>";

echo "</table>";

echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}


if ($function == "new_done") {
$resid = $_POST["resid"];
$new_Practitioner = $_POST["new_Practitioner"];
$new_Reason = $_POST["new_Reason"];
$new_Script = $_POST["new_Script"];
$new_Obtained = $_POST["new_Obtained"];
$new_Follow_Up = $_POST["new_Follow_Up"];
$new_Follow_Up_Date = $_POST["new_Follow_Up_Date"];
$sql = "insert into `Medical_Intervention` 
	(`Res_ID`, 
	`Enq_ID`,
	`Medical_ID`,
	`Int_Date`, 
	`Practitioner`,
	`Reason`,
	`Script`,
	`Obtained`,
	`Follow_Up`,
	`Follow_Up_Date`)
values 
	($resid, 
    (select
		`Enq_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $resid), 
    (select
		`ID`
	from
		`Medical`
	where
		`Medical`.`Enq_ID` = (select
		`Enq_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $resid)),
    curdate(),
    '$new_Practitioner',
    '$new_Reason',
    '$new_Script',
    '$new_Obtained',
    '$new_Follow_Up',
     " . ($new_Follow_Up_Date==NULL ? "NULL" : "'$new_Follow_Up_Date'") . ");";
//echo $sql  . "<br> date " . $new_Follow_Up_Date;
mysqli_query($db, $sql);
 header('Location: Medical_Intervention.php?resid=' . $resid);
}


?>
