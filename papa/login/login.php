<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Initialize the session
session_start();
// Check if the user is already logged in, if yes then redirect him to welcome page
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: /papa/call_papa_menu.php");
    exit;
}
 
// Include config file
require_once "../config.php";
 
// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = "";
 
// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
 
    // Check if username is empty
    if(empty(trim($_POST["username"]))){
        $username_err = "Please enter Your First Name.";
    } else{
        $username = trim($_POST["username"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter your password.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Validate credentials
    if(empty($username_err) && empty($password_err)){
        // Prepare a select statement
        $sql = "SELECT ID, username, password FROM Counsellors WHERE username = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            
            // Set parameters
            $param_username = $username;
            
            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Store result
                mysqli_stmt_store_result($stmt);
                
                // Check if username exists, if yes then verify password
                if(mysqli_stmt_num_rows($stmt) == 1){                    
                    // Bind result variables
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                    if(mysqli_stmt_fetch($stmt)){
                        if(password_verify($password, $hashed_password)){
                            // Password is correct, so start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;                            
                            $_SESSION['breadcrumb'] = ' /papa/call_papa_menu.php';
                            
      // Store login Date and Time
     
$logsql="UPDATE Counsellors SET last_login =now() WHERE Counsellors.ID='$id'";
		mysqli_query($link, $logsql);      

                           // Redirect user to welcome page
                            header("location: /papa/call_papa_menu.php");
                        } else{
                            // Display an error message if password is not valid
                            $password_err = "The password you entered was not valid." ;
                        }
                    }
                } else{
                    // Display an error message if username doesn't exist
                    $username_err = "No account found with that User Name.";
                }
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
<!-- <link rel="stylesheet" href="/papa/men_resp.css" type='text/css' /> -->
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - DOH Login - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
      <link rel="stylesheet" href="/papa/login/css/bootstrap.css"> 
<!--    <style type="text/css">
        body{ font: 14px sans-serif; }
        .wrapper{ width: 1024px; padding: 20px; }
    </style> -->
    <style>
    .input-group
      #username {
    background-color:lightgrey;
    color:blue;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#username:focus {
    background-color:lightblue;
    color:white;
    width:150px;
    height:20px;
    font-size:12px;
    }
  #password {
    background-color:lightgrey;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#password:focus {
    background-color:lightblue;
    width:150px;
    height:20px;
    font-size:12px;
}
.btn-warning {
  color: white;
  background-color: blue;
  border-color: #ffc107;
}

.btn-warning:hover {
  color: blue;
  background-color: lightgrey;
  border-color: #d39e00;
}

.btn-warning:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);
}
.btn-step {
  color: blue;
  background-color: lightblue;
  border-color: #ffc107;
}

.btn-step:hover {
  color: white;
  background-color: blue;
  border-color: #d39e00;
}

.btn-warning:step, .btn-warning.focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);
}
</style>
</head>
<body>
    <div class="wrapper">
  <div id="content">
 <div class="bg-img">
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<div class="main">
<!--    <div class="d1"></div> -->
    <div class="d2"></div>
<!--   <div class="d3"></div> -->
    <div class="d4"></div>  

 <font face="Arial, sans-serif">
			<font size="4" color="cyan" style="font-size: 36pt">
         🚯 Paperless Patient Administration - Login</font>
 <font face="Arial, sans-serif">
			<font size="4" color="cyan" style="font-size: 18pt">
<p>	Please fill in your credentials to login.</font></p>
 <font face="Arial, sans-serif">
			<font size="4" color="cyan" style="font-size: 12pt">

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
   	<div class="input-group">
         <div class="form-group <?php echo (!empty($username_err)) ? 'has-error' : ''; ?>">
                <label>First Name</label></br></font>
                <input type="text" id= "username" name="username" class="form-control" value="<?php echo $username; ?>">
                <span class="help-block"><?php echo $username_err; ?></span>
            </div>    </br>
 <font face="Arial, sans-serif">
			<font size="4" color="cyan" style="font-size: 12pt">
            <div class="form-group <?php echo (!empty($password_err)) ? 'has-error' : ''; ?>">
                <label>Password</label></font>
                <input type="password" id="password" name="password" class="form-control">
                <span class="help-block"><?php echo $password_err; ?></span>
            </div></div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value=" 🌞 Login">
            </div>
</form></div><footer id="footer">
<!--             <p>Don't have an account? <a href="register.php">Sign up now</a>.</p> -->
    <p>
            <a href="/papa/Examples.php" class="btn btn-warning"> 📺 Tutorials</a>
            <a href="/papa/humour.php" class="btn btn-warning"> 🗿 Humour</a>
            <a href="/register/resident.php" class="btn btn-step"> 👣 Resident Stepwork Login</a>
            </p>

        </form></div>
        
        </div>
        
  <div id="footer-content">© 2020-<?php echo date("Y");?> DOH All Rights Reserved.</div>
</footer>
</body>
</html>
