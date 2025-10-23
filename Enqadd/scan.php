<?php 
	session_start();
	include('../papa/database.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('../papa/server.php');
$operator=$_SESSION["id"];

$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
	}

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);

		if (count($logby) == 1 ) {
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];
	}

?>
<!DOCTYPE html>
<html>
<head>
<style>
body, html {
  height: 100%;
  color: <?php echo $bgtext ?>;
  }

* {
  box-sizing: border-box;
}

.bg-img {
  /* The image used */
  background-image: url("<?php echo "/enquiry/uploads/" . $image ?>");

  /* Control the height of the image */
  min-height: 640px;

  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
}

  #newbg {
    background-color:transparent;
    color:<?php echo $bgtext ?>;
    border: red;
    outline:1;
    height:20px;
    transition:height 1s;
    -webkit-transition:height 1s;
}
#newbg:focus {
    height:20px;
    font-size:16px;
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

/* Set a style for the submit button */
.buttonstep {
  background-color: maroon;
  border: none;
  color: orange;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonstep:hover {
  background-color: orange;
 color: maroon;
}

.btn {
  background-color: lightblue;
  border: none;
  color: green;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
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

.btn:hover {
  background-color: green;
 color: lightblue;
}

#wrapper {
  background-color: #e3f2fd;
  min-height: 100%;
  height: auto !important;
  margin-bottom: -50px; /* the bottom margin is the negative value of the footer's total height */
}

#wrapper:after {
  content: "";
  display: block;
  height: 50px; /* the footer's total height */
}

#content {
  height: 100%;
}

#footer {
  height: 50px; /* the footer's total height */
}

#footer-content {
    background:#CCB76C;
    padding: 1em 0;
    text-align: center;
    color: blue;
}
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Adminstration - Scan - "));
</script>
	<script src="js/jquery.min.js"></script>
<script>
		$(function() {
		$("#Status").change(function() {
			  $("#Resident").load("getres.php?status=" + $("#Status").val());
			});

//		$("#Region").change(function() {
//			  $("#Town").load("getdoc.php?region=" + $("#Region").val());
//			});
});
	</script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div id="wrapper">
  <div id="content">
<div class="bg-img"><img src="/papa/Images/Banner.jpg" style="width:100%;">

  <form class="form" method = "post" action="serverscan.php" class="container">
    <h1>Scan Resident Corresponence  <?php echo " " . $cfname . "."; ?></h1><a class="btn" href="/papa/login/login.php" target="_self">Menu</a>

<container>
     <fieldset>
	<div class="input-group">
	<table>
  
		<td>  <label for="letter"><strong>Scan to Resident Folder:</strong></label></td>
             	<td><select id="letter" name="letter" required >
                      <option value="" >
                    <?php
                    $sql="SELECT `Res_ID`, concat(`FirstName`, ' ', `LastName`) as `FullName` FROM `papa`.`Residents` 
                    		where
                    		isnull(`D_Date`)
                    		and
                    		(`Status` = 3
                    		or
                    		`Status` = 4
                    		or
                    		`Status` = 28
                    		or
                    		`Status` = 29
                    		or
                    		`Status` = 34)
                    		order by `FirstName`, `LastName` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Res_ID']}\" " . ($bmenu == $row['Res_ID'] ? " selected" : "") . ">{$row['FullName']}</option>");
                                }
                                ?></select></td>
		
</tr></table></div></fieldset>	
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
	<input type="hidden" name="operator" value="<?php echo $operator; ?>">
			<button class="btn" type="submit" id="save" name="save" >Scan</button><a class="buttonmenu" href="scan.php" target="_self">Reset</a>
 </p>
  </form>
</div></div>
</container>
</div>
<footer id="footer">
  <div id="footer-content">© 2021 papa All Rights Reserved.</div>
</footer>

 </body>

