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
	if (isset($_GET['clr'])) :
		$resclr = $_GET['clr'];
		$caseclr=$_SESSION['username'];
		else :
		$resclr = $_POST['repclr'];
$sql="SELECT CFName from Counsellors where ID = $resclr;"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$caseclr = $n['CFName'];
		endif ;
		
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
}(" - Resident Timeframe - "));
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

    </style>

    

  <body class="py-4">
<main>
  <div class="container">
<?php
include('../papa/mysqli_connect.php');
$sqlunres="SELECT distinct
	`Res_ID`,
    (select
		concat(`FirstName`, ' ', `LastName`)
	from 
		`Residents`
	where
		`Residents`.`Res_ID` = `remaining_Stepwork`.`Res_ID`) as `ResName`
	from
	`remaining_Stepwork` 
where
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
	and
    (select
		`ID`
	from
		`Counsellors`
	where 
		`Counsellors`.`ID` =
			(select
				`Clr_ID`
			from
				`Residents`
			where
				`Residents`.`Res_ID` = `remaining_Stepwork`.`Res_ID`)) = $resclr

	order by `Res_ID`;";
// $resresult = mysqli_query($db, $sqlresresult);

$unres = mysqli_query($db, $sqlunres);
	?>

   <h1><img src="../papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="101" color="blue" height="31" border="0"/></br>Resident Timeframe. Case Load for <b><i><?php echo $caseclr;?></b></i></h1>


<div class="noprint">
<a href="/papa/call_papa_menu.php" target="_self" class="btn btn-primary btn-xs">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
<input type="button" value="Print this page" onClick="window.print()">
        		<?php if ($operator == 1 or $operator == 2 or $operator == 5 or $operator == 10 or $operator == 22):?>
<button type='button' class='btn btn-info btn-xs' data-toggle='modal' data-target='#viewall_modal'>Counsellor</button>
		<?php endif ?>
</div>
<?php include('viewmodal.php');?>
	<?php while ($row = mysqli_fetch_array($unres)) { ?>
    <div class="row mb-3">
	<div class="col-md-8 themed-grid-col">
        <div class="pb-3">
              <?php $runres = $row['Res_ID'];?>
              <td><font color="blue" size="3" style="font-size: 10pt"><b>Resident: </b></font><?php echo $row['ResName'];?><font color="blue" size="3" style="font-size: 10pt"><b> File Number: </b></font><?php echo $runres;?></td>
        </div>
		<?php $resresult = mysqli_query($db, "SELECT 
	`Res_ID`,
    (select
		`CFName`
	from
		`Counsellors`
	where 
		`Counsellors`.`ID` =
			(select
				`Clr_ID`
			from
				`Residents`
			where
				`Residents`.`Res_ID` = `remaining_Stepwork`.`Res_ID`)) as `Clr`,
	(select
		concat(`FirstName`, ' ', `LastName`)
	from
		`Residents`
	where
		`Residents`.`Res_ID` = `papa`.`remaining_Stepwork`.`Res_ID`) as `Resname`,
	`Title`,
    `Loantime`,
    case when
    	`Loantime` = 1
    then
    	'Day'
    else
    	'Days'
    end as `Loantimeday`,
	(select
		`Family_Contact`
	from
		`max_PNote_contact`
	where
		`max_PNote_contact`.`Res_ID` = `remaining_Stepwork`.`Res_ID`) as `Contnote`,
	(select
		`Note_Date`
	from
		`max_PNote_contact`
	where
		`max_PNote_contact`.`Res_ID` = `remaining_Stepwork`.`Res_ID`) as `Contnotedate`,
	DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = 35) DAY) 
    as `exitgoal`,
    (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = 35) as `totaldays`
from
	`papa`.`remaining_Stepwork`
where
	`Res_ID` = $runres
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
	and
    (select
		`ID`
	from
		`Counsellors`
	where 
		`Counsellors`.`ID` =
			(select
				`Clr_ID`
			from
				`Residents`
			where
				`Residents`.`Res_ID` = `remaining_Stepwork`.`Res_ID`)) = $resclr

	order by `Res_ID`;");?>
		<?php while ($row = mysqli_fetch_array($resresult)) { ?>
	        <div class="row">
       	   <div class="col-md-8 themed-grid-col"><?php echo $row['Title']; ?></div>
       	   <div class="col-md-2 themed-grid-col"><?php echo $row['Loantime']; ?></div>
       	   <div class="col-md-2 themed-grid-col"><?php echo $row['Loantimeday']; ?></div>
		</div>
		<?php } ?>
</div>
		<?php $contactresult = mysqli_query($db, "select
		case when
			isnull(`Family_Contact`)
            or
            `Family_Contact` = ''
		then
			'No recent contact'
		else
			`Family_Contact`
		end as `Family_Contact`,
            `Note_Date`
	from
		`max_PNote_contact`
	where
		`max_PNote_contact`.`Res_ID` = $runres;");?>

		<?php while ($row = mysqli_fetch_array($contactresult)) { ?>
          <div class="col-md-4 themed-grid-col"><?php echo '<b><i><u>Recent Sponsor Contact Notes: </i></b></u><br>' . $row['Family_Contact'] . '<br><b><i> Dated:  </b></i>' . $row['Note_Date']; ?></div>
<?php } ?>          
		<?php $exitresult = mysqli_query($db, "select distinct
	`Res_ID`,
	DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY) 
    as `exitgoal`,
    (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) as `totaldays`,
TIMESTAMPDIFF(YEAR, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY)
) AS `Years`,
TIMESTAMPDIFF(MONTH, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY)
 - INTERVAL TIMESTAMPDIFF(YEAR, curdate(),
 DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY)
) YEAR) AS `totalmonths`,
TIMESTAMPDIFF(DAY, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY)
 - TIMESTAMPDIFF(YEAR, curdate(),
 DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY))
- INTERVAL TIMESTAMPDIFF(MONTH, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY))
MONTH) AS `totalremdays`,
case when
TIMESTAMPDIFF(YEAR, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY)
) = 1
then ' Yr. '
else ' Yrs. '
end as `remyrs`,
case when
TIMESTAMPDIFF(MONTH, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY)
 - INTERVAL TIMESTAMPDIFF(YEAR, curdate(),
 DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY)
) YEAR) = 1
then ' Mth. '
else ' Mths. '
end as `remmths`,
case when
TIMESTAMPDIFF(DAY, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY)
 - TIMESTAMPDIFF(YEAR, curdate(),
 DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY))
- INTERVAL TIMESTAMPDIFF(MONTH, curdate(),
DATE_ADD(curdate(), INTERVAL (select sum(`Loantime`) FROM `papa`.`remaining_Stepwork` where `Res_ID` = $runres) DAY))
MONTH) = 1
then ' Day '
else ' Days '
end as `remdays`

from
	`papa`.`remaining_Stepwork`
where
	`Res_ID` = $runres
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
	and
    (select
		`ID`
	from
		`Counsellors`
	where 
		`Counsellors`.`ID` =
			(select
				`Clr_ID`
			from
				`Residents`
			where
				`Residents`.`Res_ID` = `remaining_Stepwork`.`Res_ID`)) = $resclr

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
<?php } ?>
</main>
<footer class="footer mt-auto py-3 bg-light">
  <div class="container">
    <span class="text-muted">© 2020-<?php echo date("Y");?> papa </a> All Rights Reserved.</span>
  </div>
</footer>


    
  </body>
  </html>
