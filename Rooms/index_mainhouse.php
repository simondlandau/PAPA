<?php 
	session_start();
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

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
	Residents.Res_ID = Rooms.Res_ID) = 39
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
	Residents.Res_ID = Rooms.Res_ID) = 66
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
	Residents.Res_ID = Rooms.Res_ID) = 65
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
	Residents.Res_ID = Rooms.Res_ID) = 67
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
	Residents.Res_ID = Rooms.Res_ID) = 32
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
	Residents.Res_ID = Rooms.Res_ID) = 33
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
	Residents.Res_ID = Rooms.Res_ID) = 34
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
	Residents.Res_ID = Rooms.Res_ID) = 35
order by FirstName, LastName;";
  $BedeightResult    = mysqli_query($conn, $sqlBedeight);
  //Fetch all Bed 8 items
  $BedeightItems  = mysqli_fetch_all($BedeightResult, MYSQLI_ASSOC);

  //Get Bed 9 items
  $sqlBednine = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 37
order by FirstName, LastName;";
  $BednineResult    = mysqli_query($conn, $sqlBednine);
  //Fetch all Bed 9 items
  $BednineItems  = mysqli_fetch_all($BednineResult, MYSQLI_ASSOC);

  //Get Bed 10 items
  $sqlBedten = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 38
order by FirstName, LastName;";
  $BedtenResult    = mysqli_query($conn, $sqlBedten);
  //Fetch all Bed 10 items
  $BedtenItems  = mysqli_fetch_all($BedtenResult, MYSQLI_ASSOC);

  //Get Bed 11 items
  $sqlBedeleven = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 4
order by FirstName, LastName;";
  $BedelevenResult    = mysqli_query($conn, $sqlBedeleven);
  //Fetch all Bed 11 items
  $BedelevenItems  = mysqli_fetch_all($BedelevenResult, MYSQLI_ASSOC);

  //Get Bed 12 items
  $sqlBedtwelve = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 5
order by FirstName, LastName;";
  $BedtwelveResult    = mysqli_query($conn, $sqlBedtwelve);
  //Fetch all Bed 12 items
  $BedtwelveItems  = mysqli_fetch_all($BedtwelveResult, MYSQLI_ASSOC);

  //Get Bed 13 items
  $sqlBedthirteen = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 6
order by FirstName, LastName;";
  $BedthirteenResult    = mysqli_query($conn, $sqlBedthirteen);
  //Fetch all Bed 13 items
  $BedthirteenItems  = mysqli_fetch_all($BedthirteenResult, MYSQLI_ASSOC);

  //Get Bed 14 items
  $sqlBedfourteen = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 7
order by FirstName, LastName;";
  $BedfourteenResult    = mysqli_query($conn, $sqlBedfourteen);
  //Fetch all Bed 14 items
  $BedfourteenItems  = mysqli_fetch_all($BedfourteenResult, MYSQLI_ASSOC);

  //Get Bed 15 items
  $sqlBedfifteen = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 40
order by FirstName, LastName;";
  $BedfifteenResult    = mysqli_query($conn, $sqlBedfifteen);
  //Fetch all Bed 15 items
  $BedfifteenItems  = mysqli_fetch_all($BedfifteenResult, MYSQLI_ASSOC);

  //Get Bed 16 items
  $sqlBedsixteen = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 41
order by FirstName, LastName;";
  $BedsixteenResult    = mysqli_query($conn, $sqlBedsixteen);
  //Fetch all Bed 16 items
  $BedsixteenItems  = mysqli_fetch_all($BedsixteenResult, MYSQLI_ASSOC);

  //Get Bed 17 items
  $sqlBedseventeen = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 42
order by FirstName, LastName;";
  $BedseventeenResult    = mysqli_query($conn, $sqlBedseventeen);
  //Fetch all Bed 17 items
  $BedseventeenItems  = mysqli_fetch_all($BedseventeenResult, MYSQLI_ASSOC);

   //Free result set
  mysqli_free_result($BedseventeenResult);
  mysqli_free_result($BedsixteenResult);
  mysqli_free_result($BedfifteenResult);
  mysqli_free_result($BedfourteenResult);
  mysqli_free_result($BedthirteenResult);
  mysqli_free_result($BedtwelveResult);
  mysqli_free_result($BedelevenResult);
  mysqli_free_result($BedtenResult);
  mysqli_free_result($BednineResult);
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
  <title>Room Changes</title>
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
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed2 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed3 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed4 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed5 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed6 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed7 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed8 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed9 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed10 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: blue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed11 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: blue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed12 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: salmon;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed13 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: salmon;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed14 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: green;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed15 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: green;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed16 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: brown;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed17 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: brown;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed18 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: blue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed19 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: blue;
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
}(" - Main House Beds - "));
</script>
	<script src="../enquiry/js/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>

<body>
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<div style='text-align: center; background: silver;  
        padding: 0px; font-size: 22px; color: blue'> 
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
<p>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. </br>Welcome to Main House<img src="images/mainhouse.gif" style="width:7%;"> (17 Beds)</p></div></div>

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
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 1</a>
  <?php foreach ($BedoneItems as $key => $c39item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c39item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c39item['FirstName'] . " " . $c39item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed2" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 2</a>
  <?php foreach ($BedtwoItems as $key => $c66item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c66item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c66item['FirstName'] . " " . $c66item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed3" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 3</a>
  <?php foreach ($BedthreeItems as $key => $c65item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c65item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c65item['FirstName'] . " " . $c65item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed4" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 4</a>
  <?php foreach ($BedfourItems as $key => $c67item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c67item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c67item['FirstName'] . " " . $c67item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed5" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 5</a>
  <?php foreach ($BedfiveItems as $key => $c32item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c32item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c32item['FirstName'] . " " . $c32item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed6" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 6</a>
  <?php foreach ($BedsixItems as $key => $c33item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c33item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c33item['FirstName'] . " " . $c33item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed7" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 7</a>
  <?php foreach ($BedsevenItems as $key => $c34item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c34item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c34item['FirstName'] . " " . $c34item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed8" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 8</a>
  <?php foreach ($BedeightItems as $key => $c35item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c35item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c35item['FirstName'] . " " . $c35item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed9" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 9</a>
  <?php foreach ($BednineItems as $key => $c37item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c37item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c37item['FirstName'] . " " . $c37item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed10" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 1</a>
  <?php foreach ($BedtenItems as $key => $c38item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c38item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: blue;
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c38item['FirstName'] . " " . $c38item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed11" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 2</a>
  <?php foreach ($BedelevenItems as $key => $c4item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c4item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: blue;
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c4item['FirstName'] . " " . $c4item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed12" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 1</a>
  <?php foreach ($BedtwelveItems as $key => $c5item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c5item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: salmon;
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c5item['FirstName'] . " " . $c5item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed13" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 2</a>
  <?php foreach ($BedthirteenItems as $key => $c6item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c6item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: salmon;
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c6item['FirstName'] . " " . $c6item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed14" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 1</a>
  <?php foreach ($BedfourteenItems as $key => $c7item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c7item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: green;
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c7item['FirstName'] . " " . $c7item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed15" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 2</a>
  <?php foreach ($BedfifteenItems as $key => $c40item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c40item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: green;
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c40item['FirstName'] . " " . $c40item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed16" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 1</a>
  <?php foreach ($BedsixteenItems as $key => $c41item) { ?>

      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c41item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: brown;
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c41item['FirstName'] . " " . $c41item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed17" class="ui-widget-header">
<a style='text-align: center; 
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>Bed 2</a>
  <?php foreach ($BedseventeenItems as $key => $c42item) { ?>

      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c42item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: brown;
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $c42item['FirstName'] . " " . $c42item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>


<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: coral'><br>Gen. Pop.</a><br><br><br>
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: coral'>Gen. Pop.</a><br><br><br>
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: coral'>Gen. Pop.</a><br><br><br>
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: blue'>Room One</a><br><br><br>
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: salmon'>Room Two<br><br><br></a>
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: green'>Room Three</a><br><br><br>
<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 12px; color: brown'>Isolation</a><br><br><br><br>

<INPUT TYPE="button" onClick="history.go(0)" VALUE="Refresh"></br>
<a class="buttonhome" href="index_hotel.php" target="_self">Hotel Cali.</a>
<a class="buttonhome" href="index_matchbox.php" target="_self">Matchbox</a>
<a class="buttonhome" href="index_palace.php" target="_self">Palace</a>
<a class="buttonhome" href="index_mini.php" target="_self">Mini Palace</a>
<a class="buttoncoral" href="index_halfway.php" target="_self">Halfway House</a>
<a class="buttonmove" href="index_move_halfway.php" target="_self">Move Facility</a><br>
<a class="buttonstep" href="/papa//call_papa_menu.php" target="_self">Menu</a>
<a class="buttonhc" href="/papa/php_pages/MH_Beds.php" target="_self">View Beds</a>
<!--<script src="https://code.jquery.com/jquery-1.12.4.js"></script> -->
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
            url: "update_39_status.php",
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
            url: "update_66_status.php",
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
            url: "update_65_status.php",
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
            url: "update_67_status.php",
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
            url: "update_32_status.php",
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
            url: "update_33_status.php",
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
            url: "update_34_status.php",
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
            url: "update_35_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed9" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_37_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed10" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_38_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed11" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_4_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed12" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_5_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed13" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_6_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed14" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_7_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed15" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_40_status.php",
            data:{'itemid': itemid},
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed16" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_41_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed17" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_42_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed18" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_46_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed19" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_8_status.php",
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
