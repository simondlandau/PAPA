<?php 
	session_start();
include('mysqli_connect.php');
	include('/var/www/html/papa/database.php');
include('../enquiry/mysqli_connect.php');
?>
<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<script type="text/javascript" src="/enquiry/js/jquery-2.1.3.min.js"></script>

<link rel="stylesheet" type="text/css" href="/enquiry/css/bootstrap.min.css"/>
<?php
//include connection file 
$sql = "SELECT * FROM `Step1_lifestory`";
$queryRecords = mysqli_query($db, $sql) or die("error to fetch employees data");
?>
<table id="employee_grid" class="table table-condensed table-hover table-striped bootgrid-table" width="60%" cellspacing="0">
   <tbody id="_editable_table">
      <?php foreach($queryRecords as $res) :?>
      <tr data-row-id="<?php echo $res['Res_ID'];?>">
         <td class="editable-col" contenteditable="true" col-index='0' oldVal ="<?php echo $res['Story'];?>"><?php echo $res['Story'];?></td>
      </tr>
    <?php endforeach;?>
   </tbody>
</table>

<script type="text/javascript">
$(document).ready(function(){
  $('td.editable-col').on('focusout', function() {
    data = {};
    data['val'] = $(this).text.html();
    data['id'] = $(this).parent('tr').attr('data-row-id');
    data['index'] = $(this).attr('col-index');
      if($(this).attr('oldVal') === data['val'])
    return false;

    $.ajax({   
          
          type: "POST",  
          url: "bookserver.php",  
          cache:false,  
          data: data,
          dataType: "html",       
          success: function(response)  
          {   
            //$("#loading").hide();
            if(response.status) {
              $("#msg").removeClass('alert-danger');
              $("#msg").addClass('alert-success').html(response.msg);
            } else {
              $("#msg").removeClass('alert-success');
              $("#msg").addClass('alert-danger').html(response.msg);
            }
          }   
        });
  });
});

</script>
