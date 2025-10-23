<?php 
	session_start();
include("/var/www/html/papa/mysqli_connect.php");
	
?>
<?php
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$txtcolor = $_POST['txtcolor'];
$Operator = $_POST['Operator'];
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
// $bg_file = $target_dir . basename($_FILES["newbg"]["name"]);
$bgfile=$_POST['newbg'];
$newfile = basename( $_FILES["fileToUpload"]["name"]);
// $bgfile = basename( $_FILES["newbg"]["name"]);
	$sql="UPDATE Image_BLOBS SET Image_Name=if('$bgfile' is null,'night.jpg','$bgfile'), Image_Type=if('$txtcolor' is null,'cyan','$txtcolor') WHERE enquiry_form_ID='$Operator'";
	echo $sql;
	mysqli_query($db, $sql);



// Check if image file is a actual image or fake image
if(isset($_POST["submit"])) {
  $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
  if($check !== false) {
    echo "File is an image - " . $check["mime"] . ".";
    $uploadOk = 1;
  } else {
	$_SESSION['message'] = "File is not an image!"; 
    $uploadOk = 0;
  }
}

// Check if file already exists
//if (file_exists($target_file)) {
//	$_SESSION['message'] = "File already Exists!"; 
//  $uploadOk = 0;
//  		header('location: Times.php');

//}

// Check file size
if ($_FILES["fileToUpload"]["size"] > 500000) {
	$_SESSION['message'] = "File is Too Large!"; 
  $uploadOk = 0;
}

// Allow certain file formats
//if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "" && $imageFileType != "jpeg"
//&& $imageFileType != "gif" ) {
//	$_SESSION['message'] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
//  $uploadOk = 0;
//}

// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
  echo "Sorry, your file was not uploaded.";
// if everything is ok, try to upload file
} else {
  if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
	$_SESSION['message'] = "The file ". basename( $_FILES["fileToUpload"]["name"]). " has been uploaded." . "<br><br>";
			header('location: Times.php');
  } else {
	$_SESSION['message'] = "Not all settings were modified.";
	$_SESSION['Operator'] = $Operator;
//			header('location: modify.php');

  }
}
?>
