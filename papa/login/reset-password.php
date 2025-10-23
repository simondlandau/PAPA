<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
 
// Include config file
require_once "../config.php";
	include('../database.php');
// Define variables and initialize with empty values
$new_password = $confirm_password = "";
$new_password_err = $confirm_password_err = "";
$CName=$_SESSION["username"];
$ID=$_SESSION["id"];
$sql="select `ID`, `CFName`, `CLName`, 
`Status_Loc` as `Status_Loc_ID`,
	(select
		`Status_Loc`
	from
		`Status_Loc`
	where 
		`Status_Loc`.`ID` = `Counsellors`.`Status_Loc`) as `Status_Loc`,
`Status` as `Status_ID`,
	(select
		`Status`
	from
		`Status`
	where 
		`Status`.`ID` = `Counsellors`.`Status`) as `Status`,
	`contact`,
	`Email`,
    `username` as `sysname`,
    `Signature`,
    `Clr_Res_color`
from
	`Counsellors` where `ID` = $ID;";
	
			$record = mysqli_query($link,$sql);
			$n = mysqli_fetch_array($record);
			$CFName = $n['CFName'];
			$CLName = $n['CLName'];
			$Status_Loc = $n['Status_Loc'];
			$Status_Loc_ID = $n['Status_Loc_ID'];
			$Status_ID = $n['Status_ID'];
			$Status = $n['Status'];
			$contact = $n['contact'];
			$Email = $n['Email'];
			$sysname = $n['sysname'];
			$Signature = $n['Signature'];
			$Clr_Res_color = $n['Clr_Res_color'];

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = $ID"; 
		$photo = mysqli_query($link,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
 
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
                header("location: login.php");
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
?>
 
<!DOCTYPE html>
<html lang="en">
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
}(" - PAPA Reset Password - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
     <link rel="stylesheet" href="/papa/login/css/bootstrap.css">
<!--     <style type="text/css">
        body{ font: 14px sans-serif; }
        .wrapper{ width: 350px; padding: 20px; }
    </style> -->
</head>
<body>
    <div class="wrapper">
   <div id="content">
 <div class="bg-img">
<img src="/papa/Images/Banner.jpg" style="width:100%;">
 <font face="Arial, sans-serif">
			<font size="4" color="silver" style="font-size: 36pt">
       Paperless Patient Administration - Settings</font>
 <font face="Arial, sans-serif">
			<font size="4" color="silver" style="font-size: 18pt">
        <p>Please fill out this form to reset <?php echo htmlspecialchars($_SESSION["username"]) . "`s " ; ?> password.</p>
 <font face="Arial, sans-serif">
			<font size="4" color="grey" style="font-size: 12pt">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post"> 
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

            <h1>	<span style="font-family: Arial, sans-serif; font-size:24px; color:<?php echo $bgtext ?>"> Change Your Account Details</h1>
  <form class="form" method = "post" action="/enquiry/uplog.php" class="container">
<container>
     <fieldset>
	<div class="input-group">
   <font face="Arial, sans-serif"><font size="4" style="font-size: 10pt">
	<table>
	<tr>
		<td><label for="CFName"><strong>Name:</strong></label></td>
		<td><input type="text" id="CFName" name="CFName" value="<?php echo $CFName; ?>"></td>
		<td><label for="CLName"><strong>Surname:</strong></label></td>
		<td><input type="text" id="CLName" name="CLName"  value="<?php echo $CLName; ?>"></td>
		<td><label for="Signature"><strong>Signature:</strong></label></td>	
		<td><img title="Image - <?php echo $Status;?>" src="<?php echo "/enquiry/Clr_Signatures/" . $Signature;?>" style="width:145px;height:45px" /></td>
		<td><label for="sysname"><strong>Username:</strong></label></td>
		<td><input type="text" id="sysname" name="sysname"  value="<?php echo $sysname; ?>"></td>
	</tr>
	<tr>
		<td><label for="Email"><strong>Email:</strong></label></td>
		<td><input type="email" id="Email" name="Email" value="<?php echo $Email; ?>"></td>
		<td><label for="contact"><strong>Cell:</strong></label></td>
		<td><input type="text" id="contact" name="contact"  value="<?php echo $contact; ?>"></td>
		<td></td><td> <a class="btn btn-primary" href="/enquiry/pad/settings_Staff_index.php">Re-sign</a></br></td>
	</tr>
	<tr>
		<td>  <label for="Status"><strong>Role:</strong></label></td>
 <td><input type="text" id="Status" name="Status"  readonly value="<?php echo $Status; ?>"></td>            	
 <!-- <td><select id="Status" name="Status" >
                      <option value="<?php echo $Status_ID; ?>" ><?php echo $Status; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `Status` FROM `papa`.`Status` order by `Status` asc;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Status']}</option>");
                                }
                                ?>
                            </select></td> -->
		<td>  <label for="Location"><strong>Location:</strong></label></td>
             	<td><select id="Location" name="Location" >
                      <option value="<?php echo $Status_Loc_ID; ?>" ><?php echo $Status_Loc; ?></option> 
                    <?php
                    $sql="SELECT `ID`, `Status_Loc` FROM `papa`.`Status_Loc` order by `Status_Loc` asc;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Mediastyle
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Status_Loc']}</option>");
                                }
                                ?>
                            </select></td>
</tr></fieldset></table></div>

            <h1>	<span style="font-family: Arial, sans-serif; font-size:24px; color:<?php echo $bgtext ?>"> Change Your Background Image & Text Colour</h1>
 <?php
    if (isset($_SESSION['message']) && $_SESSION['message'])
    {
      printf('<b>%s</b>', $_SESSION['message']);
      unset($_SESSION['message']);
    }
  ?>
                   <a class="btn btn-primary" href="/papa/login/newimage.php">Upload Your Own Image</a></br>

<form class="form" method = "post" action="/enquiry/uplog.php" enctype="multipart/form-data" class="container">
<container>
<table>
	<thead>
		<tr>
			<th><strong><span style="font-family: Arial, sans-serif; font-size:14px; color:<?php echo $bgtext ?>">Loaded Images:</strong></th>
			<th><strong><span style="font-family: Arial, sans-serif; font-size:14px; color:<?php echo $bgtext ?>">Text Colour</strong></th>
		</tr>
	</thead>
<tr>
<td>	<div class="input-group">
	<span style="font-family: Arial, sans-serif; font-size:16px; color:<?php echo $bgtext ?>">Select Photo:</a>
	<select id="newbg" name="newbg">
      <option value="<?php echo $image ?>"><?php echo $image ?></option>
  <?php 
       foreach(glob(dirname(__FILE__) . '/uploads/*') as $filename){
       $filename = basename($filename);
       echo "<option value='" . $filename . "'>".$filename."</option>";
    }
?>

</select> 
	</div>
	
</td>


<td>	<div class="input-group">
	<span style="font-family: Arial, sans-serif; font-size:16px; color:<?php echo $bgtext ?>">Select Colour:</a>
	      <input class="w3-input w3-border" name='txtcolor' id="txtcolor" type='color' value="<?php echo $bgtext ?>"></td>
      <div>
	</td>
	</tr><tr>
	<thead>
		<tr>
			<th><strong><span style="font-family: Arial, sans-serif; font-size:14px; color:<?php echo $bgtext ?>">Change your Resident / Counsellor View background colour:</strong></th>
		</tr>
	</thead>
<td>	<div class="input-group">
	<span style="font-family: Arial, sans-serif; font-size:16px; color:<?php echo $bgtext ?>">Select Colour:</a>
	      <input class="w3-input w3-border" name='clrrescolor' id="clrrescolor" type='color' value="<?php echo $Clr_Res_color ?>"></td>



      </table><div><br>
      

      	<input type="hidden" name="Signature" value="<?php echo $Signature; ?>">
      	<input type="hidden" name="Status_ID" value="<?php echo $Status_ID; ?>">

    <button type="submit" id="save" name="save" class="buttonstep">Modify & Continue</button>
  </form>

  	<?php if (isset($_SESSION['message'])): ?>
	 
	  	<div class="msg"> <strong><span style="font-family: Arial, sans-serif; font-size:14px; color:<?php echo $bgtext ?>"></a>
			<?php 
				echo $_SESSION['message']; 
				unset($_SESSION['message']);
			?>
			</font>
		</div>
	<?php endif ?>

  <div></div></div></div>
</div><footer id="footer">
<footer id="footer">
<?php include('../footer.php'); ?>
</footer>
  </div>
</footer>
</body>
</html>
