<?php
  session_start();
?>
<!DOCTYPE html>
<html>
<link href="css/main.css" rel="stylesheet">
<link rel="shortcut icon" href="images/scrcico.ico" type="image/x-icon">
<head>
<title>Admissions</title>
<form action="/call_Jasper_menu.php">
    <input type="submit" color="blue" value="Main Menu">
</form>
</head>

<body>
<IMG SRC="images/headder.png" style="width:38%;">
<div class="maindiv">
<!--HTML Form 
<!-- <button class="btn btn-success" onclick=" window.close()"> Close</button> -->
<div class="form_div">
<div class="title">
<h2>Select Admission.</br>
</div>

<?php
require ('dbconn.php');

$sql = "SELECT ID, FirstName, LastName, CallName, SName, EDate, Male_Female, DATE(current_date()) as adate, (select (max(Res_ID) +1) from Residents) as MaxRes FROM Enquiry
where isnull(Resident_Number)
order by FirstName, LastName";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row

echo "<table border='2'>";
echo "<tr><th>Enquiries</th></tr>";

    while($row = $result->fetch_assoc()) {
  echo "<tr>";
  echo "<td>";
  echo "<form action='dd3/enqview.php' target='_blank' method='post'>";
//  echo "<form name='frmImage' enctype='multipart/form-data' action='Assign_Resident.php' method='post' class='form-image-upload'>";
  echo "<input type='hidden' name='txtId' value=$row[ID] />";
  echo "<input type='hidden' name='FName' value=$row[FirstName] />";
  echo "<input type='hidden' name='LName' value=$row[LastName] />";
  echo "<input type='hidden' name='MaxRes' value=$row[MaxRes] />";
  echo "<input type='hidden' name='adate' value=$row[adate] />";
//  echo "<input class='w3-input w3-border' name='cfname' id='cfname' type='text' required placeholder='First Name' value=$row[FirstName] />";
  ?><strong><a style= 'text-align: center; background: green;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'><?php echo $row["ID"] . " - " . $row["LastName"]. ", ". $row["FirstName"] . ". " ?></a> <?php echo " Date: " ?></strong><?php echo $row["EDate"] ?><strong><?php echo " Sponsor: " ?></strong><?php echo  $row["SName"];
  echo "<input type='submit' name='btnView' value='Review' />";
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
</body>
</html>
