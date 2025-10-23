
<?php 
	session_start();
	include('../papa/mysqli_connect.php');
	if(isset($_POST['save'])){
      $status = 'error'; 
  }
	// initialize variables
	$status = $statusMsg = 'set status'; 
	$update = false;
	if (isset($_POST['save'])) {
$operator=$_SESSION["id"];
			$vehicleid = $_POST['vehicleid'];
			$mileage = $_POST['mileage'];
			$model = $_POST['model'];
//			$lowmodel = strtolower($model);
            $insert = $db->query("INSERT INTO v_checklist (vehicle, Res_ID, c_date, mileage) VALUES 
	('$vehicleid', '$operator', now(), '$mileage')"); 
             
                  $last_id = $db->insert_id;


//		header('location: '. $lowmodel . '.php?edit='.$last_id);
		header('location: triber.php?edit='.$last_id);
}
	if (isset($_POST['update'])) {
	echo $status . " set status one</br>";
	$status = "TWO";
	echo $status . " set status two</br>";
	
			$ID = $_POST['rowid'];
$operator=$_SESSION["id"];
			$check_by = mysqli_real_escape_string($db, $_POST['check_by']);
			$vehicle = $_POST['vehicle'];
			$vehicleid = $_POST['vehicleid'];
			$mileage = $_POST['mileage'];
#			$c_date = mysqli_real_escape_string($db, $_POST['c_date']);
			$suspension = $_POST['suspension'];
			$tyres = $_POST['tyres'];
			$tread = $_POST['tread'];
			$tax = $_POST['tax'];
			$damage = $_POST['damage'];
			$screen = $_POST['screen'];
			$oil = $_POST['oil'];
			$washer = $_POST['washer'];
			$spare = $_POST['spare'];
			$triangle = $_POST['triangle'];
			$firstaid = $_POST['firstaid'];
			$bags = $_POST['bags'];
			$ropes = $_POST['ropes'];
			$clean = $_POST['clean'];
			$odours = $_POST['odours'];
			$fuel = $_POST['fuel'];
			$lights = $_POST['lights'];
			$card = $_POST['card'];
			$phone = $_POST['phone'];
			$notes = mysqli_real_escape_string($db, $_POST['notes']);
			$chart = mysqli_real_escape_string($db, $_POST['chart']);
/*		echo $ID . " Record ID</br>";
		echo $vehicleid . " vehicleid</br>";
		echo $status . " set status two</br>";
		echo $operator . " operator</br>";
		echo $mileage . " mileage</br>";
		echo $suspension . "  suspension</br>";
		echo $status . " set status two</br>";
		echo $tread . " tread</br>";
		echo $tax . " tax</br>";
		echo $damage . " damage</br>";
		echo $screen . " screen</br>";
		echo $clean . "  clean</br>";
		echo $phone . " phone</br>";
		echo $notes . " notes</br>";
		echo $fileName . " vehicleid</br>";
		echo $imgContent . " vehicleid</br>"; */
	if(!empty($_FILES["image"]["name"])) { 
        // Get file info 
        $fileName = basename($_FILES["image"]["name"]); 
        $fileType = pathinfo($fileName, PATHINFO_EXTENSION); 
         
        // Allow certain file formats 
        $allowTypes = array('jpg','png','jpeg','gif','JPG','PNG','JPEG'); 
        if(in_array($fileType, $allowTypes)){ 
            $image = $_FILES['image']['tmp_name']; 
            $imgContent = addslashes(file_get_contents($image)); 

            // Update content into database with image
            $update = $db->query("UPDATE v_checklist SET suspension='$suspension', tyres='$tyres', tread='$tread', tax='$tax', damage='$damage', cracks='$screen', oil='$oil', washer='$washer', spare='$spare', triangle='$triangle', firstaid='$firstaid', bags='$bags',  ropes='$ropes', clean='$clean', odours='$odours', fuel='$fuel', lights='$lights', card='$card', phone='$phone', notes='$notes', uploaded='$fileName', image='$imgContent' WHERE ID='$ID'"); 
             
            if($update){ 
                $status = 'success'; 
                $statusMsg = "File updated successfully. With Image"; 
		$_SESSION['message'] = "<i>" . "File updated successfully. With Image" . "</i>"; 
                
            }else{ 
                $statusMsg = 'Failed image selected'; 
            }  
        }else{ 
            $statusMsg = 'Sorry, only JPG, JPEG, PNG, & GIF files are allowed to upload.'; 
        } 
   }else{ 
            $update = $db->query("UPDATE v_checklist SET  suspension='$suspension', tyres='$tyres', tread='$tread', tax='$tax', damage='$damage', cracks='$screen', oil='$oil', washer='$washer', spare='$spare', triangle='$triangle', firstaid='$firstaid', bags='$bags',  ropes='$ropes', clean='$clean', odours='$odours', fuel='$fuel', lights='$lights', card='$card', phone='$phone', notes='$notes'           
            WHERE ID='$ID'"); 
             
            if($update){ 
                $status = 'success'; 
                $statusMsg = "File updated successfully. No Image"; 
		$_SESSION['message'] = "<i>" . "File updated successfully. With Image" . "</i>"; 
            }else{ 
                $statusMsg = 'Failed. no image selected'; 
            }  
   } 

//		echo $fileType ?></br><?php
//		echo $fileName ?></br><?php
		header('location: triber.php?edit='.$ID);
}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	$vehicleid = $_GET['vehicleid'];
	mysqli_query($db, "DELETE FROM v_checklist WHERE ID=$ID");
	$_SESSION['message'] = "<i>" . "Check  deleted!" . "</i>"; 
		echo $sql; ?><br><?php
		header('location: triber.php?vehicleid='.$vehicleid);
}


	$results = mysqli_query($db, "SELECT * FROM v_checklist");


?>
