<?php 
	session_start();
$Anger = $_GET['content'];
$resid = $_SESSION['ressess'];
$val = $_POST['val'];   
$apply = $_POST['apply'];   
  try {
    $conn = new PDO("mysql:host=192.168.0.27;dbname=papa", "demo", "demo");

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//    echo 'Connected to the database.<br> resid ' . $resid;

   $sql = "UPDATE `Step1_lifestory` SET `Anger` = '$apply' where `Res_ID` = $resid;";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
  //   echo $stmt->rowCount() . " records UPDATED successfully";

    }
    // $conn = null;

  
  catch(PDOException $err) {
    echo "ERROR: Unable to connect: " . $err->getMessage();
  }

?>

