<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["login"]) || $_SESSION["user"] !== true){
    header("location: /register/resident.php");
    exit;
    }
?>
<?php
$operator=$_SESSION["id"];
     $function = $_GET["function"];
     $Res_ID = $_GET["resid"];
     $Name = $_GET["name"];
     if ($function == "complete") {
$sqlcomp="insert ignore
into `Step1_lifestory` 
	(`Res_ID`,
	`Complete_Date`) 
values 
	($Res_ID,
	curdate())
on duplicate key
update
`Complete_Date` = curdate();";
        mysqli_query($db, $sqlcomp);
		$_SESSION['message'] = "<i>" . "Step 1 Life Story Sent for Marking!" . "</i>"; 

$sqlloan="update `Loan` set
	`Marker_Date` = curdate()
	where 
		`Resident_ID` = $Res_ID
	and
		`Media_ID` = 1;";
        mysqli_query($db, $sqlloan);
		$_SESSION['message'] = "<i>" . "Step 1 Life Story Sent for Marking!" . "</i>"; 

  $botToken="bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
  $website="https://api.telegram.org/".$botToken;
//  $chatId=-1001451579017;  //** ===>>>Group ID !!!**
   $chatId=1458739809;  //** ===>>>My ID!!!**
  $params=[
      'chat_id'=>$chatId, 
       'text'=>  " 📚 " . $Name . " has been completed online ",
  ];
  $ch = curl_init($website . '/sendMessage');
  curl_setopt($ch, CURLOPT_HEADER, false);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  $result = curl_exec($ch);
  curl_close($ch);


                header('Location: /Stepwork/Res_Apply.php');
// echo $sqlcomp . "<br> Loan " . $sqlloan;
     }

?>

