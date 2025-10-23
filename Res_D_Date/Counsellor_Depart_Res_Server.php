<?php 
	session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
	include('../papa/mysqli_connect.php');
	if(isset($_POST['save'])){
    }
    
	// initialize variables
$operator=$_SESSION["id"];
	if (isset($_POST['update'])) {
			$Res_ID = $_POST['Res_ID'];
			$Enq_ID = $_POST['Enq_ID'];
			$thisname = $_POST['thisname'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$Counsellor_Signature = mysqli_real_escape_string($db, $_POST['Counsellor_Signature']);


	$sql = "UPDATE `Discharge` SET Case_Signature='$Counsellor_Signature' WHERE Res_ID='$Res_ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Discharge Updated!" . "</i>"; 
//		echo $sql . " sql </br>"; ?><br><?php

/*	$sqld="UPDATE Residents set D_Date= " . ($D_Date==NULL ? "NULL" : "'$D_Date'") . " WHERE Res_ID='$Res_ID'";
		mysqli_query($db, $sqld);
		$_SESSION['message'] = "<i>" . "Residents Discharge Date Updated!" . "</i>"; 
//		echo $sqld . " sqld  sess " . $_SESSION['message']; ?><br><?php
*/
}


	$results = mysqli_query($db, "SELECT * FROM Discharge");
// Telegram Section

 
  $botToken="bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
  // $filet = file_get_contents('../telegram/t_lb.msg', true);
  $website="https://api.telegram.org/".$botToken;
  $chatId=-1001451579017;
  /*1458739809; My address
  $chatId=-1001451579017; Group address*/
  
  $params=[
      'chat_id'=>$chatId, 
      'text'=>  " 🏁 " . $thisname . " has amended " . $FirstName . " " . $LastName . "`s Discharge document for Social Worker Input",
  ];
  $ch = curl_init($website . '/sendMessage');
  curl_setopt($ch, CURLOPT_HEADER, false);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  $result = curl_exec($ch);
  curl_close($ch);

		header('location: Counsellor_Depart_Res.php');
?>
<input type="button" value="Continue" class="homebutton" id="btnHome" 
onClick="document.location.href='/Res_D_Date/Counsellor_Depart_Res.php?edit=<?php echo $Res_ID; ?>'"/>
