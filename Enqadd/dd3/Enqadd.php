<?php
  session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="../css/enqadd.css" rel="stylesheet">
        <title>Add Details</title>

<form action="https://192.168.0.133/call_Jasper_menu.php">
    <input type="submit" value="Menu">
</form>
    </head>
    <body>
<div class="ex2"><img src="headder.png" style="width:25%;"><br/>
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Please Supply Details</p></div></div>
<form action="../Admit_Resident.php" method="post" class="w3-container w3-card-4 w3-light-grey w3-text-blue w3-margin">

<div class="w3-row w3-section">
<div class="w3-col" style="width:375px"><!-- <i class="w3-xxlarge fa fa-user"></i></div> -->
    <div class="w3-rest">
	<a style= 'text-align: left; background: yellow; padding: 0px; font-family: Helvetica; font-size: 14px; color: coral'>Contact Details:</a>

      <input class="w3-input w3-border" name="callname" id="callname" type="text" placeholder="Contact" value=<?php echo $CallName; ?>>
      <input class="w3-input w3-border" name="contnumber" id="contact" type="text" placeholder="Contact Number" value=<?php echo $ContNumber; ?>>
      <input class="w3-input w3-border" name="sname" id="sname" type="text" required placeholder="Sponsor" value=<?php echo $_SName; ?>>
      <input class="w3-input w3-border" name="relation" id="relation" type="text" placeholder="Relation" value=<?php echo $Relation; ?>>
      <input class="w3-input w3-border" name="semail" id="email" type="email" required placeholder="Please Enter valid Email" value=<?php echo $SEMail; ?>>

    </div>
</div>

<!-- <div class="w3-row w3-section">  -->
<div class="w3-col" style="width:375px"><!-- <i class="w3-xxlarge fa fa-phone"></i></div> -->
    <div class="w3-rest">
	<a style= 'text-align: left; background: lightgreen; padding: 0px; font-family: Helvetica; font-size: 14px; color: green'>History</a>
      <input class="w3-input w3-border" name="desc" id="desc" type="textarea" placeholder="Description" value=<?php echo $Desc; ?>>
      <input class="w3-input w3-border" name="previous" id="previous" type="text" placeholder="Previous Treatment" value=<?php echo $Previous; ?>>
      <input class="w3-input w3-border" name="curmeds" id="curmeds" type="text" placeholder="Current Medication" value=<?php echo $CurMeds; ?>>
      <input class="w3-input w3-border" name="medaidno" id="medaidno" type="text" placeholder="Medical Aid Number" value=<?php echo $Med_Aid_No; ?>>
      <input class="w3-input w3-border" name="apaid" id="apaid" type="number" placeholder="Amount Paid" value=<?php echo $Amt_Paid; ?>>
      <input class="w3-input w3-border" name="pdate" id="pdate" type="date" placeholder="Date Paid" value=<?php echo $Date_Paid; ?>>
	</div>
</div>

<!-- <div class="w3-row w3-section">  -->
<div class="w3-col" style="width:375px"><!-- <i class="w3-xxlarge fa fa-phone"></i></div> -->
    <div class="w3-rest">
	<a style= 'text-align: left; background: lightblue; padding: 0px; font-family: Helvetica; font-size: 14px; color: blue'>Resident Information</a>
      <input class="w3-input w3-border" name="cfname" id="cfname" type="text" required placeholder="First Name" value=<?php echo $FirstName; ?>>
      <input class="w3-input w3-border" name="clname" id="clname" type="text" required placeholder="Surname" value=<?php echo $LastName; ?>>
<!--      <input class="w3-input w3-border" name="gender" id="gender" type="text" required placeholder="Gender (Male / Female)" value=<?php echo $Male_Female; ?>> -->

<select name="gender" id="gender" required>
    <option value="" selected disabled>Gender (Male / Female)</option>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
</select>

      <input class="w3-input w3-border" name="dob" id="dob" type="date" placeholder="Date of Birth (YYYY-MM-DD)" value=<?php echo $DOB; ?>>
      <input class="w3-input w3-border" name="idno" id="idno" type="text" placeholder="ID or Passport Number" value=<?php echo $ID_No; ?>>
	</div>
</div>
	</div>

<input id="submit" type="submit" value="Admit">

</body>
</html> 

