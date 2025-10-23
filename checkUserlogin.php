<?php
$servername = "localhost";
$username = "demo";
$password = "demo";
$dbname = "papa";

// Create connection
$db = new mysqli($servername, $username, $password, $dbname, 3306);
// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="Medical/bootstrap.min.css" type='text/css' />
</head>
<?php
$sql="select 
	ID, CFName, last_login 
from 
	Counsellors 
where not 
	isnull(last_login) 
order by 
	last_login 
desc;"; 
echo "<div class='row'>";
echo "<div class='col-md-1 head'>";
echo "</div>
        </div>";

if (!isset($_GET['function'])) {
echo "<table class='table-sm table-striped table-bordered'>";
echo "<thead class='thead-dark'>
                <tr>
                    <th style='width: 10%'>Login</th>
                    <th style='width: 25%'>Date</th>
                </tr>
            </thead>";

$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
     echo "<tr>";
     for ($j = 1; $j < 3; $j++) { // we're expecting three attributes
          echo "<td>".$row[$j]."</td>"; // gives the current item of the current attribute
     }
?>
<?php
}
?></div>
<?php
echo "</table>";
}
?>
<!--		<hr  id="dash"> -->
		<h3 class="animated wow fadeInDown animated" data-wow-duration="1200ms" data-wow-delay="500ms" style="color:purple;"><u>DASHBOARD</u></h3>
		<div class="team-info">
					<div class="col-md-6 team-grids wow fadeInLeft animated" data-wow-delay=".5s">


<iframe src="./papa/comingsoon/today.html" title="Today's Count" width="650" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>
</div>
<iframe src="./papa/comingsoon/yesterday.html" title="Yesterday's Count" width="650" height="350" frameborder="0" style="border:0" allowfullscreen></iframe></div>
<footer id="footer">
<?php include('papa/footer.php'); ?>
</footer>
</body>

