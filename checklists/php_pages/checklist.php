<?php 
	session_start();
	include('../..//papa/database.php');
?>
<?php 
include('../..//papa/mysqli_connect.php');
		$ID = $_GET['edit'];
		$sql="select
		`ID`,
		(select
			`CFName`
			from
				`Counsellors`
			where
				`Counsellors`.`ID` = `v_checklist`.`Res_ID`) as `check_by`,
		`Res_ID` as `check_by_id`,
		(select
			`model`
			from
				`vehicles`
			where
				`vehicles`.`veh_id` = `v_checklist`.`vehicle`) as `vehicle`,
		(select
			`reg_no`
			from
				`vehicles`
			where
				`vehicles`.`veh_id` = `v_checklist`.`vehicle`) as `reg_no`,
		(select
			`portrait`
			from
				`vehicles`
			where
				`vehicles`.`veh_id` = `v_checklist`.`vehicle`) as `portrait`,
		`vehicle` as `vehicleid`,
		`mileage`,
		`c_date`,
		`suspension`,
		`tyres`,
		`tread`,
		`tax`,
		`damage`,
		`cracks`,
		`oil`,
		`washer`,
		`spare`,
		`triangle`,
		`firstaid`,
		`bags`,
		`clean`,
		`odours`,
		`fuel`,
		`lights`,
		`card`,
		`phone`,
		`notes`,
		`image` as `vimage`,
		`chart`,
		`uploaded`
	from
		`v_checklist`
	where ID = $ID";

		$record = mysqli_query($db,$sql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$check_by = $n['check_by'];
			$vehicle = $n['vehicle'];
			$reg_no = $n['reg_no'];
			$portrait = $n['portrait'];
			$vehicleid = $n['vehicleid'];
			$mileage = $n['mileage'];
			$c_date = $n['c_date'];
			$suspension = $n['suspension'];
			$tyres = $n['tyres'];
			$tread = $n['tread'];
			$tax = $n['tax'];
			$damage = $n['damage'];
			$cracks = $n['cracks'];
			$oil = $n['oil'];
			$washer = $n['washer'];
			$spare = $n['spare'];
			$triangle = $n['triangle'];
			$firstaid = $n['firstaid'];
			$bags = $n['bags'];
			$clean = $n['clean'];
			$odours = $n['odours'];
			$fuel = $n['fuel'];
			$lights = $n['lights'];
			$card = $n['card'];
			$phone = $n['phone'];
			$notes = $n['notes'];
			$vimage = $n['vimage'];
			$chart = $n['chart'];
			$uploaded = $n['uploaded'];
			}

$suspension_Color = "style='background-color : red'"; 
		if (($suspension) == 1 ) {
		$suspension_Color = "style='background-color : green'"; 
		}
		if (($suspension) == 2 ) {
		$suspension_Color = "style='background-color : orange'"; 
		}
$suspension_box = " ❕❕❕ "; 
		if (($suspension) == 1 ) {
		$suspension_box = " ✅ "; 
		}
		if (($suspension) == 2 ) {
		$suspension_box = " ❗❗ "; 
		}


$tyres_Color = "style='background-color : red'"; 
		if (($tyres) == 1 ) {
		$tyres_Color = "style='background-color : green'"; 
		}
		if (($tyres) == 2 ) {
		$tyres_Color = "style='background-color : orange'"; 
		}
$tyres_box = " ❕❕❕ "; 
		if (($tyres) == 1 ) {
		$tyres_box = " ✅ "; 
		}
		if (($tyres) == 2 ) {
		$tyres_box = " ❗❗ "; 
		}

$tread_Color = "style='background-color : red'"; 
		if (($tread) == 1 ) {
		$tread_Color = "style='background-color : green'"; 
		}
		if (($tread) == 2 ) {
		$tread_Color = "style='background-color : orange'"; 
		}
$tread_box = " ❕❕❕ "; 
		if (($tread) == 1 ) {
		$tread_box = " ✅ "; 
		}
		if (($tread) == 2 ) {
		$tread_box = " ❗❗ "; 
		}

$tax_Color = "style='background-color : red'"; 
		if (($tax) == 1 ) {
		$tax_Color = "style='background-color : green'"; 
		}
		if (($tax) == 2 ) {
		$tax_Color = "style='background-color : orange'"; 
		}
$tax_box = " ❕❕❕ "; 
		if (($tax) == 1 ) {
		$tax_box = " ✅ "; 
		}
		if (($tax) == 2 ) {
		$tax_box = " ❗❗ "; 
		}

$damage_Color = "style='background-color : red'"; 
		if (($damage) == 1 ) {
		$damage_Color = "style='background-color : green'"; 
		}
		if (($damage) == 2 ) {
		$damage_Color = "style='background-color : orange'"; 
		}
$damage_box = " ❕❕❕ "; 
		if (($damage) == 1 ) {
		$damage_box = " ✅ "; 
		}
		if (($damage) == 2 ) {
		$damage_box = " ❗❗ "; 
		}

$cracks_Color = "style='background-color : red'"; 
		if (($cracks) == 1 ) {
		$cracks_Color = "style='background-color : green'"; 
		}
		if (($cracks) == 2 ) {
		$cracks_Color = "style='background-color : orange'"; 
		}
$cracks_box = " ❕❕❕ "; 
		if (($cracks) == 1 ) {
		$cracks_box = " ✅ "; 
		}
		if (($cracks) == 2 ) {
		$cracks_box = " ❗❗ "; 
		}

$oil_Color = "style='background-color : red'"; 
		if (($oil) == 1 ) {
		$oil_Color = "style='background-color : green'"; 
		}
		if (($oil) == 2 ) {
		$oil_Color = "style='background-color : orange'"; 
		}
$oil_box = " ❕❕❕ "; 
		if (($oil) == 1 ) {
		$oil_box = " ✅ "; 
		}
		if (($oil) == 2 ) {
		$oil_box = " ❗❗ "; 
		}

$washer_Color = "style='background-color : red'"; 
		if (($washer) == 1 ) {
		$washer_Color = "style='background-color : green'"; 
		}
		if (($washer) == 2 ) {
		$washer_Color = "style='background-color : orange'"; 
		}
$washer_box = " ❕❕❕ "; 
		if (($washer) == 1 ) {
		$washer_box = " ✅ "; 
		}
		if (($washer) == 2 ) {
		$washer_box = " ❗❗ "; 
		}

$spare_Color = "style='background-color : red'"; 
		if (($spare) == 1 ) {
		$spare_Color = "style='background-color : green'"; 
		}
		if (($spare) == 2 ) {
		$spare_Color = "style='background-color : orange'"; 
		}
$spare_box = " ❕❕❕ "; 
		if (($spare) == 1 ) {
		$spare_box = " ✅ "; 
		}
		if (($spare) == 2 ) {
		$spare_box = " ❗❗ "; 
		}

$triangle_Color = "style='background-color : red'"; 
		if (($triangle) == 1 ) {
		$triangle_Color = "style='background-color : green'"; 
		}
		if (($triangle) == 2 ) {
		$triangle_Color = "style='background-color : orange'"; 
		}
$triangle_box = " ❕❕❕ "; 
		if (($triangle) == 1 ) {
		$triangle_box = " ✅ "; 
		}
		if (($triangle) == 2 ) {
		$triangle_box = " ❗❗ "; 
		}

$firstaid_Color = "style='background-color : red'"; 
		if (($firstaid) == 1 ) {
		$firstaid_Color = "style='background-color : green'"; 
		}
		if (($firstaid) == 2 ) {
		$firstaid_Color = "style='background-color : orange'"; 
		}
$firstaid_box = " ❕❕❕ "; 
		if (($firstaid) == 1 ) {
		$firstaid_box = " ✅ "; 
		}
		if (($firstaid) == 2 ) {
		$firstaid_box = " ❗❗ "; 
		}

$bags_Color = "style='background-color : red'"; 
		if (($bags) == 1 ) {
		$bags_Color = "style='background-color : green'"; 
		}
		if (($bags) == 2 ) {
		$bags_Color = "style='background-color : orange'"; 
		}
$bags_box = " ❕❕❕ "; 
		if (($bags) == 1 ) {
		$bags_box = " ✅ "; 
		}
		if (($bags) == 2 ) {
		$bags_box = " ❗❗ "; 
		}

$clean_Color = "style='background-color : red'"; 
		if (($clean) == 1 ) {
		$clean_Color = "style='background-color : green'"; 
		}
		if (($clean) == 2 ) {
		$clean_Color = "style='background-color : orange'"; 
		}
$clean_box = " ❕❕❕ "; 
		if (($clean) == 1 ) {
		$clean_box = " ✅ "; 
		}
		if (($clean) == 2 ) {
		$clean_box = " ❗❗ "; 
		}

$odours_Color = "style='background-color : red'"; 
		if (($odours) == 1 ) {
		$odours_Color = "style='background-color : green'"; 
		}
		if (($odours) == 2 ) {
		$odours_Color = "style='background-color : orange'"; 
		}
$odours_box = " ❕❕❕ "; 
		if (($odours) == 1 ) {
		$odours_box = " ✅ "; 
		}
		if (($odours) == 2 ) {
		$odours_box = " ❗❗ "; 
		}

$fuel_Color = "style='background-color : red'"; 
		if (($fuel) > 2 ) {
		$fuel_Color = "style='background-color : orange'"; 
		}
		if (($fuel) > 3 ) {
		$fuel_Color = "style='background-color : green'"; 
		}
$fuel_level = "LOW"; 
		if (($fuel) > 2 ) {
		$fuel_level = "> Half"; 
		}
		if (($fuel) > 3 ) {
		$fuel_level = "3/4 +"; 
		}

$lights_Color = "style='background-color : red'"; 
		if (($lights) == 1 ) {
		$lights_Color = "style='background-color : green'"; 
		}
		if (($lights) == 2 ) {
		$lights_Color = "style='background-color : orange'"; 
		}
$lights_box = " ❕❕❕ "; 
		if (($lights) == 1 ) {
		$lights_box = " ✅ "; 
		}
		if (($lights) == 2 ) {
		$lights_box = " ❗❗ "; 
		}

$card_Color = "style='background-color : red'"; 
		if (($card) == 1 ) {
		$card_Color = "style='background-color : green'"; 
		}
		if (($card) == 2 ) {
		$card_Color = "style='background-color : orange'"; 
		}
$card_box = " ❕❕❕ "; 
		if (($card) == 1 ) {
		$card_box = " ✅ "; 
		}
		if (($card) == 2 ) {
		$card_box = " ❗❗ "; 
		}

$phone_Color = "style='background-color : red'"; 
		if (($phone) == 1 ) {
		$phone_Color = "style='background-color : green'"; 
		}
		if (($phone) == 2 ) {
		$phone_Color = "style='background-color : orange'"; 
		}
$phone_box = " 📵📵"; 
		if (($phone) == 1 ) {
		$phone_box = " ✅ "; 
		}
		if (($phone) == 2 ) {
		$phone_box = " 📳📳 "; 
		}
?>
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
		@page { size: 21.59cm 27.94cm; margin-left: 1.75cm; margin-right: 1.75cm; margin-top: 0.5cm; margin-bottom: 0.5cm }
		p { margin-bottom: 0.25cm; direction: ltr; line-height: 60%; text-align: left; orphans: 2; widows: 2; background: transparent }
footer {
  width:100%;
  background-color:lightgrey;
  min-height:65px;    
}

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
}(" - PAPA - Vehicle Checklist - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<body lang="en-US" link="#000080" vlink="#800000" dir="ltr">

</div><p align="left" style="margin-bottom: 0.35cm"><font face="Arial, sans-serif"><font size="1" style="font-size: 7pt">VEH01
Vehicle Checklist <?php echo "ID " . $vehicleid;?>
</font></font>

<a style="margin-left: 2.54cm; text-indent: 1.27cm; margin-bottom: 0.35cm; margin-top: 0.35cm">
<a href="../triber.php?vehicleid=<?php echo $vehicleid;?>"><button class="btn" style="background: blue; color: white;" >Back</button></a>
<img src="php_page_header.png" name="papa_Logo" align="bottom" width="150" height="45" border="0"/>
<img src="<?php echo "../images/" . $portrait; ?>" name="protrait" align="bottom" width="100" height="45" border="0"/>

<table>
  <colgroup>
    <col span="2" style="background-color:lightgreen">
  </colgroup>
	<tr>
		<td width="319"><p align="center"><font face="Arial, sans-serif">
			<font size="4" style="font-size: 14pt" ><b><?php echo $vehicle ?> Check-List</b></font></p>
		</td>
		<td width="319"><p><p align="center">
			<font size="3" style="font-size: 11pt"><i><?php echo "Registration: " . $reg_no; ?></i></font></p>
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
			<font size="2" style="font-size: 10pt"><b>Checked by:</b></td><td width="500"><?php echo $check_by; ?></font>
		</td>
	</tr>
	<tr>
		<td width="138"><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt"><b>Check Date:</b></td><td width="500"><?php echo $c_date . "<b> Mileage: </b>" . $mileage;?></font>
		</td>
	</tr>
</table><table>
  <colgroup>
    <col span="1" style="background-color:lightblue">
    <col span="1" style="background-color:green">
    <col span="1" style="background-color:orange">
    <col span="1" style="background-color:red">
  </colgroup>
  <tr>
    <th style="width:138px">
    <th style="width:140px">
    <th style="width:150px">
    <th style="width:203px">
  </tr>
	<tr>
		<td width="138"><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 11pt" style="background-color:lightblue"><b>Legend:</b></td>
			<td><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt" style="background-color:orange"> ✅ Good</td>
			<td><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt" style="background-color:orange">❗❗ Driveable</td>
			<td ><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt" style="background-color:red">❕❕❕ Immediate Attention</td>
	</tr>

</table>
<table>
  <colgroup>
    <col style="background-color:lightblue">
  </colgroup>
	<tr>
		<td width="643"><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt"><b>Before Entry</b></font>
		</td>
	</tr>
</table>
<table>
  <tr>
    <th style="width:585px">
    <th style="width:54px">
  </tr>

	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Suspension - level & bounce test
		</td>
		<td <?php echo $suspension_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $suspension_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Tyres & Rims in good condition
		</td>
		<td <?php echo $tyres_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $tyres_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Sufficient tread (> 1.5 mm)
		</td>
		<td <?php echo $tread_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $tread_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Tax disc valid & visible
		</td>
		<td <?php echo $tax_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $tax_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">No new scratches or dents
		</td>
		<td <?php echo $damage_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $damage_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">No new windscreen / mirror cracks
		</td>
		<td <?php echo $cracks_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $cracks_box; ?> </font>
		</td>
	</tr>
</table>
<table>
  <colgroup>
    <col style="background-color:lightblue">
  </colgroup>
	<tr>
		<td width="643"><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt"><b>Before Entry</b></font>
		</td>
	</tr>
</table>
<table>
  <tr>
    <th style="width:585px">
    <th style="width:54px">
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Oil level
		</td>
		<td <?php echo $oil_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $oil_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Washer fluid level
		</td>
		<td <?php echo $washer_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $washer_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Spare tyre & jack present
		</td>
		<td <?php echo $spare_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $spare_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Warning triangle present
		</td>
		<td <?php echo $triangle_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $triangle_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">First Aid Kit present
		</td>
		<td <?php echo $firstaid_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $firstaid_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Shopping bags present
		</td>
		<td <?php echo $bags_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $bags_box; ?> </font>
		</td>
	</tr>
</table>
<table>
  <colgroup>
    <col style="background-color:lightblue">
  </colgroup>
	<tr>
		<td width="643"><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt"><b>On Entry</b></font>
		</td>
	</tr>
</table>
<table>
  <tr>
    <th style="width:585px">
    <th style="width:54px">
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Interior clean & litter free
		</td>
		<td <?php echo $clean_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $clean_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">No unusual or strong smells
		</td>
		<td <?php echo $odours_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $odours_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Fuel level
		</td>
		<td <?php echo $fuel_Color;?>>
		<font face="Arial, sans-serif" color="black"><font color="black" size="2" style="font-size: 10pt"><?php echo $fuel_level; ?></font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">All lights & indicators working
		</td>
		<td <?php echo $lights_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $lights_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Buying card present
		</td>
		<td <?php echo $card_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $card_box; ?> </font>
		</td>
	</tr>
	<tr>
		<td>
		<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt">Phone fully charged
		</td>
		<td <?php echo $phone_Color;?>>
		<font size="2" style="font-size: 12pt"><?php echo $phone_box; ?> </font>
		</td>
	</tr>
</table>
<table>
  <colgroup>
    <col style="background-color:lightblue">
  </colgroup>
	<tr>
		<td width="643"><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt"><b>Additional Notes</b></font>
		</td>
	</tr>
</table>
<table>
  <tr>
    <th style="width:643">
	<tr>
		<td>
		<font width="643px" size="2" style="font-size: 12pt"><?php echo $notes; ?> </font>
		</td>
	</tr>
</table>
<table>
  <colgroup>
    <col style="background-color:lightblue">
  </colgroup>
	<tr>
		<td width="643"><p align="center"><font face="Arial, sans-serif">
			<font size="2" style="font-size: 10pt"><b>Chart & Image</b></font>
		</td>
	</tr>
</table>
<table  width="638" cellpadding="7" cellspacing="0">
	<col width="325"/>
	<col width="325"/>

	<tr>
		<td> <img id="chartImg" src="<?php echo $chart; ?>" alt="<?php echo $vehicle . $c_date; ?>" style="width:25%;max-width:150px"> </td>
		<td> <img id="myImg" src="data:image/jpg;charset=utf8;base64,<?php echo base64_encode($vimage); ?>" alt="" style="width:25%;max-width:150px"> </td>
		</td>
	</tr>
</table>
</body>
</html>
