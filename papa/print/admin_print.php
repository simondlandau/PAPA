<?php 
	session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
	?>
<?php 
include('../mysqli_connect.php');

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 30"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

?>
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
}(" - Adminstration - View & Print - "));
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

<form class="form" method = "post" action="doc_print.php" class="container">
    <h1><br><span style="font-family: Comic Sans MS; font-size:24px; color:<?php echo $bgtext ?>"> Administration - View & Print<br></h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>

     <fieldset>
  
  	<div class="input-group">
<table>
 
<!--     STARTS LOCATION SCRIPTS -->
		<td>  <label for="Status"><strong>Status:</strong></label></td>
               	<td><select id="Status" name="Status" >
                                 <option value="<?php echo $Status_ID; ?>" ><?php echo $Status; ?></option> 
                    <?php
                    $sql="select `ID`, `Admin_Status` from `YNU` where `ID` < 4;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Country
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Admin_Status']}</option>");
                                }
                                ?>
                            </select></td>

		<td>  <label for="Resident"><strong>Name:</strong></label></td>
		<td><select id="Resident" name="Resident">
                                 <option value="<?php echo $ID; ?>" ><?php echo $FirstName; ?></option> 
		</select></td>

<!--		<td>  <label for="Town"><strong>Town:</strong></label></td>
		<td><select id="Town" name="Town">
                                 <option value="<?php echo $Town_ID; ?>" ><?php echo $Town; ?></option> 
		</select></td> -->
 <!--     ENDS LOCATION SCRIPTS -->
 			<td>  <label for="Document"><strong>Document:</strong></label></td>
               	<td><select id="Document" name="Document" >
                                 <option value="<?php echo $Document_ID; ?>" ><?php echo $Document; ?></option> 
                    <?php
                    $sql="select `ID`, `Doc_Name` from `YNU` where `ID` < 15;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Country
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['Doc_Name']}</option>");
                                }
                                ?>
                            </select></td>
</table>
	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
			<button class="btn" type="submit" id="save" name="save" >View & Print</button><a class="buttonstep" href="admin_print.php" target="_self">Reset</a>
</fieldset>
  </form>
</div></div></div>
<footer id="footer">
  <div id="footer-content">© 2021 papa All Rights Reserved.</div>
</footer>

 </body>

