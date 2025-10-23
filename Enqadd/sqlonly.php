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
$result = mysqli_query($conn,"call papa.New_Admission_Make_telegram");
   $maxsize = 262144000; // 250MB
if ($result){
$_SESSION['message'] = "<i>Ran MySQL Procedure Part One</i>"; 
}

else {
  $_SESSION['message'] = "<i>Procedure One Failed</i>" . mysqli_error($conn); 

}

header("Location: telegrammin.php");
?>

