<?php 
	session_start();

include("/var/www/html/papa/conn.php");

$operator=$_SESSION["id"];
$uname=$_SESSION["username"];
$enqid=$_GET['edit'];

$sql="SELECT FirstName, LastName from Enquiry where ID = $enqid"; 
		$enq = mysqli_query($conn,$sql);

		if (count($enq) == 1 ) {
			$n = mysqli_fetch_array($enq);
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
}


?>
<?php 

    // Database connection
//    include("config/database.php");
    
    if(isset($_POST["submit"])) {
	$sigimage = $_POST['sigimage'];
	$sigtype = $_POST['sigtype'];
        // Set image placement folder
        $target_dir = "Signatures/";
        // Get file path
        $old_target_file = $target_dir . basename($_FILES["fileUpload"]["name"]);
        // Get file extension
        $imageExt = strtolower(pathinfo($old_target_file, PATHINFO_EXTENSION));

        $target_file = $target_dir . $sigimage . "." . $imageExt;


        // Allowed file types
        $allowd_file_ext = array("jpg", "jpeg", "png");

        if (!file_exists($_FILES["fileUpload"]["tmp_name"])) {
           $resMessage = array(
               "status" => "alert-danger",
               "message" => "Select image to upload."
           );
        } else if (!in_array($imageExt, $allowd_file_ext)) {
            $resMessage = array(
                "status" => "alert-danger",
                "message" => "Allowed file formats .jpg, .jpeg and .png."
            );            
        } else if ($_FILES["fileUpload"]["size"] > 2097152) {
            $resMessage = array(
                "status" => "alert-danger",
                "message" => "File is too large. File size should be less than 2 megabytes."
            );
        } else if (file_exists($target_file)) {
            $resMessage = array(
                "status" => "alert-danger",
                "message" => "File already exists."
            );
        } else {
            if (move_uploaded_file($_FILES["fileUpload"]["tmp_name"], $target_file)) {
                    $resMessage = array(
                        "status" => "alert-success",
                        "message" => "Image uploaded successfully."
                    );                 
                    $sql = "INSERT INTO signatures (signator, Enq_ID, signature, is_res_sig) VALUES ('$sigimage', '$enqid', '$target_file', '$sigtype')";
// die(print_r($sql, true ));
              $stmt = $conn->prepare($sql);
                 if($stmt->execute()){
                     $resMessage = array(
                        "status" => "alert-success",
                        "message" => "Image stored in Database successfully."
                    );                 
              }
        } else {
                $resMessage = array(
                    "status" => "alert-danger",
                    "message" => "Image coudn't be uploaded."
                );
            }
        }

    }

?>
