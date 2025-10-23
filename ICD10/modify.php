<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
	?>
<?php 
include('../papa/mysqli_connect.php');
$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 3"; 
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
  background-image: url("<?php echo "../papa/login/uploads/" . $image ?>");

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
  background-color: #07B7F4;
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


.buttonstep:hover {
  background-color: #C7CA01;
 color: #07B7F4;
}

.btn {
  background-color: grey;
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


.btn:hover {
  background-color: cyan;
 color: grey;
}

</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - ICD10 Codes - Modify Input Screen - "));
</script>
<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
<form class="form" method = "post" action="upload.php" enctype="multipart/form-data" class="container">

    <h1>	<span style="font-family: Comic Sans MS; font-size:24px; color:<?php echo $bgtext ?>">ICD10 Codes - Add / Change Background Image & Text Colour</h1>
     <button type="submit" id="save" name="save" class="buttonstep">Save</button>
	<a class="btn" href="index.php" target="_self">Continue</a>

 	<fieldset>
<table>
	<thead>
		<tr>
			<th><strong><span style="font-family: Comic Sans MS; font-size:14px; color:<?php echo $bgtext ?>">Upload Image</strong></th>
			<th><strong><span style="font-family: Comic Sans MS; font-size:14px; color:<?php echo $bgtext ?>">Available Images</strong></th>
			<th><strong><span style="font-family: Comic Sans MS; font-size:14px; color:<?php echo $bgtext ?>"></strong></th>
			<th><strong><span style="font-family: Comic Sans MS; font-size:14px; color:<?php echo $bgtext ?>">Log Text Colour</strong></th>
		</tr>
	</thead>
<tr>
<td>	<div class="input-group">
	<span style="font-family: Comic Sans MS; font-size:16px; color:<?php echo $bgtext ?>">Upload Photo:</a>
      <input class="w3-input w3-border" name='fileToUpload' id="fileToUpload" type='file' placeholder="Add  Image" value=""> </td>
      <div>
	<td>

	<div class="input-group">
	<span style="font-family: Comic Sans MS; font-size:16px; color:<?php echo $bgtext ?>">Select Photo:</a>
	<select id="newbg" name="newbg">
      <option value="<?php echo $image ?>"><?php echo $image ?></option>
  <?php 
       foreach(glob(dirname(__FILE__) . '/uploads/*') as $filename){
       $filename = basename($filename);
       echo "<option value='" . $filename . "'>".$filename."</option>";
    }
?>

</select> 
	<br></div>
	
</td>

	<td>

<!-- START COLOUR TEST -->
<td>	<div class="input-group">
	<span style="font-family: Comic Sans MS; font-size:16px; color:lime">Select Colour:</a>
	      <input class="w3-input w3-border" name='txtcolor' id="txtcolor" type='color' value="<?php echo $bgtext ?>"></td>
      <div><br>
	<td>
<!-- END COLOUR TEST -->


<!-- HOLD OLD COLOUR TEST 
  	<div class="input-group">
                                                       <select id="txtcolor" name="txtcolor" required>
                                 <option value="" >-- Select Colour --</option>
                    <?php
			$sql="select ID, cssname, hex from CSS_Colours order by cssname";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM CSS_Colours
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['cssname']}\" " . ($smenu == $row['cssname'] ? " selected" : "") . ">{$row['cssname']}</option>");
                                }
                                ?>
                            </select>
	</div><br>
</td>	
<!-- HOLD OLD COLOUR TEST -->

      </table><div>
    </fieldset>
  </form>
  	<?php if (isset($_SESSION['message'])): ?>
		<div class="msg">
			<?php 
				echo $_SESSION['message']; 
				unset($_SESSION['message']);
			?>
		</div>
	<?php endif ?>

  <div>

 </body>

