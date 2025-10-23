<?php 
	session_start();
include('../papa/mysqli_connect.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];
	if (isset($_GET['enqid'])) {
		$Enq_ID = $_GET['enqid'];
		$sql="SELECT 
	`Res_ID`, 
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`) as `ID_Res_ID`,	
	`FirstName`,

	`LastName`
	from
		`Residents`
	where
		`Residents`.`Enq_ID` = $Enq_ID;";

		$record = mysqli_query($db,$sql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$Res_ID = $n['Res_ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$FirstName = $n['FirstName'];
			$LastName = $n['LastName'];
			}
}

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);

		if (count($logby) == 1 ) {
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];
	}

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 50"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
}

?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="bootstrap.min.css" type='text/css' />
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<style>
footer {
  height: 25px; /* the footer's total height */
    background:#CCB76C;
    text-align: center;
    color: blue;
}
</style>
<div class="container">
<div class="col-md-12 head"><div class="float-right"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>
<a href="/papa/call_papa_menu.php" target="_self" class="btn btn-primary btn-sm">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
<?php	if (isset($_GET['enqid'])) {
 $resetid = $_GET['enqid']; ?>
<a href="/papa/Cabinet_itp.php?edit=<?php echo $resetid; ?>" target="_self" class="btn btn-primary btn-sm">Index</a><a class="buttonhead" href="" target="_self"></font></a>
<a href="Goals.php" target="_self" class="btn btn-primary btn-sm">Reset</a>
    <a href="/papa/php_pages/ITP05.php?edit=<?php echo $resetid; ?>" target="_self" class="btn btn-info btn-sm">View Form</a>    
<?php } ?>
    <div class="col-xs-12">
 <div class="alert alert-success">Welcome <?php echo $cfname . ". "?>
   Treatment Goals For 
<b>Resident: </b>

<?php if (isset($_GET['enqid']) && ($_GET['enqid'] != ''))
{
    echo $FirstName . " " . $LastName . " <b>File Number: </b>" . $ID_Res_ID; 
}
else
{
    echo " <font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='orange'>Please Select a Resident </font>";
}
?>
</div>
</div>
<?php

$sql = "select `Treatment_Goals`, 
		date_format(`created`, '%d/%m/%Y') as `created` ,
        if(`Modified_By` is null,
        'Not modified',
        concat((select
					`CFName`
				from
					`Counsellors`
				where
					`Counsellors`.`ID` = `Treatment_Goals`.`Modified_By`), ' Modified on ',
                    date_format(`modified`, '%d/%m/%Y'))) as `modified`,
		if(`completed` = '' 
    or
    `completed` is null, 'TBA',
    date_format(`completed`, '%d/%m/%Y')) as `completed` ,
    `id`
    from `Treatment_Goals` where `Enq_ID` = $Enq_ID;";
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "<font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='salmon'>Goals Identified on Admission or Handover<div class='float-right'>";
echo "<a href='edit.php?function=new&enqid=$Enq_ID' class='btn btn-success btn-sm'><i class='plus'></i> Create new Goal</a>";
echo "</div>
        </div>";
echo "<table class='table-lg table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 50%'>Goal</th>
                    <th style='width: 10%'>Identified</th>
                    <th style='width: 10%'>Modified</th>
                    <th style='width: 10%'>Achieved</th>
                    <th style='width: 10%' colspan='2'>Action</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 4; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><a href='edit.php?function=edit&id=$row[4]&enqid=$Enq_ID' class='btn btn-warning btn-sm'>Edit</a></td>";
     echo "  <td><a href='delete.php?function=delete&id=$row[4]&enqid=$Enq_ID' class='btn btn-danger btn-sm'>Delete</a></td>";
     echo "</tr>";
}
echo "</table>";

$sql = "select `Residents_Treatment_Goals`, 
		date_format(`created`, '%d/%m/%Y') as `created` ,
        if(`Modified_By` is null,
        'Not modified',
        concat((select
					`CFName`
				from
					`Counsellors`
				where
					`Counsellors`.`ID` = `Residents_Treatment_Goals`.`Modified_By`), ' Modified on ',
                    date_format(`modified`, '%d/%m/%Y'))) as `modified`,
		if(`completed` = '' 
    or
    `completed` is null, 'TBA',
    date_format(`completed`, '%d/%m/%Y')) as `completed` ,
    `id`
    from `Residents_Treatment_Goals` where `Enq_ID` = $Enq_ID;";
    echo "</div>";
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "<font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='salmon'>Resident's Personal Goals on Admission or Handover<div class='float-right'>";
echo "<a href='edit.php?function=newrg&enqid=$Enq_ID' class='btn btn-success btn-sm'><i class='plus'></i> Create new Resident's Goal</a>";
echo "</div>
        </div>";
echo "<table class='table-lg table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 50%'>Goal</th>
                    <th style='width: 10%'>Identified</th>
                    <th style='width: 10%'>Modified</th>
                    <th style='width: 10%'>Achieved</th>
                    <th style='width: 10%' colspan='2'>Action</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 4; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><a href='edit.php?function=editrg&id=$row[4]&enqid=$Enq_ID' class='btn btn-warning btn-sm'>Edit</a></td>";
     echo "  <td><a href='delete.php?function=deleterg&id=$row[4]&enqid=$Enq_ID' class='btn btn-danger btn-sm'>Delete</a></td>";
     echo "</tr>";
}
echo "</table>";

$sql = "select `Additional_Treatment_Goals`, 
		date_format(`created`, '%d/%m/%Y') as `created` ,
        if(`Modified_By` is null,
        'Not modified',
        concat((select
					`CFName`
				from
					`Counsellors`
				where
					`Counsellors`.`ID` = `Additional_Treatment_Goals`.`Modified_By`), ' Modified on ',
                    date_format(`modified`, '%d/%m/%Y'))) as `modified`,
		if(`completed` = '' 
    or
    `completed` is null, 'TBA',
    date_format(`completed`, '%d/%m/%Y')) as `completed` ,
    `id`
    from `Additional_Treatment_Goals` where `Enq_ID` = $Enq_ID;";
    echo "</div>";
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo " <font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='salmon'>Additional Treatment Goals Identified</font><div class='float-right'></font>";
echo "<a href='edit.php?function=newag&enqid=$Enq_ID' class='btn btn-success btn-sm'><i class='plus'></i> Create new Additional Goal</a>";
echo "<a href='edit.php?function=newstep&enqid=$Enq_ID' class='btn btn-info btn-sm'><i class='plus'></i> Identify Stepwork</a>";
echo "</div>
        </div>";
echo "<table class='table-lg table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 50%'>Goal</th>
                    <th style='width: 10%'>Identified</th>
                    <th style='width: 10%'>Modified</th>
                    <th style='width: 10%'>Achieved</th>
                    <th style='width: 10%' colspan='2'>Action</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 0; $j < 4; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
     echo "  <td><a href='edit.php?function=editag&id=$row[4]&enqid=$Enq_ID' class='btn btn-warning btn-sm'>Edit</a></td>";
     echo "  <td><a href='delete.php?function=deleteag&id=$row[4]&enqid=$Enq_ID' class='btn btn-danger btn-sm'>Delete</a></td>";
     echo "</tr>";
}
echo "</table></font>";
?>

<?php	if (!isset($_GET['enqid'])) { ?>

<?php $results = mysqli_query($db, "SELECT 
	`Res_ID`,
	`Enq_ID`,
	(select
		`ID_Res_ID`
	from
		`ID_Res_ID`
	where
		`ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`) as `ID_Res_ID`,	
	`FirstName`,
	`LastName`
	from
		`Residents`
	where
		isnull(`D_Date`)
		and
		(`Status` = 3 or
		`Status` = 4 or
		`Status` = 28 or
		`Status` = 29 or
		`Status` = 34)
	order by
		`FirstName`, `LastName`;"); ?>
		</div>
<?php
echo "<div class='row'>";
echo "<div class='col-md-12 head'>";
echo "<br></font><font face='Arial, sans-serif'><font size='2' style='font-size: 14pt' color='orange'>Please select a Resident</br></font><div class='float-right'>";
echo "</div>
        </div>";
echo "</font><font face='Arial, sans-serif'><font size='4' style='font-size: 10pt' color='black'><table class='table-lg table-striped table-bordered'>";
echo "<thead class='thead-light'>
                <tr>
                    <th style='width: 50%'>Resident</th>
                    <th style='width: 40%'>File Number</th>
                    <th style='width: 10%'>Action</th>
                </tr>
            </thead>";
            ?>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr></tr><tr>
			<td><?php echo $row['FirstName'] . " " . $row['LastName']; ?></td>
			<td><?php echo $row['ID_Res_ID']; ?></td>
			<td>
				<a href="Goals.php?enqid=<?php echo $row['Enq_ID']; ?>&operator=<?php echo $operator; ?>" class="btn btn-success btn-sm" ><i class="plus"></i>Edit</a>
				
			</td>
		</tr>
	<?php } ?>
</table>
	<?php } ?>
</div>
<tr></tr>
<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa All Rights Reserved.</div>
</footer>
</body>
</html>
