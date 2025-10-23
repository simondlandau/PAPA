<?php
// Initialize the session
session_start();
//ob_start;
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
 
// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
 
// Include config file
require_once "./config.php";
	include('./database.php');
	
// Define variables and initialize with empty values
$new_password = $confirm_password = "";
$new_password_err = $confirm_password_err = "";

$operator=$_GET["id"];
$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($link,$sql);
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
		$client = mysqli_query($link,$clientsql);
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








// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Validate new password
    if(empty(trim($_POST["new_password"]))){
        $new_password_err = "Please enter the new password.";     
    } elseif(strlen(trim($_POST["new_password"])) < 6){
        $new_password_err = "Password must have at least 6 characters.";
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
            $param_id = $_POST['ID'];

            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Password updated successfully. Destroy the session, and redirect to login page
//                session_destroy();
                header("location: /papa/counsellor.php");
//                ob_end_flush();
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
<html>
<head>
<link rel="stylesheet" href="../Medical/bootstrap.min.css" type='text/css' />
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
    <div class="col-xs-12">
 <div class="alert alert-warning">Change Password for <?php echo $cfname . " " . $clname ?></div>
</div>
 <font face="Arial, sans-serif">
			<font size="4" color="grey" style="font-size: 12pt">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . "?id=" . $ID; ?>" method="post"> 
   	<div class="input-group">
            <div class="form-group <?php echo (!empty($new_password_err)) ? 'has-error' : ''; ?>">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control" value="<?php echo $new_password; ?>">
                <span class="alert alert-info"><?php echo $new_password_err; ?></span>
            </div>
 <font face="Arial, sans-serif">
			<font size="4" color="grey" style="font-size: 12pt">
           <div class="form-group <?php echo (!empty($confirm_password_err)) ? 'has-error' : ''; ?>">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control">
                <span class="alert alert-info"><?php echo $confirm_password_err; ?></span>
            </div></div>
            <div class="form-group">
            <input type="hidden" name="ID" value="<?php echo $ID; ?>">
                <input type="submit" class="btn btn-primary" value="Submit">
                <a class="btn btn-light" href="/papa/counsellor.php">Cancel</a>
            </div>
   	</form>
</div><footer id="footer">
<footer id="footer">
<?php include('./footer.php'); ?>
</footer>
  </div>
</footer>
</body>
</html>
