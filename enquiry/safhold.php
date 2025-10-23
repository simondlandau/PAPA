<?php 
	session_start();

include("/var/www/html/papa/conn.php");

$operator=$_SESSION["id"];
$uname=$_SESSION["username"];
$srow=$_POST['edit'];

$sql="select ID, Enq_ID,
(select
	FirstName
    from
    Enquiry
    where
    Enquiry.ID = Safekeeping.Enq_ID) as FirstName,
(select
	LastName
    from
    Enquiry
    where
    Enquiry.ID = Safekeeping.Enq_ID) as LastName
    from Safekeeping
    where
    Safekeeping.ID = $srow;"; 
		$enq = mysqli_query($db,$sql);

		if (count($enq) == 1 ) {
			$n = mysqli_fetch_array($enq);
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$enqid = $n['Enq_ID'];
}


?>
<?php 

    // Database connection
//    include("config/database.php");
    
    if(isset($_POST["submit"])) {
	$sigimage = $_POST['sigimage'];
	$sigtype = $_POST['sigtype'];
        // Set image placement folder
        $target_dir = "Safekeeping_Signatures/";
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


                    $sql = "UPDATE Safekeeping SET Signature_Resident_Safekeeping_In='$target_file',Date_Out=date(now()) WHERE ID='$srow';
                    
    echo $sql;                
                    
// die(print_r($sql, true ));
              $stmt = $conn->prepare($sql);
                 if($stmt->execute()){
                     $resMessage = array(
                        "status" => "alert-success",
                        "message" => "Signature stored in Database successfully."
                    );                 
              }
        } else {
                $resMessage = array(
                    "status" => "alert-danger",
                    "message" => "Signature couldn't be uploaded."
                );
            }
        }

    }

?>
