<?php 
	session_start();

$operator=$_SESSION["id"];
$uname=$_SESSION["username"];

?>
<?php 

    // Database connection
    include("/var/www/html/papa/conn.php");
    
    if(isset($_POST["submit"])) {
	$sigimage = $_POST['sigimage'];
	$sigtype = $_POST['sigtype'];
        // Set image placement folder
        $target_dir = "Clr_Signatures/";
        // Get file path
        $old_target_file = $target_dir . basename($_FILES["fileUpload"]["name"]);
        // Get file extension
        $imageExt = strtolower(pathinfo($old_target_file, PATHINFO_EXTENSION));

        $target_file = $target_dir . $sigimage . "." . $imageExt;
        $png_file = $sigimage . ".png";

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
                    $sql = "UPDATE `papa`.`Counsellors` SET `Signature` = '$png_file' WHERE (`ID` = '$operator');";
                    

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
