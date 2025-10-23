<?php 
	session_start();
ob_start();

// include('../papa/config.php');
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
.roTextarea
{
   display: block;
   background-color: black;
   color: white;
   width: 10%;
   height: 100%;
   text-align:center
}

.roTextarea:hover
{
   display: block;
   background-color: red;
   color: yellow;
   width: 10%;
   height: 100%;
   text-align:center
}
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
$ID = $_GET["id"];
?>
<div class="container">
<div class="col-md-12 head"><div class="float-centre"><img src=<?php echo $logo; ?> name="Client_Logo" align="bottom" width="303" height="94" border="0"/>
    
    <a href="/papa/call_papa_menu.php" target="_self" class="btn btn-info">Menu</a>    
    <a href="/papa/status.php" target="_self" class="btn btn-outline-primary">Staff, designation</a>    
    <a href="/papa/client.php?function=edit" target="_self" class="btn btn-outline-danger">Company data</a>    
    <a href="/papa/location.php" target="_self" class="btn btn-outline-warning">Staff, location</a>    
    <div class="col-xs-12">
 <div class="alert alert-warning">Add or Remove Vehicles.</div>
</div>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
?>
<?php
$sql = "select
	`veh_id`,
    `make`,
    `model`,
    `reg_no`,
    `vin_no`,
    `year`,
    `portrait`
from
	`papa`.`vehicles`
order by `model`;";
	echo "<a href='vehicle.php?function=new' class='btn btn-success btn-sm'><i class='plus'></i> Add Vehicle</a>";

echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "</div>
        </div>";

if (!isset($_GET['function'])) {
echo "<table class='table-xl table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 40%'>Make</th>
                    <th style='width: 40%'>Model</th>
                    <th colspan='2' style='width: 20%'>Action</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 1; $j < 3; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
?>
     <td>
   <a class="btn btn-warning btn-sm" href="vehicle.php?function=edit&id=<?= $row[0] ?>">Edit</a>
    </td>
    <td>
     <a onclick="return confirm('This will remove the vehicle from the system. Are you sure?')" class="btn btn-danger btn-sm" href="deletevehicle.php?function=delete&id=<?= $row[0] ?>">Remove</a>
     </td>
<?php
}
?></div>
<?php
echo "</table>";
}


if ($function == "new") {
echo "<form action='vehicle.php?function=new_done' method='POST' enctype='multipart/form-data'>";
echo "<table class='table table-striped table-bordered'>";
echo "
                <tr>
                    <th style='width: 10%'></th>
                    <th style='width: 30%'>Add new Vehicle</th>
                </tr>
           ";
?>

<?php
echo "<tr>";
echo "  <td><b>Make</b></td>";
echo "  <td><input type='text' class='myTextarea' name='new_make' value=''/></td>"; 
echo "</tr>";
echo "<tr>";
echo "  <td><b>Model</b></td>";
echo "  <td><input type='text' class='myTextarea' required name='new_model' value=''/></td></tr><tr>"; 
echo "  <td><b>Registration No.</b></td>";
echo "  <td><input type='text' class='myTextarea' name='new_reg_no' required value=''/></td></tr><tr>"; 
echo "  <td><b>VIN No.</b></td>";
echo "  <td><input type='text' class='myTextarea' name='new_vin_no' required value=''/></td></tr><tr>"; 
echo "  <td><b>Year</b></td>";
echo "  <td><input type='text' class='myTextarea' name='new_year' required value=''/></td></tr><tr>"; 

echo "</table>";
echo "<input name='Save' value='Add' type='submit'/>";
echo "</form>";
}

if ($function == "new_done") {
$new_reg_no = $_POST["new_reg_no"];
$new_vin_no = $_POST["new_vin_no"];
$new_make = $_POST["new_make"];
$new_model = $_POST["new_model"];
$new_year = $_POST["new_year"];

$sql = "insert into `vehicles` 
	(`reg_no`, 
    `vin_no`,
    `make`,
    `model`,
    `year`) 
values 
	('$new_reg_no', 
    	'$new_vin_no',
    	'$new_make',
    	'$new_model',
    	'$new_year');";
//echo "new_done " . $sql . "<br>";
mysqli_query($db, $sql);
header('Location: vehicle.php');
}

if ($function == "edit") {
$vehicle_id = $_GET["id"];
echo "<form action='vehicle.php?function=edited' method='POST' enctype='multipart/form-data'>";
echo "<table class='table table-striped table-bordered'>";

?>
	<thead>
		<tr>
		</tr>
	</thead>
<?php
$sql = "select
	`veh_id`,
    `make`,
    `model`,
    `reg_no`,
    `vin_no`,
    `year`,
    `portrait`,
    `veh_id`
from
	`papa`.`vehicles`
where
	`veh_id` = $vehicle_id
order by `model`;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {

echo "<tr>";
echo "  <td><b>Vehicle Make </b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_make' value='".$row[1]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td><b>Model </b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_model' value='".$row[2]."'/></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td><b>Registration Number</b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_reg_no' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td><b>VIN Number</b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_vin_no' value='".$row[4]."'/></td>"; // changeable
echo "</tr>";

echo "<tr>";
echo "  <td><b>Year</b></td>";
echo "  <td><input type='text' class='myTextarea' name='edited_year' value='".$row[5]."'/></td>"; // changeable
echo "</tr>";

echo "  <td><b>Image</b><img src='../checklists/images/".$row[6]."' name='Vehicle_Image' width='101' height='31'/></td>";
echo "  <td><input type='file' name='uploadedFile' value=''</td>"; 
echo "</tr>";

echo "</tr>";
echo "</table>";

echo "<input type='hidden' name='vehicle_id' value='".$row[7]."'>";
}

echo "</table>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}

if ($function == "edited") {
$edited_make = $_POST["edited_make"];
$edited_model = $_POST["edited_model"];
$edited_reg_no = $_POST["edited_reg_no"];
$edited_vin_no = $_POST["edited_vin_no"];
$edited_year = $_POST["edited_year"];
$vehicle_id = $_POST["vehicle_id"];

$sql = "update `vehicles` set 
`reg_no` = '$edited_reg_no',  
`vin_no` = '$edited_vin_no',  
`make` = '$edited_make',  
`model` = '$edited_model',  
`year` = '$edited_year'  
where `veh_id` = $vehicle_id;";
mysqli_query($db, $sql);
echo "vehicle add " . $sql . "<br>";


  if (isset($_FILES['uploadedFile']) && $_FILES['uploadedFile']['error'] === UPLOAD_ERR_OK)
  {
    // get details of the uploaded file
    $newname = $edited_model;
    $fileTmpPath = $_FILES['uploadedFile']['tmp_name'];
    $fileName = $_FILES['uploadedFile']['name'];
    $fileSize = $_FILES['uploadedFile']['size'];
    $fileType = $_FILES['uploadedFile']['type'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));

    // sanitize file-name
//    $newFileName = md5(time() . $newname) . '.' . $fileExtension;
    $newFileName = $newname . '.' . $fileExtension;

    // check if file has one of the following extensions
    $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');

    if (in_array($fileExtension, $allowedfileExtensions))
    {
      // directory in which the uploaded file will be moved
      $uploadFileDir = '/var/www/html/checklists/images/';
      $dest_path = $uploadFileDir . $newFileName;
//echo $dest_path . "<br>" . $fileTmpPath . "<br>";
      if(move_uploaded_file($fileTmpPath, $dest_path)) 
      {
        $message ='File is successfully uploaded. ' . $dest_path;
        
        $logosql = "update `vehicles` set 
`portrait` = '$newFileName'
where `veh_id` = $vehicle_id;";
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

 header('Location: vehicle.php');

}

//echo "msg " . $message . "<br> ftp " . $fileTmpPath . " dp " . $dest_path;


?>


