<?php 
session_start();
require("/var/www/html/papa/conn.php");
$setdate = date('Y-m-d');
$fp = fopen("over.txt", "w");

$query = "SELECT `ID`, `ResName`, `Allocator`, `Title`, `Loantime`, `loandaytext`, `Due`, `loanredo`, `Overdue`, `daytext` from `make_Stepwork_overdue_telegram`";
$resultjoin = $conn->query($query);
if ($resultjoin->num_rows > 0) {
   $currentRowId = '';
   $output = '';
	while($row = $resultjoin->fetch_assoc()) {
		if($row["ID"]==$currentRowId){
//			echo ', '.$row["CallName"];
			$output = $output.', ' . ' 🧟 Step Work Overdue 🧟
' . $row["ResName"] . ' was issued: ' . $row["Title"] . '
 Completion time of: ' . $row['Loantime'] . ' ' . $row['loandaytext'] . '
 By: ' . $row['Allocator'] . '
 ' . $row['loanredo'] . ' Due by ' .$row['Due'] . ' 
 Overdue by ' . $row['Overdue'] . ' ' . $row['daytext'];
		} else if($currentRowId=='') {
			$currentRowId = $row["ID"];
//			echo $row["CallName"];
			$output = $output .' 🧟 Step Work Overdue 🧟

' . $row["ResName"] . ' was issued: ' . $row["Title"] . '
 Completion time of: ' . $row['Loantime'] . ' ' . $row['loandaytext'] . '
 By: ' . $row['Allocator'] . '
 ' . $row['loanredo'] . ' Due by ' .$row['Due'] . ' 
 Overdue by ' . $row['Overdue'] . ' ' . $row['daytext'];
		} else {
			$currentRowId = $row["ID"];
//			echo '<br>'.$row["CallName"];
			$output = $output . PHP_EOL . '
			' . $row["ResName"] . ' was issued: ' . $row["Title"] . '
 Completion time of: ' . $row['Loantime'] . ' ' . $row['loandaytext'] . '
 By: ' . $row['Allocator'] . '
 ' . $row['loanredo'] . ' Due by ' .$row['Due'] . ' 
 Overdue by ' . $row['Overdue'] . ' ' . $row['daytext'];
		}
    } 
	echo $output;
	fwrite($fp, $output);
  $botToken="xxxxxx";
  $filet = file_get_contents('over.txt', true);
//echo $filet;
  $website="https://api.telegram.org/".$botToken;
  $chatId=-xxxxx;  //** ===>>>NOTE: Group ID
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



} else {
    echo "0 results";
}
?>

