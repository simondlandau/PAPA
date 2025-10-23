<?php
  //include connection file 
 	include('/var/www/html/papa/database.php');
include('../enquiry/mysqli_connect.php');
 
  //define index of column
  $columns = array(
    0 =>'Story'
  );
  $error = true;
  $colVal = '';
  $colIndex = $rowId = 0;
  
  $msg = array('status' => !$error, 'msg' => 'Failed! updation in mysql');

  if(isset($_POST)){
    if(isset($_POST['val']) && !empty($_POST['val']) && $error) {
      $colVal = $_POST['val'];
      $error = false;
      
    } else {
      $error = true;
    }
    if(isset($_POST['index']) && $_POST['index'] >= 0 &&  $error) {
      $colIndex = $_POST['index'];
      $error = false;
    } else {
      $error = true;
    }
    if(isset($_POST['id']) && $_POST['id'] > 0 && $error) {
      $rowId = $_POST['id'];
      $error = false;
    } else {
      $error = true;
    }
  
    if(!$error) {
       $sql = "UPDATE Step1_lifestory SET ".$columns[$colIndex]." = '".$colVal."' WHERE Res_ID='".$rowId."'";
//$sql = "UPDATE Step1_lifestory SET Story = 'MANUAL' WHERE Res_ID='1250'";
        $status = mysqli_query($db, $sql) or die("database error:". mysqli_error($db));
        $msg = array('status' => !$error, 'msg' => 'Success! updation in mysql');
    }
  }
  
  // send data as json format
  echo json_encode($msg);
  
?>
