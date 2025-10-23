<?php
  session_start();
  $_SESSION['message'] = "";
  $_SESSION['message2'] = "";
  $_SESSION['message3'] = "";
  $_SESSION['message4'] = "";
  $_SESSION['message5'] = "";
  ini_set('display_errors',1);
error_reporting(E_ALL & ~E_NOTICE);

?>
<?php
require("/var/www/html/papa/conn.php");
	$sql="UPDATE Residents SET Residents.Info_Sent = 1 WHERE isnull(Residents.Info_Sent)";
if (mysqli_query($conn, $sql)) {
} else {
   $_SESSION['message5'] = "<i>failed to clear Info Sent Flag</i>" . mysqli_error($conn); 
}

header("Location: Select_Enquiry.php");
?>

