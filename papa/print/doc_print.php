<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php

	include('/var/www/html/papa/mysqli_connect.php');

	?>
<?php 

			$Status = mysqli_real_escape_string($db, $_POST['Status']);
			$Resident = mysqli_real_escape_string($db, $_POST['Resident']);
			$Document = mysqli_real_escape_string($db, $_POST['Document']);
	
		$sql="SELECT 
	`Doc_Type`,
	concat(`Doc_Type`,'.',`Doc_Ext`,'?edit=',$Resident) as `docstring`
	from
	`YNU`
	where
	`YNU`.`ID` = $Document";
		$record = mysqli_query($db,$sql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$Doc_Type = $n['Doc_Type'];
			$docstring = $n['docstring'];

//echo $sql;?><br><?php
//echo "Status " . $Status;?><br><?php
//echo "Resident " . $Resident;?><br><?php
//echo "Document " . $Document;?><br><?php
//echo "Printsting " . $printstring;?><br><?php
//echo "docstring " . $docstring;?><br><?php
	header('location: http://192.168.0.27/papa/php_pages/'.$docstring);

		}

?>

