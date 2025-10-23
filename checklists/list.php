<!DOCTYPE html>
<html>
<head>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
	<style type="text/css">
		@page { size: 27.94 21.59cm; margin-left: 0.45cm; margin-right: 0.45cm; margin-top: 0.75cm; margin-bottom: 0.75cm }
		p { margin-bottom: 0.25cm; direction: A4; line-height: 75%; text-align: left; orphans: 2; widows: 2; background: transparent }
#footer {
  height: 50px; /* the footer's total height */
}

#footer-content {
    background:#CCB76C;
    padding: 1em 0;
    text-align: center;
    color: blue;
}
.column {
  width:35%;
  background-color:lightgrey;
  height:65px;
  float:left;
  margin:0 10px;
}
.buttonhome {
  float: left;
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

#meta-links {
 width:100%;
 background-color:#75f3a1;
 float:left;   
 height:20px;
}
	</style>
<style>
@media print {
    .pagebreak {
        clear: both;
        page-break-after: always;
    }
}
</style>
<style>
table, th, td {
  border: 1px solid olive;
  padding: 0cm 0cm;
}
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Vehicle Check List- "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<body lang="en-US" link="#000080" vlink="#800000" dir="ltr">

<p style="margin-left: 1.27cm; text-indent: 1.27cm; margin-bottom: 0.35cm">
<a class="buttonhome" href="/papa/call_papa_menu.php" target="_self">Menu</a>
<img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="200" height="75" border="0"/>
</p>
<form action="" method="post">

    <select name="selectStream">

        <option value="1">Renault</option>
<option value="2">Nissan</option>
<option value="3">Ford</option>
<option value="4">H3</option>

    </select>
    <input type="submit" name="formStream" value="Select"></td>
</form>
<?php
if(isset($_POST['formStream'])) 
{
  $selected = $_POST['selectStream'];
 // echo "Selected: ".$selected;// will echo This is what I get: 1
}

?>
<?php
include('../papa/mysqli_connect.php');
$query = "select c_date,
(select
	CFName
		from
			Counsellors
		where
			Counsellors.ID = v_checklist.Res_ID) as c_by,
(select
	make
		from
			vehicles
		where
			vehicles.veh_id = " . $selected . ") as make,
notes
from
v_checklist
where
vehicle = " . $selected . " order by c_date asc";
$result = mysqli_query($db, $query);
?>
<table border ="1" cellspacing="0" cellpadding="10">
  <tr>
    <th>ID</th>
    <th>Check Date</th>
    <th>Check By</th>
    <th>Notes</th>
  </tr>
<?php
if (mysqli_num_rows($result) > 0) {
  $sn=1;
  while($data = mysqli_fetch_assoc($result)) {
 ?>
 <tr>
   <td><?php echo $data['make']; ?> </td>
   <td><?php echo $data['c_date']; ?> </td>
   <td><?php echo $data['c_by']; ?> </td>
   <td><?php echo $data['notes']; ?> </td>
 <tr>
 <?php
  $sn++;}} else { ?>
    <tr>
     <td colspan="4">No data found</td>
    </tr>
 <?php } ?>
 </table>
 </br>
<footer id="footer">
<?php include('/papa/footer.php'); ?>
</footer>
</body>
</html>
