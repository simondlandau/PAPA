<?php 


require('/var/www/html/papa/mysqli_connect.php');


$position = $_POST['position'];

$i=1;
foreach($position as $k=>$v){
    $sql = "Update sorting_items SET position_order=".$i." WHERE Res_ID=".$v;
    $mysqli->query($sql);


	$i++;
}


?>
