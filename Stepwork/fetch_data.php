<?php
if(isset($_POST['get_option']))
{
require 'config-mysqli.php';

 $resid = $_POST['get_option'];
 $find=mysql_query("select A_Date from Residents where Res_ID='$resid'");
 while($row=mysql_fetch_array($find))
 {
  echo "<option>".$row['A_Date']."</option>";
 }
 exit;
}
?>
