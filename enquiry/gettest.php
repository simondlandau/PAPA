<?php
	session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
echo "PHP File<br>";
?>
<?php
include('/var/www/html/papa/mysqli_connect.php');
	$country = ($_GET['country']);
echo $country;

$query = "SELECT `Region_ID`,`Region` FROM `Region` where `Country_ID` = $country or isnull(`Country_ID`) order by `Region`";
echo $query;
if ($stmt = $db->prepare($query)) {
    $stmt->execute();
    $stmt->bind_result($Region_ID, $Region);
    while ($stmt->fetch()) {
printf ($Region_ID);
$format = '<option value=%Region_ID selected> %Region </option>';
echo sprintf($format, $Region_ID, $Region);
//print "<option value=" . $Region_ID . " selected>" .  $Region . "</option>";
    }
    $stmt->close();
}?>
