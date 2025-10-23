<?php
  session_start();
?>
<?php
require_once('/var/www/html/papa/conn.php');
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
 <link rel="stylesheet" href="/w3css/w3.css">
<script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<link href="/Enqadd/css/form1.css" rel="stylesheet">
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Enquiry View - "));
</script>
	<script src="/js/jquery.min.js"></script>
<link rel="shortcut icon" href="/Enqadd/images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/Enqadd/images/papaicon.ico" type="image/x-icon">
<form action="/Enqadd/Select_Enquiry.php">
    <input type="submit" value="New Selection">
</form>
    </head>
    <body>
<!-- <div class="ex2"><img src="headder.png" style="width:25%;"><br/> -->
<div class="bg-img">
<IMG SRC="/Enqadd/images/Banner.jpg" style="width:100%;">
<div class="maindiv">
<div class="form_div">
<div class="title">
  <p>Admission - Check Credentials</p></div></div>
<form action="../Assign_Resident.php" method="post" class="w3-container w3-card-4 w3-light-grey w3-text-blue w3-margin">
<!-- <h2 class="w3-center">Please supply Details:</h2> -->
<?php $actionid = $_POST["txtId"]; ?>
<?php $FName = $_POST["FName"]; ?>
<?php $LName = $_POST["LName"]; ?>
<?php $MaxRes = $_POST["MaxRes"]; ?>
<?php $adate = $_POST["adate"]; ?>
<!-- <?php $uimage = $_POST["userImage"]; ?> -->

<div class="w3-row w3-section">
<!--  <div class="w3-col" style="width:50px"><i class="w3-xxlarge fa fa-user"></i></div> -->
    <div class="w3-rest">
	<a style= 'text-align: left; background: coral; padding: 0px; font-family: Helvetica; font-size: 12px; color: red'>Next File Number:</a>
	<a style= 'text-align: left; background: white; padding: 0px; font-family: Helvetica; font-size: 12px; color: red'> Only change to a higher number, or if you are <strong><i>CERTAIN</strong></i> the number is not in use.</a>
      <input class="w3-input w3-border" name="maxres" id="maxres" type="text" required placeholder="File No." value=<?php echo $MaxRes; ?>>
	<a style= 'text-align: left; background: lightblue; padding: 0px; font-family: Helvetica; font-size: 12px; color: blue'>Resident Name:</a>
      <input class="w3-input w3-border" name="cfname" id="cfname" type="text" required placeholder="First Name" value="<?php echo $FName; ?>" readonly>
      <input class="w3-input w3-border" name="clname" id="clname" type="text" required placeholder="Last Name" value="<?php echo $_POST["LName"]; ?>" readonly>
    </div>
</div>

<!--<div class="w3-row w3-section">
<!--    <div class="w3-col" style="width:50px"><i class="w3-xxlarge fa fa-user"></i></div> 
      <input class="w3-input w3-border" name="clname" id="clname" type="text" required placeholder="Last Name" value=<?php echo $clname; ?>>
    </div>
</div> -->

<div class="w3-row w3-section">
<!--    <div class="w3-col" style="width:50px"><i class="w3-xxlarge fa fa-phone"></i></div> -->
    <div class="w3-rest">
	<a style= 'text-align: left; background: lightgreen; padding: 0px; font-family: Helvetica; font-size: 12px; color: green'>Admission Date:</a>
      <input class="w3-input w3-border" name="adate" id="adate" type="date" placeholder="Admission Date" value=<?php echo $adate; ?>>
	<a style= 'text-align: left; background: cerise; padding: 0px; font-family: Helvetica; font-size: 12px; color: mauve'>Resident Photo:</a>
<!--      <input class="w3-input w3-border" name='userImage' id="userimage" type='file' placeholder="User  Image" value=<?php echo $userImage; ?>> </div>
      <input class="w3-input w3-border" name="email" id="email" type="email" required placeholder="Please Enter valid Email" value=<?php echo $email; ?>>    </div> -->
	<select id="userimage" name="userimage">
      <option value="<?php echo $userimage ?>"><?php echo $userimage ?></option>
  <?php 
       foreach(glob(dirname(__FILE__) . '/images/*') as $filename){
       $filename = basename($filename);
       echo "<option value='" . $filename . "'>".$filename."</option>";
    }
?>

</select> 
<!-- </div> -->

<!-- <input type="checkbox" name="mdt" value="1" checked> Include in MDT testing<br>
<input type="checkbox" name="meal" value="1" checked> Include in Meal ordering<br> -->
<input type='hidden' name='txtId' id="txtId"value=<?php echo $actionid; ?>>
<input id="submit" type="submit" value="Admit">

</body>
</html> 

