<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
	include('../papa/database.php');
?>
<?php 
include('../papa/mysqli_connect.php');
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
  background-image: url("<?php echo "/papa/login/uploads/" . $image ?>");
  background-repeat: no-repeat;
  background-attachment: fixed;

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
table {
  border-spacing: 0;
  width: 100%;
  border: 1px solid #ddd;
}

th, td {
  text-align: left;
  padding: 2px;
}

tr:nth-child(even) {
  background-color: blue
}
tr:nth-child(odd) {
  background-color: grey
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
.buttonmenu {
  background-color: #C1F0D8;
  border: none;
  color: #0A522D;
  padding: 1px 2px;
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
  background-color: lightgrey;
  border: none;
  color: blue;
  padding: 1px 2px;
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
.contactbtn {
  background-color: salmon;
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


.contactbtn:hover {
  background-color: grey;
 color: orange;
}
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Activities Indemnity - "));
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
    <h1>Sponsor/Resident List. Welcome  <?php echo " " . $cfname . "."; ?></h1><a class="buttonstep" href="/papa/login/login.php" target="_self">Menu</a>

<a><button class="buttonmenu" onclick="sortTable()">Name</button></a>
<a><button class="btn" onclick="sortTable2()">File Number</button></a>
<a><button class="delbtn" onclick="sortTable3()">Admission</button></a>
<button class="editbtn" onclick="sortTable4()">Sponsor</button></a>
<button class="contactbtn" onclick="sortTable5()">Contact</button></a>

<?php $results = mysqli_query($db, "SELECT 
-- Enquiries File ---
	`ID`, 
	`FirstName`, 
	`LastName`, 
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `ID`) as `ID_Res_ID`,
	date_format((select
		`A_Date`
	from
		`Residents`
	where
		`Residents`.`Enq_ID` = `ID`), '%d/%m/%Y') as `A_Date`,
    (select
		`Cont2_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SName`,
	(select
		`Cont2_EMail`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SEmail`,
    	(select
		`Cont2_MNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SMobile`,
	(select
		`Cont2_LLNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SNumber`,
	(select
		`Cont1_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `Contact`,
	(select
		`Cont1_EMail`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `ContactEmail`,
	(select
		`Cont1_MNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `ContactMobile`,
	(select
		`Cont1_LLNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `ContactOther`
FROM `Enquiry`
order by ID desc;"); ?>

<table id="myTable">
	<thead>
		<tr>
			<th>Name</th>
			<th>File Number & Status</th>
			<th>Admission</th>
			<th>Sponsor</th>
			<th>Email</th>
			<th>Mobile</th>
			<th>Other No.</th>
			<th>Contact</th>
			<th>Email</th>
			<th>Mobile</th>
			<th>Other No.</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
			<td><?php echo $row['AdmName']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td><?php echo $row['A_Date']; ?></td>
			<td><?php echo $row['SName']; ?></td>
			<td><?php echo $row['SEMail']; ?></td>
			<td><?php echo $row['SMobile']; ?></td>
			<td><?php echo $row['SNumber']; ?></td>
			<td><?php echo $row['Contact']; ?></td>
			<td><?php echo $row['ContactEmail']; ?></td>
			<td><?php echo $row['ContacMobile']; ?></td>
			<td><?php echo $row['ContactOther']; ?></td>
		</tr>
	<?php } ?>
</table>


<script>
function sortTable() {
  var table, rows, switching, i, x, y, shouldSwitch;
  table = document.getElementById("myTable");
  switching = true;
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[0];
      y = rows[i + 1].getElementsByTagName("TD")[0];
      //check if the two rows should switch place:
      if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
        //if so, mark as a switch and break the loop:
        shouldSwitch = true;
        break;
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
    }
  }
}
function sortTable2() {
  var table, rows, switching, i, x, y, shouldSwitch;
  table = document.getElementById("myTable");
  switching = true;
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[1];
      y = rows[i + 1].getElementsByTagName("TD")[1];
      //check if the two rows should switch place:
      if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
        //if so, mark as a switch and break the loop:
        shouldSwitch = true;
        break;
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
    }
  }
}
function sortTable3() {
  var table, rows, switching, i, x, y, shouldSwitch;
  table = document.getElementById("myTable");
  switching = true;
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[2];
      y = rows[i + 1].getElementsByTagName("TD")[2];
      //check if the two rows should switch place:
      if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
        //if so, mark as a switch and break the loop:
        shouldSwitch = true;
        break;
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
    }
  }
}
function sortTable4() {
  var table, rows, switching, i, x, y, shouldSwitch;
  table = document.getElementById("myTable");
  switching = true;
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[3];
      y = rows[i + 1].getElementsByTagName("TD")[3];
      //check if the two rows should switch place:
      if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
        //if so, mark as a switch and break the loop:
        shouldSwitch = true;
        break;
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
    }
  }
}
function sortTable5() {
  var table, rows, switching, i, x, y, shouldSwitch;
  table = document.getElementById("myTable");
  switching = true;
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[7];
      y = rows[i + 1].getElementsByTagName("TD")[7];
      //check if the two rows should switch place:
      if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
        //if so, mark as a switch and break the loop:
        shouldSwitch = true;
        break;
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
    }
  }
}
</script>

</body>
</html>

