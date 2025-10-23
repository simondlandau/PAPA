<!doctype html public "-//w3c//dtd html 3.2//en">
<?php

require 'config-mysqli.php';
//////// End of connecting to database ////////

@$res=$_GET['res']; // Use this line or below line if register_global is off
if(strlen($res) > 0 and !is_numeric($res)){ // to check if $res is numeric data or not. 
echo "Data Error";
exit;
}
?>

<html>

<head>
<title>Stepwork</title>
<SCRIPT language=JavaScript>
<!--
function reload(form)
{
var val=form.res.options[form.res.options.selectedIndex].value;
self.location='dd-mysqli.php?res=' + val ;
}
//-->

</script>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>

<body >
<div class="ex2"><img src="http://bkings-sc.000webhostapp.com/headder.png" style="width:100%;"><br/>
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Select Resident and Stepwork.<?php echo $_POST["allocater"]; ?></p></div>
<form action="dd-mysqli.php">
    <input type="submit" value="Reset">
</form></head>

<?php

///////// Getting the data from Mysql table for first list box//////////
//$query2="SELECT DISTINCT category,res_id FROM category order by category"; 
$query2="SELECT DISTINCT concat(FirstName,' ',LastName) Res_Name,Res_ID FROM Residents where isnull(D_Date) and (Status = 3 or Status = 28 or Status = 29 or Status = 34 or Res_ID = 1514) order by FirstName, LastName"; 
///////////// End of query for first list box////////////


echo "<form method=post name=f1 action='Stepwork_Path.php'>";
//////////        Starting of first drop downlist /////////
echo "<select name='res' onchange=\"reload(this.form)\" autofocus required><option value=''>Select Resident</option>";
if($stmt = $connection->query("$query2")){
	while ($row5 = $stmt->fetch_assoc()) {
	if($row5['Res_ID']==@$res){echo "<option selected value='$row5[Res_ID]'>$row5[Res_Name]</option>";}
else{echo  "<option value='$row5[Res_ID]'>$row5[Res_Name]</option>";
}

  }
}else{
echo $connection->error;
}

echo "</select>";
//////////////////  This will end the first drop down list ///////////
//////////        Starting of second complete drop downlist /////////
echo "<select name='complete'><option value=''>Complete</option>";
if(isset($res) and strlen($res) > 0){

if($stmt = $connection->prepare("SELECT DISTINCT Media_ID, (select Title from Media where Media.ID = Loan.Media_ID) Title FROM Loan where not isnull(Return_Date) and Resident_ID=? order by (select Title from Media where Media.ID = Loan.Media_ID)")){
$stmt->bind_param('i',$res);
$stmt->execute();
 $result = $stmt->get_result();
 while ($row4 = $result->fetch_assoc()) {
  echo  "<option value='$row4[Media_ID]'>$row4[Title]</option>";
	}

}else{
 echo $connection->error;
} 

/////////
}else{
///////
$query="SELECT DISTINCT ID, Title from Media order by Title"; 

if($stmt = $connection->query("$query")){
	while ($row4 = $stmt->fetch_assoc()) {
	
echo  "<option value='$row4[ID]'>$row4[Title]</option>";
echo $row4[Title];

  }
}else{
echo $connection->error;
}

} 
////////// end of query for second category drop down list box ///////////////////////////
echo "</select>";
//////////////////  This will end the second drop down list ///////////
echo "<select name='outstanding'><option value=''>Outstanding</option>";
if(isset($res) and strlen($res) > 0){

if($stmt = $connection->prepare("SELECT DISTINCT Media_ID, (select Title from Media where Media.ID = Loan.Media_ID) Title FROM Loan where isnull(Return_Date) and Resident_ID=? order by (select Title from Media where Media.ID = Loan.Media_ID)")){
$stmt->bind_param('i',$res);
$stmt->execute();
 $result = $stmt->get_result();
 while ($row3 = $result->fetch_assoc()) {
  echo  "<option value='$row3[Media_ID]'>$row3[Title]</option>";
	}

}else{
 echo $connection->error;
} 

/////////
}else{
///////
$query="SELECT DISTINCT ID, Title from Media order by Title"; 

if($stmt = $connection->query("$query")){
	while ($row3 = $stmt->fetch_assoc()) {
	
echo  "<option value='$row3[ID]'>$row3[Title]</option>";
echo $row3[Title];

  }
}else{
echo $connection->error;
}

} 
////////// end of query for third category drop down list box ///////////////////////////
echo "</select>";
//////////////////  This will end the third drop down list ///////////
echo "<select name='stepgroup'><option value=''>Module</option>";
if(isset($res) and strlen($res) > 0){

if($stmt = $connection->prepare("select distinct ID, StepGroup from Media group by StepGroup")){
$stmt->bind_param('i',$res);
$stmt->execute();
 $result = $stmt->get_result();
 while ($row2 = $result->fetch_assoc()) {
  echo  "<option value='$row2[ID]'>$row2[StepGroup]</option>";
	}

}else{
 echo $connection->error;
} 

/////////
}else{
///////
$query="SELECT DISTINCT ID, StepGroup from Media group by StepGroup"; 

if($stmt = $connection->query("$query")){
	while ($row2 = $stmt->fetch_assoc()) {
	
echo  "<option value='$row2[ID]'>$row2[StepGroup]</option>";
echo $row2[StepGroup];

  }
}else{
echo $connection->error;
}

} 
////////// end of query for group category drop down list box ///////////////////////////
echo "</select>";
//////////////////  This will end the group drop down list ///////////

echo "<select name='allocate'><option value=''>Allocate</option>";
if(isset($res) and strlen($res) > 0){

if($stmt = $connection->prepare("select distinct ID, Title from Media where StepGroup = 'stepgroup' and Media.ID not in (select Media_ID from Loan where Resident_ID = ?) order by Title")){
$stmt->bind_param('i',$res);
$stmt->execute();
 $result = $stmt->get_result();
 while ($row1 = $result->fetch_assoc()) {
  echo  "<option value='$row1[ID]'>$row1[Title]</option>";
	}

}else{
 echo $connection->error;
} 

/////////
}else{
///////
$query="SELECT DISTINCT ID, Title from Media order by Title"; 

if($stmt = $connection->query("$query")){
	while ($row1 = $stmt->fetch_assoc()) {
	
echo  "<option value='$row1[ID]'>$row1[Title]</option>";
echo $row1[Title];

  }
}else{
echo $connection->error;
}

} 
////////// end of query for allocate category drop down list box ///////////////////////////
echo "</select>";
//////////////////  This will end the allocate drop down list ///////////


echo "<input type=submit value='Submit'></form>";

?>

</body>

</html>
