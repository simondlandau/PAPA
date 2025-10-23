<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
	include('../papa/mysqli_connect.php');

$operator=$_SESSION["id"];
$vehicleid = $_GET['vehicleid'];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		$update = true;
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
		`vehicle` as `vehicleid`,
		`c_date`,
		`mileage`,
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
		(CASE WHEN
			`vehicle` = 2
		THEN
			`ropes`
		ELSE
        null
        END) as `ropes`,
		`clean`,
		`odours`,
		`fuel`,
		`lights`,
		`card`,
		`phone`,
		`notes`,
		`uploaded`,
		`image` as `vimage`,
		`chart`
	from
		`v_checklist`
	where ID =  $ID";
	
		$record = mysqli_query($db,$sql);

			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$check_by = $n['check_by'];
			$vehicle = $n['vehicle'];
			$vehicleid = $n['vehicleid'];
			$c_date = $n['c_date'];
			$mileage = $n['mileage'];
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
			$ropes = $n['ropes'];
			$clean = $n['clean'];
			$odours = $n['odours'];
			$fuel = $n['fuel'];
			$lights = $n['lights'];
			$card = $n['card'];
			$phone = $n['phone'];
			$notes = $n['notes'];
			$uploaded = $n['uploaded'];
			$vimage = $n['vimage'];
			$chart = $n['chart'];
}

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

$sql="SELECT make, model, reg_no, portrait from vehicles where veh_id = $vehicleid"; 
		$veh = mysqli_query($db,$sql);

			$n = mysqli_fetch_array($veh);
			$make = $n['make'];
			$model = $n['model'];
			$portrait = $n['portrait'];
			$reg_no = $n['reg_no'];

$sql="SELECT max(mileage) as maxmiles FROM papa.v_checklist where vehicle = $vehicleid;";
		$maxmiles = mysqli_query($db,$sql);
		
			$n = mysqli_fetch_array($maxmiles);
			$maxmiles = $n['maxmiles'];

?>
<!DOCTYPE html>
<html>
<head>
<style>
#myImg {
  border-radius: 25px;
  cursor: pointer;
  transition: 0.3s;
}

#myImg:hover {opacity: 0.7;}

/* The Modal (background) */
.mymodal {
  display: none; /* Hidden by default */
  position: absolute; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 85px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 95%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.9); /* Black w/ opacity */
}

/* Modal Content (image) */
.mymodal-content {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 350px;
}

/* Caption of Modal Image */
#mycaption {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 700px;
  text-align: center;
  color: #ccc;
  padding: 10px 0;
  height: 150px;
}

/* Add Animation */
.mymodal-content, #mycaption {  
  -webkit-animation-name: zoom;
  -webkit-animation-duration: 1.25s;
  animation-name: zoom;
  animation-duration: 1.25s;
}

@-webkit-keyframes zoom {
  from {-webkit-transform:scale(0)} 
  to {-webkit-transform:scale(1)}
}

@keyframes zoom {
  from {transform:scale(0)} 
  to {transform:scale(1)}
}

/* The Close Button */
.myclose {
  position: left;
  top: 15px;
  right: 0px;
  color: green;
  font-size: 80px;
  font-weight: bold;
  transition: 0.3s;
}

.myclose:hover,
.myclose:focus {
  color: green;
  text-decoration: none;
  cursor: pointer;
}

/* 100% Image Width on Smaller Screens */
@media only screen and (max-width: 700px){
  .mymodal-content {
    width: 100%;
  }
}

#Img {
  border-radius: 25px;
  cursor: pointer;
  transition: 0.3s;
}

#Img:hover {opacity: 0.7;}

/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: absolute; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 85px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 95%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.9); /* Black w/ opacity */
}

/* Modal Content (image) */
.modal-content {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 350px;
}

/* Caption of Modal Image */
#caption {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 700px;
  text-align: center;
  color: #ccc;
  padding: 10px 0;
  height: 150px;
}

/* Add Animation */
.modal-content, #caption {  
  -webkit-animation-name: zoom;
  -webkit-animation-duration: 1.25s;
  animation-name: zoom;
  animation-duration: 1.25s;
}

@-webkit-keyframes zoom {
  from {-webkit-transform:scale(0)} 
  to {-webkit-transform:scale(1)}
}

@keyframes zoom {
  from {transform:scale(0)} 
  to {transform:scale(1)}
}

/* The Close Button */
.close {
  position: left;
  top: 15px;
  right: 0px;
  color: green;
  font-size: 80px;
  font-weight: bold;
  transition: 0.3s;
}

.close:hover,
.close:focus {
  color: red;
  text-decoration: none;
  cursor: pointer;
}

/* 100% Image Width on Smaller Screens */
@media only screen and (max-width: 700px){
  .modal-content {
    width: 100%;
  }
}

</style>
<!--<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css"> -->
<link href="vehicle.css" rel="stylesheet" id="vehicle-css">
 <link rel="stylesheet" href="/menucss/imagename.css" type='text/css' />

<!--<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>-->
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Vehicle Checks - "));
</script>

<link href="css/radio.css" rel="stylesheet" id="radio-css">
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    <body style='background-color:lightgrey'>

<!--<div class="bg-img"> -->
<p>

<a href="/papa/call_papa_menu.php"><button class="btn" style="background: blue; color: white;" >Menu</button></a>

        		<?php if ($update == true): ?>
<a href="/papa/php_pages/checklist.php?edit=<?php echo $ID; ?>" ><button class="btn" style="background: lightgreen; color:green;" >View Form</button></a></br>
		<?php else: ?>
		<?php endif ?>
  <form method = "post" action="/checklists/c_listserver.php" enctype="multipart/form-data">

<img title="<?php echo $model . ' Checklist'; ?>" src="<?php echo "images/" . $portrait; ?>" style="width:200px;height:150px" />
   <font face="Arial, sans-serif"><font size="4" style="font-size: 10pt">
     <h4><?php echo $make . " " . $model . " " . $reg_no?></br>Check by: <?php echo $cfname . " " . $clname . " on " . date("d-m-Y")?></h4>

		<?php if ($update == true): ?>

   <font face="Arial, sans-serif"><font size="4" color="blue" style="font-size: 12pt">
<label for="mileage"><b>Current Mileage: </b><i><?php echo $mileage; ?><i>km's</label>
</font>

	<div class="input-group">
   <font face="Arial, sans-serif"><font size="4" style="font-size: 10pt">

   <font face="Arial, sans-serif"><font size="4" color="blue" style="font-size: 12pt">
     <h4><b><i>Before Entry</b></i></h4>
     </font>
<div class="radio-item11">
    <input type="radio" id="suspensiona" name="suspension" value="1" <?php echo ($suspension=='1')?'checked':'' ?>>
    <label for="suspensiona"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="suspensionb" name="suspension" value="2" <?php echo ($suspension=='2')?'checked':'' ?>>
    <label for="suspensionb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="suspensionc" name="suspension" value="3" <?php echo ($suspension=='3')?'checked':'' ?>>
    <label for="suspensionc">Suspension - Level & Bounce Test</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="tyresa" name="tyres" value="1" <?php echo ($tyres=='1')?'checked':'' ?>>
    <label for="tyresa"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="tyresb" name="tyres" value="2" <?php echo ($tyres=='2')?'checked':'' ?>>
    <label for="tyresb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="tyresc" name="tyres" value="3" <?php echo ($tyres=='3')?'checked':'' ?>>
    <label for="tyresc">Tyres & Rims in good condition</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="treada" name="tread" value="1" <?php echo ($tread=='1')?'checked':'' ?>>
    <label for="treada"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="treadb" name="tread" value="2" <?php echo ($tread=='2')?'checked':'' ?>>
    <label for="treadb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="treadc" name="tread" value="3" <?php echo ($tread=='3')?'checked':'' ?>>
    <label for="treadc">Enough Tread (> 1.5 mm)</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="taxa" name="tax" value="1" <?php echo ($tax=='1')?'checked':'' ?>>
    <label for="taxa"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="taxb" name="tax" value="2" <?php echo ($tax=='2')?'checked':'' ?>>
    <label for="taxb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="taxc" name="tax" value="3" <?php echo ($tax=='3')?'checked':'' ?>>
    <label for="taxc">Tax disc valid & displayed</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="damagea" name="damage" value="1" <?php echo ($damage=='1')?'checked':'' ?>>
    <label for="damagea"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="damageb" name="damage" value="2" <?php echo ($damage=='2')?'checked':'' ?>>
    <label for="damageb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="damagec" name="damage" value="3" <?php echo ($damage=='3')?'checked':'' ?>>
    <label for="damagec">No new scratches or dents</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="screena" name="screen" value="1" <?php echo ($cracks=='1')?'checked':'' ?>>
    <label for="screena"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="screenb" name="screen" value="2" <?php echo ($cracks=='2')?'checked':'' ?>>
    <label for="screenb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="screenc" name="screen" value="3" <?php echo ($cracks=='3')?'checked':'' ?>>
    <label for="screenc">No new windscreen / mirror cracks</label>
</div>
<!--	</div>
		</fieldset>
		
     <fieldset>
	<div class="input-group"> -->
   <font face="Arial, sans-serif"><font size="4" style="font-size: 10pt">

   <font face="Arial, sans-serif"><font size="4" color="blue" style="font-size: 12pt">
     <h4><b><i>Bonnet & Boot</b></i></h4>
     </font>
<div class="radio-item11">
    <input type="radio" id="oila" name="oil" value="1" <?php echo ($oil=='1')?'checked':'' ?>>
    <label for="oila"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="oilb" name="oil" value="2" <?php echo ($oil=='2')?'checked':'' ?>>
    <label for="oilb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="oilc" name="oil" value="3" <?php echo ($oil=='3')?'checked':'' ?>>
    <label for="oilc">Oil Level</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="washera" name="washer" value="1" <?php echo ($washer=='1')?'checked':'' ?>>
    <label for="washera"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="washerb" name="washer" value="2" <?php echo ($washer=='2')?'checked':'' ?>>
    <label for="washerb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="washerc" name="washer" value="3" <?php echo ($washer=='3')?'checked':'' ?>>
    <label for="washerc">Washer fluid</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="sparea" name="spare" value="1" <?php echo ($spare=='1')?'checked':'' ?>>
    <label for="sparea"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="spareb" name="spare" value="2" <?php echo ($spare=='2')?'checked':'' ?>>
    <label for="spareb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="sparec" name="spare" value="3" <?php echo ($spare=='3')?'checked':'' ?>>
    <label for="sparec">Spare tyre & jack present</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="trianglea" name="triangle" value="1" <?php echo ($triangle=='1')?'checked':'' ?>>
    <label for="trianglea"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="triangleb" name="triangle" value="2" <?php echo ($triangle=='2')?'checked':'' ?>>
    <label for="triangleb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="trianglec" name="triangle" value="3" <?php echo ($triangle=='3')?'checked':'' ?>>
    <label for="trianglec">Warning triangle present</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="firstaida" name="firstaid" value="1" <?php echo ($firstaid=='1')?'checked':'' ?>>
    <label for="firstaida"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="firstaidb" name="firstaid" value="2" <?php echo ($firstaid=='2')?'checked':'' ?>>
    <label for="firstaidb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="firstaidc" name="firstaid" value="3" <?php echo ($firstaid=='3')?'checked':'' ?>>
    <label for="firstaidc">First Aid Kit present</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="bagsa" name="bags" value="1" <?php echo ($bags=='1')?'checked':'' ?>>
    <label for="bagsa"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="bagsb" name="bags" value="2" <?php echo ($bags=='2')?'checked':'' ?>>
    <label for="bagsb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="bagsc" name="bags" value="3" <?php echo ($bags=='3')?'checked':'' ?>>
    <label for="bagsc">Shopping bags present</label>
</div>
        		<?php if ($vehicleid == '2'): ?>
 </br>
<div class="radio-item11">
    <input type="radio" id="ropesa" name="ropes" value="1" <?php echo ($ropes=='1')?'checked':'' ?>>
    <label for="ropesa"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="ropesb" name="ropes" value="2" <?php echo ($ropes=='2')?'checked':'' ?>>
    <label for="ropesb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="ropesc" name="ropes" value="3" <?php echo ($ropes=='3')?'checked':'' ?>>
    <label for="ropesc">Tie-down ropes present</label>
</div>
		<?php else: ?>
		<?php endif ?>

<!--	</div>
		</fieldset>
     <fieldset>

	<div class="input-group"> -->
   <font face="Arial, sans-serif"><font size="4" style="font-size: 10pt">

   <font face="Arial, sans-serif"><font size="4" color="blue" style="font-size: 12pt">
     <h4><b><i>On Entry</b></i></h4>
     </font>
<div class="radio-item11">
    <input type="radio" id="cleana" name="clean" value="1" <?php echo ($clean=='1')?'checked':'' ?>>
    <label for="cleana"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="cleanb" name="clean" value="2" <?php echo ($clean=='2')?'checked':'' ?>>
    <label for="cleanb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="cleanc" name="clean" value="3" <?php echo ($clean=='3')?'checked':'' ?>>
    <label for="cleanc">Ensure interior clean & litter-free</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="odoursa" name="odours" value="1" <?php echo ($odours=='1')?'checked':'' ?>>
    <label for="odoursa"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="odoursb" name="odours" value="2" <?php echo ($odours=='2')?'checked':'' ?>>
    <label for="odoursb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="odoursc" name="odours" value="3" <?php echo ($odours=='3')?'checked':'' ?>>
    <label for="odoursc">No unusual or strong odours</label>
</div>
</br>
   &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; 
   <font face="Arial, sans-serif"><font size="4" color="blue" style="font-size: 12pt">
    <label for="fuel"><b><i>Note fuel level</b></i></label>
    <font>
<input type="range" min="1" max="4" step=".5" id="fuel" name="fuel" value="<?php echo $fuel; ?>">
</br>
<div class="radio-item11">
    <input type="radio" id="lightsa" name="lights" value="1" <?php echo ($lights=='1')?'checked':'' ?>>
    <label for="lightsa"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="lightsb" name="lights" value="2" <?php echo ($lights=='2')?'checked':'' ?>>
    <label for="lightsb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="lightsc" name="lights" value="3" <?php echo ($lights=='3')?'checked':'' ?>>
    <label for="lightsc">Check all lights & indicators</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="carda" name="card" value="1" <?php echo ($card=='1')?'checked':'' ?>>
    <label for="carda"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="cardb" name="card" value="2" <?php echo ($card=='2')?'checked':'' ?>>
    <label for="cardb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="cardc" name="card" value="3" <?php echo ($card=='3')?'checked':'' ?>>
    <label for="cardc">Buying card present & signed for</label>
</div>
</br>
<div class="radio-item11">
    <input type="radio" id="phonea" name="phone" value="1" <?php echo ($phone=='1')?'checked':'' ?>>
    <label for="phonea"></label>
</div>

<div class="radio-item12">
    <input type="radio" id="phoneb" name="phone" value="2" <?php echo ($phone=='2')?'checked':'' ?>>
    <label for="phoneb"></label>
</div>

<div class="radio-item13">
    <input type="radio" id="phonec" name="phone" value="3" <?php echo ($phone=='3')?'checked':'' ?>>
    <label for="phonec">Phone fully charged</label>
</div>
</br>
   <font face="Arial, sans-serif"><font size="4" color="blue" style="font-size: 12pt">
<b><i>Additional Notes</b></i>
</font>
</br>
  <textarea name="notes" id="notes" rows="2" cols="30" value=""><?php echo $notes; ?></textarea>
<!--	</div>
		</fieldset>
     <fieldset>
	<div class="input-group"> -->
</br>
</p>

<p>
		<div class='photo'>
			<div class='image'><a href="/checklists/save_canvas_image.php?chart=<?php echo $chart; ?>"><img title="Triber" src="/checklists/chartlang.png" alt="Triber" width='125' height='75'></a></div>
			<div class='photo-name'>Mark Chart</div>
			</div>
			</div>
</p>

   <font face="Arial, sans-serif"><font size="4" color="blue" style="font-size: 12pt">
    <label><b><i>Use photo to support chart?</b></i></label></br>
</font>
    <input type="file" name="image" value=""></br></textarea>
<!-- </div>
	</fieldset> -->
		

		<img id="chartImg" src="<?php echo $chart; ?>" alt="<?php echo $vehicle . $c_date; ?>" style="width:100%;max-width:200px">
<!-- Chart Modal -->
<div id="chartModal" class="modal">
  <span class="myclose">&times;</span>
  <img class="mymodal-content" id="img02">
  <div id="mycaption"></div>
</div>
<script>
// Get Image modal
var modal = document.getElementById("chartModal");

// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById("chartImg");
var modalImg = document.getElementById("img02");
var captionText = document.getElementById("mycaption");
img.onclick = function(){
  modal.style.display = "block";
  modalImg.src = this.src;
  captionText.innerHTML = this.alt;
}

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("myclose")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function() { 
  modal.style.display = "none";
}
</script>


		<img id="myImg" src="data:image/jpg;charset=utf8;base64,<?php echo base64_encode($vimage); ?>" alt="<?php echo $vehicle . $c_date; ?>" style="width:100%;max-width:200px">
<!-- Image Modal -->
<div id="myModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="img01">
  <div id="caption"></div>
</div>
<script>
// Get Image modal
var modal = document.getElementById("myModal");

// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById("myImg");
var modalImg = document.getElementById("img01");
var captionText = document.getElementById("caption");
img.onclick = function(){
  modal.style.display = "block";
  modalImg.src = this.src;
  captionText.innerHTML = this.alt;
}

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function() { 
  modal.style.display = "none";
}
</script>
<br>

     		<input type="hidden" name="vehicleid" value="<?php echo $vehicleid; ?>">
     		<input type="hidden" name="chart" value="<?php echo $chart; ?>">
     		<input type="hidden" name="rowid" value="<?php echo $ID; ?>">

			<button class="btn" type="submit" id="update" name="update" style="background: orange; color:blue;" >Update</button>&MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; &MediumSpace; <button class="buttonstep" style="background: grey; color:blue;"href="./triber.php?vehicleid=<?php echo $vehicleid; ?>" target="_self">Reset</button>
		<?php else: ?>
   <font face="Arial, sans-serif"><font size="4" color="blue" style="font-size: 12pt">
<label for="mileage"><b><?php echo "Last Mileage: " . $maxmiles . "</br>Current Mileage:"; ?></b></label>
<input type="number" id="mileage" name="mileage" required step="1" min="<?php echo $maxmiles; ?>" max="999999" value="<?php echo $mileage; ?>">
</font>
<!--	</fieldset> 

     <fieldset> -->
     		<input type="hidden" name="ID" value="<?php echo $ID; ?>">
		<input type="hidden" name="operator" value="<?php echo $operator; ?>">
		<input type="hidden" name="vehicleid" value="<?php echo $vehicleid; ?>">
		<input type="hidden" name="model" value="<?php echo $model; ?>">
				</br>
			<button class="btn" type="submit" id="save" name="save" style="background: blue; color:white;" >Start Check</button>
		<?php endif ?>
 </p>
</div><br/>
   <font face="Arial, sans-serif"><font size="4" style="font-size: 10pt">
   <?php $results = mysqli_query($db, "select
		`ID`,
		(select
			`CFName`
			from
				`Counsellors`
			where
				`Counsellors`.`ID` = `v_checklist`.`Res_ID`) as `check_by`,
		DATE_FORMAT(`c_date`, '%D %M %Y') as `d_date`,
		`c_date`,
		`image` as `image`,
		`uploaded` as `uploaded`
	from
		`v_checklist`
	where
		`v_checklist`.`vehicle` = $vehicleid
	order by `c_date` desc"); ?>

<table border="1" width="370">
	<thead>
		<tr>
			<th width="130">Date</th>
			<th width = "90">Driver</th>
			<th width = "50">Image</th>
			<th width = "100"colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td width = "130"><?php echo $row['d_date']; ?></td>
			<td width = "90"><?php echo $row['check_by']; ?></td>
			<td width = "50"><img title="Image - <?php echo $row['uploaded'];?>" src="data:image/jpg;charset=utf8;base64,<?php echo base64_encode($row['image']); ?>" style="width:25px;height:25px" /></td> 
			<td width = "50">
				<a href="triber.php?edit=<?php echo $row['ID']; ?>" class="editbtn" >Edit</a>
			</td>
			<td width = "50">
				<a href="c_listserver.php?del=<?php echo $row['ID']; ?>&vehicleid=<?php echo $vehicleid; ?>" class="delbtn" onclick="return confirm('This will delete the Check permanenty. Are you sure?');">Delete</a>
			</td> 
		</tr>
	<?php } ?>
</table>
</font>
</body>
