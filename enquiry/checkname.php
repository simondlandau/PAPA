<?php  
 if(isset($_POST["firstname_id"]))  
 {  
      $output = '';  
  include('../../papa/mysqli_connect.php');
      $query = "SELECT `FirstName`, `LastName` FROM `papa`.`Enquiry` where `Enquiry`.`FirstName` = '".$_POST["firstname_id"]."' order by `FirstName` asc; "; 
      $result = mysqli_query($db, $query);  
      $output .= '  
      <div class="table-responsive">  
           <table class="table table-bordered">';  
      while($row = mysqli_fetch_array($result))  
      {  
           $output .= '  
                <tr>  
                     <td width="30%">'.$row["FirstName"].'</td>  
                     <td width="30%">'.$row["LastName"].'</td>  
                </tr>  
                ';  
      }  
      $output .= "</table></div>";  
      echo $output;  
 }  
 ?>

