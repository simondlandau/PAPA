<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link href="../import.css" rel="stylesheet">
<link rel="shortcut icon" href="../scrcico.ico" type="image/x-icon">
<title>Stepwork Issue</title>
<form action="welcome.php">
    <input type="submit" value="New Action">
</form>
<form action="dd3/allocate.php">
    <input type="submit" value="Reset">
</form>
</head>
<body>
<form action="Allocate_Update.php" method="post">
<IMG SRC="../headder.png" style="width:100%;">
<h2>
<IMG SRC="baggage.gif" ALT="MDT_Ask" WIDTH=75 HEIGHT=75>
</h2>
<!--<h1>
Allocate
</h1>-->
<h2>
<?php  
require ('config-mysqli.php');
if (isset($_POST['complete']) && !empty($_POST['complete'])) {
    $complete=$_POST['complete'];
}
else {
    $complete=0;
}

if (isset($_POST['outstanding']) && !empty($_POST['outstanding'])) {
    $outstanding=$_POST['outstanding'];
}
else {
    $outstanding=0;
}

if (isset($_POST['scat']) && !empty($_POST['scat'])) {
    $allocate=$_POST['scat'];
}
else {
    $allocate=0;
}

$res=$_POST['rcat'];
$sql = "select distinct
	(select
		concat(FirstName,' ',LastName)
	from
		Residents
	where
		Res_ID = $res) `Res_Name`,
	(case when
		$complete > 0
	then
		(select	
			Title
		from
			Media
		where
			Media.ID = $complete)
	else
		'No Completed Selection'
	end) `Complete`,
	(case when
		$complete > 0
	then
		(select	
			Comment
		from
			Media
		where
			Media.ID = $complete)
	else
		'Documents/No_Workbook.pdf'
	end) `redoWorkbook`,
	(case when
		$complete > 0
	then
		(select	
			Picture
		from
			Media
		where
			Media.ID = $complete)
	else
		'Documents/No_Image.png'
	end) `redoImage`,
	(case when
		$outstanding > 0
	then
		(select	
			Title
		from
			Media
		where
			Media.ID = $outstanding)
	else
		'No Oustanding Selection'
	end) `Outstanding`,
	(case when
		$allocate > 0
	then
		(select	
			Title
		from
			Media
		where
			Media.ID = $allocate)
	else
		'No Allocation Selection'
	end) `Allocate`,
	(case when
		$allocate > 0
	then
		(select	
			Comment
		from
			Media
		where
			Media.ID = $allocate)
	else
		'Documents/No_Workbook.pdf'
	end) `Workbook`,
	(case when
		$allocate > 0
	then
		(select	
			Picture
		from
			Media
		where
			Media.ID = $allocate)
	else
		'Documents/No_Image.png'
	end) `Image`
from
	Media";
//echo $sql;
if (mysqli_query($connection, $sql)) {

$result = $connection->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
        echo "For: " . $row["Res_Name"]. "<br>" . "File No. " . $res. "<br>";
$Res_Name = $row["Res_Name"];
$rowcomplete = $row["Complete"];
$rowoutstanding = $row["Outstanding"];
$rowallocate = $row["Allocate"];
$allocatework = $row["Workbook"];
$allocateimage = $row["Image"];
$redowork = $row["redoWorkbook"];
$redoimage = $row["redoImage"];
    }
} else {
    echo "0 results";
}

} else {
    echo "Error Locating record: " . mysqli_error($connection);
}
?></h2>
<p>
<input type="hidden" name="txtId" value=<?php echo $res ?> >
<input type="hidden" name="ResName" value="<?php echo $Res_Name ?>" >
<input type="hidden" name="complete" value="<?php echo $rowcomplete ?>" >
<input type="hidden" name="outstanding" value="<?php echo $rowoutstanding ?>" >
<input type="hidden" name="allocate" value="<?php echo $rowallocate ?>" >
<input type="hidden" name="completeid" value="<?php echo $complete ?>" >
<input type="hidden" name="outstandingid" value="<?php echo $outstanding ?>" >
<input type="hidden" name="allocateid" value="<?php echo $allocate ?>" >
<input type="hidden" name="allocatework" value="<?php echo $allocatework ?>" >
<input type="hidden" name="allocateimage" value="<?php echo $allocateimage ?>" >
<input type="hidden" name="redowork" value="<?php echo $redowork ?>" >
<input type="hidden" name="redoimage" value="<?php echo $redoimage ?>" >

</p>
<label><strong>Select to Allocate:</strong></label></br>

<!--    <input type="radio" name="Result" id="Result" value=5 />Select to <b><i>Redo</b></i> <?php echo $rowcomplete ?>  <br />
    <input type="radio" name="Result" id="Result" value=4 />Select to <b><i>Complete </b></i> <?php echo $rowoutstanding ?>  <br /> -->
    <input type="radio" name="Result" id="Result" value=3 />Select to <b><i>Allocate </b></i><?php echo $rowallocate ?>  <br />

<input class="submit" name="submit" type="submit" value="Submit">
</form>
<br><br>
</body>
</html>

</body>
</html>
