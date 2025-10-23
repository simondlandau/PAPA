<?php 
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

	session_start();
	include('database.php');
?>
<?php 
include('server.php');
$operator=$_SESSION["username"];
$results = mysqli_query($db, "SELECT 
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
			`Clr_Res_Snapshot`.`Res_ID` = `Case_Management_Select`.`Res_ID` order by Date desc limit 0, 1)) as `Prev_Clr`,
	(select
		`Clr_Res_color`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = 
        (select
			`Clr_ID`
		from
			`Clr_Res_Snapshot`
		where
			`Clr_Res_Snapshot`.`Res_ID` = `Case_Management_Select`.`Res_ID` order by Date desc limit 0, 1)) as `Prev_Clr_color`,
        (select
			`Date`
		from
			`Clr_Res_Snapshot`
		where
			`Clr_Res_Snapshot`.`Res_ID` = `Case_Management_Select`.`Res_ID` order by Date desc limit 0, 1) as `Prev_Date`,
        (select
			`Date`
		from
			`Clr_Res_Snapshot`
		where
			`Clr_Res_Snapshot`.`Res_ID` = `Case_Management_Select`.`Res_ID` order by Date desc limit 1) as `Curr_Date`,
	`Res_ID`, 
    `Enq_ID`,
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Case_Management_Select`.`Enq_ID`) as `ID_Res_ID`,
    DATE_FORMAT(`A_Date`, '%d/%m/%y') as `A_Date`,
	`FirstName`, 
    `LastName`, 
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
	`sw` as `Stepwork`,
	DATE_FORMAT(`D_Date`, '%D %M %Y') as `D_Date`,
	(select
		`ID`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `Case_Management_Select`.`Clr_ID`) as `Clr_ID`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `Case_Management_Select`.`Clr_ID`) as `Clr`,
	(select
		`Clr_Res_color`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `Case_Management_Select`.`Clr_ID`) as `Clr_Res_color`,
	DATE_FORMAT(`Case_Filed`, '%D %M %Y') as `filed`,
	DATE_FORMAT(NOW(), '%D %M %Y') as `Report_Date`
FROM `Case_Management_Select`
order by `Clr_ID`, `FirstName`, `LastName`;"); ?>
<!DOCTYPE html>
<html>
<head>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
	<style type="text/css">
		@page { size: 27.94 21.59cm; margin-left: 0.45cm; margin-right: 0.45cm; margin-top: 0.75cm; margin-bottom: 0.75cm }
		p { margin-bottom: 0.25cm; direction: A4; line-height: 75%; text-align: left; orphans: 2; widows: 2; background: transparent }
#footer {
  height: 50px; /* the footer's total height */
}

#footer-content {
    background:#CCB76C;
    padding: 1em 0;
    text-align: center;
    color: blue;
}
.column {
  width:35%;
  background-color:lightgrey;
  height:65px;
  float:left;
  margin:0 10px;
}
.buttonhome {
  float: left;
  background-color: #026E83;
  border: none;
  color: white;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.buttonhome:hover {
  background-color: cyan;
  color: #026E83;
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
}(" - PAPA - Counsellor to Resident List- "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<body lang="en-US" link="#000080" vlink="#800000" dir="ltr">

<p style="margin-left: 1.27cm; text-indent: 1.27cm; margin-bottom: 0.35cm">
<a class="buttonhome" href="javascript:history.go(-1)" target="_self">Back</a>
<img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="200" height="75" border="0"/>
</p>
<table>
  <colgroup>
    <col span="2" style="background-color:lightgreen">
  </colgroup>
	<tr>
		<td width="629"><p align="center"><font face="Arial, sans-serif">
			<font size="4" style="font-size: 16pt" ><b>Counsellor to Resident Listing</b></font></p>
		</td>
		<td width="320"><p><p align="center">
			<font size="3" style="font-size: 10pt"><i><?php echo "Prepared by: " . $operator; ?></i></font></br>
			<i><?php echo "Dated:" . date("D d M Y") ;?></i></font></p>
		</td>
	</tr>
</table>
<table>
  	<thead>
		<tr>

  <tr>
    <th width="150" style="background-color:lightblue;"><font face="Arial, sans-serif" color="blue"><font size="2" style="font-size: 12pt"><b>RES</b></font></p>
    <th width="75" style="background-color:lightblue;"><font face="Arial, sans-serif" color="blue"><font size="2" style="font-size: 12pt"><b>Induction</b></font></p>
    <th width="150" style="background-color:lightblue;"><font face="Arial, sans-serif" color="blue"><font size="2" style="font-size: 12pt"><b>Stepwork</b></font></p>
    <th width="75" style="background-color:lightblue;"><font face="Arial, sans-serif" color="blue"><font size="2" style="font-size: 12pt"><b>Curr. Clr.</b></font></p>
    <th width="75" style="background-color:lightblue;"><font face="Arial, sans-serif" color="blue"><font size="2" style="font-size: 12pt"><b>Assigned</b></font></p>
    <th width="75" style="background-color:lightblue;"><font face="Arial, sans-serif" color="blue"><font size="2" style="font-size: 12pt"><b>Prev. Clr.</b></font></p>
    <th width="75" style="background-color:lightblue;"><font face="Arial, sans-serif" color="blue"><font size="2" style="font-size: 12pt"><b>Assigned</b></font></p>
    <th width="100" style="background-color:lightblue;"><font face="Arial, sans-serif" color="blue"><font size="2" style="font-size: 12pt"><b>Reviewed</b></font></p>
    <th width="100" style="background-color:lightblue;"><font face="Arial, sans-serif" color="blue"><font size="2" style="font-size: 12pt"><b>Discharge</b></font></p>
	  </tr>
	 </thead>
  <tr>
 <th width="170">
    <th width="100">
    <th width="175">
    <th width="100">
  </tr>
	<?php while ($row = mysqli_fetch_array($results)) { ?>
	
		<tr>
			<td style="background-color:<?php echo $row['Clr_Res_color'];?>;"><font face="Arial, sans-serif" color="white"><font size="2" style="font-size: 8pt"><?php echo $row['AdmName']; ?></font></td>
			<td style="background-color:<?php echo $row['Clr_Res_color'];?>;"><font face="Arial, sans-serif" color="white"><font size="2" style="font-size: 8pt"><?php echo $row['A_Date']; ?></font></td>
			<td style="background-color:<?php echo $row['Clr_Res_color'];?>;"><font face="Arial, sans-serif" color="white"><font size="2" style="font-size: 8pt"><?php echo $row['Stepwork']; ?></font></td>
			<td style="background-color:<?php echo $row['Clr_Res_color'];?>;"><font face="Arial, sans-serif" color="white"><font size="2" style="font-size: 8pt"><?php echo $row['Clr']; ?></font></td>
			<td style="background-color:<?php echo $row['Clr_Res_color'];?>;"><font face="Arial, sans-serif" color="white"><font size="2" style="font-size: 8pt"><?php echo $row['Curr_Date']; ?></font></td>
			<td style="background-color:<?php echo $row['Prev_Clr_color'];?>;"><font face="Arial, sans-serif" color="white"><font size="2" style="font-size: 8pt"><?php echo $row['Prev_Clr']; ?></font></td>
			<td style="background-color:<?php echo $row['Prev_Clr_color'];?>;"><font face="Arial, sans-serif" color="white"><font size="2" style="font-size: 8pt"><?php echo $row['Prev_Date']; ?></font></td>
			<td style="background-color:lightgrey"><font face="Arial, sans-serif" color="blue"><font size="2" style="font-size: 8pt"><?php echo $row['filed']; ?></font></td>
			<td style="background-color:transparent"><font face="Arial, sans-serif" color="blue"><font size="2" style="font-size: 8pt"><?php echo $row['D_Date']; ?></font></td>
			</td>
		</tr>
	<?php } ?>
</table>
</br>
<footer id="footer">
<?php include('footer.php'); ?>
</footer>
</body>
</html>
