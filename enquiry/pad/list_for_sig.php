<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('../papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
	}

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);

		if (count($logby) == 1 ) {
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];
	}

?>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">


<script src="../../Clr_Res/jquery-3.3.1.slim.min.js"></script>
<!--	<script src="/enquiry/js/jquery.min.js"></script> -->
<script src="../../Clr_Res/popper.min.js"></script>
<!-- <script src="../../Clr_Res/bootstrap.min.js"></script> 
  <link rel="stylesheet" href="css/signature-pad.css">
<style type="text/css">
    .m-signature-pad--body canvas {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        height: 150px;
        background-color: lightblue;
        border: 1px solid #CCCCCC;
    }
</style>-->
<link rel="stylesheet" href="../../Clr_Res/bootstrap.min.css">
<script type="text/javascript" src="../../Clr_Res/bootstrap-filestyle.min.js"> </script>
<script type="text/javascript" src="../../Clr_Res/jquery.dataTables.min.js"></script>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Signatures  - "));
</script>

<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">



</head>
<body>
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-size: 22px; color: blue'> 
<div style="width:900px; margin:0 auto; background-color: lightblue; ">
  <a>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. </br>Amend Resident Signatures<img src="../images/clr_res.gif" style="width:5%;"></a>
<div style='text-align: center; background: lightgrey;  
        padding: 00px; font-family: Helvetica; font-size: 14px; color: blue'>
<a class="btn-warning btn-xs" href="/papa/call_papa_menu.php" target="_self"> Main Menu </a>
<a class="btn-success btn-xs" href="/Clr_Res/Clr_Res_Allocation.php" target="_self"> Back to Allocation </a>
<a class="btn-primary btn-xs" href="/papa/Clr_Res_sheet.php" target="_self"> Back to Summary </a>
</div></div>
<div class="container-fluid">
<div style="width:1075px; margin:0 auto; background-color: lightblue; ">

<table class="table table-striped table-bordered">
<thead>
<tr>
<th style='width:50px;'>File</th>
<th style='width:150px;'>Name</th>
<th style='width:200px;'>Photo</th>
<th style='width:200px;'>Signature</th>
<th style='width:50px;'>Amend</th>
</tr>
</thead>
<tbody>
<?php
include('../../papa/conn.php');

if (isset($_GET['page_no']) && $_GET['page_no']!="") {
	$page_no = $_GET['page_no'];
	} else {
		$page_no = 1;
        }

	$total_records_per_page = 8;
    $offset = ($page_no-1) * $total_records_per_page;
	$previous_page = $page_no - 1;
	$next_page = $page_no + 1;
	$adjacents = "2"; 
$sql="SELECT COUNT(*) As total_records FROM 
	`Residents`
where
	isnull(`D_Date`)
    and
    (`Status` = 3 or
    `Status` = 4 or
    `Status` = 28 or
    `Status` = 29 or
    `Status` = 34);";
	$result_count = mysqli_query($conn,$sql);
	$total_records = mysqli_fetch_array($result_count);
	$total_records = $total_records['total_records'];
    $total_no_of_pages = ceil($total_records / $total_records_per_page);
	$second_last = $total_no_of_pages - 1; // total page minus 1
$sql="select 
	`Res_ID`, 
	`Enq_ID`, 
	`FirstName`, 
	`LastName`,
    concat('/gallery/Residents/', `FirstName`, '_', left(`LastName`,1), '_', `Enq_ID`, '/') as `imagepath`,
    '/enquiry/' as `signaturepath`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`) as `ID_Res_ID`,
    (select
		`Photo`
	from
		`Photo`
	where 
		`Photo`.`Res_ID` = `Residents`.`Enq_ID`) as `Photo`,
    (select
		`FirstName`
	from
		`Photo`
	where 
		`Photo`.`Res_ID` = `Residents`.`Enq_ID`) as `Alt_Photo`,
	(select
		`signature`
	from
		`signatures`
	where
		`is_res_sig` = 1 
        and
		`signatures`.`Enq_ID` = `Residents`.`Enq_ID`) as `Res_signature`,
	(select
		`signator`
	from
		`signatures`
	where
		`is_res_sig` = 1 
        and
		`signatures`.`Enq_ID` = `Residents`.`Enq_ID`) as `Alt_Res_signature`
from
	`Residents`
where
	isnull(`D_Date`)
    and
    (`Status` = 3 or
    `Status` = 4 or
    `Status` = 28 or
    `Status` = 29 or
    `Status` = 34)
    or 
    `Enq_ID` = 102 or `Enq_ID` = 46
order by `FirstName`, `LastName`
LIMIT $offset, $total_records_per_page";
    $result = mysqli_query($conn,$sql);
    while($row = mysqli_fetch_array($result)){
include('viewmodal.php');
//include('listmodal.php');
		echo "<tr>
			  <td>".$row['ID_Res_ID']."</td>
			  <td>".$row['FirstName']. " " .$row['LastName']."</td>" ?>
			<td><a style="text-decoration:none;" href="<?php echo $row['imagepath'] . $row['Photo'];?>"><img title="Image - <?php echo $row['FirstName'];?>" src="<?php echo $row['imagepath'] . $row['Photo'];?>" style="width:60px;height:50px" /></td> 
			<td><a style="text-decoration:none;" href="<?php echo $row['signaturepath'] . $row['Res_signature'];?>"><img title="Signature - <?php echo $row['FirstName'];?>" src="<?php echo $row['signaturepath'] . $row['Res_signature'];?>" style="width:150px;height:25px" /></td> <?php echo
		   	  "<td><a class='btn btn-info btn-xs' href='Res_index.php?edit=".$row['Enq_ID']."&pageno=".$page_no."&firstname=".$FirstName."' target='_self'>Sign</a></td>
		   	  </tr>";		   	  

        }

//	mysqli_close($conn);
    ?>
</tbody>
</table>

<div style='padding: 10px 20px 0px; border-top: dotted 1px #CCC;'>
<strong>Page <?php echo $page_no." of ".$total_no_of_pages; ?></strong>
</div>
<ul class="pagination">
	<?php // if($page_no > 1){ echo "<li><a href='?page_no=1'>First Page</a></li>"; } ?>
    
	<li <?php if($page_no <= 1){ echo "class='disabled'"; } ?>>
	<a <?php if($page_no > 1){ echo "href='?page_no=$previous_page'"; } ?>>Previous</a>
	</li>
       
    <?php 
	if ($total_no_of_pages <= 10){  	 
		for ($counter = 1; $counter <= $total_no_of_pages; $counter++){
			if ($counter == $page_no) {
		   echo "<li class='active'><a>$counter</a></li>";	
				}else{
           echo "<li><a href='?page_no=$counter'>$counter</a></li>";
				}
        }
	}
	elseif($total_no_of_pages > 10){
		
	if($page_no <= 4) {			
	 for ($counter = 1; $counter < 8; $counter++){		 
			if ($counter == $page_no) {
		   echo "<li class='active'><a>$counter</a></li>";	
				}else{
           echo "<li><a href='?page_no=$counter'>$counter</a></li>";
				}
        }
		echo "<li><a>...</a></li>";
		echo "<li><a href='?page_no=$second_last'>$second_last</a></li>";
		echo "<li><a href='?page_no=$total_no_of_pages'>$total_no_of_pages</a></li>";
		}

	 elseif($page_no > 4 && $page_no < $total_no_of_pages - 4) {		 
		echo "<li><a href='?page_no=1'>1</a></li>";
		echo "<li><a href='?page_no=2'>2</a></li>";
        echo "<li><a>...</a></li>";
        for ($counter = $page_no - $adjacents; $counter <= $page_no + $adjacents; $counter++) {			
           if ($counter == $page_no) {
		   echo "<li class='active'><a>$counter</a></li>";	
				}else{
           echo "<li><a href='?page_no=$counter'>$counter</a></li>";
				}                  
       }
       echo "<li><a>...</a></li>";
	   echo "<li><a href='?page_no=$second_last'>$second_last</a></li>";
	   echo "<li><a href='?page_no=$total_no_of_pages'>$total_no_of_pages</a></li>";      
            }
		
		else {
        echo "<li><a href='?page_no=1'>1</a></li>";
		echo "<li><a href='?page_no=2'>2</a></li>";
        echo "<li><a>...</a></li>";

        for ($counter = $total_no_of_pages - 6; $counter <= $total_no_of_pages; $counter++) {
          if ($counter == $page_no) {
		   echo "<li class='active'><a>$counter</a></li>";	
				}else{
           echo "<li><a href='?page_no=$counter'>$counter</a></li>";
				}                   
                }
            }
	}
?>
    
	<li <?php if($page_no >= $total_no_of_pages){ echo "class='disabled'"; } ?>>
	<a <?php if($page_no < $total_no_of_pages) { echo "href='?page_no=$next_page'"; } ?>>Next</a>
	</li>
    <?php if($page_no < $total_no_of_pages){
		echo "<li><a href='?page_no=$total_no_of_pages'>Last &rsaquo;&rsaquo;</a></li>";
		} ?>
</ul>


</div>
<footer id="footer">
<div style='text-align: center; background: #CCB76C;  
        padding: 1em 0; font-size: 12px; color: blue'> 
  © 2021 papa All Rights Reserved.</div>
</footer>
</body>
</body>
</html>
