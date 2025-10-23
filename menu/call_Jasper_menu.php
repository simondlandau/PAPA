<?php 
	session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="/menu/css/font-awesome.min.css">
<link rel="stylesheet" href="/menu/css/menu.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - SCRC Applications & Utilities Menu - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="faviconscrc.ico" type="image/x-icon">
<link rel="icon" href="faviconscrc.ico" type="image/x-icon">
    </head>
    <body>
<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<div class="navbar">
  <div class="dropdown">
    <button class="dropbtn" style="color:lightblue;">Printing
      <i class="fa fa-print" style="color:lightblue;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/call_Fire_drills.php">Fire Drills <i class="fa fa-fire-extinguisher" style="color:red;"></i></a>
      <a href="/call_Clrrespdf.php">Counsellor List  <i class="fa fa-columns" style="color:black;"></i></a>
      <a href="/call_Housecheck.php">House Check  <i class="fa fa-edit" style="color:black;"></i></a>
      <a href="/call_Mealsreq.php">Meal Request  <i class="fa fa-cutlery" style="color:orange;"></i></a>
      <a href="/call_Kitchenmenu.php">Weekly Menu  <i class="fa fa-coffee" style="color:brown;"></i></a>
      <a href="/call_nightlog.php">Night Log  <i class="fa fa-list" style="color:black;"></i></a>
      <a href="/call_Superbodies.php">Gym Register  <i class="fa fa-bicycle" style="color:green;"></i></a>
      <a href="/call_Caselabels.php">Name Labels  <i class="fa fa-tags" style="color:purple;"></i></a>
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:blue;">Case Management
      <i class="fa fa-suitcase" style="color:blue;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/behavioural.index.php">Behavioural Modification <i class="fa fa-gavel" style="color:red;"></i></a>
      <a href="/Clr_Res/Clr_Res_Allocation.php">Counsellor Allocation <i class="fa fa-magnet" style="color:orange;"></i></a>
      <a href="/Case_Filing/clr.php">File Reviews  <i class="fa fa-eye" style="color:black;"></i></a>
      <a href="/Rooms/index_mainhouse.php">Room Allocation  <i class="fa fa-bed" style="color:green;"></i></a>
      <a href="/Stepwork/call_Stepwork.php">Stepwork  <i class="fa fa-book" style="color:brown;"></i></a>
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:lightgreen;">Enquiries & Admissions
      <i class="fa fa-fax" style="color:lightgreen;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/call_Admission_choice.php">Admissions - Cold <i class="fa fa-plus-circle" style="color:black;"></i></a>
      <a href="/Enqadd/Select_Enquiry.php">Admissions - Conversion  <i class="fa fa-magic" style="color:green;"></i></a>
      <a href="/Res_D_Date/Depart_Select_Res.php">Departures  <i class="fa fa-plane" style="color:olive;"></i></a>
      <a href="/enquiry/login.php">Enquiries  <i class="fa fa-fax" style="color:blue;"></i></a>
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:turquoise;">GAPS
      <i class="fa fa-lock" style="color:turquoise;"></i>
    </button>
    <div class="dropdown-content">
      <a href="https://docs.google.com/forms/d/e/1FAIpQLSd_VROdJxdAxDB107iY3tlP8gHi2N7ewvfzpuniYH6WiHrYvg/viewform">Request Visit <i class="fa fa-unlock" style="color:green;"></i></a>
      <a href="https://docs.google.com/spreadsheets/d/e/2PACX-1vSK32k5Q9BafqCzMT0vz4I70NR1vpd-N0ScHX2SB-KJFxrrlqTDp3locMOnYB2t3Cma2DgskzPrEFn6/pubhtml?gid=769784299&single=true">View Dashboard  <i class="fa fa-dashboard" style="color:blue;"></i></a>
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:green;">Maintenance
      <i class="fa fa-wrench" style="color:green;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/Maintenance/log.php">Place Requests <i class="fa fa-tasks" style="color:orange;"></i></a>
      <a href="/Maintenance/retrieve.php">Edit Requests  <i class="fa fa-columns" style="color:black;"></i></a>
      <a href="/Maintenance/complete.php">View Completions  <i class="fa fa-check-circle-o" style="color:green;"></i></a>
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:brown;">Meals
      <i class="fa fa-cutlery" style="color:brown;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/Meals/dd3/meals.php">Enable Staff Meals <i class="fa fa-spoon" style="color:green;"></i></a>
      <a href="/phpenq/login.php?redirect=index.php">Place Requests <i class="fa fa-comment-o" style="color:blue;"></i></a>
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn" style="color:orange;">DVD's
      <i class="fa fa-video-camera" style="color:orange;"></i>
    </button>
    <div class="dropdown-content">
      <a href="/DVD_Library/call_DVD.php">DVD Library <i class="fa fa-play" style="color:orange;"></i></a>
    </div>
  </div> 
</div>

    <h1>South Coast Recovery Centre Applications and Utilities Menu </h1>
</div></div>
<footer id="footer">
  <div id="footer-content">© 2020 S.C.R.C. All Rights Reserved. | W3layouts</div>
</footer>

 </body>

