<?php 
	session_start();
include('/var/www/html/papa/config.php');

?>
<?php
$drill = $_POST['drill'];
  //form HAS been submitted
  $resident_array = $_POST['resident'];

if ($drill == 'Staff'):
  foreach($resident_array as $name=>$val){
    //$val needs to be 0 or 1.
    $val = ($val == "1")?1:0;
    $sql="INSERT IGNORE INTO attendance  (roll_no,resident, date_created, attendance_status, is_staff) VALUES('$name',(select concat(CFName, ' ', left(CLName,1), '. (staff)') from Counsellors where '$name' = ID),date(now()),'$val','yes');";
$result = mysqli_query($link, $sql); 
// echo $sql;
}

elseif ($drill == 'Animal'):
  foreach($resident_array as $name=>$val){
    //$val needs to be 0 or 1.
    $val = ($val == "1")?1:0;
    $sql="INSERT IGNORE INTO attendance  (roll_no,resident, date_created, attendance_status, is_animal) VALUES('$name',(select concat(CFName, ' ', left(CLName,1), '. (animal)') from Counsellors where '$name' = ID),date(now()),'$val','yes');";
$result = mysqli_query($link, $sql); 
// echo $sql;
}

else:
  foreach($resident_array as $name=>$val){
    //$val needs to be 0 or 1.
    $val = ($val == "1")?1:0;
    $sql="INSERT IGNORE INTO attendance  (roll_no,resident, date_created, attendance_status, is_staff) VALUES('$name',(select concat(FirstName, ' ', left(LastName,1),'.') from Residents where '$name' = Res_ID),date(now()),'$val', 'no');";
$result = mysqli_query($link, $sql); 
// echo $sql;

}

endif;
		header('location: regeslect.php');

?>

