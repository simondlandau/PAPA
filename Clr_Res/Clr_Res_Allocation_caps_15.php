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
$sql="SELECT Image_ID, Image_Name, Image_Type, enquiry_form_ID from Image_BLOBS where enquiry_form_ID = $operator"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
	}

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);

		if (count($logby) == 1 ) {
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];
	}

$sql="SELECT Extend from Filter_Case_Management where ROW = 1"; 
		$logby = mysqli_query($db,$sql);

		if (count($logby) == 1 ) {
			$n = mysqli_fetch_array($logby);
			$week = $n['Extend'];
	}

?>
<?php
  include("../papa/conn.php");

$sqlIncomplete    = "select Res_ID, FirstName, LastName,
(select
	CFName
from
	Counsellors
where
	Case_Management_Select.Clr_ID = Counsellors.ID) as Clr
from
	Case_Management_Select
order by 
FirstName, LastName;";
  $result = mysqli_query($conn, $sqlIncomplete);
  // Fetch all Resident list items
  $incomleteItems   = mysqli_fetch_all($result,MYSQLI_ASSOC);
  //Get Clr 2 items
  $sqlClr2 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Case_Management_Select.Clr_ID) as Clr
from
	Case_Management_Select
where
	Case_Management_Select.Clr_ID = 2
order by FirstName, LastName;";
  $Clr2Result    = mysqli_query($conn, $sqlClr2);
  //Fetch all Clr 2 items
  $Clr2Items  = mysqli_fetch_all($Clr2Result, MYSQLI_ASSOC);

  //Get Clr 5 items
  $sqlClr5 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Case_Management_Select.Clr_ID) as Clr
from
	Case_Management_Select
where
	Case_Management_Select.Clr_ID = 5
order by FirstName, LastName;";
  $Clr5Result    = mysqli_query($conn, $sqlClr5);
  //Fetch all Clr 5 items
  $Clr5Items  = mysqli_fetch_all($Clr5Result, MYSQLI_ASSOC);

  //Get Clr 12 items
  $sqlClr12 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Case_Management_Select.Clr_ID) as Clr
from
	Case_Management_Select
where
	Case_Management_Select.Clr_ID = 12
order by FirstName, LastName;";
  $Clr12Result    = mysqli_query($conn, $sqlClr12);
  //Fetch all Clr 12 items
  $Clr12Items  = mysqli_fetch_all($Clr12Result, MYSQLI_ASSOC);

  //Get Clr 10 items
  $sqlClr10 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Case_Management_Select.Clr_ID) as Clr
from
	Case_Management_Select
where
	Case_Management_Select.Clr_ID = 10
order by FirstName, LastName;";
  $Clr10Result    = mysqli_query($conn, $sqlClr10);
  //Fetch all Clr 10 items
  $Clr10Items  = mysqli_fetch_all($Clr10Result, MYSQLI_ASSOC);

  //Get Clr 4 items
  $sqlClr4 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Case_Management_Select.Clr_ID) as Clr
from
	Case_Management_Select
where
	Case_Management_Select.Clr_ID = 4
order by FirstName, LastName;";
  $Clr4Result    = mysqli_query($conn, $sqlClr4);
  //Fetch all Clr 4 items
  $Clr4Items  = mysqli_fetch_all($Clr4Result, MYSQLI_ASSOC);

  //Get Clr 15 items
  $sqlClr15 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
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
    Residents.Clr_ID = 15)
    and
    (Residents.Status = 3
    or
    Status = 28
    or
    Status = 29
    or
    Residents.Status = 4
    or
    Residents.Status = 34))
 order by FirstName, LastName";
  $Clr15Result    = mysqli_query($conn, $sqlClr15);
//  Fetch all Clr 3 items
  $Clr15Items  = mysqli_fetch_all($Clr15Result, MYSQLI_ASSOC);

  //Get Clr 96 items
  $sqlClr96 = "select concat(FirstName, ' ' , LEFT(LastName, 1), '.') as ResName,
	(select
		CFName
	from
		Counsellors
	where
		Counsellors.ID = Case_Management_Select.Clr_ID) as Clr
from
	Case_Management_Select
where
	Case_Management_Select.Clr_ID = 96
order by FirstName, LastName;";
  $Clr96Result    = mysqli_query($conn, $sqlClr96);
  //Fetch all Clr 96 items
  $Clr96Items  = mysqli_fetch_all($Clr96Result, MYSQLI_ASSOC);

  //Free result set
  mysqli_free_result($Clr96Result);
  mysqli_free_result($Clr15Result);
  mysqli_free_result($Clr4Result);
  mysqli_free_result($Clr10Result);
  mysqli_free_result($Clr12Result);
  mysqli_free_result($Clr5Result);
  mysqli_free_result($Clr2Result);
  mysqli_free_result($result);
  
  mysqli_close($conn); 
 
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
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
  #Clr2 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: #E84A5F;
    color: lightblue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #Clr5 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: lightblue;
    color: blue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #Clr12 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: #BC85A3;
    color: blue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #Clr7 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: #99B898;
    color: blue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #Clr10 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: yellow;
    color: blue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #Clr4 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: #2F9599;
    color: lightblue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     }
  #Clr15 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: #F8B195;
    color: blue;
    float:   left; 
    margin:  10px;
    cursor:  pointer ;
     } 
  #Clr96 { 
    width:   120px; 
    height:  25px; 
    padding: .1em; 
    background-color: darkgrey;
    color: blue;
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
  float: right;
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

.buttonnew {
  float: right;
  background-color: salmon;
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

.buttonnew:hover {
  background-color: orange;
  color: lightblue;
}

.button {
  float: right;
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
.buttonstep {
  background-color: lightblue;
  border: none;
  color: grey;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.buttonstep:hover {
  background-color: blue;
 color: white;
}

.buttonhead {
  background-color: lightgreen;
  border: none;
  color: grey;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.buttonhead:hover {
  background-color: grey;
 color: lightgreen;
}

.buttonmenu {
  background-color: #C1F0D8;
  border: none;
  color: #0A522D;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.buttonmenu:hover {
  background-color: #0A522D;
 color: #C1F0D8;
}

.btn {
  background-color: cyan;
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


.btn:hover {
  background-color: blue;
 color: cyan;
}
.delbtn {
  background-color: orange;
  border: none;
  color: white;
  padding: 1px 2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.delbtn:hover {
  background-color: red;
 color: grey;
}
.editbtn {
  background-color: lightgreen;
  border: none;
  color: grey;
  padding: 1px 2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}


.editbtn:hover {
  background-color: green;
 color: white;
}

  </style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Counsellor to Resident Allocation  - "));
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
  <p>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. </br>Welcome to Counsellor Allocations<img src="images/clr_res.gif" style="width:5%;"></p></div>
<?php
include('caseweek.php');
?>
<div style='text-align: center; background: lightgrey;  
        padding: 00px; font-family: Carlito; font-size: 15px; color: blue'><INPUT TYPE="button" onClick="history.go(0)" VALUE="Refresh"><br>
<a class="buttonnew" href="/Stepwork/call_Stepwork.php" target="_newtab">Open Stepwork in New Page</a>
<a class="buttonstep" href="/Clr_Res/case_adjust/index.php" target="_self">File & Amend Previous Clr.</a>
<a class="btn" href="/Clr_Res/case_adjust/listall.php" target="_self">List Previous Clrs.</a>
<a class="buttonhead" href="/papa/Clr_Res_sheet.php" target="_self">View Sheet</a>
<a class="button" href="/papa/call_papa_menu.php" target="_self">Menu</a>
</div>
</div>
  <div class="li_containers">
   
<!--    <h3>Residents							Sick Bay</h3> -->
  <div id="returnable" class="ui-widget-header">

   <?php foreach ($incomleteItems as $key => $item) { ?>
    
      <div class="ui-widget-content listitems" data-itemid=<?php echo $item['Res_ID'] ?> >
      	<div style='text-align: center; background: silver;  
        padding: 0px; font-family: Carlito; font-size: 15px; color: blue'>
      <p><strong><?php echo $item['FirstName'] . " " . $item['LastName'] . " - " ?><a style= 'text-align: center; background: green;  
        padding: 0px; font-family: Carlito; font-size: 13px; color: yellow'><?php echo  $item['Clr'] ?></a></strong></p>
	</div>
   </div>
  
 <?php } ?> 

</div>

<div id="Clr2" class="ui-widget-header">
Didi
  <?php foreach ($Clr2Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: #E84A5F;  
        padding: 0px; font-family: Carlito; font-size: 15px; color: lightblue'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>

<div id="Clr5" class="ui-widget-header">
Mark
  <?php foreach ($Clr5Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: lightblue;  
        padding: 0px; font-family: Carlito; font-size: 15px; color: blue'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>

<div id="Clr12" class="ui-widget-header">
Megan
  <?php foreach ($Clr12Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: #BC85A3;  
        padding: 0px; font-family: Carlito; font-size: 15px; color: lightblue'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>

<div id="Clr10" class="ui-widget-header">
Sergio
  <?php foreach ($Clr10Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: yellow;  
        padding: 0px; font-family: Carlito; font-size: 15px; color: blue'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>

<div id="Clr4" class="ui-widget-header">
Rayhana
  <?php foreach ($Clr4Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: #2F9599;  
        padding: 0px; font-family: Carlito; font-size: 15px; color: lightblue'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>

<div id="Clr15" class="ui-widget-header">
Justus
  <?php foreach ($Clr15Items as $key => $citem) { ?>
      <div class="ui-widget-content returnitems" data-citemid=<?php echo $citem['Res_ID'] ?> >
       	<div style='text-align: center; background: #F8B195;  
        padding: 0px; font-family: Carlito; font-size: 15px; color: blue'>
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
        padding: 0px; font-family: Carlito; font-size: 15px; color: blue'>
     <p><strong><?php echo $citem['ResName'] ?></strong></p>
	</div>
   </div>
 <?php } ?>
</div>


<script src="jquery-1.12.5.js"></script>
<script src="jquery-ui.js"></script>


<script>
 
 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#Clr2" ).droppable({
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
    $( "#Clr12" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_12_status.php",
            data:{'itemid': itemid},
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#Clr10" ).droppable({
       drop: function( event, ui ) {
        
       $(this).addClass( "ui-state-highlight" );
       var itemid = ui.draggable.attr('data-itemid')
          
        $.ajax({
         
            method: "POST",
            url: "update_10_status.php",
            data:{'itemid': itemid},
         
         }).done(function( data ) {
             var result = $.parseJSON(data);
          });
        }
        
     });
  });

 $( function() {
  
    $( ".listitems" ).draggable();
    $( "#Clr4" ).droppable({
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
    $( "#Clr15" ).droppable({
       drop: function( event, ui ) {
        
/      $(this).addClass( "ui-state-highlight" );
/      var itemid = ui.draggable.attr('data-itemid')
          
       $.ajax({
         
           method: "POST",
           url: "update_15_status.php",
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
