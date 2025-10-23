<?php
session_start();
require('/var/www/html/papa/conn.php');

if(isset($_POST) && !empty($_FILES['image']['name']) && !empty($_POST['title'])){

	$name = $_FILES['image']['name'];
	list($txt, $ext) = explode(".", $name);
	$image_name = time().".".$ext;
	$tmp = $_FILES['image']['tmp_name'];

	if(move_uploaded_file($tmp, 'uploads/'.$image_name)){

		$sql = "INSERT INTO Photo (Photo, Photo_blob, FirstName, LastName, Res_ID) VALUES ('".$_POST['title']."', '".$image_name."', '".$_POST['FName']."', '".$_POST['LName']."', '".$_POST['NRes_ID']."')";
		$mysqli->query($sql);

		$_SESSION['success'] = 'Image Uploaded successfully.';
		header("location: Assign_Resident.php");
	}else{
		$_SESSION['error'] = 'image uploading failed';
		header("location: Assign_Resident.php");
	}
}else{
	$_SESSION['error'] = 'Please Select Image or Write title';
	header("location: Assign_Resident.php");
}

?>
