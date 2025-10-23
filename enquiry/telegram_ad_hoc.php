<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('../papa/server.php');
$operator=$_SESSION["id"];
$thisname=$_SESSION["username"];
		$_SESSION['message'] = "<i>" . "  📡 Telegram Waiting !" . "</i>"; 


$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

$sql="SELECT CFName, CLName, SW_Reg_No, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$SW_Reg_No = $n['SW_Reg_No'];
			$Signature = $n['Signature'];
			$Note_Signature = $n['Signature'];

?>
<!DOCTYPE html>
<html>
<head>
<style>
@font-face {
  font-family: 'Indie Flower';
  font-style: normal;
  font-weight: 400;
  src: url(https://fonts.gstatic.com/s/indieflower/v12/m8JVjfNVeKWVnh3QMuKkFcZVaUuH.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
body, html {
  height: 100%;
  color: <?php echo $bgtext ?>;
  background-color: transparent;
    font-family: 'GestaRegular', Arial, Helvetica, sans-serif;
 /*     padding: 5px; */
}
  
}

* {
  box-sizing: border-box;
}

.bg-img {
  /* The image used */
  background-image: url("<?php echo "uploads/" . $image ?>");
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

.input-group
  
  #Message {
    background-color:lightgrey;
    color:black;
    border: black;
    outline:1;
    width:300px;
    height:20px;
    font-size:0.5em;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Message:focus {
    background-color:blue;
    color: white;
    width:555px;
    height:200px;
    font-size:1em;
}
.input-group input
{ background-color: transparent;}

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

.btn {
  background-color:  #C1F0D8;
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


.btn:hover {
  background-color: cyan;
 color: grey;
}
.delbtn {
  background-color: orange;
  border: none;
  color: white;
  padding: 1px 2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.delbtn:hover {
  background-color: red;
 color: grey;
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
h12 {
  font-family: 'Indie Flower', Arial, Serif;
      font-size:2em;
    margin:0;
    padding:0;
    font-family:'Indie Flower';
    font-weight:normal;

}
textarea  
{  
   font-family:"Indie Flower", Arial, serif;  
   font-size: 2em;   
    margin:0;
    padding:0;
    font-family:'Indie Flower';
    font-weight:normal;
}
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Telegram Message - "));
</script>
	<script src="js/jquery.min.js"></script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
    </head>
    <body>
<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<?php
if(isset($_POST['submit'])) 
{ 
    $message = $_POST['Message'];

 $botToken="bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
//  $filet = file_get_contents('../telegram/t_lb.msg', true);
  $website="https://api.telegram.org/".$botToken;
  $chatId=-1001451579017;  //** ===>>>NOTE: this chatId MUST be the chat_id of a person, NOT another bot chatId !!!**
  $params=[
      'chat_id'=>$chatId, 
      'text'=> "  🛑 Stop Press - Resident's Update  " . " 📣 " . $message . " .",
  ];
  $ch = curl_init($website . '/sendMessage');
  curl_setopt($ch, CURLOPT_HEADER, false);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  $result = curl_exec($ch);
  curl_close($ch);

		$_SESSION['message'] = "<i>" . "Telegram Sent! 📡 " . "</i>"; 

}
?>
<p>
 <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <h1><?php echo "Hi " . $thisname . ", please type your Telegram message for the <i><b>Resident Notifications</b></i> Group. 💻 "; ?></h1><h12> <a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>
<a class="buttonmenu" value="Return to previous page" onClick="javascript:history.go(-1)">Previous Page</a>

<container>

     <fieldset>
	<div class="input-group">
	<table>
	<tr>
		<td><label for="Message"><strong>Message</strong></label></td>
		<td><textarea id="Message" name="Message" value="" ><?php echo $Message; ?></textarea></td>
	</tr>
	<tr>
</table></div></fieldset>
	<button class="btn" type="submit" id="submit" name="submit" >Send Message</button>
 </p>
  </form>
 	<?php if (isset($_SESSION['message'])): ?>
		<div class="msg">
			<?php 
				echo $_SESSION['message']; 
				unset($_SESSION['message']);
			?>
		</div>
	<?php endif ?>

  </div>
 <footer id="footer">
  <div id="footer-content">© 2021 papa All Rights Reserved.</div>
</footer>
</body>

