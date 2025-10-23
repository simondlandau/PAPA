<?php 
// ***unlink t.msg***
include('server.php');
$operator=$_SESSION["id"];
$enqid = $_POST['$enqid'];
require('/var/www/html/papa/resphoto_config.php');
$filename = $_POST['file_name'];
if(isset($_POST) && !empty($_POST['id']))

{
 $filename = $_POST['file_name'];
 unlink('../Enqadd/dd3/images/'.$filename);
      //  header("Location:resphoto.php");
}

// ***call mysql proc***
include("/var/www/html/papa/conn.php");
$result = mysqli_query($conn,"CALL Jasperstarter_Evacstaff()");
      $maxsize = 262144000; // 250MB
if ($result){
echo    "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> 
        Staff Fire Drill file created, you may now print. </div>"; 
}

else {
    echo "The query failed because of: " . mysqli_error($conn); 
}

// *** sed command ***

// *** telegram command ***

// *** clear flag ***
        require 'config-mysqli.php';
	$sql="UPDATE Residents SET Residents.Info_Sent = 1 WHERE isnull(Residents.Info_Sent)";
if (mysqli_query($conn, $sql)) {
} else {
    echo "Error Clearing Email Sent Flag " . mysqli_error($conn) . "<br>" . "<br>";
}

echo "Cleared Working Flags";

