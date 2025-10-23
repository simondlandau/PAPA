<?php
  session_start();
?>
<?php
require_once('../dbconn.php');
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="../css/form1.css" rel="stylesheet">
        <title>Troubleshoot</title>
<form action="https://192.168.0.133/Enqadd/Select_Enquiry.php">
    <input type="submit" value="New Selection">
</form>
    </head>
    <body>
<!-- <div class="ex2"><img src="http://bkings-sc.000webhostapp.com/headder.png" style="width:100%;"><br/> -->
<div class="ex2"><img src="headder.png" style="width:25%;"><br/>
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Enquiry - Entry Trouble Shooting</p></div></div>
<form action="../troubleshoot.php" method="post" class="w3-container w3-card-4 w3-light-grey w3-text-blue w3-margin">

<div class="w3-row w3-section">
<!--  <div class="w3-col" style="width:50px"><i class="w3-xxlarge fa fa-user"></i></div> -->
    <div class="w3-rest">
	<a style= 'text-align: left; background: coral; padding: 0px; font-family: Helvetica; font-size: 12px; color: red'>File Number to Trouble Shoot:</a>
	<a style= 'text-align: left; background: white; padding: 0px; font-family: Helvetica; font-size: 12px; color: red'> Either already entered, or proposed.</a>
      <input class="w3-input w3-border" name="maxres" id="maxres" type="text" required placeholder="File No." >
    </div>
</div>

<input id="submit" type="submit" value="Troubleshoot">

</body>
</html> 

