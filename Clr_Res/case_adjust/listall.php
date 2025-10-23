<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php  
  include('../../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

?>
<?php
  $query = "select
    `Res_ID`,
    `FirstName`,
    `LastName`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Case_Management_Select`.`Enq_ID`) as `ID_Res_ID`,
	(select
		`Photo`
	from
		`Photo`
	where
		`Photo`.`Res_ID` = `Case_Management_Select`.`Res_ID`) as `Image`,
	(select distinct
		`Title`
	from
		`Media`
	where
		(select distinct
			MAX(`Media_ID`)
		from
			`Loan`
		where
			`Loan`.`Resident_ID` = `Case_Management_Select`.`Res_ID`) = `Media`.`ID`) as `Stepwork`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Case_Management_Select`.`Clr_ID` = `Counsellors`.`ID`) as `Clr`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = 
        (select
			`Clr_ID`
		from
			`Clr_Res_Snapshot`
		where
			`Clr_Res_Snapshot`.`Res_ID` = `Case_Management_Select`.`Res_ID` order by Date desc limit 1, 1)) as `Prev_Clr`,
       (select
			`Clr_ID`
		from
			`Clr_Res_Snapshot`
		where
			`Clr_Res_Snapshot`.`Res_ID` = `Case_Management_Select`.`Res_ID` order by Date desc limit 1, 1) as `Prev_Clr_ID`,
       (select
			`ID`
		from
			`Clr_Res_Snapshot`
		where
			`Clr_Res_Snapshot`.`Res_ID` = `Case_Management_Select`.`Res_ID` order by Date desc limit 1, 1) as `Prev_Clr_File_ID`
from
	`Case_Management_Select`
order by
	`FirstName`, `LastName`;";  
 $result = mysqli_query($db, $query);  
 ?>  
 <!DOCTYPE html>  
 <html>  
      <head>  
           <title>Previous Cousellors</title>  
<!--        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>  -->
<!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />-->
<!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>-->
           
<script src="../js/jquery.min.js"></script>  
<link rel="stylesheet" href="../css/3.36/bootstrap.min.css" />
<script src="../js/3.36/bootstrap.min.js"></script>


         <script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Previous Counselors - "));
</script>

<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">

           
      </head>  
      <body>  
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-size: 22px; color: blue'> 
<div style="width:900px; margin:0 auto; background-color: lightblue; ">
  <a>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. </br>List Previous Counselors<img src="../images/clr_res.gif" style="width:5%;"></a>
<div style='text-align: center; background: lightgrey;  
        padding: 00px; font-family: Helvetica; font-size: 14px; color: blue'>
<a class="btn-warning btn-xs" href="/papa/call_papa_menu.php" target="_self"> Main Menu </a>
<a class="btn-success btn-xs" href="/Clr_Res/Clr_Res_Allocation.php" target="_self"> Back to Allocation </a>
<a class="btn-primary btn-xs" href="/papa/Clr_Res_sheet.php" target="_self"> Back to Summary </a>
</div></div>
           <div class="container" style="width:700px;">  
                <div class="table-responsive">  
                     <table class="table table-bordered">  
                          <tr>  
                               <th width="70%">Residents</th>  
                               <th width="30%">List</th>  
                          </tr>  
                          <?php  
                          while($row = mysqli_fetch_array($result))  
                          {  
                          ?>  
                          <tr>  
                               <td><?php echo $row["FirstName"] . " " . $row['LastName']; ?></td>  
                               <td><input type="button" name="view" value="view" id="<?php echo $row["Res_ID"]; ?>" class="btn btn-info btn-xs view_data" /></td>  
                          </tr>  
                          <?php  
                          }  
                          ?>  
                     </table>  
                </div>  
           </div>  
<footer id="footer">
<div style='text-align: center; background: #CCB76C;  
        padding: 1em 0; font-size: 12px; color: blue'> 
  © 2021 papa All Rights Reserved.</div>
</footer>
      </body>  
 </html>  
 <div id="dataModal" class="modal fade">  
      <div class="modal-dialog">  
           <div class="modal-content">  
                <div class="modal-header">  
                     <button type="button" class="close" data-dismiss="modal">&times;</button>  
                     <h4 class="modal-title">Previous Counsellors</h4>  
                </div>  
                <div class="modal-body" id="employee_detail">  
                </div>  
                <div class="modal-footer">  
                     <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>  
                </div>  
           </div>  
      </div>  
 </div>  
 <script>  
 $(document).ready(function(){  
      $('.view_data').click(function(){  
           var employee_id = $(this).attr("id");  
           $.ajax({  
                url:"select.php",  
                method:"post",  
                data:{employee_id:employee_id},  
                success:function(data){  
                     $('#employee_detail').html(data);  
                     $('#dataModal').modal("show");  
                }  
           });  
      });  
 });  
 </script>
