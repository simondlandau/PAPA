<?php 
	session_start();
include('/var/www/html/papa/config.php');
include('/var/www/html/papa/database.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];
$drill=$_GET['drill'];
$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($link,$sql);

		if (count($logby) == 1 ) {
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];
	}

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 50"; 
		$photo = mysqli_query($link,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Resident Fire Drill - "));
</script>
	<script src="/enquiry/js/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
    <style>
      html, body {
      min-height: 100%;
      }
@font-face {

   font-family: 'myRoboto' ;
   src: url('/enquiry/fonts/Roboto/Roboto-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myPacifico' ;
   src: url('/enquiry/fonts/Pacifico/Pacifico-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myLobster' ;
   src: url('/enquiry/fonts/Lobster/Lobster-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myWindsong' ;
   src: url('/enquiry/fonts/WindSong/WindSong-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myIndie' ;
   src: url('/enquiry/fonts/Indie_Flower/IndieFlower-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myCaveat' ;
   src: url('/enquiry/fonts/Caveat/Caveat-Regular.ttf') format('truetype');

}
@font-face {

   font-family: 'myPalette' ;
   src: url('/enquiry/fonts/Palette_Mosaic/PaletteMosaic-Regular.ttf') format('truetype');

}
      body, div, form, input, select, textarea, p { 
      padding: 0;
      margin: 0;
      outline: none;
      font-family: myRoboto, Arial, sans-serif;
      font-size: 14px;
      color: #666;
      line-height: 20px;
      }
      h1 {
      position: absolute;
      margin: 0;
      font-family: myRoboto, Arial, sans-serif;
      font-size: 34px;
      color:lightgrey;
      z-index: 2;
      }
      h2 {
      position: absolute;
      margin: 0;
      font-family: myIndie, Arial, sans-serif;
      font-size: 32px;
      color: green;
      z-index: 1;
      }
      .testbox {
      display: flex;
      justify-content: center;
      align-items: center;
      height: inherit;
      padding: 20px;
      }
      form {
      width: 50%;
      padding: 20px;
      border-radius: 6px;
      background: #fff;
      box-shadow: 0 0 20px 0 #333; 
      }
      .banner {
      position: relative;
      height: 75px;
      background-image: url("../papa/Images/apply_header_left.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
}
      .banner::after {
      content: "";
      background-color: transparent;
      position: absolute;
      width: 100%;
      height: 100%;
      }
      .bannerh {
      position: relative;
      height: 50px;
      background-image: url("..//papa/Images/apply_header.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      }
      .bannerh::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.4); 
      position: absolute;
      width: 100%;
      height: 100%;
      }
      .bannerall1 {
      position: relative;
      height: 50px;
      background-image: url("/var/www/html/papa/Images/apply_all1.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      }
      .bannerall1::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.4); 
      position: absolute;
      width: 100%;
      height: 100%;
      }
      .bannerall2 {
      position: relative;
      height: 50px;
      background-image: url("/var/www/html/papa/Images/apply_all2.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      }
      .bannerall2::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.4); 
      position: absolute;
      width: 100%;
      height: 100%;
      }
      input, textarea, select {
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 3px;
      }
      input {
      width: calc(50% - 10px);
      padding: 5px;
      }
      select {
      width: 25%;
      padding: 7px 0;
      background: transparent;
      }
      textarea {
      width: calc(50% - 12px);
      padding: 5px;
      }
      .item:hover p, .item:hover i, .question:hover p, .question label:hover, input:hover::placeholder {
      color: blue;
      }
      .item input:hover, .item select:hover, .item textarea:hover {
      border: 1px solid transparent;
      box-shadow: 0 0 6px 0 #333;
      color: #333;
      }
      .item {
      position: relative;
      margin: 10px 0;
      }
      input[type="time"]::-webkit-inner-spin-button {
      margin: 2px 22px 0 0;
      }
      .btn-block {
      margin-top: 2px;
      text-align: center;
      }
      button {
      width: 125px;
      padding: 5px;
      border: none;
      border-radius: 5px; 
      color: white;
      background: blue;
      font-size: 14px;
      cursor: pointer;
      }
      button:hover {
      color:blue;
      background: lightblue;
      }
      @media (min-width: 568px) {
      .name-item, .city-item {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      }
      .name-item input, .city-item input {
      width: calc(50% - 20px);
      }
      .Age select {
      width: calc(50% - 8px);
      }
footer {
  width:100%;
  background-color:lightgrey;
  min-height:65px;    
}
.column {
  width:30%;
  background-color:lightgrey;
  height:65px;
  float:left;
  margin:0 10px;
}
#footer-content {
    background:#CCB76C;
  font-size: 10pt;
  height:10px;
    padding: 1em 0;
    text-align: center;
    color: blue;
}
#meta-links {
 width:100%;
 background-color:#75f3a1;
 float:right;   
 height:20px;
}
.editbtn {
  background-color: lightgreen;
  border: none;
  color: grey;
  padding: 1px 2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.editbtn:hover {
  background-color: green;
 color: white;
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
.msg {
	color: #D8000C;
	background-color: #FFBABA;
}
      }
footer {
  height: 25px; /* the footer's total height */
    background:#CCB76C;
    text-align: center;
    color: blue;
}
@media print  { .noprint  { display: none; } }
@media screen { .noscreen { display: none; } }
</style>
 
<body>
<?php
if ($drill == 'Ladies'):
 	$sql="SELECT
 			Res_ID,
 			Enq_ID,
 			concat(FirstName, ' ', LastName) as Res_Name
 		FROM
 			Residents
 		WHERE
 			isnull(D_Date)
 			and
 			(select
 				Male_Female
 			from
 				Enquiry
 			where
 				Enquiry.Resident_Number = Residents.Res_ID) = 'Female'
 			and
 			(Status = 28 or
 			Status = 29 or
 			Status = 34)
 		ORDER BY
 			FirstName, LastName;";
$result = mysqli_query($link, $sql); 

elseif ($drill == 'Mens'):
 	$sql="SELECT
 			Res_ID,
 			Enq_ID,
 			concat(FirstName, ' ', LastName) as Res_Name
 		FROM
 			Residents
 		WHERE
 			isnull(D_Date)
 			and
 			(select
 				Male_Female
 			from
 				Enquiry
 			where
 				Enquiry.Resident_Number = Residents.Res_ID) = 'Male'
 			and
 			(Status = 3 or
 			Status = 34)
 		ORDER BY
 			FirstName, LastName;";
$result = mysqli_query($link, $sql); 

elseif ($drill == 'Halfway'):
 	$sql="SELECT
 			Res_ID,
 			Enq_ID,
 			concat(FirstName, ' ', LastName) as Res_Name
 		FROM
 			Residents
 		WHERE
 			isnull(D_Date)
 			and
 			Status = 4
 		ORDER BY
 			FirstName, LastName;";
$result = mysqli_query($link, $sql); 

elseif ($drill == 'Staff'):
 	$sql="SELECT
 			ID as Res_ID,
 			concat(CFName, ' ', CLName) as Res_Name
 		FROM
 			Counsellors
 		WHERE
 			isnull(L_Date)
 			and ID <> 96
 		ORDER BY
 			CFName, CLName;";
$result = mysqli_query($link, $sql); 

endif
?>
    <div class="testbox">
<form class="form" action="multiinserver.php" method="POST">
        <div class="banner">
	   <h2>        papa Night Register  </h2>
	</div>
        <div class="bannerh">
	<h1> <?php echo $drill;?></h1>
	</div>
        <div class="item">
        <a class="buttonmenu" href="regeslect.php" target="_self">Select Register</a></p>
</div>

        <div class="item">

<?php
echo '<table border="1"><tr><th>Resident</th><th>Present</th><th>Location</th></tr>';
        while($res = mysqli_fetch_array($result)) { 
echo '<tr> <td>'.  $res['Res_Name'].'</td> <td> <input type="checkbox" name="resident['. $res['Res_ID'].']" value="1"></td><td>';?>
 <select id="location" name="location">
    <option disabled selected>-- Select Location --</option>
    <?php

        $records = mysqli_query($link, "select ID, Status_Loc from Status_Loc order by Status_Loc");  

        while($data = mysqli_fetch_array($records))
        {
            echo "<option value='". $data['Status_Loc'] ."'>" .$data['Status_Loc'] ."</option>";  
        }	
    ?>  
  </select></td></tr><?php

 } 
 echo '</table>'
 ?>
	<input type="hidden" name="drill" value="<?php echo $drill; ?>">
  <input type='submit' value='Submit' name='submit_button' />
</form>
<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa </a> All Rights Reserved.</div></div>
</footer>
</body>
</html>
