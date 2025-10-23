<?php
  require_once('dbconn.php');
  $sqlIncomplete    = "select Res_ID, FirstName, LastName,
(select
	CFName
from
	Counsellors
where
	Residents.Clr_ID = Counsellors.ID) as Clr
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
order by 
FirstName, LastName;";
  $result           = mysqli_query($conn, $sqlIncomplete);
  // Fetch all Resident list items
  $incomleteItems   = mysqli_fetch_all($result,MYSQLI_ASSOC);
  //Get Clr 100 items
  $sqlClr100 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Residents.Clr_ID) as Clr
from
	Residents
where
	((Residents.D_Date is null
    and
    Residents.Clr_ID = 100)
    and
    (Residents.Status = 3
    or
    Residents.Status = 28
    or
    Residents.Status = 29
    or
    Residents.Status = 34))
order by FirstName, LastName";
  $Clr100Result    = mysqli_query($conn, $sqlClr100);
  //Fetch all Clr 100 items
  $Clr100Items  = mysqli_fetch_all($Clr100Result, MYSQLI_ASSOC);

  //Get Clr 5 items
  $sqlClr5 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Residents.Clr_ID) as Clr
from
	Residents
where
	((Residents.D_Date is null
    and
    Residents.Clr_ID = 5)
    and
    (Residents.Status = 3
    or
    Residents.Status = 4
    or
    Residents.Status = 28
    or
    Residents.Status = 29
    or
    Residents.Status = 34))
order by FirstName, LastName";
  $Clr5Result    = mysqli_query($conn, $sqlClr5);
  //Fetch all Clr 5 items
  $Clr5Items  = mysqli_fetch_all($Clr5Result, MYSQLI_ASSOC);

  //Get Clr 158 items
  $sqlClr158 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Residents.Clr_ID) as Clr
from
	Residents
where
	((Residents.D_Date is null
    and
    Residents.Clr_ID = 158)
    and
    (Residents.Status = 3
    or
    Residents.Status = 28
    or
    Residents.Status = 29
    or
    Residents.Status = 34))
order by FirstName, LastName";
  $Clr158Result    = mysqli_query($conn, $sqlClr158);
  //Fetch all Clr 158 items
  $Clr158Items  = mysqli_fetch_all($Clr158Result, MYSQLI_ASSOC);

  //Get Clr 51 items
  $sqlClr51 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Residents.Clr_ID) as Clr
from
	Residents
where
	((Residents.D_Date is null
    and
    Residents.Clr_ID = 51)
    and
    (Residents.Status = 3
    or
    Residents.Status = 28
    or
    Residents.Status = 29
    or
    Residents.Status = 34))
order by FirstName, LastName";
  $Clr51Result    = mysqli_query($conn, $sqlClr51);
  //Fetch all Clr 51 items
  $Clr51Items  = mysqli_fetch_all($Clr51Result, MYSQLI_ASSOC);

  //Get Clr 8 items
  $sqlClr8 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Residents.Clr_ID) as Clr
from
	Residents
where
	((Residents.D_Date is null
    and
    Residents.Clr_ID = 8)
    and
    (Residents.Status = 3
    or
    Residents.Status = 28
    or
    Residents.Status = 29
    or
    Residents.Status = 34))
order by FirstName, LastName";
  $Clr8Result    = mysqli_query($conn, $sqlClr8);
  //Fetch all Clr 8 items
  $Clr8Items  = mysqli_fetch_all($Clr8Result, MYSQLI_ASSOC);

  //Get Clr 96 items
  $sqlClr96 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Residents.Clr_ID) as Clr
from
	Residents
where
	((Residents.D_Date is null
    and
    Residents.Clr_ID = 96)
    and
    (Residents.Status = 3
    or
    Residents.Status = 28
    or
    Residents.Status = 29
    or
    Residents.Status = 34))
order by FirstName, LastName";
  $Clr96Result    = mysqli_query($conn, $sqlClr96);
  //Fetch all Clr 96 items
  $Clr96Items  = mysqli_fetch_all($Clr96Result, MYSQLI_ASSOC);

  //Free result set
  mysqli_free_result($Clr96Result);
  mysqli_free_result($Clr8Result);
  mysqli_free_result($Clr51Result);
  mysqli_free_result($Clr158Result);
  mysqli_free_result($Clr5Result);
  mysqli_free_result($Clr100Result);
  mysqli_free_result($result);
  
  mysqli_close($conn); 
 
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Counsellor Allocation</title>
 <link rel="stylesheet" href="css/jquery-ui.css">
  <style>
  .li_containers{
       width: 100%;
       float: left;
   }
  .listitems { 
      width: 150px; 
      height: 25px; 
      padding: 0.4em; 
      float: left; 
      margin: 0px 0px 0px 0;
      border: 1px solid blue;
      font-weight: normal;
    }
  .returnitems { 
      width: 100px; 
      height: 25px; 
      padding: 0.4em; 
      float: left; 
      margin: 0px 0px 0px 0;
      border: 1px solid blue;
      font-weight: normal;
    }
  #Clr100 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: coral;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #Clr5 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: olive;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #Clr158 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: lightblue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #Clr51 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: lightgreen;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #Clr8 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: silver;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #Clr96 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: darkgrey;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #returnable { 
    width:   auto; 
    height:  auto; 
    padding: 0.1em; 
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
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

  </style>
  
</head>
<body>
<!--  <p><h2 align="center">Sick Bay</h2></p> -->
<div style='text-align: center; background: silver;  
        padding: 0px; font-size: 32px; color: blue'> 
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Counsellor to Resident Allocation<img src="images/meds.gif" style="width:5%;"></p></div></div>

  <div class="li_containers">
   
<!--    <h3>Residents							Sick Bay</h3> -->
  <div id="returnable" class="ui-widget-header">

   <?php foreach ($incomleteItems as $key => $item) { ?>
    
      <div class="ui-widget-content listitems" data-itemid=<?php echo $item['Res_ID'] ?> >
      	<div style='text-align: center; background: silver;  
        padding: 0px; font-family: Helvetica; font-size: 10px; color: blue'>
      <p><strong><?php echo $item['FirstName'] . " " . $item['LastName'] . " - " ?><a style= 'text-align: center; background: green;  
        padding: 0px; font-family: Helvetica; font-size: 10px; color: yellow'><?php echo  $item['Clr'] ?></a></strong></p>
	</div>
   </div>
  
 <?php } ?> 

</div>

<div id="Clr100" class="ui-widget-header">
Hein
  <?php foreach ($Clr100Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: coral;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: blue'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>

<div id="Clr5" class="ui-widget-header">
Jerome
  <?php foreach ($Clr5Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: olive;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: blue'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>

<div id="Clr158" class="ui-widget-header">
Joelien
  <?php foreach ($Clr158Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: lightblue;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: blue'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>

<div id="Clr51" class="ui-widget-header">
Marie
  <?php foreach ($Clr51Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: lightgreen;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: blue'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>

<div id="Clr8" class="ui-widget-header">
Peter
  <?php foreach ($Clr8Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: silver;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: blue'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>

<div id="Clr96" class="ui-widget-header">
Unassigned
  <?php foreach ($Clr96Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: darkgrey;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: white'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>

<div style='text-align: center; background: lightgrey;  
        padding: 0px; font-family: Helvetica; font-size: 11px; color: blue'><br><!-- Sick Bay One</p><br><br><br>Sick Bay Two<br><br><br>Sick Bay Three<br><br> -->
<INPUT TYPE="button" onClick="history.go(0)" VALUE="Refresh"><br>
<a class="button" href="../call_Jasper_menu.php" target="_self">Menu</a>

<a class="buttonhome" href="https://192.168.0.133/jasperserver/flow.html?_flowId=viewReportFlow&_flowId=viewReportFlow&ParentFolderUri=%2FDOOR%2FRegisters&reportUnit=%2FDOOR%2FRegisters%2FCounsellor_Resident_Allocation_Report&standAlone=true" target="_self">Report Server</a>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
 
 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#Clr100" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_100_status.php",
            data:{'itemid': itemid},
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#Clr5" ).droppable({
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
    $( "#Clr158" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_158_status.php",
            data:{'itemid': itemid},
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#Clr51" ).droppable({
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
    $( "#Clr8" ).droppable({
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
  
    $( ".listitems" ).draggable();
    $( "#Clr96" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_96_status.php",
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
