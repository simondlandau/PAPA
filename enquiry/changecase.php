<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php

include("/var/www/html/papa/mysqli_connect.php");

	
	$query = "select ID, Town from Town where 
Town like concat('kk', '%')
 or
Town like concat('kl', '%')
or
Town like concat('km', '%')
 or
Town like concat('kn', '%')
or
Town like concat('ko', '%')
";

	$result = mysqli_query($db,$query);
		print_r($result);
		

  // output data of each row
while($row = mysqli_fetch_assoc($result)) {
	$upper=ucwords($row['Town']);
	$lower = $row['Town'];
	$loc = $row['ID'];

    //$sql = "update old_Country set Country = replace(Country, $lower, $upper) where Country_ID = $row['Country_ID']);";
    $sql = "update Town set Town = '$upper' where ID = $loc;";
//   print($sql . "<br>");
  $result2 = mysqli_query($db, $sql);
//print($upper . "<br>");
//print($lower . "<br>");
};
?>

