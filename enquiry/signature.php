<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
$operator=$_SESSION["id"];
$uname=$_SESSION["username"];
$enqid=$_GET['edit'];

}

include("/var/www/html/papa/database.php");
	?>
<?php include("file-upload.php"); ?>
<?php 
include('server.php');
include("/var/www/html/papa/mysqli_connect.php");

$sql="SELECT FirstName, LastName from Enquiry where ID = $enqid"; 
		$enq = mysqli_query($db,$sql);

		if (count($enq) == 1 ) {
			$n = mysqli_fetch_array($enq);
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
}

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 40"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
}

?>
<head>
 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="css/bootstrap.min.css">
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
  background-image: url("<?php echo "uploads/" . $image ?>");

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

/* START OLD  Full-width input fields 
  input[type=text], input[type=password] {
  width: 75%;
  padding: 15px;
  margin: 5px 0 22px 0;
  border: none;
  background: #f1f1f1;
}

input[type=text]:focus, input[type=password]:focus {
  background-color: #ddd;
  outline: none;
}
/* END OLD  Full-width input fields */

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
}(" - Adminstration - Upload Signatures - "));
</script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<!-- <div id="wrapper">
  <div id="content"> -->
<div class="bg-img"><img src="/papa/Images/Banner.jpg" style="width:100%;">
<a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a><a class="buttonmenu" href="/enquiry/sigindex.php?edit=<?php echo $enqid; ?>" target="_self">Draw Another</a>
<!--     <fieldset> -->
  

<!--  <div class="container mt-5"> -->
  <div class="mx-auto bg-transparent" style="width:300px">
    <form action="" method="post" enctype="multipart/form-data" class="mb-3">
      <h3 class="text-center mb-5">Upload Signatures for <?php echo $FirstName . " " . $LastName;?></h3>

      <div class="user-image mb-3 text-center">
        <div style="width: 300px; height: 45px; overflow: hidden; background: transparent; margin: 0 auto">
          <img src="..." class="figure-img img-fluid rounded" id="imgPlaceholder" alt="">
        </div>
      </div>

      <div class="custom-file">
        <input type="file" name="fileUpload" class="custom-file-input" id="chooseFile">
        <label class="custom-file-label" for="chooseFile">Select file</label>
      </div>
<br></br>
<div>
<input class="form-control form-control-sm" type="text" placeholder="Signature Name" name="sigimage" id="sigimage" required>

<select id="sigtype" name="sigtype" required>
                      <option value="<?php echo $sigtype; ?>" ></option> 
                    <?php
                    $sql="SELECT `ID`, `sigtype` FROM `papa`.`YNU` where `ID` < 7 
and
`YNU`.`ID`
not in
	(select
		`is_res_sig`
	from
		`signatures`
	where
		`signatures`.`Enq_ID` = $enqid)
order by `ID` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['sigtype']}</option>");
                                }
                                ?>
                            </select>
			<td>  <label for="sigtype"><font face="Arial, sans-serif"><font size="2" style="font-size: 11pt">Please select Signator. </label>

</div>
	<input type="hidden" name="edit" value="<?php echo $enqid; ?>">

      <button type="submit" name="submit" class="btn btn-primary btn-block mt-4">
        Upload File
      </button>
   </form>

    <!-- Display response messages -->
    <?php if(!empty($resMessage)) {?>
    <div class="alert <?php echo $resMessage['status']?>">
      <?php echo $resMessage['message']?>
    </div>
    <?php }?>
  </div></div>

  <!-- jQuery -->
   <script src="js/jquery-3.5.1.js"></script>

  <script>
    function readURL(input) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
          $('#imgPlaceholder').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]); // convert to base64 string
      }
    }

    $("#chooseFile").change(function () {
      readURL(this);
    });
  </script>
  <div><div><div>
  <footer id="footer">
  <div id="footer-content">© 2021 papa All Rights Reserved.</div>
</footer>

 </body>

