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

$filename = 't_lb.msg';
$old_path = getcwd();
chdir('/var/www/html/telegram/');
$new_path = getcwd();

if (!$content = file_get_contents ($filename)) {
    $_SESSION['message3'] = "<i>t_lb.msg cannot be read"; 
}
// Assuming case-sensitive search and replace here, as per the `sed` used.
$content = str_replace ('\\', '', $content);

if (!file_put_contents ($filename, $content)) {
    $_SESSION['message4'] = "<i>t_lb.msg cannot be overwritten"; 
}

chdir($old_path);

 //       require '/var/www/html/papa/conn.php';
//	$sql="UPDATE Residents SET Residents.Info_Sent = 1 WHERE isnull(Residents.Info_Sent)";
//if (mysqli_query($conn, $sql)) {
//} else {
  // $_SESSION['message5'] = "<i>failed to clear Info Sent Flag</i>" . mysqli_error($conn); 
//}

// echo $_SESSION['message'] . "</br>" . $_SESSION['message2'] . "</br>" . $_SESSION['message3'] . "</br>" . $_SESSION['message4'] . "</br>" . $_SESSION['message5'];

// $conn->close();

 header("Location: telegram.php");
?>
<!-- //$conn->close();
?>-->
</h2>
</form>
</body>
</html>

</body>

