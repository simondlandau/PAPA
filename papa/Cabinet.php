<?php 
	session_start();
include('mysqli_connect.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login/login.php");
    exit;
}

$operator=$_SESSION["id"];
		$ID = $_GET['edit'];

$sql="SELECT Res_ID, FirstName from Residents where Enq_ID = $ID"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$Res_ID = $n['Res_ID'];
			$popupName = $n['FirstName'];


		$sql="SELECT 
	`ID` as `ID`,
		`FirstName`,
		`LastName`,
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
		(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `ID`) as `ID_Res_ID`,
	case
		when
			$ID in (select
						`ID`
					from
						`Enquiry`)
		then
			concat('/papa/php_pages/ADM01.php?edit=',$ID)
		else '/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Cover_Sheet`,
	case
		when
			$ID in (select
						`Enq_ID`
					from
						`Contact_Information`)
		then
			concat('http://192.168.0.27/papa/php_pages/ADM02.php?edit=',$ID)
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Contact_Information`,
	case
		when
			$ID in (select
						`Enq_ID`
					from
						`Consent_Release`)
		then
			concat('http://192.168.0.27/papa/php_pages/ADM03.php?edit=',$ID)
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Consent_Release`,
	case
		when
        		$Res_ID in
			(select
				`Resident_ID`
			from
				`Loan`)
			then
concat('http://192.168.0.27/papa/Cabinet_stepwork.php?edit=',$Res_ID)
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Step_Work`,
	case
		when
			$ID in (select
						`Enq_ID`
					from
						`Medical`)
		then
			concat('http://192.168.0.27/papa/php_pages/ADM04.php?edit=',$ID)
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Application`,
	case
		when
			$ID in (select
						`Enq_ID`
					from
						`Medical`)
		then
			concat('http://192.168.0.27/papa/php_pages/ADM05.php?edit=',$ID)
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Agreement`,
		concat('http://192.168.0.27/papa/php_pages/ADM06.pdf') as `Welcome`,
	case
		when
			$ID in (select
						`Enq_ID`
					from
						`Admission_Checklist`)
		then
			concat('http://192.168.0.27/papa/php_pages/ADM07.php?edit=',$ID)
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Checklist`,
	case
		when
			$ID in (select
						`Enq_ID`
					from
						`Consent_Release`)
		then
			concat('http://192.168.0.27/papa/php_pages/ADM08.php?edit=',$ID)
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Consent_FB`,
	case
		when
			$ID in (select
						`Enq_ID`
					from
						`Consent_Release`)
		then
			concat('http://192.168.0.27/papa/php_pages/ADM09.php?edit=',$ID)
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Conduct`,
	case
		when
			$ID in (select
						`Enq_ID`
					from
						`Consent_Release`)
		then
			concat('http://192.168.0.27/papa/php_pages/ADM10.php?edit=',$ID)
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Activity`,
	case
		when
			$ID in (select
						`Enq_ID`
					from
						`Incident`)
		then
			concat('http://192.168.0.27/enquiry/incident.php')
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Incident`,
	case
		when
			$ID in (select
						`Enq_ID`
					from
						`Visits`)
		then
			concat('http://192.168.0.27/enquiry/Visits.php')
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
		        end as `Visits`,
		        
	case
		when
			$ID in (select
						`Enq_ID`
					from
						`Safekeeping`)
		then
			concat('/papa/php_pages/ADM18.php?edit=$ID')
		else 'http://192.168.0.27/papa/nopagepopup.php?edit=$ID&name=$popupName'
        end as `Safekeeping`,
            concat('./Residents/', `FirstName`, '_', left(`LastName`,1), '_', `ID`, '/') as `imagepath`


from `Enquiry`
where ID = $ID";

		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$Res_ID = $n['Res_ID'];
			$Enq_ID = $n['Enq_ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$AdmName = $n['AdmName'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			$Cover_Sheet = $n['Cover_Sheet'];
			$Contact_Information = $n['Contact_Information'];
			$Consent_Release = $n['Consent_Release'];
			$Step_Work = $n['Step_Work'];
			$Application = $n['Application'];
			$Agreement = $n['Agreement'];
			$Welcome = $n['Welcome'];
			$Checklist = $n['Checklist'];
			$Consent_FB = $n['Consent_FB'];
			$Conduct = $n['Conduct'];
			$Activity = $n['Activity'];
			$Incident = $n['Incident'];
			$Visits = $n['Visits'];
			$Safekeeping = $n['Safekeeping'];
			$imagepath = $n['imagepath'];

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<link rel="stylesheet" href="/menucss/imagename.css" type='text/css' /><script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA Filing Cabinet - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="Images/papaicon.ico" type="image/x-icon">
<style>
.btn-card {
  color: blue;
  background-color: grey;
  border-color: #ffc107;
}

.btn-card:hover {
  color: grey;
  background-color: lightgrey;
  border-color: #d39e00;
}

.btn-card:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.5rem rgba(255, 193, 7, 0.5);
}
.btn-warning {
  color: white;
  background-color: blue;
  border-color: #ffc107;
}

.btn-warning:hover {
  color: blue;
  background-color: lightgrey;
  border-color: #d39e00;
}

.btn-warning:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);
}
.btn-danger {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}

.btn-danger:hover {
  color: #fff;
  background-color: #c82333;
  border-color: #bd2130;
}

.btn-danger:focus, .btn-danger.focus {
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.5);
}

</style>
    </head>
    <body>
<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<img src="Images/Banner.jpg" style="width:100%;">
<h1><b><?php echo htmlspecialchars($AdmName) . "`s " ; ?></b>Filing Cabinet.
</h1>
    <p>
        <a href="/enquiry/cabinet_index.php" class="btn btn-card">Index Card</a><a href="/papa/call_papa_menu.php" class="btn btn-warning">Menu</a>
            </p>
 <table>
<fieldset>
	<div class='content'>
		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Cover_Sheet); ?>><img title="Cover Sheet - <?php echo $FirstName;?>" src="/papa/Images/coversheet.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Cover Sheet</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Contact_Information); ?>><img title="Contact Information - <?php echo $FirstName;?>" src="/papa/Images/contactinfo.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Contact Information</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Step_Work); ?>><img title="Step Work - <?php echo $FirstName;?>" src="/papa/Images/stepwork_cabinet.gif" style="width:90px;height:90px" ></a></div>
			<div class='photo-name'>Stepwork Sheet</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Consent_Release); ?>><img title="Consent to Release - <?php echo $FirstName;?>" src="/papa/Images/consentrelease.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Consent to Release</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Application); ?>><img title="Application - <?php echo $FirstName;?>" src="/papa/Images/application.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Appilication</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Agreement); ?>><img title="Agreement - <?php echo $FirstName;?>" src="/papa/Images/agreement.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Admission Agreement</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Welcome); ?>><img title="Welcome Letter - <?php echo $FirstName;?>" src="/papa/Images/welcomeletter.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Welcome Letter</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Checklist); ?>><img title="Induction Checklist - <?php echo $FirstName;?>" src="/papa/Images/checklist.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Induction Checklist</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Consent_FB); ?>><img title="Facebook Consent - <?php echo $FirstName;?>" src="/papa/Images/consentfb.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Facebook Consent</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Conduct); ?>><img title="Code of Conduct - <?php echo $FirstName;?>" src="/papa/Images/conduct.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Code of Conduct</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Activity); ?>><img title="Activities Indemnity - <?php echo $FirstName;?>" src="/papa/Images/activityindemnity.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Activities Consent</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Incident); ?>><img title="Incident Reports - <?php echo $FirstName;?>" src="/papa/Images/incident.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Incident Report</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Visits); ?>><img title="Visit Contracts - <?php echo $FirstName;?>" src="/papa/Images/visits.gif" style="width:90px;height:90px" ></a></div>
			<div class='photo-name'>Visitation Contract</div>
		</div>

		<div class='photo'>
			<div class='image'><a href=<?php echo htmlspecialchars($Safekeeping); ?>><img title="Safekeeping - <?php echo $FirstName;?>" src="/papa/Images/safekeeping.gif" style="width:90px;height:90px"></a></div>
			<div class='photo-name'>Safekeeping Register</div>
		</div>

</div>
	</fieldset>
		</table>

</container>

</div></div>
<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa All Rights Reserved.</div>
</footer>
</body>

