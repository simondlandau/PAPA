<?php 
session_start();
require("/var/www/html/papa/conn.php");
$setdate = date('Y-m-d');
$fp = fopen("result.txt", "w");

$query = "SELECT ID, EOfficer, FirstName, LastName, CallName, CallNumber, CallEMail, Edate, length FROM make_Disposition_json";
$resultjoin = $conn->query($query);
if ($resultjoin->num_rows > 0) {
   $currentRowId = '';
   $output = '';
	while($row = $resultjoin->fetch_assoc()) {
		if($row["ID"]==$currentRowId){
//			echo ', '.$row["CallName"];
			$output = $output.', ' . ' ⏰ Enquiry Follow Up ⏰

' . 'Enquiry No. ' . $row["ID"] . ' From: ' . $row["CallName"] . '
 Contact: ' . $row['CallNumber'] . '
 Email: ' . $row['CallEmail'] . '
 on: ' . $row['Edate'] . ' - ' .$row['length'] . ' days ago.
 For ' . $row['FirstName'] . ' ' . $row['LastName'];
		} else if($currentRowId=='') {
			$currentRowId = $row["ID"];
//			echo $row["CallName"];
			$output = $output .' ⏰ Enquiry Follow Up ⏰

' . 'Enquiry No. ' . $row["ID"] . ' From: ' . $row["CallName"] . '
 Contact: ' . $row['CallNumber'] . '
 Email: ' . $row['CallEmail'] . '
 on: ' . $row['Edate'] . ' - ' .$row['length'] . ' days ago.
 For ' . $row['FirstName'] . ' ' . $row['LastName'] .'

 ⏰ Enquiry Follow Up ⏰

';
		} else {
			$currentRowId = $row["ID"];
//			echo '<br>'.$row["CallName"];
			$output = $output . PHP_EOL . 'Enquiry No. ' . $row["ID"] . ' From: ' . $row["CallName"] . '
 Contact: ' . $row['CallNumber'] . '
 Email: ' . $row['CallEmail'] . '
 on: ' . $row['Edate'] . ' - ' .$row['length'] . ' days ago. 
For ' . $row['FirstName'] . ' ' . $row['LastName'] . '

 ⏰ Enquiry Follow Up ⏰

';
		}
    } 
//	echo $output;
	fwrite($fp, $output);
  $botToken="bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
  $filet = file_get_contents('result.txt', true);
//echo $filet;
  $website="https://api.telegram.org/".$botToken;
  $chatId=-1001451579017;  //** ===>>>NOTE: Group ID
//  $chatId=1458739809; //** ===>>>My Private ID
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


	$sql="UPDATE `Enquiry` SET 
	`Telegram_Date` = '$setdate'
	WHERE
        (`Enquiry`.`Disposition` = '2' and isnull(`Enquiry`.`Resident_Number`))
            AND TO_DAYS(CAST(CURDATE() AS DATE)) - TO_DAYS(CAST(`Enquiry`.`EDate` AS DATE)) >= 7
            AND (`Enquiry`.`Telegram_Date` IS NULL
            OR TO_DAYS(CAST(CURDATE() AS DATE)) - TO_DAYS(CAST(`Enquiry`.`Telegram_Date` AS DATE)) >= 7);";
            		mysqli_query($conn, $sql);

} else {
    echo "0 results";
}
?>

