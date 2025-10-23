<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];
     $function = $_GET["function"];
     $resid = $_GET["resid"];
     $key_Start = $_GET["key_Start"];
     $key_End = $_GET["key_End"];
     if ($function == "use") {
          $sql = "INSERT INTO `Medical_Chronic`
    (`Res_ID`, `Enq_ID`, `Medical_ID`, `Medication`, `Iss_Datetime`,
    `am1`, `am12`, `pm1`, `pm12`,
    `am2`, `am22`, `pm2`, `pm22`,
    `am3`, `am32`, `pm3`, `pm32`,
    `am4`, `am42`, `pm4`, `pm42`,
    `am5`, `am52`, `pm5`, `pm52`,
    `am6`, `am62`, `pm6`, `pm62`,
    `am7`, `am72`, `pm7`, `pm72`)
SELECT 
    `Res_ID`, `Enq_ID`, `Medical_ID`, `Medication`, now(),
    `am1`, `am12`, `pm1`, `pm12`,
    `am2`, `am22`, `pm2`, `pm22`,
    `am3`, `am32`, `pm3`, `pm32`,
    `am4`, `am42`, `pm4`, `pm42`,
    `am5`, `am52`, `pm5`, `pm52`,
    `am6`, `am62`, `pm6`, `pm62`,
    `am7`, `am72`, `pm7`, `pm72`
FROM 
    `Medical_Chronic`
WHERE 
 	`Res_ID` = $resid
	and
	`Iss_Datetime` 
	between
	$key_Start
	and
	$key_End;";
          mysqli_query($db, $sql);
       header('Location: Weekly_Chronic_Medication.php?resid=' . $resid);
 echo $sql;
     }

?>
