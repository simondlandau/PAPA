<?php 
	session_start();

include('../papa/mysqli_connect.php');
include('../papa/database.php');

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];
$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

$clientsql="SELECT 
	`client_id`,
    `client_name`,
    `long_name`,
    `reg_no`,
    `footer_line_3`,
    `tel_mobile`,
    `tel_land`,
    `email`,
    `web`,
    `post_code`,
    `logo`
FROM 
	`papa`.`client`
where
	`client_id` = 1;"; 
		$client = mysqli_query($db,$clientsql);
			$n = mysqli_fetch_array($client);
			$client_name = $n['client_name'];
			$long_name = $n['long_name'];
			$reg_no = $n['reg_no'];
			$footer_line_3 = $n['footer_line_3'];
			$tel_mobile = $n['tel_mobile'];
			$tel_land = $n['tel_land'];
			$email = $n['email'];
			$web = $n['web'];
			$post_code = $n['post_code'];
			$logo = $n['logo'];

?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../Medical/bootstrap.min.css" type='text/css' />
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<style>
.myTextarea
{
   display: block;
   background-color: lightgrey;
   width: 45%;
   height: 100%;
}

.myTextarea:hover
{
   display: block;
   background-color: lightblue;
   width: 45%;
   height: 100%;
}
footer {
  height: 25px; /* the footer's total height */
    background:#CCB76C;
    text-align: center;
    color: blue;
}
</style>
<?php
$resid = $_GET["resid"];
?>
<div class="container">
<div class="col-md-12 head"><div class="float-centre"><img src=<?php echo $logo; ?> name="Client_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="/papa/call_papa_menu.php" target="_self" class="btn btn-info">Menu</a>    
    <a href="/papa/status.php" target="_self" class="btn btn-outline-success">Staff, designation</a>    
    <a href="/papa/location.php" target="_self" class="btn btn-outline-warning">Staff, location</a>    
    <a href="/papa/counsellor.php" target="_self" class="btn btn-outline-primary">Manage Staff</a>    
    <a href="/papa/vehicle.php" target="_self" class="btn btn-outline-danger">Manage Vehicles</a>    
    <div class="col-xs-12">
 <div class="alert alert-warning">Alter Data - Set your company data.</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];

if ($function == "edit") {
echo "<form action='client.php?function=edited' method='POST' enctype='multipart/form-data'>";
echo "<table class='table table-striped table-bordered'>";
?>
	<thead>
		<tr>
		</tr>
	</thead>
<?php
$sql = "SELECT 
	`client_id`,
    `client_name`,
    `long_name`,
    `reg_no`,
    `footer_line_3`,
    `tel_mobile`,
    `tel_land`,
    `email`,
    `web`,
    `post_code`,
    `logo`
FROM 
	`papa`.`client`
where
	`client_id` = 1;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {

echo "<tr>";
echo "  <td><b>Company Name </b><i>(short)</i></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_client_name' value='".$row[1]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td><b>Company Name </b><i>(long)</i></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_long_name' value='".$row[2]."'/></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td><b>Registration Number</b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_reg_no' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td><b>Footer Address</b></td>";
echo "  <td><textarea class='myTextarea' id='footer_line_3' name='edited_footer_line_3' value=''/>$row[4]</textarea></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td><b>Mobile Number</b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_tel_mobile' value='".$row[5]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td><b>Landline Number</b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_tel_land' value='".$row[6]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td><b>Email</b></td>";
echo "  <td><input type='email' class='myTextarea' name='edited_email' value='".$row[7]."'/></td>"; // changeable
echo "</tr>";

echo "  <td><b>Web Site</b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_web' value='".$row[8]."'/></td>"; // changeable
echo "</tr>";

echo "  <td><b>Post Code</b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_post_code' value='".$row[9]."'/></td>"; // changeable
echo "</tr>";

echo "  <td><b>Logo</b><img src=$logo name='papa_Logo' width='101' height='31'/></td>";
echo "  <td><input type='file' name='uploadedFile' value=''</td>"; // changeable
//echo "  <td><input type='text' id='newname' name='newname' required value=$logo></td>";
//echo "  <td><img src=$newname name='papa_Logo' width='125' height='50'/></td>";
echo "</tr>";

echo "</tr>";
echo "</table>";

}
echo "</table>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}

if ($function == "edited") {
$client_id = $_POST["client_id"];
$edited_client_name = $_POST["edited_client_name"];
$edited_long_name = $_POST["edited_long_name"];
$edited_reg_no = $_POST["edited_reg_no"];
$edited_footer_line_3 = $_POST["edited_footer_line_3"];
$edited_tel_mobile = $_POST["edited_tel_mobile"];
$edited_tel_land = $_POST["edited_tel_land"];
$edited_email = $_POST["edited_email"];
$edited_web = $_POST["edited_web"];
$edited_post_code = $_POST["edited_post_code"];

$sql = "update `client` set 
`client_name` = '$edited_client_name',  
`long_name` = '$edited_long_name',  
`reg_no` = '$edited_reg_no',  
`footer_line_3` = '$edited_footer_line_3',  
`tel_mobile` = '$edited_tel_mobile',  
`tel_land` = '$edited_tel_land',  
`email` = '$edited_email',  
`web` = '$edited_web',  
`post_code` = '$edited_post_code'
where client_id = 1;";
mysqli_query($db, $sql);
//echo $sql . "<br>";

  if (isset($_FILES['uploadedFile']) && $_FILES['uploadedFile']['error'] === UPLOAD_ERR_OK)
  {
    // get details of the uploaded file
    $newname = $_POST['newname'];
    $fileTmpPath = $_FILES['uploadedFile']['tmp_name'];
    $fileName = $_FILES['uploadedFile']['name'];
    $fileSize = $_FILES['uploadedFile']['size'];
    $fileType = $_FILES['uploadedFile']['type'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));

    // sanitize file-name
    $newFileName = md5(time() . $newname) . '.' . $fileExtension;

    // check if file has one of the following extensions
    $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');

    if (in_array($fileExtension, $allowedfileExtensions))
    {
      // directory in which the uploaded file will be moved
      $uploadFileDir = './php_pages/';
      $dest_path = $uploadFileDir . $newFileName;
//echo $dest_path . "<br>" . $fileTmpPath . "<br>";
      if(move_uploaded_file($fileTmpPath, $dest_path)) 
      {
        $message ='File is successfully uploaded. ' . $dest_path;
        
        $logosql = "update `client` set 
`logo` = concat('/papa/php_pages/', '$newFileName')
where client_id = 1;";
mysqli_query($db, $logosql);
//echo "<br>" . " logo " . $logosql . "<br>";

      }
      else 
      {
        $message = 'There was some error moving the file to upload directory. Please make sure the upload directory is writable by web server.<br>';
         $message .= 'Error:' . $_FILES['uploadedFile']['error'];
 }
    }
    else
    {
      $message = 'Upload failed. Allowed file types: ' . implode(',', $allowedfileExtensions) ;
    }
  }
  else
  {
    $message = 'There is some error in the file upload. Please check the following error.<br>';
    $message .= 'Error:' . $_FILES['uploadedFile']['error'];
  }

 header('Location: client.php?function=edit');

}

//echo "msg " . $message;


?>
