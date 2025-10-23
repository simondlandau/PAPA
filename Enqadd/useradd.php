<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link href="../import.css" rel="stylesheet">
<link rel="shortcut icon" href="../scrcico.ico" type="image/x-icon">
<title>Catering</title>
<form action="dd3/meals.php">
    <input type="submit" value="Reset">
</form>
</head>
<body>
<form action="meals_update.php" method="post">
<IMG SRC="../headder.png" style="width:100%;">
<h2>
Catering Type<br>
</h2>
<?php  
require ('/var/www/html/papa/conn.php');
$Clr_ID=$_POST['rcat'];
$sql = "select distinct concat(`CFName`,' ',`CLName`) `ClrName`, `Email` from `Counsellors` where `ID` = $Clr_ID";

if (mysqli_query($conn, $sql)) {

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
        echo "For: " . $row["ClrName"] ;
$ClrName = $row["ClrName"];
$email = $row["Email"];
    }
} else {
    echo "0 results";
}

} else {
    echo "Error Locating record: " . mysqli_error($conn);
}
?></h2>
<p>
<input type="hidden" name="txtId" value=<?php echo $Clr_ID ?> >
<input type="hidden" name="ClrName" value="<?php echo $ClrName ?>" >
<!-- <input type="hidden" name="email" value="<?php echo $EMail ?>" > -->

</p>
<label>Amend or Provide Meals Notification email:</label></br>
<input type="text" cols="60" name="NEMail" id="NEMail" rows="1" value=<?php echo $email; ?>></br>

    <input type="radio" name="Result" id="Result" value=5 />Select to <b><i>Disable</b></i> All Meal Ordering<?php echo $rowcomplete ?>  <br />
    <input type="radio" name="Result" id="Result" value=4 />Select to Enable <b><i>Staff </b></i> Meal Ordering<?php echo $rowoutstanding ?>  <br /> 
    <input type="radio" name="Result" id="Result" value=3 />Select to Enable <b><i>Ticket </b></i> Meal Ordering<?php echo $rowallocate ?>  <br />

<input class="submit" name="submit" type="submit" value="Submit">
</form>
<br><br>
</body>
</html>

</body>
</html>
