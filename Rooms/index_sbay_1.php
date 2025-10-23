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
    Status = 29
    or
    Status = 34) 
order by FirstName, LastName;";
  $result           = mysqli_query($conn, $sqlIncomplete);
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
	Residents.Res_ID = Rooms.Res_ID) = 18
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
	Residents.Res_ID = Rooms.Res_ID) = 19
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
	Residents.Res_ID = Rooms.Res_ID) = 21
order by FirstName, LastName;";
  $BedthreeResult    = mysqli_query($conn, $sqlBedthree);
  //Fetch all complted items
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
	Residents.Res_ID = Rooms.Res_ID) = 22
order by FirstName, LastName;";
  $BedfourResult    = mysqli_query($conn, $sqlBedfour);
  //Fetch all complted items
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
	Residents.Res_ID = Rooms.Res_ID) = 1
order by FirstName, LastName;";
  $BedfiveResult    = mysqli_query($conn, $sqlBedfive);
  //Fetch all complted items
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
	Residents.Res_ID = Rooms.Res_ID) = 2
order by FirstName, LastName;";
  $BedsixResult    = mysqli_query($conn, $sqlBedsix);
  //Fetch all complted items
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
	Residents.Res_ID = Rooms.Res_ID) = 3
order by FirstName, LastName;";
  $BedsevenResult    = mysqli_query($conn, $sqlBedseven);
  //Fetch all complted items
  $BedsevenItems  = mysqli_fetch_all($BedsevenResult, MYSQLI_ASSOC);

  //Free result set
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
    width:   600px; 
    height:  15px; 
    padding: .1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed2 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: lightblue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed3 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: lightblue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed4 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: lightblue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed5 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: cyan;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed6 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: cyan;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #bed7 { 
    width:   200px; 
    height:  15px; 
    padding: 0.1em; 
    background-color: cyan;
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
<!--  <p><h2 align="center">Sick Bay</h2></p> -->
<div style='text-align: center; background: silver;  
        padding: 0px; font-size: 32px; color: blue'> 
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Sick Bay<img src="images/meds.gif" style="width:5%;"></p></div></div>

  <div class="li_containers">
   
<!--    <h3>Residents							Sick Bay</h3> -->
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
  
  <?php foreach ($BedoneItems as $key => $citem) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
 
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: yellow'>
     <p><strong><?php echo $citem['FirstName'] . " " . $citem['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed2" class="ui-widget-header">
  
  <?php foreach ($BedtwoItems as $key => $c19item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c19item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: lightblue;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c19item['FirstName'] . " " . $c19item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>
<div id="bed3" class="ui-widget-header">
  
  <?php foreach ($BedthreeItems as $key => $c21item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c21item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: lightblue;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c21item['FirstName'] . " " . $c21item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed4" class="ui-widget-header">
  
  <?php foreach ($BedfourItems as $key => $c22item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c22item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: lightblue;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c22item['FirstName'] . " " . $c22item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed5" class="ui-widget-header">
  
  <?php foreach ($BedfiveItems as $key => $c1item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c1item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: cyan;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c1item['FirstName'] . " " . $c1item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed6" class="ui-widget-header">
  
  <?php foreach ($BedsixItems as $key => $c2item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c2item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: cyan;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c2item['FirstName'] . " " . $c2item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div id="bed7" class="ui-widget-header">
  
  <?php foreach ($BedsevenItems as $key => $c3item) { ?>
  
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $c3item['Res_ID'] ?> >
 
       	<div style='text-align: center; background: cyan;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: coral'>
     <p><strong><?php echo $c3item['FirstName'] . " " . $c3item['LastName'] ?></strong></p>
	</div>
   </div>

 <?php } ?>
</div>

<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: blue'><br>Sick Bay One</p><br><br><br>Sick Bay Two<br><br><br>Sick Bay Three<br><br>
<INPUT TYPE="button" onClick="history.go(0)" VALUE="Refresh"><br>
<!-- <a class="buttonhome" href="index_sbay_2.php" target="_self">Sick Bay Two</a>
<a class="buttonhc" href="index_sbay_3.php" target="_self">Sick Bay Three</a></p>
<a class="buttoncase" href="index_chapel.php" target="_self">Chapel</a> -->
<a class="buttonmeal" href="index_mainhouse.php" target="_self">MainHouse</a>
<a class="button" href="index_LT.php" target="_self">Lower Terrace</a>
<a class="buttoncoral" href="index_halfway.php" target="_self">Halfway House</a>
<a class="buttonmove" href="index_move_halfway.php" target="_self">Move Facility</a><br>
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
            url: "update_18_status.php",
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
            url: "update_19_status.php",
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
            url: "update_21_status.php",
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
            url: "update_22_status.php",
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
            url: "update_1_status.php",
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
            url: "update_2_status.php",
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
            url: "update_3_status.php",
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
