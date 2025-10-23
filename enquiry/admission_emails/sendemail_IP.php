<?php 
	session_start();
	include('/var/www/html/papa/database.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
include('/var/www/html/papa/mysqli_connect.php');
$operator=$_SESSION["id"];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
}
//call procedures
  try {
    $conn = new PDO("mysql:host=localhost;dbname=papa", "demo", "demo");

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo 'Connected to the make database.<br>';

    $sql = "CALL make_Admission_html();";
      $stmt = $conn->prepare($sql);
      $stmt->execute();  
$conn = null;
}
  catch(PDOException $err) {
    echo "ERROR: Unable to connect make: " . $err->getMessage();
  }

  try {
    $conn = new PDO("mysql:host=localhost;dbname=papa", "demo", "demo");

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo 'Connected to the send database.<br>';

    $sql = "CALL send_Admission();";
      $stmt = $conn->prepare($sql);
      $stmt->execute();  
$conn = null;
}
  catch(PDOException $err) {
    echo "ERROR: Unable to connect send: " . $err->getMessage();
  }
//echo $_SESSION['mainmessage'];
		header('location: ../index.php?operator='.$operator.'&edit='.$ID);

?>
