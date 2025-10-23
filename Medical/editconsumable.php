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
  #edited_Details {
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
#edited_Details:focus {
    background-color:white;
    color:black;
    width:900px;
    height:60px;
    font-size:12px;
}

  #new_Details {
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
#new_Details:focus {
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
    
    <a href="Resident_Consumables.php?resid=<?php echo $resid; ?>" target="_self" class="btn btn-info">Reset</a>    <div class="col-xs-12">
 <div class="alert alert-success">Please Enter New Information</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$consumable_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='editconsumable.php?function=edited' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
$sql = "select 
    `consumable_Item` as `Item_ID`,
	(select
		`Item`
	from 
		`Medical_Consumables`
	where
		`Resident_Consumables`.`consumable_Item` = 						`Medical_Consumables`.`ID`) as `Item`,
    `Quantity`,
    `ID`,
    `Jnl_Month`,
    `Jnl_Year`
from 
	`Resident_Consumables` 
where
	`ID` = $consumable_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Item</td>";
?>
             	<td><select id='edited_Item' name='edited_Item' >
                      <option value='<?php echo $row[0]; ?>' ><?php echo $row[1]; ?></option> 
                    <?php
                    $insql="SELECT `ID`, `Item` FROM `papa`.`Medical_Consumables` order by `Item`;";
                    $inresult = dbQuery($insql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($inrow = dbFetchAssoc($inresult)) {
                                    echo ("<option value=\"{$inrow['ID']}\" " . ($bmenu == $inrow['ID'] ? " selected" : "") . ">{$inrow['Item']}</option>");
                                }
                                ?>
                            </select></td>
<?php
echo "<tr>";
echo "  <td>Quantity</td>";
echo "  <td><input type='number' id='edited_Details' name='edited_Quantity' step='.01' value='".$row[2]."'/></td>"; // changeable
echo "</tr>";

echo "</tr>";
echo "</table>";
echo "<input name='new_Month' value='".$row[4]."' type='hidden'/>";
echo "<input name='new_Year' value='".$row[5]."' type='hidden'/>";

}
echo "</table>";
echo "<input name='consumable_id' value='$consumable_id' type='hidden'/>";
echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "edited") {
$resid = $_POST["resid"];
$edited_Item = $_POST["edited_Item"];
$edited_Quantity = $_POST["edited_Quantity"];
$consumable_id = $_POST["consumable_id"];
$new_Month = $_POST["new_Month"];
$new_Year = $_POST["new_Year"];
$sql = "update `Resident_Consumables` set `consumable_Item` = '$edited_Item', `Quantity` = $edited_Quantity where ID = $consumable_id;";
mysqli_query($db, $sql);
//echo $sql . "resid " . $resid . "month " . $new_Month . "year " . $new_Year;
header('Location: Resident_Consumables.php?resid=' . $resid . '&new_Month=' . $new_Month . '&new_Year=' . $new_Year);
}

if ($function == "new") {
$new_Year=date("Y");
echo "<form action='editconsumable.php?function=new_done' method='POST'>";
echo "<table class='table table-striped table-bordered'>";
echo "<tr>";
echo "  <td> Month</td>";
?>
<td><select name="new_Month" id="new_Month">
	<option value=<?php echo date("m");?>><?php echo date("M");?></option>
	<option value="1">January</option>
	<option value="2">February</option>
	<option value="3">March</option>
	<option value="4">April</option>
	<option value="5">May</option>
	<option value="6">June</option>
	<option value="7">July</option>
	<option value="8">August</option>
	<option value="9">September</option>
	<option value="10">October</option>
	<option value="11">November</option>
	<option value="12">December</option>
</select>
</td>
<?php
echo "</tr>";

echo "<tr>";
echo "  <td> Year</td>";
echo "  <td><input type='number' name='new_Year' min='2018' step='1' value= '$new_Year'/></td>"; // changeable
echo "</tr>";
echo "<tr>";
echo "  <td> Item</td>";
?>
             	<td><select id='new_Item' name='new_Item' >
                      <option value='' >---Select Item---</option> 
                    <?php
                    $insql="SELECT `ID`, `Item` FROM `papa`.`Medical_Consumables` order by `Item`;";
                    $inresult = dbQuery($insql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($inrow = dbFetchAssoc($inresult)) {
                                    echo ("<option value=\"{$inrow['ID']}\" " . ($bmenu == $inrow['ID'] ? " selected" : "") . ">{$inrow['Item']}</option>");
                                }
                                ?>
                            </select></td>
<?php
echo "<tr>";
echo "  <td>Quantity</td>";
echo "  <td><input type='number' name='new_Quantity' min='0' step='.01' value='0.00'/></td>"; // changeable
echo "</tr>";

echo "</table>";

echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}


if ($function == "new_done") {
$resid = $_POST["resid"];
$new_Item = $_POST["new_Item"];
$new_Quantity = $_POST["new_Quantity"];
$new_Month = $_POST["new_Month"];
$new_Year = $_POST["new_Year"];
$sql = "insert into `Resident_Consumables` 
	(`Res_ID`, 
	`Enq_ID`,
	`consumable_Item`,
	`Quantity`,
	`Clr`,
	`Jnl_Month`,
	`Jnl_Year`,
	`Mod_Date`) 
values 
	($resid, 
    (select
		`Enq_ID`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = $resid), 
	$new_Item,
	$new_Quantity,
	'$operator',
	$new_Month,
	$new_Year,
	now());";
//echo $sql;
mysqli_query($db, $sql);
 header('Location: Resident_Consumables.php?resid=' . $resid . '&new_Month=' . $new_Month . '&new_Year=' . $new_Year);
}


?>
