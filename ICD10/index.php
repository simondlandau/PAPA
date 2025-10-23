<?php 
	session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
//	include('mysqli_connect.php');
?>
<?php 
include('../papa/mysqli_connect.php');

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 10"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];

?>
<!DOCTYPE html>
<html>
<head>
<style>
body, html {
  height: 100%;
  color: <?php echo $bgtext ?>;
  background-color: transparent;
  
 /*     padding: 5px; */
}
  
}

* {
  box-sizing: border-box;
}

.bg-img {
  /* The image used */
  background-image: url("<?php echo "../papa/login/uploads/" . $image ?>");
  background-repeat: no-repeat;
  background-attachment: fixed;
  /*background: rgba(0, 151, 19, 0.3);*/

  /* Control the height of the image */
  min-height: 640px;

  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
}

/* Add styles to the form container */
.container {
  position: absolute;
  right: 0;
  margin: 20px;
  max-width: 300px;
  padding: 16px;
  background-color: grey;
}

.input-group
  #Transgression {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Transgression:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Modification {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Modification:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Attitude {
    background-color:transparent;
    color:black;
    border: black;
    outline:1;
    width:150px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Attitude:focus {
    background-color:lightgrey;
    width:250px;
    height:40px;
    font-size:12px;
}
  #Date_Iss {
    background-color:lightgrey;
    color:blue;
    }
    #Date_Iss:focus {
        background-color:lightblue;
        color:blue;
}

  #Due_Date {
    background-color:lightgrey;
    color:blue;
    border: black;
    outline:2;
    width:80px;
    height:20px;
    font-size:14px;
    transition:height .5s;
    -webkit-transition:height .5s;
    }
  #Date_Mod {
    background-color:lightgrey;
    color:blue;
    border: black;
    outline:2;
    width:80px;
    height:20px;
    font-size:14px;
    transition:height .5s;
    -webkit-transition:height .5s;
    }
.input-group input
{ background-color: transparent;}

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
.buttoncater {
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

.buttoncater:hover {
  background-color: yellow;
  color: black;
} 

.buttondepart {
  background-color: olive;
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

.buttondepart:hover {
  background-color: lightgreen;
  color: darkgreen;;
} 

.btn {
  background-color: grey;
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
  background-color: cyan;
 color: grey;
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
}(" - ICD10 Codes (2018) - "));
</script>
	<script src="js/jquery.min.js"></script>
<script>
		$(function() {
		$("#Country").change(function() {
			  $("#Region").load("getarea.php?country=" + $("#Country").val());
			});

		$("#Region").change(function() {
			  $("#Town").load("gettown.php?region=" + $("#Region").val());
			});
});
	</script>

<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
    </head>
    <body>
<div class="bg-img">
<p>
    <h1>ICD 10 Codes - Welcome </h1><a class="buttonstep" href="/papa/call_papa_menu.php" target="_self">Back to Menu</a><a class="buttondepart" href="modify.php" target="_self">Image & Text</a>
<?php 
$results = mysqli_query($db, "    SELECT 
        `a`.`desc` AS `desc`,
        `a`.`code` AS `code`,
        `a`.`id` AS `id`,
        `a`.`cat_ref` AS `cat_ref`,
        `a`.`active` AS `active`,
        LEFT(`a`.`cat_ref`,
            (LOCATE('-', `a`.`cat_ref`) - 1)) AS `sub`
    FROM
        `ICD10_diseases` `a`
    WHERE
        ((LEFT(`a`.`cat_ref`,
            (LOCATE('-', `a`.`cat_ref`) - 1)) = (SELECT 
                `mlt`.`ICD_Cat`
            FROM
                `Med_Log_Times` `mlt`
            WHERE
                (`mlt`.`ID` = 1)))
            OR ((SELECT 
                `mlt`.`ICD_Cat`
            FROM
                `Med_Log_Times` `mlt`
            WHERE
                (`mlt`.`ID` = 1)) IS NULL))"); ?>

<table>
	<thead>
		<tr>
			<th>Code</th>
			<th>ID</th>
			<th>Category</th>
			<th>Sub-Category</th>
			<th>Descrption</th>
<!--			<th>Active</th> -->
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['code']; ?></td>
			<td><?php echo $row['id']; ?></td>
			<td><?php echo $row['sub']; ?></td>
			<td><?php echo $row['cat_ref']; ?></td>
			<td><?php echo $row['desc']; ?></td>
<!--			<td><?php echo $row['active']; ?></td> -->
		</tr>
	<?php } ?>
</table>

</container>
  
  </div>
 </body>

