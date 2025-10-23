<?php 
	session_start();
// Check if the user is logged in, if not then redirect him to login page
//if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
  //  header("location: /papa/login/login.php");
    //exit;
    //}
                                $_SESSION["loggedin"] = true;
?>
<?php 
	include('/var/www/html/papa/database.php');
include('mysqli_connect.php');
$ciid = $_SESSION['id'];
		$update = false;
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$update = true;
		$sql="SELECT 
`ID`,
date(`Created`) as `created_date`,
`Cont1_Name`,
`Cont1_EMail`,
`Cont1_MNumber`
FROM `Contact_Information`
where ID = $ID;";
		$record = mysqli_query($db,$sql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$created_date = $n['created_date'];
			$Cont1_Name = $n['Cont1_Name'];
			$Cont1_EMail = $n['Cont1_EMail'];
			$Cont1_MNumber = $n['Cont1_MNumber'];
		}

	}
?>
<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<!--    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet"> -->
<!--    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="/fontawesome5/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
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
      background-image: url("/papa/Images/apply_reg1.png");      background-size: cover;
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
      background-image: url("/papa/Images/apply_reg.png");      background-size: cover;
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
      background-image: url("/papa/Images/apply_all1.png");      background-size: cover;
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
      background-image: url("/papa/Images/apply_all2.png");      background-size: cover;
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
      input[type=radio], input.other {
      display: none;
      }
      label.radio {
      position: relative;
      display: inline-block;
      margin: 5px 20px 10px 0;
      cursor: pointer;
      }
      .question span {
      margin-left: 30px;
      }
      label.radio:before {
      content: "";
      position: absolute;
      top: 2px;
      left: 0;
      width: 15px;
      height: 15px;
      border-radius: 50%;
      border: 2px solid #ccc;
      }
      #radio_5:checked ~ input.other {
      display: block;
      }
      input[type=radio]:checked + label.radio:before {
      border: 2px solid #444;
      background: #444;
      }
      label.radio:after {
      content: "";
      position: absolute;
      top: 7px;
      left: 5px;
      width: 7px;
      height: 4px;
      border: 3px solid #fff;
      border-top: none;
      border-right: none;
      transform: rotate(-45deg);
      opacity: 0;
      }
      input[type=radio]:checked + label:after {
      opacity: 1;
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
.msg {
	color: #D8000C;
	background-color: #FFBABA;
}
      }
    </style>
<script type="applijewelleryion/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<script type="text/javascript" src="js/move-top.js"></script>
       <script type="text/javascript" src="js/easing.js"></script>
		<script type="text/javascript">
			jQuery(document).ready(function($) {
				$(".scroll").click(function(event){		
					event.preventDefault();
					$('html,body').animate({scrollTop:$(this.hash).offset().top},1200);
				});
			});
		</script>
		<script type="text/javascript">
		$(document).ready(function() {
				/*
				var defaults = {
				containerID: 'toTop', // fading element id
				containerHoverID: 'toTopHover', // fading element hover id
				scrollSpeed: 1200,
				easingType: 'linear' 
				};
				*/
		$().UItoTop({ easingType: 'easeOutQuart' });
});
</script>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - papa Application - "));
</script>
	<script src="js/jquery.min.js"></script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<script src='https://www.google.com/recaptcha/api.js' async defer ></script>
</head>

<body>
    <div class="testbox">
  <form id="SignupForm" class="form" method = "post" action="apply_register_server.php">
<!--  <form id="SignupForm" class="form" method = "post" action="testapply.php"> -->
       <div class="banner">
	   <h2>        papa Treatment Centre  </h2>
	</div>
	
        <div class="bannerh">
	<h1> Resident Application</h1>
	</div>
<p><b><font size="4" style="font-size: 12pt" color="lightblue">Thank you for registering. Please provide the following information in order for us to create your application forms. As soon as this information is complete, we will email you a Welcome letter which will include a direct link to your enquiry, should you wish to amend the details.</b></font>        <div class="item">
           <p><b><i><u><font size="4" style="font-size: 12pt" color="lightblue">Your Information</i></b></u></font>
         <div class="item">
	<p><strong>Created:</strong></p>
	<input type="date" id="created_date" name="created_date" placeholder="Date" readonly value="<?php echo $created_date; ?>">
</div>
        <div class="item">
	<p><strong>Contact Name:</strong></p>
	<input type="text" id="Cont1_Name" name="Cont1_Name" placeholder="Contact" readonly value="<?php echo $Cont1_Name; ?>">
</div>
        <div class="item">
	<p><strong>Contact Number:</strong></p>
	<input type="text" id="Cont1_MNumber" name="Cont1_MNumber" placeholder="Number" readonly value="<?php echo $Cont1_MNumber; ?>">
</div>
        <div class="item">
	<p><strong>Contact Email:</strong></p>
	<input type="text" id="Cont1_EMail" name="Cont1_EMail" readonly value="<?php echo $Cont1_EMail; ?>">
</div>
           <p><b><i><u><font size="4" style="font-size: 12pt" color="salmon">Please Complete:</i></b></u></font>
        <div class="item">
	<p><strong>Patient First Name:</strong></p>
	<input type="text" id="FirstName" name="FirstName" placeholder="First" required value="<?php echo $FirstName; ?>">
</div>
        <div class="item">
	<p><strong>Patient Last Name:</strong></p>
	<input type="text" id="LastName" name="LastName" placeholder="Last" required value="<?php echo $LastName; ?>">
</div>
        <div class="item">
                    <div class="select-list">
	<p><strong>Gender:</strong></p>
		<select id="Gender" name="Gender" >
			<option required value="<?php echo $Gender_ID; ?>" ><?php echo $Gender; ?></option> 
		<?php
		$sql="select ID, Gender from YNU where ID < 4 order by Gender;";
		$result = dbQuery($sql);
			while ($row = dbFetchAssoc($result)) {
			echo ("<option value=\"{$row['Gender']}\" " . ($amenu == $row['Gender'] ? " selected" : "") . ">{$row['Gender']}</option>");
		}
		?>
	</select>	
	</div>
</div>
        <div class="item">
	<p><strong>Age:</strong></p>
	<input type="number" id="Age" name="Age" min="18" max="100" step="1" required value="<?php echo $Age; ?>">
</div>

<p>
</span>
    <div class="g-recaptcha" data-sitekey="6Lf9PLwbAAAAAPFrhgT0i3JlQd2uLm31YkknSi97"></div>
  	<?php if (isset($_SESSION['returnMsg'])): ?>
		<div class="msg">
			<?php 
				echo $_SESSION['returnMsg']; 
				unset($_SESSION['returnMsg']);
			?>
		</div>
	<?php endif ?>

	<input type="hidden" name="ID" value="<?php echo $ID; ?>">
<!-- <button class="submitbtn" type="submit" id="save" name="save" > -->
<button class="sponsoagreebtn" type="submit" id="save" name="save" >Submit Application</button>

        </form>
<a href="#" id="toTop" style="display: block;"><span id="toTopHover" style="opacity: 0;"></span> <span id="toTopHover" style="opacity: 0;"> </span></a>
        
<footer id="footer">
       <div class="column"><font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">papa Treatment Centre (Pty) Ltd</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">Registration NO.: 2016/389249/07</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">Boekenhoutskloof, Kampersrus AH</font></div>
        <div class="column"></div>
        <div class="column"><font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">Tel: +27711001639</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">info@jahara.co.za</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">www.jahara.co.za</font></div>
        <div id="meta-links">

  <div id="footer-content">© 2020-<?php echo date("Y");?> papa </a> All Rights Reserved.</div></div>
</footer>
</body>
</html>
<!-- partial -->
	<script src="js/jquery-2.1.3.min.js"></script> 
  <script  src="apply_web_js.js"></script> 
</body>
</html>
