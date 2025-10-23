<?php
  session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link href="../import.css" rel="stylesheet">
<link rel="shortcut icon" href="../scrcico.ico" type="image/x-icon">
<title>Add Resident</title>
<form action="Select_Enquiry.php">
    <input type="submit" value="New Selection">
</head>
<body>
</form>
<form action="Admit_Resident.php" method="post">
<IMG SRC="dd3/headder.png" style="width:100%;">
<h2>
Assigned Resident<br>
</h2>
<?php $callname = $_POST["callname"]; ?>
<?php $contact = $_POST["contnumber"]; ?>
<?php $sname = $_POST["sname"]; ?>
<?php $relation = $_POST["relation"]; ?>
<?php $email = $_POST["semail"]; ?>
<?php $desc = $_POST["desc"]; ?>
<?php $previous = $_POST["previous"]; ?>
<?php $curmed = $_POST["curmeds"]; ?>
<?php $medaidno = $_POST["medaidno"]; ?>
<?php $apaid = $_POST["apaid"]; ?>
<?php $pdate = $_POST["pdate"]; ?>
<?php $cfname = $_POST["cfname"]; ?>
<?php $clname = $_POST["clname"]; ?>
<?php $gender = $_POST["gender"]; ?>
<?php $dob = $_POST["dob"]; ?>
<?php $idno = $_POST["idno"]; ?>

</b><i>Action : </i><b>
<?php
require 'config-mysqli.php';

	$sql="INSERT IGNORE INTO Enquiry (CallName, ContNumber, DOB, Male_Female, `Desc`, Previous, SName, Relation, SEMail, CurMeds, FirstName, LastName, Med_Aid_No, ID_No, Amt_Paid, Date_Paid, P_Type, Disposition) VALUES ('$callname', '$contact', '$dob', '$gender', '$desc', '$previous', '$sname', '$relation', '$email', '$curmed', '$cfname', '$clname', '$medaidno', '$idno', '$apaid', '$pdate', 20, 2 )";
if (mysqli_query($connection, $sql)) {
$insert_id = mysqli_insert_id($connection);
    echo $_POST["cfname"]. ' ' . $clname . "<strong>" . "<i>" ." Infomation stored in Enquiry File " . $insert_id . "</i>" . "</strong>" . "<br>";
} else {

    echo $sql . "Error updating Enquiry: " . mysqli_error($connection) . "<br>" . "<br>";
}

?>

<!-- //$conn->close();
?>-->
</h2>
</form>
</body>
</html>

</body>

