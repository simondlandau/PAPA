<?php 
	session_start();
$Marker_Comments = $_GET['content'];
$resid = $_SESSION['ressess'];
  try {
    $conn = new PDO("mysql:host=192.168.0.27;dbname=papa", "demo", "demo");

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//    echo 'Connected to the database.<br> resid ' . $resid;

   $sql = "UPDATE `Sixty_Stories` SET `Marker_Comments` = '$Marker_Comments' where `Res_ID` = $resid;";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
  //   echo $stmt->rowCount() . " records UPDATED successfully";

$sqlloan = "update `Loan` set
	`Comment` = '$Marker_Comments'
	where 
		`Resident_ID` = $resid
	and
		`Media_ID` = 110;";

 echo "sqlloan ". $sqlloan . "<br>";
    $stmt = $conn->prepare($sqlloan);
    $stmt->execute();

    }
    // $conn = null;

  
  catch(PDOException $err) {
    echo "ERROR: Unable to connect: " . $err->getMessage();
  }

?>

