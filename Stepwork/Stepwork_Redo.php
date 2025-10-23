<?php 
	session_start();
//	include('database.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link href="../import.css" rel="stylesheet">
<link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<title>Stepwork Redo</title>
<form action="/Stepwork/call_Stepwork.php">
    <input type="submit" value="New Action">
</form>
<form action="dd3/redo.php">
    <input type="submit" value="Reset">
</form>
</head>
<body>
<form action="Redo_Update.php" method="post">
<div class="ex2"><img src="/papa/Images/Banner.jpg" style="width:100%;"><br/>
<h2>
<IMG SRC="baggage.gif" ALT="Redo" WIDTH=75 HEIGHT=75>
</h2>
<h2>
<?php  
require ('/var/www/html/papa/mysqli_connect.php');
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
	end) `Image`,
    (select
		`Comment`
	from
		`Loan`
	where
		(`Loan`.`Media_ID` = $complete
        and
        `Loan`.`Resident_ID` = $res)) as `Loan_Comment`

from
	Media";

if (mysqli_query($db, $sql)) {

$result = $db->query($sql);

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
$Loan_Comment = $row["Loan_Comment"];
    }
} else {
    echo "0 results";
}

} else {
    echo "Error Locating record: " . mysqli_error($db);
}

?>
</h2>
<p>
<container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
		<td><label for="Comment"><strong>Comments:</strong></label></td>
		<td><textarea id="Comment" name="Comment" value=""><?php echo $Loan_Comment; ?>
		</textarea></td></tr>
		<tr>
		<td><label for="Result"><strong>Select to <b><i>Redo </b></i> <?php echo $rowcomplete ?></strong></label></td>
		<td><input type="radio" id="Result" name="Result" value=5 /></td>
</tr>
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

</div>
</table>
</fieldset>
<input class="submit" name="submit" type="submit" value="Submit">
</div></form></br>
<br><br>
</body>
</html>
</div>
</div>

<footer id="footer">
  <div id="footer-content">© 2021 papa All Rights Reserved.</div>
</footer>
    </body>
</html>
