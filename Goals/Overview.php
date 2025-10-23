<?php 
	session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('../papa/mysqli_connect.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];

	if (isset($_POST['update'])) {
			$repmonth = $_POST['repmonth'];
			
$repmonth = !empty($repmonth) ? "'$repmonth-01'" : "curdate()";

$Report_Date=date_create($repmonth);
}
$repmonth = !empty($repmonth) ? "'$repmonth-01'" : "curdate()";
		$sql="select 
   concat( `FirstName`, ' ', `LastName`) as `Resident`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Residents`.`Clr_ID` = `Counsellors`.`ID`) as `CurClr`,
    (select
		COUNT(`ID`)
	from
		`Process_Notes_weekly`
	where
		`Residents`.`Res_ID` = `Process_Notes_weekly`.`Res_ID`
	        and
		`Process_Notes_weekly`.`Note_Date` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth))
        as `processcomplete`,
     (case when
		(select
		COUNT(`ID`)
	from
		`monthly_progress_clr`
	where
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`
        and
		`monthly_progress_clr`.`Note_Date` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth))
		> 0
        then 'yes'
        else 'no'
        end) as `assessmentcomplete`,
    (case when
		(select
		COUNT(`ID`)
	from
		`Treatment_Goals`
	where
		`Residents`.`Enq_ID` = `Treatment_Goals`.`Enq_ID`
        and
		(`Treatment_Goals`.`created` between 
			(SELECT date_add(date_add(LAST_DAY$repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth)
		or
        `Treatment_Goals`.`modified` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth)))
		> 0
        then 'yes'
        else 'no'
        end) as `planupdated`,
    (select
		COUNT(`ID`)
	from
		`Incident`
	where
		`Residents`.`Enq_ID` = `Incident`.`Enq_ID`
	        and
		`Incident`.`Incident_Date` between 
			(SELECT date_add(date_add(LAST_DAY$repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth))
        as `Incidents`,
		TIMESTAMPDIFF(YEAR
       , date(`A_Date`)
       , $repmonth
       ) AS `Years`,
       TIMESTAMPDIFF(MONTH
       , date(`A_Date`)
           + INTERVAL TIMESTAMPDIFF(YEAR, date(`A_Date`), $repmonth) YEAR
       , $repmonth
       ) AS `Months`,
       TIMESTAMPDIFF(DAY
       , date(`A_Date`)
           + INTERVAL TIMESTAMPDIFF(YEAR, date(`A_Date`), $repmonth) YEAR
           + INTERVAL TIMESTAMPDIFF(MONTH, date(`A_Date`), $repmonth) MONTH
       , $repmonth
       ) AS `Days`,
       `Enq_ID` as `enqid`,
	`Resident_Number` as `Resno`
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
	`FirstName`, `LastName`;";
echo "Sql " . $sql;
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$Res_ID = $n['Res_ID'];
			$Enq_ID = $n['Enq_ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$CurClr = $n['CurClr'];
			$processcomplete = $n['processcomplete'];
			$assessmentcomplete = $n['assessmentcomplete'];
			$planupdated = $n['planupdated'];
			$Incidents = $n['Incidents'];
			$Years = $n['Years'];
			$Months = $n['Years'];
			$Days = $n['Days'];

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
?>
<!DOCTYPE html>
<html>
<head>
<script src="jquery-3.3.1.slim.min.js"></script>
<script src="popper.min.js"></script>
  <link rel="stylesheet" href="/enquiry/css/3.4.1/bootstrap.min.css">
  <script src="/enquiry/js/3.4.1/bootstrap.min.js"></script> 
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Goals Overview - "));
</script>
	<script src="/enquiry/js/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<style>
footer {
  height: 25px; /* the footer's total height */
    background:#CCB76C;
    text-align: center;
    color: blue;
}
@media print  { .noprint  { display: none; } }
@media screen { .noscreen { display: none; } }
</style>
<div class="container">
<div class="col-md-12 head"><div class="float-right"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>

<div class="noprint">
<a href="/papa/call_papa_menu.php" target="_self" class="btn btn-primary btn-xs">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
<button type='button' class='btn btn-info btn-xs' data-toggle='modal' data-target='#viewall_modal'>Date</button>
<input type="button" value="Print this page" onClick="window.print()">
</div>
    <div class="col-sm-12">
 <div class="alert alert-success">Welcome <?php echo $cfname . ". "?>
   Resident Overview
<b>Details for Month: </b><?php echo $repmonth;?>

</div>
</div>
<?php
		$sql="select 
   concat( `FirstName`, ' ', `LastName`) as Resident,
	(case when
		(select
			`ID`
		from
			`Counsellors`
		where
			`Residents`.`Clr_ID` = `Counsellors`.`ID`) = 96
	then
		concat('<font color=red>',(select
			`CFName`
		from
			`Counsellors`
		where
			`Residents`.`Clr_ID` = `Counsellors`.`ID`),'</font>')
      else
      concat('<font color=blue>',(select
			`CFName`
		from
			`Counsellors`
		where
			`Residents`.`Clr_ID` = `Counsellors`.`ID`),'</font>')
      end) as `CurClr`,

(case when
	    (select
		COUNT(`ID`)
	from
		`Process_Notes_weekly`
	where
		`Residents`.`Res_ID` = `Process_Notes_weekly`.`Res_ID`
	        and
		`Process_Notes_weekly`.`Note_Date` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth)) >0
      then
      concat('<font color=green>',(select
		COUNT(`ID`)
	from
		`Process_Notes_weekly`
	where
		`Residents`.`Res_ID` = `Process_Notes_weekly`.`Res_ID`
	        and
		`Process_Notes_weekly`.`Note_Date` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth)) ,'</font>')
      else
      concat('<font color=red>',(select
		COUNT(`ID`)
	from
		`Process_Notes_weekly`
	where
		`Residents`.`Res_ID` = `Process_Notes_weekly`.`Res_ID`
	        and
		`Process_Notes_weekly`.`Note_Date` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth)) ,'</font>')
      end) as `processcomplete`,

     (case when
		(select
        count(`Assess_Date`)
from 
	`S_Worker_Intake_Assess`
where
	`S_Worker_Intake_Assess`.`Res_ID` = `Residents`.`Res_ID`
    and
        (`S_Worker_Intake_Assess`.`Assess_Date` is not null
        and
        `S_Worker_Intake_Assess`.`Assess_Date` <> ''
        and
        `S_Worker_Intake_Assess`.`Assess_Date` <= (SELECT date_add(date_add(LAST_DAY('2021-09-01'),interval 1 DAY),interval -1 MONTH))))        
		> 0
        then concat('<font color=green>', 'yes', '</font>')
        else concat('<font color=red>', 'no', '</font>')
        end) as `intakeassessmentcomplete`,



     (case when
		(select
		COUNT(`ID`)
	from
		`monthly_progress_clr`
	where
		`Residents`.`Res_ID` = `monthly_progress_clr`.`Res_ID`
        and
		`monthly_progress_clr`.`Note_Date` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth))
		> 0
        then concat('<font color=green>', 'yes', '</font>')
        else concat('<font color=red>', 'no', '</font>')
        end) as `assessmentcomplete`,
    (case when
		(select
		COUNT(`ID`)
	from
		`Treatment_Goals`
	where
		`Residents`.`Enq_ID` = `Treatment_Goals`.`Enq_ID`
        and
		(`Treatment_Goals`.`created` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth)
		or
        `Treatment_Goals`.`modified` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth)))
		> 0
        then concat('<font color=green>', 'no', '</font>')
        else concat('<font color=red>', 'no', '</font>')
        end) as `planupdated`,
    (case when
	    (select
		COUNT(`ID`)
	from
		`Incident`
	where
		`Residents`.`Enq_ID` = `Incident`.`Enq_ID`
	        and
		`Incident`.`Incident_Date` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth)) >0
      then
      concat('<font color=green>', (select
		COUNT(`ID`)
	from
		`Incident`
	where
		`Residents`.`Enq_ID` = `Incident`.`Enq_ID`
	        and
		`Incident`.`Incident_Date` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth)),'</font>')
      else
      concat('<font color=red>', (select
		COUNT(`ID`)
	from
		`Incident`
	where
		`Residents`.`Enq_ID` = `Incident`.`Enq_ID`
	        and
		`Incident`.`Incident_Date` between 
			(SELECT date_add(date_add(LAST_DAY($repmonth),interval 1 DAY),interval -1 MONTH))
            and
            LAST_DAY($repmonth)),'</font>')
      end) as `Incidents`,
		TIMESTAMPDIFF(YEAR, date(`A_Date`), curdate()
       ) AS `Years`,
       TIMESTAMPDIFF(MONTH, date(`A_Date`) + INTERVAL TIMESTAMPDIFF(YEAR, date(`A_Date`), curdate()) YEAR, curdate()
       ) AS `Months`,
       TIMESTAMPDIFF(DAY, date(`A_Date`) + TIMESTAMPDIFF(YEAR, date(`A_Date`), curdate())
										 + INTERVAL TIMESTAMPDIFF(MONTH, date(`A_Date`), curdate()) MONTH, curdate()
       ) AS `Days`,
       `Enq_ID` as `enqid`,
       `Res_ID`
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
	`FirstName`, `LastName`;";

include('viewmodal.php');
//echo $fontyes;
echo "<table class='table-xl table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 30%'>Resident</th>
                    <th style='width: 10%'>Counsellor</th>
                    <th style='width: 10%'>Process Notes</th>
                    <th style='width: 10%'>Intake Assessment Complete</th>
                    <th style='width: 10%'>Monthly Assessment Complete</th>
                    <th style='width: 10%'>Treatment Plan Updated</th>
                    <th style='width: 10%'>Incident Reports</th>
                    <th style='width: 10%'colspan='4'>Duration (Y,M,D)</th>
                    <th class='noprint' style='width: 10%' colspan='5'>Action</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 11; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
          
     }
     echo "  <td><a href='/enquiry/Cabinet_pnote_weekly.php?edit=$row[10]' class='noprint btn btn-info btn-xs'>PN</a></td>";
     echo "  <td><a href='/Social_Worker/Social_Worker_Intake_Assess.php?edit=$row[11]' class='noprint btn btn-success btn-xs'>IA</a></td>";
     echo "  <td><a href='/papa/Cabinet_progress_assessment.php?edit=$row[10]' class='noprint btn btn-primary btn-xs'>MA</a></td>";
     echo "  <td><a href='/Goals/Goals.php?enqid=$row[10]' class='noprint btn btn-success btn-xs'>TP</a></td>";
     echo "  <td><a href='/enquiry/incident.php?edit=$row[10]' class='noprint btn btn-warning btn-xs'>IR</a></td>";
     echo "</tr>";
}
echo "</table>";
?>
<tr></tr>

<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa All Rights Reserved.</div>
</footer>
</body>
</html>
