<?php 
	session_start();
$scanexec="scanimage -p --format jpeg -o/var/www/html/papa/Res_Letters/".$_SESSION['scansession'];
shell_exec($scanexec);
echo $scanname . "</br>scanexec " . $scanexec;
?>
