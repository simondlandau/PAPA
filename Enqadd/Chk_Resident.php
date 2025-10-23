<?php
  session_start();
?>
<!DOCTYPE html>
<html>
<link href="css/main.css" rel="stylesheet">
<style>
.btn-warning {
  color: green;
  background-color: lightgreen;
  border-color: #ffc107;
}

.btn-warning:hover {
  color: lightblue;
  background-color: green;
  border-color: lightblue;
}

.btn-warning:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);
}
.btn-danger {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}

.btn-danger:hover {
  color: #fff;
  background-color: #c82333;
  border-color: #bd2130;
}

</style>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <link rel="stylesheet" href="/w3css/w3.css">
<script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Check Name - "));
</script>
	<script src="/js/jquery.min.js"></script>
<link rel="shortcut icon" href="/Enqadd/images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/Enqadd/images/papaicon.ico" type="image/x-icon">
</head>
<body>
<div class="bg-img">
<IMG SRC="/Enqadd/images/Banner.jpg" style="width:100%;">
<div class="maindiv">
<div class="form_div">
<div class="title">
  <p>Check for Existing Resident Names</p></div></div>
<?php $actionid = $_POST["txtId"]; ?>
<?php $FName = $_POST["FName"]; ?>
<?php $LName = $_POST["LName"]; ?>
<?php $MaxRes = $_POST["MaxRes"]; ?>
<?php $adate = $_POST["adate"]; ?>

<?php
require ('/var/www/html/papa/conn.php');

$sql = "SELECT Res_ID, FirstName, LastName, A_Date, D_Date FROM Residents where (FirstName =  '$FName' and LastName = '$LName')";
$result = $conn->query($sql);
// echo $sql;
if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
  $resid = $row["Res_ID"];
  $existfname = $row["FirstName"]; 
  $existlname = $row["LastName"];
?>
<div class="w3-panel w3-pale-orange w3-bottombar w3-border-orange w3-border w3-text-orange" style="text-shadow:1px 1px 0 #444">
  <p>Resident Name exists! 🔀 Please modify either the Enquiry (New Name), or Existing (Old Name on File) to be Unique.</p></div></div>
<form action="Rename_Admit.php" target='_self' method="post" class="w3-container w3-card-4 w3-light-grey w3-text-blue w3-margin">

<div class="w3-row w3-section">
<div class="w3-col" style="width:375px"><!-- <i class="w3-xxlarge fa fa-user"></i></div> -->
    <div class="w3-rest">
	<a style= 'text-align: left; background: yellow; padding: 0px; font-family: Helvetica; font-size: 14px; color: coral'>Enquiry Name</a>

      <input class="w3-input w3-border" name="fname" id="fname" type="text" placeholder="Existing First" value=<?php echo $FName; ?>>
      <input class="w3-input w3-border" name="lname" id="lname" type="text" placeholder="Existing Last" value=<?php echo $LName; ?>>

    </div>
</div>

<!-- <div class="w3-row w3-section">  -->
<div class="w3-col" style="width:375px"><!-- <i class="w3-xxlarge fa fa-phone"></i></div> -->
    <div class="w3-rest">
	<a style= 'text-align: left; background: lightblue; padding: 0px; font-family: Helvetica; font-size: 14px; color: blue'>Existing Name on File</a>
      <input class="w3-input w3-border" name="resid" id="resid" type="text" placeholder="Existing File No." value=<?php echo $resid; ?> readonly>
      <input class="w3-input w3-border" name="existfname" id="existfname" type="text" placeholder="Existing First" value=<?php echo $existfname ; ?>>
      <input class="w3-input w3-border" name="existlname" id="existlname" type="text" placeholder="Existing Last" value=<?php echo $existlname ; ?>>
	</div>
</div>
	</div>

<input type='hidden' name='txtId' id="txtId"value=<?php echo $actionid; ?>>
<input type='hidden' name='existId' id="existId"value=<?php echo $resid; ?>>
  <input type='hidden' name='MaxRes' value=<?php echo $MaxRes; ?>>
  <input type='hidden' name='adate' value=<?php echo $adate; ?>>
<input id="submit" type="submit" value="Modify & Retry">
</form>
<?php
}
} else {
?>
<div class="w3-panel w3-pale-blue w3-bottombar w3-border-blue w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p><?php echo $FName . ' ' . $LName ?> is okay to Admit <br> Please Press <strong><i>" ✅ Submit"</strong></i> to Continue, or <strong><i>" ❎ New Selection"</strong></i> for another Enquiry.</p>
          <a href="Select_Enquiry.php" class="btn btn-danger"> ❎ New Selection</a>

  <form action="dd3/enqview.php" target='_self' method="post">
  <input type='hidden' name='txtId' id="txtId"value=<?php echo $actionid; ?>>
  <input type="hidden" name="FName" value="<?php echo $FName; ?>">
  <input type="hidden" name="LName" value="<?php echo $LName; ?>">
  <input type='hidden' name='MaxRes' value=<?php echo $MaxRes; ?>>
  <input type='hidden' name='adate' value=<?php echo $adate; ?>>
   <input class="btn btn-warning" type="submit" color="blue" value="✅ Submit">
  </div></div></form>
<?php
    
}

$conn->close();
?> 

</h2>
</form>
</div>
<footer id="footer">
  <div id="footer-content">© 2021 papa All Rights Reserved.</div>
</footer>
</body>
</html>

