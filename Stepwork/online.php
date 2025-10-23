<?php 
	session_start();
 //Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["login"]) || $_SESSION["user"] !== true){
    header("location: /register/resident.php");
    exit;
    }
                                $resid = $_SESSION['resid'];
                                $login = $_SESSION['login'];
?>
<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/fontawesome5/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<link rel="stylesheet" href="/menucss/onlinemenuimage.css" type='text/css' />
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
  min-height:25px;    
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
.onlinebtn {
  background-color: black;
  border: none;
  color: yellow;
  padding: 5px 5px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.onlinebtn:hover {
  background-color: yellow;
 color: black;
}
.msg {
	color: #D8000C;
	background-color: #FFBABA;
}
.logresbtn {
  background-color: blue;
  border: none;
  color: lightblue;
  padding: 5px 5px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 5px 5px;
  cursor: pointer;
  border-radius: 16px;
}

.logresbtn:hover {
  background-color: blue;
 color: lightblue;
}
.msg {
	color: #D8000C;
	background-color: #FFBABA;
}
      }
    </style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - papa Application - "));
</script>
	<script src="../enquiry/js/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>

<body>
    <div class="testbox">
 <form id="SignupForm" class="form" method = "post" action="Res_Applyserver.php">
       <div class="banner">
	   <h2>        papa Treatment Centre  </h2>

	</div>
	
        <div class="bannerh">
	<h1>  Modules Available Online</h1>
	</div>
<p><font size="4" style="font-size: 12pt" color="green">
Hi <?php echo $login .". " ?><br>Please select a module from those available below. Once you have completed your module it will be sent for marking.</font> 


<div class="bannerh">
            <h1> Issued</h1>
</div>
<?php 
	include('/var/www/html/papa/database.php');
include('../enquiry/mysqli_connect.php');
$sqlout = "select 
	`Media_ID`,
	(select
		`Title`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Title`,
	(select
		`Online`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Online`,
	(select
		`Picture`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Image`
from
	`Loan`
where
	`Loan`.`Resident_ID` = $resid
    and 
    (not isnull(`Loan`.`Loan_Date`)
    and
    isnull(`Loan`.`Return_Date`)
    and
    isnull(`Loan`.`Redo_Date`)
    and
    isnull(`Loan`.`Marker_Date`)
    and
    (select
		`Online`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) is not null);";
    
$outstanding = mysqli_query($db, $sqlout); 

?>	
<div class='content'>
	<?php while ($row = mysqli_fetch_array($outstanding)) { ?>
	<div class='photo'>
	<div class='image'><a  href="<?php echo "/Stepwork/" . $row['Online'] . "?edit=" . $resid;?>" ><img title="<?php echo $row['Title'];?>" src="<?php echo "/Stepwork/" . $row['Image'];?>" style="width:90px;height:90px" /></div>
	<div class='photo-name'><?php echo$row['Title'];?></div>
	</div>
	<?php } ?> 
</div>
<div class="bannerh">
            <h1> Redo's</h1>
</div>
<?php
$sqlredo = "select 
	`Media_ID`,
	(select
		`Title`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Title`,
	(select
		`Online`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Online`,
	(select
		`Picture`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) as `Image`
from
	`Loan`
where
	`Loan`.`Resident_ID` = $resid
    and 
    (not isnull(`Loan`.`Loan_Date`)
    and
    isnull(`Loan`.`Return_Date`)
    and
    not isnull(`Loan`.`Redo_Date`)
    and
    isnull(`Loan`.`Marked_Date`)
    and
    (select
		`Online`
	from
		`Media`
	where
		`Media`.`ID` = `Loan`.`Media_ID`) is not null);";
    
$redos = mysqli_query($db, $sqlredo); 

?>	
 <div class='content'>
	<?php while ($rerow = mysqli_fetch_array($redos)) { ?>
	<div class='photo'>
	<div class='image'><a href="<?php echo "/Stepwork/" . $rerow['Online'] . "?edit=" . $resid;?>" ><img title="<?php echo $rerow['Title'];?>" src="<?php echo "/Stepwork/" . $rerow['Image'];?>" style="width:90px;height:90px" /></div>
	<div class='photo-name'><?php echo$rerow['Title'];?></div>
	</div>
	<?php } ?>
</div>
	<input type="hidden" name="resid" value="<?php echo $resid; ?>">
	<input type="hidden" name="login" value="<?php echo $login; ?>">
<!-- <button class="submitbtn" type="submit" id="save" name="save" > -->
<a class="onlinebtn" type="button" href="/Stepwork/Res_Apply.php" target="_self">Reset</a>

        </form> 
  </div>
  	<?php if (isset($_SESSION['message'])): ?>
		<div class="msg">
			<?php 
				echo $_SESSION['message']; 
				unset($_SESSION['message']);
			?>
		</div>
	<?php endif ?>

<a href="#" id="toTop" style="display: block;"><span id="toTopHover" style="opacity: 0;"></span> <span id="toTopHover" style="opacity: 0;"> </span></a>
      
<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa </a> All Rights Reserved.</div></div>
</footer>
</body>
</html>
</body>
</html>
