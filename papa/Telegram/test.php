<?php
$botToken = "bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
$chat_id = "@'New Residents'";
$message = "your message";
$bot_url    = "https://api.telegram.org/bot$botToken/";
$url = $bot_url."sendMessage?chat_id=".$chat_id."&text=".urlencode($message);
file_get_contents($url);
?>

botid = 1851450590
papa id = 1756233965
New Residents id = -1001451579017
Simon Landau id = 1458739809

https://api.telegram.org/bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ/sendMessage?chat_id=1458739809&text=<pre>🚯 PAPA Server 🚯</pre>

<pre>                                                🛫 papa Resident Discharge Notification 🛫</pre>
<pre>
                    Patient Name	 Andrew Lowe
File Number: ER/21/056
                                                Admission: 15/12/20
                                                Discharge: 13/05/21
                                                Duration: 4 months
                                                Reason: to jhb
                                                Counsellor: Unassigned
                                                Referral: South Coast Recovery Centre</pre>&parse_mode=html

https://api.telegram.org/bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ/sendMessage?chat_id=1756233965&text=Individual%20Message

curl -v -F "chat_id=1756233965" -F document=@/var/lib/mysql/files/d.msg https://api.telegram.org/bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ/sendDocument
