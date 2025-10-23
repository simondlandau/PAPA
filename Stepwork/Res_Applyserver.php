<?php 
	session_start();
 //Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["login"]) || $_SESSION["user"] !== true){
    header("location: /register/resident.php");
    exit;
    }
?>
<?php 
	include('/var/www/html/papa/mysqli_connect.php');
	// initialize variables
                                $resid = $_SESSION['resid'];
                                $login = $_SESSION['login'];
                                $book=$_POST['Book'];
                                $reqdate=date('l \t\h\e jS\, Y');
                                
$sqlb="SELECT `Title` from `Media` where `ID` = $book"; 
		$result = mysqli_query($db,$sqlb);

		if (count($result) == 1 ) {
			$n = mysqli_fetch_array($result);
			$Title = $n['Title'];
}

$sql="INSERT INTO Loan_Request 
(Res_ID, Media_ID, Requested)
VALUES
('$resid', '$book', curdate());";
 
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<b>" . $login . " has requested " . $Title . "</b>"; 
//		echo $sqlb . "<br>";
//		echo $sql;

  $botToken="bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
  $website="https://api.telegram.org/".$botToken;
  $chatId=-1001451579017;  //** ===>>>Group ID !!!**
//  $chatId=1458739809;  //** ===>>>My ID!!!**
  $params=[
      'chat_id'=>$chatId, 
      'text'=>  " 📚 Step Work Module " . $Title . " has been requested by " . $login . " on " . $reqdate,
 ];
  $ch = curl_init($website . '/sendMessage');
  curl_setopt($ch, CURLOPT_HEADER, false);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  $result = curl_exec($ch);
  curl_close($ch);


		header('location: /Stepwork/Res_Apply.php');

?>
