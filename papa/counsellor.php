<?php 
	session_start();
ob_start();

// include('../papa/config.php');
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

$clientsql="SELECT 
	`client_id`,
    `client_name`,
    `long_name`,
    `reg_no`,
    `footer_line_3`,
    `tel_mobile`,
    `tel_land`,
    `email`,
    `web`,
    `post_code`,
    `logo`
FROM 
	`papa`.`client`
where
	`client_id` = 1;"; 
		$client = mysqli_query($db,$clientsql);
			$n = mysqli_fetch_array($client);
			$client_name = $n['client_name'];
			$long_name = $n['long_name'];
			$reg_no = $n['reg_no'];
			$footer_line_3 = $n['footer_line_3'];
			$tel_mobile = $n['tel_mobile'];
			$tel_land = $n['tel_land'];
			$email = $n['email'];
			$web = $n['web'];
			$post_code = $n['post_code'];
			$logo = $n['logo'];

?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../Medical/bootstrap.min.css" type='text/css' />
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<style>
.roTextarea
{
   display: block;
   background-color: black;
   color: white;
   width: 10%;
   height: 100%;
   text-align:center
}

.roTextarea:hover
{
   display: block;
   background-color: red;
   color: yellow;
   width: 10%;
   height: 100%;
   text-align:center
}
.myTextarea
{
   display: block;
   background-color: lightgrey;
   width: 45%;
   height: 100%;
}

.myTextarea:hover
{
   display: block;
   background-color: lightblue;
   width: 45%;
   height: 100%;
}
footer {
  height: 25px; /* the footer's total height */
    background:#CCB76C;
    text-align: center;
    color: blue;
}
</style>
<?php
$ID = $_GET["id"];
?>
<div class="container">
<div class="col-md-12 head"><div class="float-centre"><img src=<?php echo $logo; ?> name="Client_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="/papa/call_papa_menu.php" target="_self" class="btn btn-info">Menu</a>    
    <a href="/papa/status.php" target="_self" class="btn btn-outline-primary">Staff, designation</a>    
    <a href="/papa/client.php?function=edit" target="_self" class="btn btn-outline-danger">Company data</a>    
    <a href="/papa/location.php" target="_self" class="btn btn-outline-warning">Staff, location</a>    
    <a href="/papa/vehicle.php" target="_self" class="btn btn-outline-danger">Manage Vehicles</a>    
    <div class="col-xs-12">
 <div class="alert alert-warning">Add new staff, insert <b><i>Leaving Date </i></b> to remove Staff. Change User password, login as User to amend other details.</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
?>
<?php
$sql = "select
	`ID`,
	concat(ifnull(`Salutation`,'.'), ' ', `CFName`, ' ', `CLName`) as `FName`,
    (select
		`Status`
	from
		`Status`
	where
		`Status`.`ID` = `Counsellors`.`Status`) as `Status`,
    `CFName`,
    `CLName`,
    `Salutation`,
	`Status` as `Status_ID`,
    `Email`,
    (select
		`Status_Loc`
	from
		`Status_Loc`
	where
		`Status_Loc`.`ID` = `Counsellors`.`Status_Loc`) as `Location`,
	`Status_Loc` as `Location_ID`

from
	`papa`.`Counsellors`
where
	isnull(`L_Date`)
    and
		(`Status` between 7 and 13
        or `Status` = 99)
	order by `CFName`, `CLName`;";
	echo "<a href='counsellor.php?function=new' class='btn btn-success btn-sm'><i class='plus'></i> Add Staff</a>";

echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "</div>
        </div>";

if (!isset($_GET['function'])) {
echo "<table class='table-xl table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 40%'>Name</th>
                    <th style='width: 40%'>Position</th>
                    <th colspan='2' style='width: 20%'>Action</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 1; $j < 3; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
?>
    <td>
     <a onclick="return confirm('This will remove the staff member from the system. Are you sure?')" class="btn btn-danger btn-sm" href="counsellor.php?function=remove&id=<?= $row[0] ?>">Remove</a>
     </td>
     <td>
   <a class="btn btn-warning btn-sm" href="reset-password.php?id=<?= $row[0] ?>">Change password</a>
    </td>
<?php
}
?></div>
<?php
echo "</table>";
}

if ($function == "remove") {
echo "<form action='counsellor.php?function=removed' method='POST' >";
echo "<table class='table table-striped table-bordered'>";
?>
<?php
$sql = "select
	`ID`,
    `S_Date`,
    `L_Date`,
	concat(ifnull(`Salutation`,'.'), ' ', `CFName`, ' ', `CLName`) as `FName`
from
	`papa`.`Counsellors`
where
	`ID` = $ID;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
$Sdate = date("Y-m-d\TH:i:s", strtotime($row[1]));
$Ldate = date("Y-m-d\TH:i:s", strtotime($row[2]));

echo "<tr>";
echo "  <td><b>ID</td>";
echo "  <td><input type='number' class='roTextarea' name='edited_ID' readonly value='".$row[0]."'/></td></tr><tr>";

echo "  <td><b>Name </b></td>";
echo "  <td><input type='text' class='Textarea' name='edited_FName' readonly value='".$row[3]."'/></td>"; 
echo "</tr>";
 
echo "<tr>";
echo "  <td>Start Date</td>";
echo "  <td><input type='datetime-local' name='edited_S_Date' readonly value='".$Sdate."'/></td>";
echo "</tr>";

echo "<tr>";
echo "  <td>Leave Date</td>";
echo "  <td><input type='datetime-local' name='edited_L_Date' value='".$Ldate."'/></td>"; // changeable
echo "</tr>";

echo "</table>";

}
echo "</table>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}

if ($function == "removed") {
$edited_ID = $_POST["edited_ID"];
$edited_L_Date = $_POST["edited_L_Date"];

$sql = "update `Counsellors` set 
`L_Date` = '$edited_L_Date',
`username` = NULL,
`password` = NULL
where `ID` = '$edited_ID';";
//echo $sql;
mysqli_query($db, $sql);
//header('Location: counsellor.php');
}

if ($function == "new") {
echo "<form action='counsellor.php?function=new_done' method='POST' enctype='multipart/form-data'>";
echo "<table class='table table-striped table-bordered'>";
echo "
                <tr>
                    <th style='width: 10%'></th>
                    <th style='width: 30%'>Add new Staff Member</th>
                </tr>
           ";
?>

<?php
echo "<tr>";
echo "  <td><b>Christian Name</b></td>";
echo "  <td><input type='text' class='myTextarea' name='new_CFName' required value=''/></td></tr><tr>"; 
echo "  <td><b>Surname</b></td>";
echo "  <td><input type='text' class='myTextarea' name='new_CLName' required value=''/></td></tr><tr>"; 
echo "  <td><b>Salutation</b></td>";
echo "  <td><input type='text' class='myTextarea' name='new_Salutation' value=''/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td><b>Position</b></td>";
?>
             	<td><select id="new_Status" required name="new_Status" >
                      <option value="" ></option> 
                    <?php
                    $insql="SELECT `ID`, `Status` FROM `papa`.`Status` where `ID` between 7 and 13
        or `ID` = 99 order by `ID`;";
                    $inresult = dbQuery($insql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($inrow = dbFetchAssoc($inresult)) {
                                    echo ("<option value=\"{$inrow['ID']}\" " . ($bmenu == $inrow['Status'] ? " selected" : "") . ">{$inrow['Status']}</option>");
                                }
                                ?>
                            </select></td></tr>
<?php
echo "<tr>";
echo "  <td><b>eMail</b></td>";
echo "  <td><input type='email' class='myTextarea' required name='new_Email' value=''/></td></tr><tr>"; 
echo "  <td><b>Location</b></td>";
?>
             	<td><select id="new_Location" required name="new_Location" >
                      <option value="" ></option> 
                    <?php
                    $insql="SELECT `ID`, `Status_Loc` FROM `papa`.`Status_Loc` order by `Status_Loc`;";
                    $inresult = dbQuery($insql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($inrow = dbFetchAssoc($inresult)) {
                                    echo ("<option value=\"{$inrow['ID']}\" " . ($bmenu == $inrow['Status_Loc'] ? " selected" : "") . ">{$inrow['Status_Loc']}</option>");
                                }
                                ?>
                            </select></td></tr>
<?php
echo "<tr>";
echo "  <td><b>Joining Date</b></td>";
echo "  <td><input type='date' required name='new_S_Date' value=''/></td>"; 
echo "</tr>";
echo "  <td><b>Social Worker Reg. number</td>";
echo "  <td><input type='text' class='myTextarea' name='new_SW_Reg_No' value=''/></td></tr><tr>"; 
echo "  <td><b>User Name </b><i>(for PAPA)</i></td>";
echo "  <td><input type='text' class='myTextarea' required name='new_username' value=''/></td>"; 
echo "</tr>";

echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}

if ($function == "new_done") {
$new_CFName = $_POST["new_CFName"];
$new_CLName = $_POST["new_CLName"];
$new_Salutation = $_POST["new_Salutation"];
$new_Status = $_POST["new_Status"];
$new_Email = $_POST["new_Email"];
$new_Location = $_POST["new_Location"];
$new_S_Date = mysqli_real_escape_string($db, $_POST['new_S_Date']);
$new_SW_Reg_No = $_POST["new_SW_Reg_No"];
$new_username = $_POST["new_username"];
$sql = "insert into `Counsellors` 
	(`CFName`, 
    `CLName`,
    `Salutation`,
    `Status`,
    `Email`,
    `Status_Loc`,
    `S_Date`,
    `SW_Reg_No`,
    `username`) 
values 
	('$new_CFName', 
    	'$new_CLName',
    	'$new_Salutation',
    	'$new_Status',
    	'$new_Email',
    	'$new_Location',
    	'$new_S_Date',
    	'$new_SW_Reg_No',
    	'$new_username'
    	);";
//echo "new_done " . $sql . "<br>";
mysqli_query($db, $sql);
//printf("New record has ID %d.\n", mysqli_insert_id($db));

$clrsql="SELECT 
	`S_Date`,
    `CFName`,
    `CLName`,
    `ID` as `Clr_ID`
FROM 
	`Counsellors` 
ORDER BY `ID` DESC LIMIT 1;";

					$clrrecord = mysqli_query($db,$clrsql);

		if (count($clrrecord) == 1 ) {
			$n = mysqli_fetch_array($clrrecord);
			$A_Date = $n['S_Date'];
			$FirstName = $n['CFName'];
			$LastName = $n['CLName'];
			$Clr_ID = $n['Clr_ID'];

}

/*$resupsql = "insert into `Residents` 
	(`Status`,
    `A_Date`,
    `Lock`,
    `FirstName`,
    `LastName`,
    `Clr_ID`,
    `Info_Sent`) 
values 
	('37',
    	'$A_Date',
    	'1',
    	'$FirstName',
    	'$LastName',
    	'$Clr_ID',
    	    	'1'
    	);";
echo "resupsql " . $resupsql . "<br>";
//mysqli_query($db, $resupsql);*/

$ressql="select 
	(select
		(max(`Res_ID`)) from `Residents` where `Res_ID` > 5000) as `MaxRes`;";
		
					$record = mysqli_query($db,$ressql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$MaxRes = $n['MaxRes'];
			
//echo "MaxRes " .  $MaxRes . "<br>";
}

$clrupsql = "update `Counsellors` set 
`Res_ID` = '$MaxRes'
where `ID` = '$Clr_ID';";
//echo "clrupsql " . $clrupsql . "<br>";
mysqli_query($db, $clrupsql);

$imagesql = "insert into `Image_BLOBS`
	(`Image_Name`,
	`Image_Type`,
	`enquiry_form_ID`)
values
	('light_grey',
	'#000000',
	'$Clr_ID');";
//echo "imagesql " . $imagesql . "<br>";
mysqli_query($db, $imagesql);


header('Location: counsellor.php');
}


//***********
if ($function == "password") { ?>
        <form action="counsellor.php?function=password_done" method="post"> 
   	<div class="input-group">
            <div class="form-group <?php echo (!empty($new_password_err)) ? 'has-error' : ''; ?>">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control" value="<?php echo $new_password; ?>">
                <span class="help-block"><?php echo $new_password_err; ?></span>
            </div>
 <font face="Arial, sans-serif">
			<font size="4" color="grey" style="font-size: 12pt">
           <div class="form-group <?php echo (!empty($confirm_password_err)) ? 'has-error' : ''; ?>">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control">
                <span class="help-block"><?php echo $confirm_password_err; ?></span>
            </div></div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Submit">
                <a class="btn btn-light" href="/papa/login/login.php">Cancel</a>
            </div>
        </form>
<?php
}

if ($function == "password_done") {
 
    // Validate new password
    if(empty(trim($_POST["new_password"]))){
        $new_password_err = "Please enter the new password.";     
    } elseif(strlen(trim($_POST["new_password"])) < 6){
        $new_password_err = "Password must have atleast 6 characters.";
    } else{
        $new_password = trim($_POST["new_password"]);
    }
    
    // Validate confirm password
    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Please confirm the password.";
    } else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($new_password_err) && ($new_password != $confirm_password)){
            $confirm_password_err = "Password did not match.";
        }
    }
        
    // Check input errors before updating the database
    if(empty($new_password_err) && empty($confirm_password_err)){
        // Prepare an update statement
        $sql = "UPDATE Counsellors SET password = ? WHERE id = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "si", $param_password, $param_id);
            
            // Set parameters
            $param_password = password_hash($new_password, PASSWORD_DEFAULT);
            $param_id = $_SESSION["id"];
            
            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Password updated successfully. Destroy the session, and redirect to login page
                session_destroy();
 //               header("location: login.php");
                exit();
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }
    }
    
    // Close connection
    mysqli_close($link);
}

// **********
if ($function == "delete") {
$ID = $_GET["id"];
$sql = "delete from `Status_Loc` 
where `ID` = $ID;";
//echo $sql;
//mysqli_query($db, $sql);
//header('Location: ./counsellor.php');
ob_end_flush();

    exit;
}

