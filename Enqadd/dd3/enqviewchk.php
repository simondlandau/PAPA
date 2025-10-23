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
        <title>Enquiry View</title>
<form action="https://192.168.0.133/Enqadd/Select_Enquiry.php">
    <input type="submit" value="New Selection">
</form>
    </head>
    <body>
<!-- <div class="ex2"><img src="http://bkings-sc.000webhostapp.com/headder.png" style="width:100%;"><br/> -->
<div class="ex2"><img src="headder.png" style="width:25%;"><br/>
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Enquiry - Check Credentials</p></div></div>
<form action="../Chk_Resident.php" method="post" class="w3-container w3-card-4 w3-light-grey w3-text-blue w3-margin">
<!-- <h2 class="w3-center">Please supply Details:</h2> -->
<?php $actionid = $_POST["txtId"]; ?>
<?php $FName = $_POST["FName"]; ?>
<?php $LName = $_POST["LName"]; ?>
<?php $MaxRes = $_POST["MaxRes"]; ?>
<?php $adate = $_POST["adate"]; ?>
<!-- <?php $uimage = $_POST["userImage"]; ?> -->


<?php
require ('dbconn.php');

$sql = "SELECT Res_ID, FirstName, LastName, A_Date, D_Date FROM Residents
where 
";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row

echo "<table border='2'>";
echo "<tr><th>Enquiries</th></tr>";

    while($row = $result->fetch_assoc()) {
  echo "<tr>";
  echo "<td>";
  echo "<form action='dd3/enqviewchk.php' target='_blank' method='post'>";
//  echo "<form name='frmImage' enctype='multipart/form-data' action='Assign_Resident.php' method='post' class='form-image-upload'>";
  echo "<input type='hidden' name='txtId' value=$row[ID] />";
  echo "<input type='hidden' name='FName' value=$row[FirstName] />";
  echo "<input type='hidden' name='LName' value=$row[LastName] />";
  echo "<input type='hidden' name='MaxRes' value=$row[MaxRes] />";
  echo "<input type='hidden' name='adate' value=$row[adate] />";
//  echo "<input class='w3-input w3-border' name='cfname' id='cfname' type='text' required placeholder='First Name' value=$row[FirstName] />";
  ?><strong><a style= 'text-align: center; background: green;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'><?php echo $row["ID"] . " - " . $row["LastName"]. ", ". $row["FirstName"] . ". " ?></a> <?php echo " Date: " ?></strong><?php echo $row["EDate"] ?><strong><?php echo " Sponsor: " ?></strong><?php echo  $row["SName"];
  echo "<input type='submit' name='btnView' value='Check' />";
  echo "</form>";
  echo "</td>";
  echo "</tr>";
    }
echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
?> 

<div class="w3-row w3-section">
<!--  <div class="w3-col" style="width:50px"><i class="w3-xxlarge fa fa-user"></i></div> -->
    <div class="w3-rest">
	<a style= 'text-align: left; background: coral; padding: 0px; font-family: Helvetica; font-size: 12px; color: red'>Next File Number:</a>
	<a style= 'text-align: left; background: white; padding: 0px; font-family: Helvetica; font-size: 12px; color: red'> Only change to a higher number, or if you are <strong><i>CERTAIN</strong></i> the number is not in use.</a>
      <input class="w3-input w3-border" name="maxres" id="maxres" type="text" required placeholder="File No." value=<?php echo $MaxRes; ?>>
	<a style= 'text-align: left; background: lightblue; padding: 0px; font-family: Helvetica; font-size: 12px; color: blue'>Resident Name:</a>
      <input class="w3-input w3-border" name="cfname" id="cfname" type="text" required placeholder="First Name" value=<?php echo $FName; ?>>
      <input class="w3-input w3-border" name="clname" id="clname" type="text" required placeholder="Last Name" value=<?php echo $_POST["LName"]; ?>>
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
      <input class="w3-input w3-border" name='userImage' id="userimage" type='file' placeholder="User  Image" value=<?php echo $userImage; ?>> </div>
<!--      <input class="w3-input w3-border" name="email" id="email" type="email" required placeholder="Please Enter valid Email" value=<?php echo $email; ?>>    </div> -->
</div>

<!--<div class="w3-row w3-section">
<!--    <div class="w3-col" style="width:50px"><i class="w3-xxlarge fa fa-envelope-o"></i></div> 
    <div class="w3-rest">
      <input class="w3-input w3-border" name="email" id="email" type="email" placeholder="Please Enter valid Email" value=<?php echo $email; ?>>
    </div>
</div> -->

<!-- <input type="checkbox" name="mdt" value="1" checked> Include in MDT testing<br>
<input type="checkbox" name="meal" value="1" checked> Include in Meal ordering<br> -->
<input type='hidden' name='txtId' id="txtId"value=<?php echo $actionid; ?>>
<input id="submit" type="submit" value="Admit">

</body>
</html> 

