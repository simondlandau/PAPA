<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login/login.php");
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<link rel="stylesheet" href="/papa/men_resp.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" 🦓 - papa PAPA Menu - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="Images/papaicon.ico" type="image/x-icon">
<style>
.btn-warning {
  color: blue;
  background-color: lightblue;
  border-color: #ffc107;
}

.btn-warning:hover {
  color: lightblue;
  background-color: blue;
  border-color: lightblue;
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
.btn-green {
  color: green;
  background-color: lightgreen;
  border-color: #dc3545;
}

.btn-danger:hover {
  color: lightgreen;
  background-color: green;
  border-color: #bd2130;
}

.btn-green:focus, .btn-green.focus {
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.5);
}

</style>
    </head>
    <body>
<?php
$operator=$_SESSION["id"];
  	if (isset($_SESSION['breadcrumb'])):

				unset($_SESSION['breadcrumb']);
				$_SESSION['breadcrumb'] = ' /papa/call_papa_menu.php';

	endif;
include('server.php');
$sql="SELECT `ID`, `Status` from `Counsellors` where `Counsellors`.`ID`  = $operator"; 
		$swstatus = mysqli_query($db,$sql);

		if (count($swstatus) == 1 ) {
			$n = mysqli_fetch_array($swstatus);
			$swstatus = $n['Status'];
	}

$sql="SELECT count(Res_ID) as letter FROM papa.Residents
where 
isnull(D_Date)
and Clr_ID = $operator"; 
		$cletter = mysqli_query($db,$sql);

		if (count($cletter) == 1 ) {
			$n = mysqli_fetch_array($cletter);
			$letter = $n['letter'];
	}

	 ?>


<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<div class="main">
<!--    <div class="d1"></div> -->
<!--    <div class="d2"></div> -->
 <!--   <div class="d3"></div> -->
    <div class="d4"></div> 
</div>
<div class="navbar">
  <div class="dropdown">
    <button class="dropbtn" style="color:lightblue;">Printing
      <i class="fas fa-print"  aria-hidden="true" style="color:lightblue;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/papa/Clr_Res_sheet.php">Counsellor List  <i class="fas fa-columns" style="color:black;"></i></a>
      <a href="/papa/print/admin_print.php">View Admin Documents  <i class="fas fa-list" style="color:orange;"></i></a>
    <a href="/papa/php_pages/evacuationplans.php">Evacuation Plans 🧟<i aria-hidden="true" style="color:red;"></i></a>
    <a href="/Evacuation/call_Evacuation.php">Fire Drills 🧟<i aria-hidden="true" style="color:red;"></i></a>
    <a href="/papa/comingsoon/delay.php?edit=<?php echo "Housecheck"; ?>">Housecheck <i class="fas fa-hourglass-half"  aria-hidden="true" style="color:red;"></i></a>
    <a href="/papa/comingsoon/delay.php?edit=<?php echo "Meal Request"; ?>">Meal Request <i class="fas fa-tractor"  aria-hidden="true" style="color:red;"></i></a>
    <a href="/papa/comingsoon/delay.php?edit=<?php echo "Weekly Menu"; ?>">Weekly Menu <i class="fas fa-hourglass-half"  aria-hidden="true" style="color:red;"></i></a>
    <a href="/papa/comingsoon/delay.php?edit=<?php echo "Night Log"; ?>">Night Log <i class="fas fa-tractor"  aria-hidden="true" style="color:red;"></i></a>
    <a href="/papa/comingsoon/delay.php?edit=<?php echo "Gym Register"; ?>">Gym Register <i class="fas fa-hourglass-half"  aria-hidden="true" style="color:red;"></i></a>
    <a href="/papa/comingsoon/delay.php?edit=<?php echo "Name Labels"; ?>">Name Labels <i class="fas fa-tractor"  aria-hidden="true" style="color:red;"></i></a>
<!--      <a href="/call_Housecheck.php">House Check  <i class="fas fa-edit" style="color:black;"></i></a>
<!--      <a href="/call_Mealsreq.php">Meal Request  <i class="fas fa-utensils" style="color:orange;"></i></a>
<!--      <a href="/call_Kitchenmenu.php">Weekly Menu  <i class="fas fa-apple-alt" style="color:brown;"></i></a>
<!--      <a href="/call_nightlog.php">Night Log  <i class="fas fa-list" style="color:black;"></i></a>
<!--      <a href="/call_Superbodies.php">Gym Register  <i class="fas fa-bicycle" style="color:green;"></i></a>
<!--      <a href="/call_Caselabels.php">Name Labels  <i class="fas fa-tags" style="color:purple;"></i></a> -->
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:blue;">Case Management
      <i class="fas fa-suitcase" style="color:blue;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/Clr_Res/Clr_Res_Allocation.php">Counsellor Allocation <i class="fas fa-magnet" style="color:orange;"></i></a>
      <a href="/Stepwork/call_Stepwork.php">Stepwork  <i class="fas fa-book" style="color:brown;"></i></a>


        		<?php if ($swstatus == 10): ?>
      <a href="/enquiry/process_notes_sw.php">Monthly Assessment <i>(Social Worker)</i>  <i class="fas fa-book" style="color:brown;"></i></a>
      <a href="/enquiry/pnote_header.php">Notes Status <i>(Social Worker) 🌀</i></a>
		<?php endif ?>


      <a href="/enquiry/process_notes_weekly.php">Process Notes <i>(Weekly)</i>  <i class="fas fa-book" style="color:brown;"></i></a>
    <a href="/papa/comingsoon/delay.php?edit=<?php echo "Behavioural Modification"; ?>">Behavioural Modification <i class="fas fa-hourglass-half"  aria-hidden="true" style="color:red;"></i></a>
    <a href="http://192.168.0.27/Clr_Res/case_adjust/index.php">File Reviews <i class="fas fa-eye"  aria-hidden="true" style="color:blue;"></i></a>
    <a href="/Rooms/index_mainhouse.php">Room Allocation 📍</a>
<!--      <a href="/behavioural/index.php">Behavioural Modification <i class="fas fa-gavel" style="color:red;"></i></a>
      <a href="/CaseFiling/clr.php">File Reviews  <i class="fas fa-eye" style="color:black;"></i></a>
      <a href="/Rooms/index_mainhouse.php">Room Allocation  <i class="fas fa-bed" style="color:green;"></i></a> -->
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:lightgreen;">Enquiries & Admissions
      <i class="fas fa-qquestion" style="color:lightgreen;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/enquiry/index.php">Enquiries  <i class="fas fa-question" style="color:blue;"></i></a>
      <a href="/enquiry/sig_ssm.php">Signatures  <i class="fas fa-signature" style="color:blue;"></i></a>
      <a href="/enquiry/get_photo.php">Images  📸 </a>
      <a href="/enquiry/application.php">Applications  <i class="fas fa-couch" style="color:blue;"></i></a>
      <a href="/enquiry/agreement.php">Agreements  <i class="fas fa-handshake" style="color:blue;"></i></a>
      <a href="/enquiry/checklist.php">Checklist  <i class="fas fa-user-check" style="color:blue;"></i></a>
      <a href="/enquiry/contact.php">Contact Information  <i class="fas fa-address-book" style="color:coral;"></i></a>
     <a href="/enquiry/Code_of_Conduct.php">Code of Conduct  <i class="fas fa-book-reader" style="color:blue;"></i></a>
      <a href="/Enqadd/Select_Enquiry.php">Admissions - Conversion  <i class="fas fa-magic" style="color:green;"></i></a>
      <a href="/enquiry/safekeeping.php">Safekeeping Register  <i class="fas fa-user-lock" style="color:green;"></i></a>
      <a href="/Res_D_Date/dd3/Depart_Select_Res.php">Departures  <i class="fas fa-plane-departure" style="color:olive;"></i></a>
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:salmon;">Consent Forms
      <i class="fas fa-check-double" style="color:salmon;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/enquiry/consent_release.php">Consent to Release  <i class="fas fa-bullhorn" style="color:green;"></i></a>
      <a href="/enquiry/consent_fb.php">Consent - Facebook  <i class="fab fa-facebook-f" style="color:blue;"></i></a>
      <a href="/enquiry/activity.php">Consent - Activities  <i class="fas fa-mountain" style="color:blue;"></i></a>
      <a href="/enquiry/Visits.php">Visitation Contract  <i class="fas fa-luggage-cart" style="color:blue;"></i></a>
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:orange;">Tuckshop
      <i class="fas fa-shopping-basket" style="color:orange;"></i>
    </button>
    <div class="dropdown-content">
      <a href="http://192.168.0.27/dolibarr/index.php">Administration <i class="fas fa-cogs" style="color:purple;"></i></a>
      <a href="http://192.168.0.27/dolibarr/takepos/index.php?idmenu=23&mainmenu=takepos&leftmenu=">POS  <i class="fas fa-credit-card" style="color:salmon;"></i></a>    
      <a href="/papa/php_pages/Tuck_Req.php">Print Sheets  <i class="fas fa-shopping-cart" style="color:orange;"></i></a> </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:red;">Medical
      <i class="fas fa-ambulance" style="color:red;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/ICD10/index.php">ICD10 - Codings <i class="fas fa-code" style="color:purple;"></i></a>
      <a href="/enquiry/incident.php">Incident Report  <i class="fas fa-band-aid" style="color:salmon;"></i></a>    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:green;">Logistics
      <i class="fas fa-tools" style="color:green;"></i>
    </button>
    <div class="dropdown-content">
    <a href="/checklists/checkchoose.php">Checklists <i class="fas fa-check-circle"  aria-hidden="true" style="color:blue;"></i></a>
    <a href="/papa/comingsoon/delay.php?edit=<?php echo "Edit Requests"; ?>">Edit Requests <i class="fas fa-tractor"  aria-hidden="true" style="color:red;"></i></a>
    <a href="/papa/comingsoon/delay.php?edit=<?php echo "View Completions"; ?>">View Completions <i class="fas fa-hourglass-half"  aria-hidden="true" style="color:red;"></i></a>
<!--      <a href="/Maintenance/log.php">Place Requests <i class="fas fa-toolbox" style="color:orange;"></i></a>
      <a href="/Maintenance/retrieve.php">Edit Requests  <i class="fas fa-columns" style="color:black;"></i></a>
      <a href="/Maintenance/complete.php">View Completions  <i class="fas fa-tasks" style="color:green;"></i></a> -->
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:brown;">Meals
      <i class="fas fa-utensils" style="color:brown;"></i>
    </button>
    <div class="dropdown-content">
    <a href="/papa/comingsoon/delay.php?edit=<?php echo "Enable Staff Meals"; ?>">Enable Staff Meals <i class="fas fa-tractor"  aria-hidden="true" style="color:red;"></i></a>
    <a href="/papa/comingsoon/delay.php?edit=<?php echo "Place Requests"; ?>">Place Requests <i class="fas fa-hourglass-half"  aria-hidden="true" style="color:red;"></i></a>
<!--      <a href="/Meals/dd3/meals.php">Enable Staff Meals <i class="fas fa-utensil-spoon" style="color:green;"></i></a>
      <a href="/phpenq/login.php?redirect=index.php">Place Requests <i class="fas fa-comments" style="color:blue;"></i></a> -->
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:blue;">Media 📸
      <i style="color:blue;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/gallery/index.php">Photo & Video Gallery  <i class="fas fa-video" style="color:blue;"></i></a>
      <a href="/Player/index.html">Music Player <i class="fas fa-music" style="color:blue;"></i></a>
      </div></div></div>
<img src="Images/Banner.jpg" style="width:100%;">
<h1>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Welcome to the Paperless 🚯 Patient Administration Menu.</h1>
    <p>
        <a href="/papa/login/reset-password.php" class="btn btn-warning"> 🔐 Account Settings</a>
        <a href="/papa/login/logout.php" class="btn btn-danger"> 🏁 Sign Out of Your Account</a>
    </p>
 <!--		<?php if ($letter > 0): ?>
			<button class="btn-danger" type="submit" id="update" name="update" style="background: #556B2F;" ><?php echo $letter . " Letters to be Read "?></button>
		<?php else: ?>
			<button class="btn-green" type="submit" id="update" name="update" style="background: #556B2F;" ><?php echo "No Letters to be Read "?></button>
		<?php endif ?> -->
&MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; <a href="/papa/call_Resident_cabinet.php"><img title="Filing Cabinets" src="/papa/Images/cabinet.gif" style="width:125px;height:150px" /></a>
</div>
</div>

<footer id="footer">
  <div id="footer-content">© 2021 papa All Rights Reserved.</div>
</footer>
</body>

