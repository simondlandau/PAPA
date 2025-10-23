<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require("/var/www/html/papa/conn.php");
$setdate = date('Y-m-d');
$fp = fopen("result.txt", "w") or die("Not able to open file!");

$query = "SELECT Res_ID, FirstName, Message_a, Clr, Days, Cycle FROM papa.med_review_View where not isnull(Cycle)";
$resultjoin = $conn->query($query);
if ($resultjoin->num_rows > 0) {
   $currentRowId = '';
   $output = '';
	while($row = $resultjoin->fetch_assoc()) {
		if($row["Res_ID"]==$currentRowId){
//			echo ', '.$row["CallName"];
			$output = $output.', ' . ' 💉 Medical Review 💉

' . $row["Message_a"] . ' ' . $row["Cycle"] . ' two weeks after admission. ' . '
 Counselor: ' . $row['Clr'];
		} else if($currentRowId=='') {
			$currentRowId = $row["Res_ID"];
//			echo $row["CallName"];
			$output = $output .' 💉 Medical Review 💉

' . $row["Message_a"] . ' ' . $row["Cycle"] . ' two weeks after admission. ' . ' Counselor: ' . $row['Clr'] .'

 💉 Medical Review 💉

';
		} else {
			$currentRowId = $row["Res_ID"];
//			echo '<br>'.$row["CallName"];
			$output = $output . PHP_EOL . $row["Message_a"] . ' ' . $row["Cycle"] . ' two weeks after admission. '. '
 Counselor: ' . $row['Clr'] . '

 💉 Medical Review 💉

';
		}
    } 
//	echo $output . " output";
	fwrite($fp, $output);
  $botToken="bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
  $filet = file_get_contents('result.txt', true)or die("Not able to open file!");
//echo " out filet " . $filet;
  $website="https://api.telegram.org/".$botToken;
  $chatId=-1001451579017;  //** ===>>>NOTE: Group ID
//  $chatId=1458739809; //** ===>>>My Private ID
//  $chatId=-1001451579017; //** ===>>>Group ID
  $params=[
      'chat_id'=>$chatId, 
      'text'=> $filet,
  ];
  $ch = curl_init($website . '/sendMessage');
  curl_setopt($ch, CURLOPT_HEADER, false);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  $result = curl_exec($ch);
  curl_close($ch);


} else {
    echo "0 results";
}
?>


