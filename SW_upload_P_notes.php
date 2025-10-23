<?php 
	session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /Jahara/login/login.php");
    exit;
}
?>
<?php 
include('mysqli_connect.php');
$operator=$_SESSION["id"];
$thisname=$_SESSION["username"];

if(isset($_POST['submit'])){
    $countfiles = count($_FILES['file']['name']);
    for($i=0;$i<$countfiles;$i++){
        $filename = $_FILES['file']['name'][$i];
        $sql = "INSERT INTO SW_P_Notes_Image(Social_Worker,Filename,Date_Added) VALUES ('$operator','$filename',curdate())";
//echo "query " . $sql;
        $db->mysqli_query($sql);
        move_uploaded_file($_FILES['file']['tmp_name'][$i],'/Social_Worker/upload/'.$filename);
    }
}
?>
<form method='post' action='' enctype='multipart/form-data'>
<input type="file" name="file[]" id="file" multiple>
<input type='submit' name='submit' value='Upload'>
</form>

