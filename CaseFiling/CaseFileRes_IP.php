<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link href="../import.css" rel="stylesheet">
<link rel="shortcut icon" href="../scrcico.ico" type="image/x-icon">
<title>File Review</title>
<form action="192.168.0.133/call_Jasper_menu.php">
    <input type="submit" value="Menu">
</form>
<form action="dd3/CaseListRes.php">
    <input type="submit" value="Reset">
</form>
<body>
</form>
<form action="CaseFileRes.php" method="post">
<IMG SRC="../headder.png" style="width:100%;">
<h2>
Review Filed<br>
</h2>
<?php $ResName = $_POST["smenu"]; ?>
<?php $hidName = $_POST["hidname"]; ?>
<?php $filedate = $_POST["file"]; ?>
<?php $res=$_POST['rcat']; ?>

<!-- </b><i>Current: </i><b><?php echo $_POST["complete"]; ?><br> -->
 </b><i>Filing for Meeting Date: </i><b><?php echo $_POST["file"]; ?><br>
<!-- </b><i>Allocate: </i><b><?php echo $_POST["allocate"]; ?><br> -->

<?php
require 'config-mysqli.php';

$Res_ID = $_POST["txtId"];
$Result = $_POST["Result"];
$filedate = $_POST["file"];
$setname = $_POST["smenu"];

echo "Res_ID" . $Res_ID . "Result" . $Result . "filedate" . $filedate . "ResName" . $hidname . "setName" . $setname ."res" . $res; ?><br><?php
//echo "ResName" . $_POST["resname"] . "file" . $_POST["file"] . "rcat" . $_POST["rcat"] . "txtId" . $_POST["txtId"] . "setname" . $_POST["resname"] "Result" . $_POST["Result"];
//   $sql = "INSERT IGNORE INTO Case_Management_Filed (Res_ID, Meet_Date) VALUES( $_POST['rcat'], $_POST['file'])";

 if (mysqli_query($connection, $sql)) {
    echo "<strong>" . " Filed" . "</strong>" . "<br>" . "<br>";
}else {
      echo '<p style="text-align:center;" "color:red;" <i><b>Nothing to do!</i></b></p>For '.$_POST["ResName"];
} 

//$conn->close();
?>
</h2>
</form>
</body>
</html>

</body>

