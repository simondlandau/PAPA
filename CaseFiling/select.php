<html>
<head>
<link rel="stylesheet" type="text/css" href="select_style.css">
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript">
function fetch_select(val)
{
 $.ajax({
 type: 'post',
 url: 'fetch_data.php',
 data: {
  get_option:val
 },
 success: function (response) {
  document.getElementById("new_select").innerHTML=response; 
 }
 });
}

</script>

</head>
<body>
<p id="heading">Dynamic Select Option Menu Using Ajax and PHP</p>
<center>
<div id="select_box">
 <select onchange="fetch_select(this.value);">
  <option>Select state</option>
  <?php
 require 'config-mysqli.php';
  $select=mysql_query("SELECT DISTINCT concat(FirstName,' ',LastName) Res_Name,Res_ID FROM Residents where isnull(D_Date) and (Status = 3 or Status = 29 or Status = 34) order by FirstName, LastName");
    while($row=mysql_fetch_array($select))
  {
   echo "<option>".$row['Res_Name']."</option>";
  }
 ?>
 </select>

 <select id="new_select">
 </select>
	  
</div>     
</center>
</body>
</html>
