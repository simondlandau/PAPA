<?php 
	session_start();
	include('mysqli_connect.php');

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /register/index.php");
    exit;
}
?>
<?php 
$operator=$_SESSION["id"];
		$existidenqid = $_GET['existname'];
		$cont1name = $_GET['cont1name'];
		

?>
<!DOCTYPE html>
<html>
<head>
<style>
body, html {
  height: 100%;
  color: salmon;
  background-color: transparent;
  
 /*     padding: 5px; */
}
  
}

* {
  box-sizing: border-box;
}

.bg-img {
  /* The image used */
  background-image: url("/register/images/bg.jpg");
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
.buttonmenu {
  background-color: lightgreen;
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


.buttonmenu:hover {
  background-color: lightblue;
 color: green;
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

</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Enquiries, Add & Amend - "));
</script>
	<script src="js/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
    <h1>Enquiries Admissions & Amendments. Attention  <?php echo " " . $cont1name. "."; ?></h1>
      <div class="table-responsive">  
           <table class="table table-bordered">
<tr>
<td width="75%"><?php
echo  $_SESSION['errmsg']
?></td>
</tr>
</table>
</div>
<a class="buttonmenu" value="Return to previous page" onClick="javascript:history.go(-1)">Please Continue</a>
    
</body>
</html>
