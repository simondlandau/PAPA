<?php 


//now here we have to receive that data
$uname = $_REQUEST['data'];

//now if you want to get img from database
//conect database here and get back the img
//lets concet database here.

// $conn = new mysqli('localhost','root','','powertricks');
include "../../papa/conn.php";

$sql="select Photo from Photo where FirstName = '$uname'"; 
		$photo = mysqli_query($conn,$sql);

		if (count($photo) > 0 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Photo'];

		echo "<img src='/Enqadd/dd3/images/".$image."'class='img-responsive center' style='width: 233px;margin: auto;' >";
}
else
echo "";
	echo "" . "<img src='/Enqadd/dd3/images/female.png' style='width: 233px;margin: auto;' >";
//if not found then unknown.png will be returned

 ?>
