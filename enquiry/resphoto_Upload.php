<?php 
	session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

 //Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
    }
?>
<?php 
include('mysqli_connect.php');
$operator=$_SESSION["id"];
$login=$_SESSION["loggedin"];
$title=$_POST["title"];
$resid=$_POST["resid"];
$firstname=$_POST["firstname"];
$lastname=$_POST["lastname"];
$resname=$_POST["resname"];
if(isset($_POST) && !empty($_FILES['image']['name']) && !empty($_POST['firstname'])){

	$name = $_FILES['image']['name'];
	list($txt,$ext) = explode(".",$name);
	$image_name = $_POST['title'].".".$ext;
	$tmp = $_FILES['image']['tmp_name'];

		$sqla = "INSERT IGNORE INTO 
`papa`.`Photo` (`FirstName`, `Photo`, `Res_ID`) 
VALUES 
('".$_POST['title']."', '".$image_name."', '".$resid."')
ON DUPLICATE KEY UPDATE `Photo`='$image_name';";
//echo " sqla " . $sqla . " name " . $title;
		mysqli_query($db, $sqla); 

$program3="mkdir ../gallery/Residents/";
	$str3=$program3 . $resname;
//  echo " str3 " . $str3 . "</br>";
//  echo " tmp " . $tmp . "</br>";
    $Result=exec($str3, $output, $return);

	if(move_uploaded_file($tmp, '../gallery/Residents/'.$resname.'/'.$image_name)){

$program="chmod 777 ../gallery/Residents/".$resname."/";
    $str=$program . $image_name;
//echo " str " . $str;

    $Result=exec($str, $output, $return);
    
//    echo " out " . $output . "</br>";
//    echo " ret " . $return . "</br>";
    
$program2="/bin/bash ../gallery/Residents/scale_crop.sh ../gallery/Residents/".$resname."/";
	$str2=$program2 . $image_name;
//echo " str2 " . $str;

    $Result=exec($str2, $output, $return);
    
//  echo " ret " . $return . "</br>";

		$_SESSION['success'] = 'Image Uploaded successfully.';
?></br><?php
echo $sql;?></br><?php
		 header("location: resphoto.php?edit=".$resid);
	}else{
		$_SESSION['error'] = 'image uploading failed';
echo $sql;?></br><?php
		 header("location: resphoto.php?edit=".$resid);
	}
}else{
	$_SESSION['error'] = 'Please Select Image or Write title';
echo $sql;?></br><?php
	 header("location: resphoto.php?edit=".$resid);
} 



