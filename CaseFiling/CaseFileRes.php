<?php
  session_start();
?>
<?php
require_once('config-mysqli.php');
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="dd3/form1.css" rel="stylesheet">
<!-- <link href="../import.css" rel="stylesheet"> -->
<link rel="shortcut icon" href="../scrcico.ico" type="image/x-icon">
<title>File Reviews</title>
</head>
<?php $week=$_POST['rcat'];
$res=$_POST['subcat'];?>

<body>
<div class="ex2"><img src="https://192.168.0.133/CaseFiling/headder.png" style="width:25%;"><br/>
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
<form action="https://192.168.0.133/call_Jasper_menu.php">
    <input type="submit" value="Menu"> Return to Main Menu</form>
<form action="clr.php">
    <input type="submit" value="Reset"> Refresh & Select another Resident</form>
</form></div>
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Review Confirmed.</p></div>
<?php
  $sql = "INSERT IGNORE INTO Case_Management_Filed (Res_ID, Meet_Date, Filed) VALUES( $res, curdate(), true)";
if (mysqli_query($connection, $sql)) {
} else {
    echo "Error Filing Review: " . mysqli_error($connection) . "<br>" . "<br>";
}

$sql="SELECT DISTINCT Res_ID, FirstName, LastName FROM Residents where Res_ID=$res";
$result = $connection->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

        echo ("<div class=\"w3-panel w3-pale-yellow w3-bottombar w3-border-blue w3-border w3-text-red\" style=\"text-shadow:1px 1px 0 #444\">") . "<br>" . "Review Filed for: " . $row["FirstName"]. " " . $row["LastName"].  "</p> . </div>";

    }
} else {
   echo ("<p style=\"text-align:center;\" \"color:red;\" <i><b>Review Filed - Error Displaying Resident Name</i></b></p>");
}

$connection->close();

?>
            </fieldset>
        </form>
    </body>
</html>
