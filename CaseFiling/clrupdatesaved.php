<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link href="../import.css" rel="stylesheet">
<link rel="shortcut icon" href="../scrcico.ico" type="image/x-icon">
<title>User Add</title>
<form action="dd3/clradd.php">
    <input type="submit" value="Reset">
</head>
<body>
</form>
<form action="clr_update.php" method="post">
<IMG SRC="../headder.png" style="width:100%;">
<h2>
Created User<br>
</h2>
<?php $actionid = $_POST["cfname"]; ?>
<?php $ClrName = $_POST["clname"]; ?>
<?php $Contact = $_POST["contact"]; ?>
<?php $nemail = $_POST["email"]; ?>

</b><i>Action : </i><b>
<?php
require 'config-mysqli.php';

	$sql="INSERT INTO Residents (Res_ID, Status, FirstName, LastName, Menu_Group)
	VALUES((select 
				USEID
			from
				Max_Res_ID_for_Clr),
			'37', '$actionid', '$ClrName', '8')";
if (mysqli_query($connection, $sql)) {
    echo $_POST["cfname"]. ' ' . $ClrName . "<strong>" . "<i>" ." Control Account Created" . "</i>" . "</strong>" . "<br>";
} else {
    echo "Error updating Schedule: " . mysqli_error($connection) . "<br>" . "<br>";
}

	$sql="Select Distinct Res_ID from Residents where FirstName =  '$actionid' and LastName =  '$ClrName'";
if (mysqli_query($connection, $sql)) {

$result = $connection->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
$NRes_ID = $row["Res_ID"];
    }
} else {
    echo "0 results";
}

} else {
    echo "Error Locating record: " .  mysqli_error($connection);
}

	$sql="INSERT INTO Counsellors (CFName, CLName, Status_Loc, Email, Status, Contact, S_Date, Res_ID, Meal) VALUES( '$actionid', '$ClrName', 6, '$nemail', 9, '$Contact', LEFT(DATE(NOW()),10), '$NRes_ID', 0)";
if (mysqli_query($connection, $sql)) {
} else {
    echo "Error updating Schedule: " . mysqli_error($connection) . "<br>" . "<br>";
}
    echo $_POST["cfname"]. ' ' . $ClrName . "<strong>" . "<i>" ." Counsellor Account Created" . "</i>" . "</strong>" . "<br>" . "<i>" . " email: " . "</i>" . "<strong>" . $nemail . "</strong>" . "<br>" . "<i>" . " Contact: " . "</i>" . "<strong>" . $Contact . "</strong>";

	$sql="Select Distinct ID from Counsellors where Res_ID =  '$NRes_ID'";
if (mysqli_query($connection, $sql)) {

$result = $connection->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
$NClr_ID = $row["ID"];
echo "Row " . $row["ID"] . ' ' . "Nclr " . $NClr_ID . "Res " . $NRes_ID;
    }
} else {
    echo "0 results";
}

} else {
    echo "Error Locating record: " .  mysqli_error($connection);
}
echo "Row1 " . $row["ID"] . ' ' . "Nclr " . $NClr_ID . "Res " . $NRes_ID;




	$sql="update Residents set Clr_ID = (select ID from Counsellors where Res_ID = $NRes_ID) where Res_ID = $NRes_ID";
echo $sql;
if (mysqli_query($connection, $sql)) {
} else {
    echo "Error updating Schedule: " . mysqli_error($connection) . "<br>" . "<br>";
}

echo ' Accounts Linked and Updated' . $NRes_ID . "<br>";


//$conn->close();
?>
</h2>
</form>
</body>
</html>

</body>

