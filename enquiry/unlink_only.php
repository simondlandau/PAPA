<?php 
// ***unlink t.msg***
$old_path = getcwd(); 
chdir('/var/www/html/telegram/');
    unlink('/var/www/html/telegram/t.msg');
    unlink('/var/www/html/telegram/t_lb.msg');
chdir($old_path);

include("/var/www/html/papa/conn.php");
$result = mysqli_query($conn,"call papa.New_Admission_Make_JSON()");
      $maxsize = 262144000; // 250MB
if ($result){
echo    "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> 
        Message file created, you may now send. </div>"; 
}

else {
    echo "The query failed because of: " . mysqli_error($conn); 
}

//echo "Check t.msg is gone?  Type 'yes' to continue: ";
//$handle = fopen ("php://stdin","r");
//$line = fgets($handle);
//if(trim($line) != 'yes'){
//    echo "ABORTING!\n";
//    exit;
//}
//fclose($handle);
//echo "\n"; 
//echo "Thank you, continuing...\n";

$old_path = getcwd();
chdir('/var/www/html/telegram/');
// $output = shell_exec('/bin/bash trim_t_lb.sh');
exec('/bin/bash trim_t_lb.sh');
exec('chmod 777 t.msg');
chdir($old_path);
//echo "<pre>$output</pre>";

//echo "Check t.msg is back?  Type 'yes' to continue: ";
//$handle = fopen ("php://stdin","r");
//$line = fgets($handle);
//if(trim($line) != 'yes'){
//    echo "ABORTING!\n";
//    exit;
//}
//fclose($handle);
//echo "\n"; 
echo "Thank you, continuing...\n";
//***TESTING REMOVE START
$old_path = getcwd();
//chdir("/usr");  OLD 20210326
//exec('telegram-cli -W server.pub -e "send_text Simon_Landau /var/www/html/telegram/t.msg"'); OLD 20210326
chdir('/var/www/html/telegram/');
exec('/bin/bash ./group.sh');
// chdir('/var/www/html/telegram/');
//  $tgfile = popen('/bin/bash tg1.sh', 'r');
// pclose($tgfile);
chdir($old_path);
echo    "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> 
        Message file Sent. </div>"; 
//***TESTING REMOVE END

//echo "Did we complete?  Type 'yes' to continue: ";
//$handle = fopen ("php://stdin","r");
//$line = fgets($handle);
//if(trim($line) != 'yes'){
//    echo "ABORTING!\n";
//    exit;
//}
//fclose($handle);
//echo "\n"; 
//echo "Thank you, continuing...\n";

//print_r(error_get_last());

?>
