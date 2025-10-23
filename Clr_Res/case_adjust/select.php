<?php  
 if(isset($_POST["employee_id"]))  
 {  
      $output = '';  
  include('../../papa/mysqli_connect.php');
      $query = "SELECT `ID` as `Snap_ID`, (select `CFName` from `Counsellors` where `Counsellors`.`ID` = `Clr_Res_Snapshot`.`Clr_ID`) as `Clr`, `Date` as `Allocated` FROM `papa`.`Clr_Res_Snapshot` where `Clr_Res_Snapshot`.`Res_ID` = '".$_POST["employee_id"]."' order by `Date` asc; "; 
      $result = mysqli_query($db, $query);  
      $output .= '  
      <div class="table-responsive">  
           <table class="table table-bordered">';  
      while($row = mysqli_fetch_array($result))  
      {  
           $output .= '  
                <tr>  
                     <td width="30%">'.$row["Clr"].'</td>  
                     <td width="30%">'.$row["Allocated"].'</td>  
                </tr>  
                ';  
      }  
      $output .= "</table></div>";  
      echo $output;  
 }  
 ?>

