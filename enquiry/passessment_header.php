<?php 
	session_start();

//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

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
<!DOCTYPE html>
<html>
<head>
<style>
body, html {
  height: 100%;
  color: <?php echo $bgtext ?>;
  background-color: transparent;
  
 /*     padding: 5px; */
}
  
}

* {
  box-sizing: border-box;
}

.bg-img {
  /* The image used */
  background-image: url("<?php echo "/papa/login/uploads/" . $image ?>");
  /*background-image: url("uploads/night.jpg");*/
  background-repeat: no-repeat;
  background-attachment: fixed;
  /*background: rgba(0, 151, 19, 0.3);*/

  /* Control the height of the image */
  min-height: 640px;

  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
}

/* Add styles to the form container */
.container {
  position: absolute;
  right: 0;
  margin: 20px;
  max-width: 300px;
  padding: 16px;
  background-color: grey;
}

.input-group
  #EDesc {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#EDesc:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Item {
    background-color:lightgrey;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Item:focus {
    background-color:lightblue;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Previous {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Previous:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #PsychEval {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#PsychEval:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #DetoxDetail {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#DetoxDetail:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #EmpDetail {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    font-size:12px;
    height:20px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#EmpDetail:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #LegalDetail {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#LegalDetail:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Notes {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Notes:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
.input-group input
{ background-color: transparent;}

.buttonstep {
  background-color: lightblue;
  border: none;
  color: grey;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonstep:hover {
  background-color: blue;
 color: white;
}

.buttonmenu {
  background-color: #C1F0D8;
  border: none;
  color: #0A522D;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonmenu:hover {
  background-color: #0A522D;
 color: #C1F0D8;
}

.btn {
  background-color: grey;
  border: none;
  color: blue;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.btn:hover {
  background-color: cyan;
 color: grey;
}
.delbtn {
  background-color: orange;
  border: none;
  color: white;
  padding: 1px 2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.delbtn:hover {
  background-color: red;
 color: grey;
}
.editbtn {
  background-color: lightgreen;
  border: none;
  color: grey;
  padding: 1px 2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.editbtn:hover {
  background-color: green;
 color: white;
}
.bluebtn {
  background-color: lightblue;
  border: none;
  color: grey;
  padding: 1px 2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.bluebtn:hover {
  background-color: blue;
 color: white;
}
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Progress Assessment Status - "));
</script>
	<script src="js/jquery.min.js"></script>
<script>
		$(function() {
		$("#Country").change(function() {
			  $("#Region").load("getarea.php?country=" + $("#Country").val());
			});

		$("#Region").change(function() {
			  $("#Town").load("gettown.php?region=" + $("#Region").val());
			});
});
	</script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
  <form class="form" method = "post" action="safekeepingserver.php" class="container">
    <h1>Monthly Progress Assessment Status</h1><a class="buttonmenu" href="/papa/call_papa_menu.php" target="_self">Menu</a>
 		<?php include('/var/www/html/papa/database.php'); ?>
<container>

<?php $sql="select 
    `Res_ID`,
    `Enq_ID`,
    `FirstName`,
    `LastName`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`) as `ID_Res_ID`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Residents`.`Clr_ID` = `Counsellors`.`ID`) as `CurClr`,
    (select
		MAX(`Note_Date`)
	from
		`monthly_progress_clr`
	where
		not isnull(`SW_ID`)
        and
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`) as `MaxSigned`,
    (select
		MAX(`Note_Date`)
	from
		`monthly_progress_clr`
	where
		isnull(`SW_ID`)
        and
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`) as `MaxUnSigned`,
    (select
		count(`ID`)
	from
		`monthly_progress_clr`
	where
		not isnull(`SW_ID`)
        and
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`) as `CountSigned`,
    (select
		COUNT(`ID`)
	from
		`monthly_progress_clr`
	where
		isnull(`SW_ID`)
        and
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`) as `CountUnSigned`
from
	`Residents`
where
	isnull(`D_Date`)
and
	(`Status` = 3
    or
    `Status` = 4
    or  
    `Status` = 28
    or
    `Status` = 29
    or
    `Status` = 34)
    order by
	`FirstName`, `LastName`;"; ?>

<?php $results = mysqli_query($db,$sql); ?>

<table>
	<thead>
		<tr>
			<th colspan="2">Name</th>
			<th>File No</th>
			<th>Current Clr</th>
			<th>Last Signed</th>
			<th>Last Unsigned</th>
			<th>Total Signed</th>
			<th>Total Unsigned</th>
			<th colspan="2">View/Sign Notes</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['FirstName']; ?></td>
			<td><?php echo $row['LastName']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td><?php echo $row['CurClr']; ?></td>
			<td><?php echo $row['MaxSigned']; ?></td>
			<td><?php echo $row['MaxUnSigned']; ?></td>
			<td><?php echo $row['CountSigned']; ?></td>
			<td><?php echo $row['CountUnSigned']; ?></td>
			<td><a href="/enquiry/Cabinet_progress_monthly.php?edit=<?php echo $row['Enq_ID']; ?>&crumb=<?php echo "header"; ?>" class="editbtn" >Open Drawer</a>
			<td><a href="/enquiry/monthly_progress_clr.php" class="bluebtn" >Sign Notes</a>
			</td>
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

