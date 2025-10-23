<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php

$sql="insert into Step1_lifestory(egg) values(:photo) where Res_ID = 1250;";
echo $sql;
// INSERT with named parameters
$conn = new PDO('mysql:host=192.168.0.27;dbname=papa', "demo", "demo");
$stmt = $conn->prepare($sql);
$stmt->bindValue(":photo",$_POST["photo"]);
$stmt->execute();
$affected_rows = $stmt->rowCount();
echo $affected_rows;

?>

