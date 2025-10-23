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

		$ID = $_POST['Enq_ID'];
		$ID_Res_ID = $_POST['ID_Res_ID'];
		$Salutation = $_POST['Salutation'];
		$Cont1_Name = $_POST['Cont1_Name'];
		$Cont1_EMail = $_POST['Cont1_EMail'];
		$Subject = $_POST['Subject'];
		$Message = mysqli_real_escape_string($db, $_POST['Message']);
		$body = preg_replace('#(\\\r|\\\r\\\n|\\\n)#', '<br>', $Message);
		$Pointer = $_POST['Pointer'];
		$Tail = mysqli_real_escape_string($db, $_POST['Tail']);
		$End = preg_replace('#(\\\r|\\\r\\\n|\\\n)#', '<br>', $Tail);

	$sql="UPDATE send_Enquiry_use SET ID_Res_ID='$ID_Res_ID', Salutation='$Salutation', Cont1_Name='$Cont1_Name',  Cont1_EMail='$Cont1_EMail', Subject='$Subject', Message='$body', Enq_ID='$ID', Pointer='$Pointer', Tail='$End' WHERE ID=1";
		mysqli_query($db, $sql);
		$_SESSION['mailmessage'] = "<i>" . " 📬 Email Sent!" . "</i>"; 
// echo "message " . $Message . "<br>" . " body " . $body . "<br>" . "tail " . $Tail . "<br>" . " end " . $End;

		header('location: sendemail_IP.php?operator='.$operator.'&edit='.$ID);
?>
