<?php 
	session_start();
include('/var/www/html/papa/config.php');
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];
$drilldate=$_POST['drilldate'];
$drill=$_POST['drill'];
?>

<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
		@page { size: 21.59cm 27.94cm; margin-left: 1.75cm; margin-right: 1.75cm; margin-top: 0.5cm; margin-bottom: 0.5cm }
		p { margin-bottom: 0.25cm; direction: ltr; line-height: 60%; text-align: left; orphans: 2; widows: 2; background: transparent }
footer {
  height: 25px; /* the footer's total height */
    background:#CCB76C;
    text-align: center;
    color: blue;
}
@media print  { .noprint  { display: none; } }
@media screen { .noscreen { display: none; } }

.column {
  width:35%;
  background-color:lightgrey;
  height:65px;
  float:left;
  margin:0 10px;
}

#meta-links {
 width:100%;
 background-color:#75f3a1;
 float:left;   
 height:20px;
}
	</style>
<style>
@media print {
    .pagebreak {
        clear: both;
        page-break-after: always;
    }
}
</style>
<style>
table, th, td {
  border: 1px solid olive;
  padding: 0cm 0cm;
}
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Fire Drill - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<body lang="en-US" link="#000080" vlink="#800000" dir="ltr">
<?php
if ($drill == 'Ladies'):
		$sql="select
	Res_ID, 
	concat(FirstName, ' ', LastName) as Res_Name,
		case when
			isnull((select
				roll_no
			from
				attendance
			where
				is_staff = 'no'
			and
				(roll_no = Res_ID
                and
                date(date_created) = '$drilldate')))
		then ' ❗❗'
        else ' ✅ '
        end as `att`
from
	Residents
where
	isnull(D_Date)
	and 
	(select
		Male_Female
	from
		Enquiry
	where
		Enquiry.ID = Residents.Enq_ID) = 'Female'
	and
	(Status = 28 or
	Status = 29 or
	Status = 34)
    order by FirstName, LastName;";
elseif ($drill == 'Mens'):
		$sql="select
	Res_ID, 
	concat(FirstName, ' ', LastName) as Res_Name,
		case when
			isnull((select
				roll_no
			from
				attendance
			where
				is_staff = 'no'
			and
				(roll_no = Res_ID
                and
                date(date_created) = '$drilldate')))
		then ' ❗❗'
        else ' ✅ '
        end as `att`
from
	Residents
where
	isnull(D_Date)
	and 
	(select
		Male_Female
	from
		Enquiry
	where
		Enquiry.ID = Residents.Enq_ID) = 'Male'
	and
	(Status = 3 or
	Status = 34)
    order by FirstName, LastName;";
elseif ($drill == 'Halfway'):
		$sql="select
	Res_ID, 
	concat(FirstName, ' ', LastName) as Res_Name,
		case when
			isnull((select
				roll_no
			from
				attendance
			where
				is_staff = 'no'
			and
				(roll_no = Res_ID
                and
                date(date_created) = '$drilldate')))
		then ' ❗❗'
        else ' ✅ '
        end as `att`
from
	Residents
where
	isnull(D_Date)
	and
	(Status = 4)
    order by FirstName, LastName;";
elseif ($drill == 'Staff'):
		$sql="select
	ID as Res_ID, 
	concat(CFName, ' ', CLName) as Res_Name,
		case when
			isnull((select
				roll_no
			from
				attendance
			where
				is_staff = 'yes'
			and
				(roll_no = Counsellors.ID
                and
                date(date_created) = '$drilldate')))
		then ' ❗❗'
        else ' ✅ '
        end as `att`
from
	Counsellors
where
	isnull(L_Date)
	and ID <> 96
    order by CFName, CLName;";
elseif ($drill == 'Animal'):
		$sql="select
	ID as Res_ID, 
	concat(CFName, ' ', CLName) as Res_Name,
		case when
			isnull((select
				roll_no
			from
				attendance
			where
				is_animal = 'yes'
			and
				(roll_no = Counsellors.ID
                and
                date(date_created) = '$drilldate')))
		then ' ❗❗'
        else ' ✅ '
        end as `att`
from
	Counsellors
where
	isnull(L_Date)
	and `Status` = 100
    order by CFName, CLName;";
endif;

$result = mysqli_query($link, $sql); 
?>
</div><p align="left" style="margin-bottom: 0.35cm"><font face="Arial, sans-serif"><font size="1" style="font-size: 7pt">DRILL01
Fire Drill Register<?php echo " " . $drill; ?>
</font></font>

<a style="margin-left: 2.54cm; text-indent: 1.27cm; margin-bottom: 0.35cm; margin-top: 0.35cm">
<div class="noprint">
<input type="button" value="Print this page" onClick="window.print()">
<a href="regeslect.php"><button class="btn" style="background: blue; color: white;" >Back</button></a>
</div>
<img src="php_page_header.png" name="papa_Logo" align="bottom" width="150" height="45" border="0"/>
<table>
  <colgroup>
    <col span="2" style="background-color:lightgreen">
  </colgroup>
	<tr>
		<td width="319"><p align="center"><font face="Arial, sans-serif">
			<font size="4" style="font-size: 14pt" ><b>Fire Drill</b></font></p>
		</td>
		<td width="319"><p><p align="center">
			<font size="3" style="font-size: 11pt"><i><?php echo "Members: " . $drill; ?></i></font></p>
		</td>
	</tr>
</table>
<table>
  <colgroup>
    <col span="2" style="background-color:lightblue">
  </colgroup>
  <tr>
    <th style="width:138px">
    <th style="width:500px">
  </tr>
	<tr>
		<td width="138"><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt"><b>Checked by:</b></td><td width="500"><?php echo $_SESSION['username']; ?></font>
		</td>
	</tr>
	<tr>
		<td width="138"><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt"><b>Check Date:</b></td><td width="500"><?php echo $drilldate;?></font>
		</td>
	</tr>
</table><table>
  <colgroup>
    <col span="1" style="background-color:lightblue">
    <col span="1" style="background-color:green">
    <col span="1" style="background-color:red">
  </colgroup>
  <tr>
    <th style="width:138px">
    <th style="width:246px">
    <th style="width: 247px">
  </tr>
	<tr>
		<td width="138"><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 11pt" style="background-color:lightblue"><b>Legend:</b></td>
			<td><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt" style="background-color:orange"> ✅ Present</td>
			<td><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt" style="background-color:orange">❗❗ Absent</	</tr>

</table>

<table><colgroup><col span="2" style="background-color:lightblue"></colgroup><tr><th style="width:585px">Resident</th style="width:54px"><th>Present</th></tr>

<?php
echo '<table><tr><th style="width:585px"><th style="width:54px"></tr>';
	while ($row = mysqli_fetch_array($result)) { ?>
		<tr>
			<td style ="border: 1px solid black"><?php echo $row['Res_Name']; ?></td>
			<td style ="border: 1px solid black"><?php echo $row['att']; ?></td>
<!--			<td style="font-size: 10pt; background-color:orange"><?php echo $row['att']; ?></td> -->
		</tr>
	<?php } ?>
</table>
<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa </a> All Rights Reserved.</div></div>
</footer>

</body>
</html>
