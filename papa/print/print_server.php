<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php

	include('/var/www/html/papa/mysqli_connect.php');

	if(isset($_POST['save'])){
    }
	// initialize variables
	$update = false;
	if (isset($_POST['save'])) {
			$ID = $_POST['ID'];
}
	$results = mysqli_query($db, "SELECT * FROM Enquiry");


?>
