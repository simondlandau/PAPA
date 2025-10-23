<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
include('/var/www/html/papa/mysqli_connect.php');
$operator=$_SESSION["id"];
$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];

?>
<?php
  require_once('/var/www/html/papa/conn.php');
  $sqlIncomplete    = "select Res_ID, FirstName, LastName,
(case when 
(select
	Rooms_Key
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) is null
then
	'No Room'
else
(select
	Roomname
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) 
    end) as Room
from
	Residents
where
	isnull(D_Date)
    and
    (Status = 3
    or
    Status = 28
    or
    Status = 29
    or
    Status = 34) 
    and
	(select
		Male_Female
	from
		Enquiry
	where
		Enquiry.Resident_Number = Residents.Res_ID) = 'Male'
order by FirstName, LastName;";
  $result = mysqli_query($conn, $sqlIncomplete);
  // Fetch all Resident list items
  $incomleteItems   = mysqli_fetch_all($result,MYSQLI_ASSOC);
  //Get Bed 1 items
  $sqlBedone = "select Res_ID, FirstName, LastName, Status,
(select
	Rooms_Key
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) Room
from
	Residents
where
	isnull(D_Date)
    and
(select
	ID
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) = 47
order by FirstName, LastName;";
  $BedoneResult    = mysqli_query($conn, $sqlBedone);
  //Fetch all Bed 1 items
  $BedoneItems  = mysqli_fetch_all($BedoneResult, MYSQLI_ASSOC);
  //Get Bed 2 items
  $sqlBedtwo = "select Res_ID, FirstName, LastName, Status,
(select
	Rooms_Key
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) Room
from
	Residents
where
	isnull(D_Date)
    and
(select
	ID
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) = 48
order by FirstName, LastName;";
  $BedtwoResult    = mysqli_query($conn, $sqlBedtwo);
  //Fetch all Bed 2 items
  $BedtwoItems  = mysqli_fetch_all($BedtwoResult, MYSQLI_ASSOC);
  //Get Bed 3 items
  $sqlBedthree = "select Res_ID, FirstName, LastName, Status,
(select
	Rooms_Key
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) Room
from
	Residents
where
	isnull(D_Date)
    and
(select
	ID
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) = 49
order by FirstName, LastName;";
  $BedthreeResult    = mysqli_query($conn, $sqlBedthree);
  //Fetch all Bed 3 items
  $BedthreeItems  = mysqli_fetch_all($BedthreeResult, MYSQLI_ASSOC);
  //Get Bed 4 items
  $sqlBedfour = "select Res_ID, FirstName, LastName, Status,
(select
	Rooms_Key
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) Room
from
	Residents
where
	isnull(D_Date)
    and
(select
	ID
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) = 50
order by FirstName, LastName;";
  $BedfourResult    = mysqli_query($conn, $sqlBedfour);
  //Fetch all Bed 4 items
  $BedfourItems  = mysqli_fetch_all($BedfourResult, MYSQLI_ASSOC);

  //Get Bed 5 items
  $sqlBedfive = "select Res_ID, FirstName, LastName, Status,
(select
	Rooms_Key
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) Room
from
	Residents
where
	isnull(D_Date)
    and
(select
	ID
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) = 51
order by FirstName, LastName;";
  $BedfiveResult    = mysqli_query($conn, $sqlBedfive);
  //Fetch all Bed 5 items
  $BedfiveItems  = mysqli_fetch_all($BedfiveResult, MYSQLI_ASSOC);

  //Get Bed 6 items
  $sqlBedsix = "select Res_ID, FirstName, LastName, Status,
(select
	Rooms_Key
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) Room
from
	Residents
where
	isnull(D_Date)
    and
(select
	ID
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) = 52
order by FirstName, LastName;";
  $BedsixResult    = mysqli_query($conn, $sqlBedsix);
  //Fetch all Bed 6 items
  $BedsixItems  = mysqli_fetch_all($BedsixResult, MYSQLI_ASSOC);

  //Get Bed 7 items
  $sqlBedseven = "select Res_ID, FirstName, LastName, Status,
(select
	Rooms_Key
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) Room
from
	Residents
where
	isnull(D_Date)
    and
(select
	ID
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) = 53
order by FirstName, LastName;";
  $BedsevenResult    = mysqli_query($conn, $sqlBedseven);
  //Fetch all Bed 7 items
  $BedsevenItems  = mysqli_fetch_all($BedsevenResult, MYSQLI_ASSOC);

  //Get Bed 8 items
  $sqlBedeight = "select Res_ID, FirstName, LastName, Status,
(select
	Rooms_Key
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) Room
from
	Residents
where
	isnull(D_Date)
    and
(select
	ID
from
	Rooms
where
	Residents.Res_ID = Rooms.Res_ID) = 54
order by FirstName, LastName;";
  $BedeightResult    = mysqli_query($conn, $sqlBedeight);
  //Fetch all Bed 8 items
  $BedeightItems  = mysqli_fetch_all($BedeightResult, MYSQLI_ASSOC);

  //Free result set
  mysqli_free_result($BedeightResult);
  mysqli_free_result($BedsevenResult);
  mysqli_free_result($BedsixResult);
  mysqli_free_result($BedfiveResult);
  mysqli_free_result($BedfourResult);
  mysqli_free_result($BedthreeResult);
  mysqli_free_result($BedtwoResult);
  mysqli_free_result($BedoneResult);
  mysqli_free_result($result);
  
  mysqli_close($conn); 
 
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
  <style>
  .li_containers{
       width: 100%;
       float: left;
   }
  .listitems { 
      width: 150px; 
      height: 35px; 
      padding: 0.4em; 
      float: left; 
      margin: 0px 0px 0px 0;
      border: 1px solid blue;
      font-weight: normal;
    }
  .returnitems { 
      width: 150px; 
      height: 25px; 
      padding: 0.4em; 
      float: left; 
      margin: 0px 0px 0px 0;
      border: 1px solid green;
      font-weight: normal;
    }
  #bed1 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed2 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed3 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: grey;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed4 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: grey;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed5 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: blue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed6 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: blue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed7 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: green;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed8 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: green;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed21 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: lightgreen;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #spacer { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: lightgrey;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed9 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: grey;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed10 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: grey;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed11 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: silver;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed12 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: silver;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed13 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: yellow;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed14 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: yellow;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed15 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: #026E83;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed16 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: #026E83;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed17 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: green;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed18 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: green;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed19 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: purple;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed20 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: purple;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #returnable { 
    width:   600px; 
    height:  450px; 
    padding: 0.1em; 
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
.buttonmove {
  background-color: black;
  border: none;
  color: yellow;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.buttonmove:hover {
  background-color: yellow;
  color: black;
}
.buttoncoral {
  background-color: lightgreen;
  border: none;
  color: black;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttoncoral:hover {
  background-color: #BBD570;
} 

.buttonstep {
  background-color: #07B7F4;
  border: none;
  color: blue;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonstep:hover {
  background-color: #C7CA01;
 color: #07B7F4;
} 
.buttonhome {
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

.buttonhc{
  background-color: orange;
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

.buttonhc:hover{
  background-color: #FAC57C;
  color: #E87F01;
}

.button {
  background-color: #038BFC;
  border: none;
  color: darkblue;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.button:hover {
  background-color: #f1f1f1;
}
.buttonmeal {
  background-color: lightgreen;
  border: none;
  color: black;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonmeal:hover {
  background-color: #BBD570;
} 

.buttoncase {
  background-color: red;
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

.buttoncase:hover {
  background-color: #FACBCE;
  color: red;
}

  </style>
  <script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Palace Beds - "));
</script>
	<script src="/enquiry/js/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<body>
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<div style='text-align: center; background: silver;  
        padding: 0px; font-size: 22px; color: blue'> 
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
 <p>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. </br>Welcome to Palace<img src="images/palace.gif" style="width:7%;"> (8 Beds)</p></div></div>

  <div class="li_containers">
   
  <div id="returnable" class="ui-widget-header">

   <?php foreach ($incomleteItems as $key => $item) { ?>
    
      <div class="ui-widget-content listitems" data-itemid=<?php echo $item['Res_ID'] ?> >
      	<div style='text-align: center; background: silver;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: blue'>
      <p><strong><?php echo $item['FirstName'] . " " . $item['LastName'] . " - " ?><a style= 'text-align: center; background: green;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'><?php echo  $item['Room'] ?></a></strong></p>
	</div>
   </div>
  
 <?php } ?> 
  
</div>

<div id="bed1" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'>Bed 1</a>
  <?php foreach ($BedoneItems as $key => $c47item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c47item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c47item['FirstName'] . " " . $c47item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed2" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'>Bed 2</a>
  <?php foreach ($BedtwoItems as $key => $c48item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c48item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c48item['FirstName'] . " " . $c48item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed3" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'>Bed 3</a>
  <?php foreach ($BedthreeItems as $key => $c49item) { ?>

      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c49item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: lightblue;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c49item['FirstName'] . " " . $c49item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed4" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'>Bed 4</a>
  <?php foreach ($BedfourItems as $key => $c50item) { ?>

      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c50item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: lightblue;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c50item['FirstName'] . " " . $c50item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed5" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'>Bed 5</a>
  <?php foreach ($BedfiveItems as $key => $c51item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c51item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: cyan;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c51item['FirstName'] . " " . $c51item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed6" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'>Bed 6</a>
  <?php foreach ($BedsixItems as $key => $c52item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c52item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: cyan;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c52item['FirstName'] . " " . $c52item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed7" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'>Bed 7</a>
  <?php foreach ($BedsevenItems as $key => $c53item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c53item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: lightgreen;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c53item['FirstName'] . " " . $c53item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed8" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 12px; color: yellow'>Bed 8</a>
  <?php foreach ($BedeightItems as $key => $c54item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c54item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: lightgreen;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c54item['FirstName'] . " " . $c54item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: coral'><br>Beds 1 & 2 </a><br><br><br>
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: grey'>Beds 3 & 4</a><br><br><br>
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: blue'>Beds 5 & 6</a><br><br><br>
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: green'>Beds 7 & 8</a><br><br><br><br>
        
<INPUT TYPE="button" onClick="history.go(0)" VALUE="Refresh"></br>
<a class="buttonhome" href="index_mainhouse.php" target="_self">Main House</a>
<a class="buttonhome" href="index_hotel.php" target="_self">Hotel Cali.</a>
<a class="buttonhome" href="index_matchbox.php" target="_self">Matchbox</a>
<a class="buttonhome" href="index_mini.php" target="_self">Mini Palace</a>
<a class="buttoncoral" href="index_halfway.php" target="_self">Halfway House</a>
<a class="buttonmove" href="index_move_halfway.php" target="_self">Move Facility</a><br>
<a class="buttonstep" href="/papa//call_papa_menu.php" target="_self">Menu</a>
<a class="buttonhc" href="/papa/php_pages/Palace_Beds.php" target="_self">View Beds</a>
<script src="jquery-1.12.5.js"></script>
<script src="jquery-ui.js"></script>
<script>
 
 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed1" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_47_status.php",
            data:{'itemid': itemid},
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed2" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_48_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed3" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_49_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed4" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_50_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed5" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_51_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed6" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_52_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed7" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_53_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed8" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_54_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".returnitems" ).draggable();
    $( "#returnable" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-citemid')
          
        $.ajax({
         
            method: "POST",
            url: "return_item_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });
</script>
</body>
</html>
