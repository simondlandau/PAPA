<?php
 session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
include('../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$resid=$_POST["resid"];
$filename=$_POST["file_name"];
$resname=$_POST["resname"];
$id=$_POST['id'];
/*echo "op " . $operator . "<br>";
echo "resid " . $resid . "<br>";
echo "fn " . $filename . "<br>";
echo "rn " . $resname . "<br>";
echo "id " . $id . "<br>";*/

if(isset($_POST) && !empty($_POST['id']))
{
 unlink('../gallery/Residents/'.$resname.'/'.$filename);
      //  header("Location:resphoto.php");

	$sql = "DELETE FROM Photo WHERE ID = $id";
//echo "sql delete " . $sql;
		mysqli_query($db, $sql);
		$_SESSION['success'] = 'Image Deleted successfully.';

echo "<br><div style='text-align: center; background: cyan;  
        padding: 0px; font-size: 20px; color: blue'> 
        Deleted Successfully " . $filename ."</div>"; 
		 header("Location: resphoto.php?edit=".$resid);
}
else{
	$_SESSION['error'] = 'Please Select Image or Write title';
        header("Location:resphoto.php?edit=".$resid);
}

?>
