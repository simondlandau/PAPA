<?php 
// ***unlink t.msg***
$old_path = getcwd(); 
chdir('/var/www/html/telegram/');
    unlink('/var/www/html/telegram/t.msg');
    unlink('/var/www/html/telegram/t_lb.msg');
chdir($old_path);

include("/var/www/html/papa/conn.php");
$result = mysqli_query($conn,"call papa.New_Admission_Make_JSON()");
      $maxsize = 262144000; // 250MB
if ($result){
echo    "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> 
        Message file created, you may now send. </div>"; 
}

else {
    echo "The query failed because of: " . mysqli_error($conn); 
}

?>
