<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - papa Admissions - "));
</script>
	<script src="/js/jquery.min.js"></script>
<link rel="shortcut icon" href="images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="images/papaicon.ico" type="image/x-icon">
<form action="/papa/call_papa_menu.php">
    <input type="submit" color="blue" value="Main Menu">
</form>
</head>

<body>
<div class="bg-img">
<IMG SRC="images/Banner.jpg" style="width:100%;">
<div class="maindiv">
<!--HTML Form 
<!-- <button class="btn btn-success" onclick=" window.close()"> Close</button> -->
<div class="form_div">
<div class="title">
<h2>Check Admission Name Validity.</br>
</div>

<?php
require ('/var/www/html/papa/conn.php');

$sql = "SELECT ID, FirstName, LastName, 
(select
	Cont1_Name
		from 
	Contact_Information
		where
	Enq_ID = Enquiry.ID) as CallName,
(select
	Cont2_Name
		from 
	Contact_Information
		where
	Enq_ID = Enquiry.ID) as SName,
    EDate, Male_Female, DATE(current_date()) as adate, (select (max(Res_ID) +1) from Residents where (isnull(D_Date) and Res_ID < 1001)) as MaxRes 
    FROM Enquiry
where isnull(Resident_Number)
order by FirstName, LastName;";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row

echo "<table border='2'>";
echo "<tr><th>Enquiries</th></tr>";

    while($row = $result->fetch_assoc()) {
  echo "<tr>";
  echo "<td>";
  echo "<form action='Chk_Resident.php' target='_self' method='post'>";
//  echo "<form name='frmImage' enctype='multipart/form-data' action='Assign_Resident.php' method='post' class='form-image-upload'>";
  echo "<input type='hidden' name='txtId' value='$row[ID]' />";
  echo "<input type='hidden' name='FName' value='$row[FirstName]' />";
  echo "<input type='hidden' name='LName' value='$row[LastName]' />";
  echo "<input type='hidden' name='MaxRes' value='$row[MaxRes]' />";
  echo "<input type='hidden' name='adate' value='$row[adate]' />";
//  echo "<input class='w3-input w3-border' name='cfname' id='cfname' type='text' required placeholder='First Name' value=$row[FirstName] />";
  ?><strong><a style= 'text-align: center; background: green;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'><?php echo $row["ID"]. " - " . $row["LastName"]. ", ". $row["FirstName"] . ". " ?></a> <?php echo " Date: " ?></strong><?php echo $row["EDate"] ?><strong><?php echo " Sponsor: " ?></strong><?php echo  $row["SName"];
  echo "<input type='submit' name='btnView' value='Check' />";
  echo "</form>";
  echo "</td>";
  echo "</tr>";
    }
echo "</table>";
} else {
    echo "🚫 No open Enquiries!";
}

$conn->close();
?> 
</div>
</body>
</html>
