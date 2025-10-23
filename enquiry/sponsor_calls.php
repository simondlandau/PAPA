<?php 
	session_start();
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 	include('../papa/server.php'); ?>
<?php
$operator=$_SESSION["id"];
		$Res_ID = $_GET['resid'];
$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 50"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

$sqlres="SELECT 
	`Res_ID`, 
	`Enq_ID`,
    (select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Res_ID` = `Residents`.`Res_ID`) as `ID_Res_ID`,
    ifnull((select
		`Cont1_MNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Residents`.`Enq_ID`), 'Not Supplied') as `Cont_No`,
    `FirstName`, 
    `LastName`, 
    `Clr_ID`,  
    (select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `Clr_ID`) as `Clr`
	from
		`Residents`
	where
		`Res_ID` = $Res_ID;"; 
		
		$resinfo = mysqli_query($db,$sqlres);
			$n = mysqli_fetch_array($resinfo);
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$Enq_ID = $n['Enq_ID'];
			$Cont_No = $n['Cont_No'];
			$Fileno = $n['ID_Res_ID'];
			$Clr = $n['Clr'];
			$Clr_ID = $n['Clr_ID'];
	
?>

<!doctype html>
<html>
 <head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="generator" content="Hugo 0.84.0">
  
    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/grid/">

    <!-- Bootstrap core CSS -->
<!--  <link href="css/bootstrap5.min.css" rel="stylesheet"> -->
<script src="jquery-3.3.1.slim.min.js"></script>
<script src="popper.min.js"></script>
 <link rel="stylesheet" href="/enquiry/css/3.4.1/bootstrap.min.css">
 <script src="/enquiry/js/3.4.1/bootstrap.min.js"></script>
<!--  <script src="/enquiry/js/jquery-3.5.1.js"></script> -->
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Sponsor Contacts - "));
</script>
	<script src="/enquiry/js/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    <!-- Custom styles for this template -->
    <link href="css/grid.css" rel="stylesheet">
</head> 

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
@media print  { .noprint  { display: none; } }
@media screen { .noscreen { display: none; } }
  #resname {
    background-color:lightgrey;
    color:blue;
    border: black;
    outline:2;
  padding: 2px;
  box-shadow: 3px 3px 3px 2px rgba(0, 0, 0, 0.5);
  border-radius: 5px;
    width:125px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
  #Contact_Adhoc {
    background-color:lightblue;
    color:black;
    border: black;
    outline:1;
    width:300px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Contact_Adhoc:focus {
    background-color:lightgrey;
    width:600px;
    height:60px;
    font-size:12px;
}
.button2 {background-color: blue;
color: white;
box-shadow: 0 12px 16px 0 rgba(0,0,0,0.24), 0 17px 50px 0 rgba(0,0,0,0.19);
padding: 15px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
border-radius: 50%;}

.button2:hover {
  background-color: #4CAF50; /* Green */
  color: white;
}

    </style>

    

  <body class="py-4">
<main>
  <div class="container">
<?php
include('../papa/mysqli_connect.php');
	?>

   <h1><img src="../papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="101" color="blue" height="31" border="0"/></br>Resident Sponsor Contact History for <b><i><?php echo $FirstName;?></b></i></h1>


<div class="noprint">
<a href="/papa/call_papa_menu.php" target="_self" class="btn btn-primary btn-xs">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
<a href="/enquiry/res_sponsor_calls.php" target="_self" class="btn btn-info btn-xs">Reset</a><a class="buttonhead" href="" target="_self"></font></a>
<input type="button" value="Print this page" onClick="window.print()">
  <form class="form" method = "post" action="sponsorcallsadhocserver.php" >
<!-- ***New Note*** -->
<container>

    <div class="row mb-3">
	<div class="col-md-8 themed-grid-col">
        <div class="pb-3">
<tr>		
<td><label for="Note_Date"><strong>Date:</strong></label></td>
		<td><input type="date" id="Note_Date" name="Note_Date" required value="<?php echo $Note_Date; ?>"></td>
		<td><label for="Note_Time"><strong>Time:</strong></label></td>
		<td><input type="time" id="Note_Time" name="Note_Time" required value="<?php echo $Note_Time; ?>">

</td><td></tr>
</div>
<input type="hidden" name="Res_ID" value="<?php echo $Res_ID; ?>">
<input type="hidden" name="Clr_ID" value="<?php echo $Clr_ID; ?>">
<input type="hidden" name="Enq_ID" value="<?php echo $Enq_ID; ?>">
<button class="buttonstep" type="submit" id="save" name="save" >New Note</button></td>
				</tr><tr>
<?php
	if (isset($_GET['rowid'])) {
		$ID = $_GET['rowid'];
		$_SESSION['rowid'] = $ID;
		$update = true;
		$sql="SELECT 
		`Res_ID`,
		`Call_Content`
		from
		`Sponsor_calls_adhoc`
		where
		`Sponsor_calls_adhoc`.`ID` = $ID;";
		
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$Res_ID = $n['Res_ID'];
			$Call_Content = $n['Call_Content'];
		
?>		
		
	<script>
	function saveContact_Adhoc(object){   
    $.ajax({
        url: '/enquiry/Ajax/Contact_Adhoc.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

</script>
		<td><label for="Contact_Adhoc"><strong>Contact with Family</strong></i>(Ad Hoc)</i></label></td></tr>
		<tr><td><textarea id="Contact_Adhoc" name="Contact_Adhoc" onchange="saveContact_Adhoc(this);" value="<?php echo $Call_Content ?>" ><?php echo $Call_Content ?></textarea></td></tr>

<tr><a class="button2" href="sponsor_calls.php?resid=<?php echo $Res_ID; ?>"  target="_self">Post Note</a>
	<?php } ?>
	</tr>
	<tr>

</form>
</div>
</container>
</div>
    <div class="row mb-3">
	<div class="col-md-8 themed-grid-col">
        <div class="pb-3">
              <td><font color="blue" size="3" style="font-size: 10pt"><b>Resident: </b></font><?php echo $FirstName;?><font color="blue" size="3" style="font-size: 10pt"><b> File Number: </b></font><?php echo $Fileno;?><font color="blue" size="3" style="font-size: 10pt"><b> Counsellor: </b></font><?php echo $Clr;?><font color="blue" size="3" style="font-size: 10pt"><b> Contact Number: </b></font><?php echo $Cont_No;?></td>
        </div>
        
		<?php $contactresult = mysqli_query($db, "select 
`pnw`.`Res_ID`, 
DATE_FORMAT(`pnw`.`Note_Date`, '%d/%m/%y') as `Note_Date`,
TIME_FORMAT(`pnw`.`Note_Time`, '%H:%i') as `Note_Time`,
`pnw`.`Family_Contact`,
(select
	`CFName`
from
	`Counsellors`
where
	`Counsellors`.`ID` = `pnw`.`Clr_ID`) as `Contact_Clr`
from 
	`Process_Notes_weekly` `pnw`
WHERE 
(`pnw`.`Res_ID` = $Res_ID
and
(`pnw`.`Family_Contact` != ''
and
`pnw`.`Family_Contact` is not null))
UNION
select
`sca`.`Res_ID`,
DATE_FORMAT(`sca`.`Note_Date`, '%d/%m/%y') as `Note_Date`,
TIME_FORMAT(`sca`.`Note_Time`, '%H:%i') as `Note_Time`,
`sca`.`Call_Content`,
(select
	`CFName`
from
	`Counsellors`
where
	`Counsellors`.`ID` = `sca`.`Clr_ID`) as `Contact_Clr`
from 
	`Sponsor_calls_adhoc` `sca`
WHERE 
(`sca`.`Res_ID` = $Res_ID
and
(`sca`.`Call_Content` != ''
and
`sca`.`Call_Content` is not null))
order by `Note_Date`;");?>

		<?php while ($row = mysqli_fetch_array($contactresult)) { ?>
	        <div class="row">
       	   <div class="col-md-8 themed-grid-col"><?php echo $row['Family_Contact']; ?></div>
       	   <div class="col-md-2 themed-grid-col"><?php echo $row['Note_Date']; ?></div>
       	   <div class="col-md-2 themed-grid-col"><?php echo $row['Contact_Clr']; ?></div>
		</div>
		<?php } ?>
</div>
 
		<?php $exitresult = mysqli_query($db, "select distinct
	`Res_ID`,
	DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY) 
    as `exitgoal`,
    (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) as `totaldays`,
TIMESTAMPDIFF(YEAR, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY)
) AS `Years`,
TIMESTAMPDIFF(MONTH, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY)
 - INTERVAL TIMESTAMPDIFF(YEAR, curdate(),
 DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY)
) YEAR) AS `totalmonths`,
TIMESTAMPDIFF(DAY, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY)
 - TIMESTAMPDIFF(YEAR, curdate(),
 DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY))
- INTERVAL TIMESTAMPDIFF(MONTH, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY))
MONTH) AS `totalremdays`,
case when
TIMESTAMPDIFF(YEAR, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY)
) = 1
then ' Yr. '
else ' Yrs. '
end as `remyrs`,
case when
TIMESTAMPDIFF(MONTH, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY)
 - INTERVAL TIMESTAMPDIFF(YEAR, curdate(),
 DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY)
) YEAR) = 1
then ' Mth. '
else ' Mths. '
end as `remmths`,
case when
TIMESTAMPDIFF(DAY, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY)
 - TIMESTAMPDIFF(YEAR, curdate(),
 DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY))
- INTERVAL TIMESTAMPDIFF(MONTH, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $Res_ID) DAY))
MONTH) = 1
then ' Day '
else ' Days '
end as `remdays`

from
	`papa`.`remaining_Stepwork`
where
	`Res_ID` = $Res_ID
	and
	(select
		`D_Date`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `remaining_Stepwork`.`Res_ID`) is null
	and
    ((select
		`Status`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `remaining_Stepwork`.`Res_ID`) = 3
	or
    (select
		`Status`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `remaining_Stepwork`.`Res_ID`) = 4
	or
    (select
		`Status`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `remaining_Stepwork`.`Res_ID`) = 28
	or
    (select
		`Status`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `remaining_Stepwork`.`Res_ID`) = 29
	or
    (select
		`Status`
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `remaining_Stepwork`.`Res_ID`) = 34)

	order by `Res_ID`
    limit 1;");?>
		<?php while ($row = mysqli_fetch_array($exitresult)) { ?>
	<div class="col-md-8 themed-grid-col">
        <div class="col-md-3 themed-grid-col"><font color="blue" size="3" style="font-size: 10pt"><b>Est. Duration:</font></b></div>
      <div class="col-md-3 themed-grid-col"><?php echo $row['Years'] . $row['remyrs'] . $row['totalmonths'] . $row['remmths'] . $row['totalremdays'] . $row['remdays'];?></div>
        <div class="col-md-3 themed-grid-col"><font color="blue" size="3" style="font-size: 10pt"><b>Est. Complete Date</font></b></div>
      <div class="col-md-3 themed-grid-col"><?php echo $row['exitgoal'];?></div>
      </div>
<?php } ?>

</div></br>
</main>
<footer class="footer mt-auto py-3 bg-light">
  <div class="container">
    <span class="text-muted">© 2020-<?php echo date("Y");?> papa </a> All Rights Reserved.</span>
  </div>
</footer>


    
  </body>
  </html>
