<?php
  session_start();
?>
<?php
require '/var/www/html/papa/conn.php';
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="/w3css/w3.css">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link href="css/form1.css" rel="stylesheet">
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Remove Duplicates - "));
</script>
	<script src="/js/jquery.min.js"></script>
<link rel="shortcut icon" href="images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="images/papaicon.ico" type="image/x-icon">
<form action="Select_Enquiry.php">
    <input type="submit" value="New Selection">
    </form>
</head>
<body>
<div class="bg-img">
<form action="Rename_Admit.php" method="post">
<div class="ex2"><img src="images/banner.jpg" style="width:25%;"><br/>
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
<?php $existid = $_POST["existId"]; ?>
<?php $txtid = $_POST["txtId"]; ?>
<?php $fname = $_POST["fname"]; ?>
<?php $lname = $_POST["lname"]; ?>
<?php $existfname = $_POST["existfname"]; ?>
<?php $existlname = $_POST["existlname"]; ?>
<?php $MaxRes = $_POST["MaxRes"]; ?>
<?php $adate = $_POST["adate"]; ?>
<?php
	$sql="UPDATE papa.Residents SET FirstName = '$existfname', LastName = '$existlname' WHERE (Res_ID = $existid)";

if (mysqli_query($conn, $sql)) {
    echo "Residents File " . $existid . " Updated Name is " . "<strong>" . "<i>" . $existfname . " " . $existlname . "</strong>" . "</i>" . "<br>";
} else {

    echo $sql . "Error updating " . "<strong>" . "<i>" . "Residents " . "</strong>" . "</i>" .  "File: " . mysqli_error($conn) . "<br>" . "<br>";
}

	$sql="UPDATE DOOR_Suite.Enquiry SET FirstName = '$fname', LastName = '$lname' WHERE (ID = $txtid)";
	
if (mysqli_query($conn, $sql)) {
    echo "Enquiry File " . $txtid . " Updated Name is " . "<strong>" . "<i>" . $fname . " " . $lname . "</strong>" . "</i>" . "<br>";
} else {

    echo $sql . "Error updating " . "<strong>" . "<i>" . "Enquiries " . "</strong>" . "</i>" .  "File: " . mysqli_error($conn) . "<br>" . "<br>";
}
?>

<!-- //$conn->close();
?>-->
</form>
  <form action="Chk_Resident.php" target="_blank" method="post">
  <input type='hidden' name='txtId' id="txtId"value=<?php echo $txtid; ?>>
  <input type='hidden' name='FName' value="<?php echo $fname; ?>">
  <input type='hidden' name='LName' value="<?php echo $lname; ?>">
  <input type='hidden' name='MaxRes' value=<?php echo $MaxRes; ?>>
  <input type='hidden' name='adate' value=<?php echo $adate; ?>>
   <input type="submit" color="blue" value="Submit">
</form>

</html>
</div>
</body>

