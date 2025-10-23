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
    Status = 16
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
		Enquiry.Resident_Number = Residents.Res_ID) = 'Female'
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
	Residents.Res_ID = Rooms.Res_ID) = 56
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
	Residents.Res_ID = Rooms.Res_ID) = 57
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
	Residents.Res_ID = Rooms.Res_ID) = 58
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
	Residents.Res_ID = Rooms.Res_ID) = 59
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
	Residents.Res_ID = Rooms.Res_ID) = 61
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
	Residents.Res_ID = Rooms.Res_ID) = 62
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
	Residents.Res_ID = Rooms.Res_ID) = 63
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
	Residents.Res_ID = Rooms.Res_ID) = 64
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
	Residents.Res_ID = Rooms.Res_ID) = 55
order by FirstName, LastName;";
  $BedseventeenResult    = mysqli_query($conn, $sqlBedseventeen);
  //Fetch all Bed 17 items
  $BedseventeenItems  = mysqli_fetch_all($BedseventeenResult, MYSQLI_ASSOC);

  //Get Bed 18 items
  $sqlBedeighteen = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 68
order by FirstName, LastName;";
  $BedeighteenResult    = mysqli_query($conn, $sqlBedeighteen);
  //Fetch all Bed 18 items
  $BedeighteenItems  = mysqli_fetch_all($BedeighteenResult, MYSQLI_ASSOC);

  //Get Bed 19 items
  $sqlBednineteen = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 69
order by FirstName, LastName;";
  $BednineteenResult    = mysqli_query($conn, $sqlBednineteen);
  //Fetch all Bed 19 items
  $BednineteenItems  = mysqli_fetch_all($BednineteenResult, MYSQLI_ASSOC);

  //Get Bed 20 items
  $sqlBedtwenty = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 341
order by FirstName, LastName;";
  $BedtwentyResult    = mysqli_query($conn, $sqlBedtwenty);
  //Fetch all Bed 20 items
  $BedtwentyItems  = mysqli_fetch_all($BedtwentyResult, MYSQLI_ASSOC);

  //Get Bed 21 items
  $sqlBedtwentyone = "select Res_ID, FirstName, LastName, Status,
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
	Residents.Res_ID = Rooms.Res_ID) = 9
order by FirstName, LastName;";
  $BedtwentyoneResult    = mysqli_query($conn, $sqlBedtwentyone);
  //Fetch all Bed 21 items
  $BedtwentyoneItems  = mysqli_fetch_all($BedtwentyoneResult, MYSQLI_ASSOC);

  //Free result set
  mysqli_free_result($BedtwentyoneResult);
  mysqli_free_result($BedtwentyResult);
  mysqli_free_result($BednineteenResult);
  mysqli_free_result($BedeighteenResult);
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
    background-color: lightblue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed4 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: lightblue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed5 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: cyan;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed6 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: cyan;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed7 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: lightgreen;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed8 { 
    width:   250px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: lightgreen;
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
  
</head>
<body>
<div style='text-align: center; background: silver;  
        padding: 0px; font-size: 32px; color: blue'> 
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Lower Terrace<img src="images/Lower_Terrace.gif" style="width:5%;"></p></div></div>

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
  
  <?php foreach ($BedeightItems as $key => $c54item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c54item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: lightgreen;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c54item['FirstName'] . " " . $c54item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed21" class="ui-widget-header">
  
  <?php foreach ($BedtwentyoneItems as $key => $c9item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c9item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: lightgreen;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c9item['FirstName'] . " " . $c9item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="spacer" class="ui-widget-header">
  
  <?php foreach ($spacer as $key => $c9item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo "" ?> >
 
       	<div style='text-align: center; background: lightgreen;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo "". " " . "" ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed9" class="ui-widget-header">
  
  <?php foreach ($BednineItems as $key => $c56item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c56item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: grey;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c56item['FirstName'] . " " . $c56item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed10" class="ui-widget-header">
  
  <?php foreach ($BedtenItems as $key => $c57item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c57item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: grey;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c57item['FirstName'] . " " . $c57item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed11" class="ui-widget-header">
  
  <?php foreach ($BedelevenItems as $key => $c58item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c58item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: silver;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c58item['FirstName'] . " " . $c58item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed12" class="ui-widget-header">
  
  <?php foreach ($BedtwelveItems as $key => $c59item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c59item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: silver;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c59item['FirstName'] . " " . $c59item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed13" class="ui-widget-header">
  
  <?php foreach ($BedthirteenItems as $key => $c61item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c61item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: yellow;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c61item['FirstName'] . " " . $c61item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed14" class="ui-widget-header">
  
  <?php foreach ($BedfourteenItems as $key => $c62item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c62item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: yellow;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c62item['FirstName'] . " " . $c62item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed15" class="ui-widget-header">
  
  <?php foreach ($BedfifteenItems as $key => $c63item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c63item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: #026E83;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c63item['FirstName'] . " " . $c63item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed16" class="ui-widget-header">
  
  <?php foreach ($BedsixteenItems as $key => $c64item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c64item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: #026E83;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c64item['FirstName'] . " " . $c64item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed17" class="ui-widget-header">
  
  <?php foreach ($BedseventeenItems as $key => $c55item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c55item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: green;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c55item['FirstName'] . " " . $c55item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed18" class="ui-widget-header">
  
  <?php foreach ($BedeighteenItems as $key => $c68item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c68item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: green;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c68item['FirstName'] . " " . $c68item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed19" class="ui-widget-header">
  
  <?php foreach ($BednineteenItems as $key => $c69item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c69item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: purple;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c69item['FirstName'] . " " . $c69item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed20" class="ui-widget-header">
  
  <?php foreach ($BedtwentyItems as $key => $c341item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c341item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: purple;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c341item['FirstName'] . " " . $c341item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: blue'><br>Room One<br><br><br>Room Two<br><br><br><br>Room Three<br><br><br><br>Room Four<br><br><br><br><br><br>Room Five<br><br><br>Room Six<br><br><br><br>Room Seven<br><br><br>Room Eight<br><br><br>Room Nine<br><br><br>Room Ten<br><br>
<INPUT TYPE="button" onClick="history.go(0)" VALUE="Refresh"></br>
<a class="buttonhome" href="index_sbay_1.php" target="_self">Sick Bay</a>
<!--<a class="buttonhc" href="index_sbay_2.php" target="_self">Sick Bay 2</a>
<a class="buttoncase" href="index_sbay_3.php" target="_self">Sick Bay Three</a></p> 
<a class="buttonmeal" href="index_chapel.php" target="_self">Chapel</a> -->
<a class="button" href="index_mainhouse.php" target="_self">Main House</a>
<a class="buttoncoral" href="index_halfway.php" target="_self">Halfway House</a>
<a class="buttonmove" href="index_move_halfway.php" target="_self">Move Facility</a>
<a class="buttonstep" href="../call_Jasper_menu.php" target="_self">Menu</a>
<script src="jquery-1.12.5.js"></script>
<script src="jquery-ui.js"></script>
script>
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
  
    $( ".listitems" ).draggable();
    $( "#bed21" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_9_status.php",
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
            url: "update_56_status.php",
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
            url: "update_57_status.php",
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
            url: "update_58_status.php",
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
            url: "update_59_status.php",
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
            url: "update_61_status.php",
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
            url: "update_62_status.php",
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
            url: "update_63_status.php",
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
            url: "update_64_status.php",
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
            url: "update_55_status.php",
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
            url: "update_68_status.php",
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
            url: "update_69_status.php",
            data:{'itemid': itemid}, 
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#bed20" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_341_status.php",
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
