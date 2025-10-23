<?php 
	session_start();
	include('../papa/mysqli_connect.php');
	// initialize variables
	$image = $_POST['image'];
	$listID = $_POST['listID'];
$sql = "UPDATE v_checklist SET chart='$image' WHERE ID='$listID'";
            // Insert image content into database 
//$update = $db->query("UPDATE v_checklist SET chart='$image' WHERE ID='$listID'");

            if($update){ 
                $status = 'success'; 
                $statusMsg = "File updated successfully. With Image"; 
                echo $statusMsg . "<br>";
		$_SESSION['message'] = "<i>" . "File updated successfully. With Image" . "</i>"; 
                
            }else{ 
                $statusMsg = 'Failed image selected'; 
            } 
echo "hope list " . $listID . " sql " . $sql;
//		header('location: triber.php?vehicleid='.$vehicleid);
		?>


