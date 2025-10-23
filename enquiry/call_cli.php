<?php 
// ***unlink t.msg***
$old_path = getcwd(); 
//chdir('/var/www/html/enquiry/');
//$output = shell_exec('php unlink_only.php');

chdir('/var/www/html/telegram/');
$tgfile = popen('/bin/bash tg1.sh', 'r');
pclose($tgfile);


//$binfile = popen('php unlink_only.php');

//pclose($binfile);


chdir($old_path);
?>
