<?php 
	session_start();
include('mysqli_connect.php');
// Check if Staff User logged in
if(isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] == true){
  //  header("location: /papa/login/login.php");
    //exit;
    $operator=$_SESSION["id"];
    $marker =$_SESSION['username'];
}

// Check if Resident User logged in
if(isset($_SESSION["login"]) || $_SESSION["user"] == true){
//    header("location: /register/resident.php");
  //  exit;
                                $login = $_SESSION['login'];
                                $resid = $_SESSION['resid'];
    }

?>
<?php 
	include('/var/www/html/papa/database.php');
include('../enquiry/mysqli_connect.php');
	if (isset($_GET['edit'])) {
		$Res_ID = $_GET['edit'];
		$_SESSION['ressess'] = $Res_ID;
		$sql="SELECT 
    concat(`FirstName`, '`s 60 Stories. Issued: ') as `Name`,
	(select
		`Start_Date`
	from
		`Sixty_Stories`
	where
		`Sixty_Stories`.`Res_ID` = $Res_ID) as `Start_Date`,

	(select
		`ID`
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 110
	and
		`Loan`.`Resident_ID` = `Residents`.`Res_ID`) as `Loan_ID`,
	(select
		date_format(`Loan_Date`, '%D %M %Y')
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 110
	and
		`Loan`.`Resident_ID` = `Residents`.`Res_ID`) as `Issued`,
	(select
		concat(' by ', `CFName`)
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = 
        (select
			`Allocater`
		from
			`Loan`
		where
			`Loan`.`Media_ID` = 110
            and
            `Loan`.`Resident_ID` = `Residents`.`Res_ID`)) as `Allocater`
 FROM 
	`papa`.`Residents`
 where 
	`Res_ID` = $Res_ID;";
		$record = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($record);
			$ID = $n['Loan_ID'];
			$Start_Date = $n['Start_Date'];
			$Name = $n['Name'];
			$Issued = $n['Issued'];
			$Allocater = $n['Allocater'];
		
	$sqlflds="select 
	`Principles`,
    `Powerless`,
    `Unmanageable`,

    `Danger_1_When`,
    `Danger_1_Where`,
    `Danger_1_What`,
    `Danger_1_Howmuch`,
    `Danger_1_Withwho`,
    
    `Danger_2_When`,
    `Danger_2_Where`,
    `Danger_2_What`,
    `Danger_2_Howmuch`,
    `Danger_2_Withwho`,
    
    `Danger_3_When`,
    `Danger_3_Where`,
    `Danger_3_What`,
    `Danger_3_Howmuch`,
    `Danger_3_Withwho`,
    
    `Danger_4_When`,
    `Danger_4_Where`,
    `Danger_4_What`,
    `Danger_4_Howmuch`,
    `Danger_4_Withwho`,
    
    `Danger_5_When`,
    `Danger_5_Where`,
    `Danger_5_What`,
    `Danger_5_Howmuch`,
    `Danger_5_Withwho`,
    
    `Preoccupation_1_When`,
    `Preoccupation_1_Where`,
    `Preoccupation_1_What`,
    `Preoccupation_1_Howmuch`,
    `Preoccupation_1_Withwho`,
    
    `Preoccupation_2_When`,
    `Preoccupation_2_Where`,
    `Preoccupation_2_What`,
    `Preoccupation_2_Howmuch`,
    `Preoccupation_2_Withwho`,
    
    `Preoccupation_3_When`,
    `Preoccupation_3_Where`,
    `Preoccupation_3_What`,
    `Preoccupation_3_Howmuch`,
    `Preoccupation_3_Withwho`,
    
    `Preoccupation_4_When`,
    `Preoccupation_4_Where`,
    `Preoccupation_4_What`,
    `Preoccupation_4_Howmuch`,
    `Preoccupation_4_Withwho`,
    
    `Preoccupation_5_When`,
    `Preoccupation_5_Where`,
    `Preoccupation_5_What`,
    `Preoccupation_5_Howmuch`,
    `Preoccupation_5_Withwho`,
    
    `Relapses_1_When`,
    `Relapses_1_Where`,
    `Relapses_1_What`,
    `Relapses_1_Howmuch`,
    `Relapses_1_Withwho`,
    
    `Relapses_2_When`,
    `Relapses_2_Where`,
    `Relapses_2_What`,
    `Relapses_2_Howmuch`,
    `Relapses_2_Withwho`,
    
    `Relapses_3_When`,
    `Relapses_3_Where`,
    `Relapses_3_What`,
    `Relapses_3_Howmuch`,
    `Relapses_3_Withwho`,
    
    `Relapses_4_When`,
    `Relapses_4_Where`,
    `Relapses_4_What`,
    `Relapses_4_Howmuch`,
    `Relapses_4_Withwho`,
    
    `Relapses_5_When`,
    `Relapses_5_Where`,
    `Relapses_5_What`,
    `Relapses_5_Howmuch`,
    `Relapses_5_Withwho`,
    
    `Control_Attempt_1_When`,
    `Control_Attempt_1_Where`,
    `Control_Attempt_1_What`,
    `Control_Attempt_1_Howmuch`,
    `Control_Attempt_1_Withwho`,
    
    `Control_Attempt_2_When`,
    `Control_Attempt_2_Where`,
    `Control_Attempt_2_What`,
    `Control_Attempt_2_Howmuch`,
    `Control_Attempt_2_Withwho`,
    
    `Control_Attempt_3_When`,
    `Control_Attempt_3_Where`,
    `Control_Attempt_3_What`,
    `Control_Attempt_3_Howmuch`,
    `Control_Attempt_3_Withwho`,
    
    `Control_Attempt_4_When`,
    `Control_Attempt_4_Where`,
    `Control_Attempt_4_What`,
    `Control_Attempt_4_Howmuch`,
    `Control_Attempt_4_Withwho`,
    
    `Control_Attempt_5_When`,
    `Control_Attempt_5_Where`,
    `Control_Attempt_5_What`,
    `Control_Attempt_5_Howmuch`,
    `Control_Attempt_5_Withwho`,
    
    `Control_Loss_1_When`,
    `Control_Loss_1_Where`,
    `Control_Loss_1_What`,
    `Control_Loss_1_Howmuch`,
    `Control_Loss_1_Withwho`,
    
    `Control_Loss_2_When`,
    `Control_Loss_2_Where`,
    `Control_Loss_2_What`,
    `Control_Loss_2_Howmuch`,
    `Control_Loss_2_Withwho`,
    
    `Control_Loss_3_When`,
    `Control_Loss_3_Where`,
    `Control_Loss_3_What`,
    `Control_Loss_3_Howmuch`,
    `Control_Loss_3_Withwho`,
    
    `Control_Loss_4_When`,
    `Control_Loss_4_Where`,
    `Control_Loss_4_What`,
    `Control_Loss_4_Howmuch`,
    `Control_Loss_4_Withwho`,
    
    `Control_Loss_5_When`,
    `Control_Loss_5_Where`,
    `Control_Loss_5_What`,
    `Control_Loss_5_Howmuch`,
    `Control_Loss_5_Withwho`,
    
    `Destructive_1_When`,
    `Destructive_1_Where`,
    `Destructive_1_What`,
    `Destructive_1_Howmuch`,
    `Destructive_1_Withwho`,
    
    `Destructive_2_When`,
    `Destructive_2_Where`,
    `Destructive_2_What`,
    `Destructive_2_Howmuch`,
    `Destructive_2_Withwho`,
    
    `Destructive_3_When`,
    `Destructive_3_Where`,
    `Destructive_3_What`,
    `Destructive_3_Howmuch`,
    `Destructive_3_Withwho`,
    
    `Destructive_4_When`,
    `Destructive_4_Where`,
    `Destructive_4_What`,
    `Destructive_4_Howmuch`,
    `Destructive_4_Withwho`,
    
    `Destructive_5_When`,
    `Destructive_5_Where`,
    `Destructive_5_What`,
    `Destructive_5_Howmuch`,
    `Destructive_5_Withwho`,
    
    `Financial_1_When`,
    `Financial_1_Where`,
    `Financial_1_What`,
    `Financial_1_Howmuch`,
    `Financial_1_Withwho`,
    
    `Financial_2_When`,
    `Financial_2_Where`,
    `Financial_2_What`,
    `Financial_2_Howmuch`,
    `Financial_2_Withwho`,
    
    `Financial_3_When`,
    `Financial_3_Where`,
    `Financial_3_What`,
    `Financial_3_Howmuch`,
    `Financial_3_Withwho`,
    
    `Financial_4_When`,
    `Financial_4_Where`,
    `Financial_4_What`,
    `Financial_4_Howmuch`,
    `Financial_4_Withwho`,
    
    `Financial_5_When`,
    `Financial_5_Where`,
    `Financial_5_What`,
    `Financial_5_Howmuch`,
    `Financial_5_Withwho`,
    
    `Social_1_When`,
    `Social_1_Where`,
    `Social_1_What`,
    `Social_1_Howmuch`,
    `Social_1_Withwho`,
    
    `Social_2_When`,
    `Social_2_Where`,
    `Social_2_What`,
    `Social_2_Howmuch`,
    `Social_2_Withwho`,
    
    `Social_3_When`,
    `Social_3_Where`,
    `Social_3_What`,
    `Social_3_Howmuch`,
    `Social_3_Withwho`,
    
    `Social_4_When`,
    `Social_4_Where`,
    `Social_4_What`,
    `Social_4_Howmuch`,
    `Social_4_Withwho`,
    
    `Social_5_When`,
    `Social_5_Where`,
    `Social_5_What`,
    `Social_5_Howmuch`,
    `Social_5_Withwho`,
    
    `Family_1_When`,
    `Family_1_Where`,
    `Family_1_What`,
    `Family_1_Howmuch`,
    `Family_1_Withwho`,
    
    `Family_2_When`,
    `Family_2_Where`,
    `Family_2_What`,
    `Family_2_Howmuch`,
    `Family_2_Withwho`,
    
    `Family_3_When`,
    `Family_3_Where`,
    `Family_3_What`,
    `Family_3_Howmuch`,
    `Family_3_Withwho`,
    
    `Family_4_When`,
    `Family_4_Where`,
    `Family_4_What`,
    `Family_4_Howmuch`,
    `Family_4_Withwho`,
    
    `Family_5_When`,
    `Family_5_Where`,
    `Family_5_What`,
    `Family_5_Howmuch`,
    `Family_5_Withwho`,
    
    `Health_1_When`,
    `Health_1_Where`,
    `Health_1_What`,
    `Health_1_Howmuch`,
    `Health_1_Withwho`,
    
    `Health_2_When`,
    `Health_2_Where`,
    `Health_2_What`,
    `Health_2_Howmuch`,
    `Health_2_Withwho`,
    
    `Health_3_When`,
    `Health_3_Where`,
    `Health_3_What`,
    `Health_3_Howmuch`,
    `Health_3_Withwho`,
    
    `Health_4_When`,
    `Health_4_Where`,
    `Health_4_What`,
    `Health_4_Howmuch`,
    `Health_4_Withwho`,
    
    `Health_5_When`,
    `Health_5_Where`,
    `Health_5_What`,
    `Health_5_Howmuch`,
    `Health_5_Withwho`,
    
    `Work_1_When`,
    `Work_1_Where`,
    `Work_1_What`,
    `Work_1_Howmuch`,
    `Work_1_Withwho`,
    
    `Work_2_When`,
    `Work_2_Where`,
    `Work_2_What`,
    `Work_2_Howmuch`,
    `Work_2_Withwho`,
    
    `Work_3_When`,
    `Work_3_Where`,
    `Work_3_What`,
    `Work_3_Howmuch`,
    `Work_3_Withwho`,
    
    `Work_4_When`,
    `Work_4_Where`,
    `Work_4_What`,
    `Work_4_Howmuch`,
    `Work_4_Withwho`,
    
    `Work_5_When`,
    `Work_5_Where`,
    `Work_5_What`,
    `Work_5_Howmuch`,
    `Work_5_Withwho`,
    
    `Spiritual_1_When`,
    `Spiritual_1_Where`,
    `Spiritual_1_What`,
    `Spiritual_1_Howmuch`,
    `Spiritual_1_Withwho`,
    
    `Spiritual_2_When`,
    `Spiritual_2_Where`,
    `Spiritual_2_What`,
    `Spiritual_2_Howmuch`,
    `Spiritual_2_Withwho`,
    
    `Spiritual_3_When`,
    `Spiritual_3_Where`,
    `Spiritual_3_What`,
    `Spiritual_3_Howmuch`,
    `Spiritual_3_Withwho`,
    
    `Spiritual_4_When`,
    `Spiritual_4_Where`,
    `Spiritual_4_What`,
    `Spiritual_4_Howmuch`,
    `Spiritual_4_Withwho`,
    
    `Spiritual_5_When`,
    `Spiritual_5_Where`,
    `Spiritual_5_What`,
    `Spiritual_5_Howmuch`,
    `Spiritual_5_Withwho`,
    
    `Fears`,
    `Old_ways`,
    `Avoid`,
    `Change`,
    `Different`,
    
    `Marker`,
    `Marker_Comments`
    
from
	`Sixty_Stories`
where
	`Res_ID` = $Res_ID;";
		$flds = mysqli_query($db,$sqlflds);
			$n = mysqli_fetch_array($flds);
			$Principles = $n['Principles'];
			$Powerless = $n['Powerless'];
			$Unmanageable = $n['Unmanageable'];
			
	$Danger_1_When = $n['Danger_1_When'];
    	$Danger_1_Where = $n['Danger_1_Where'];
    	$Danger_1_What = $n['Danger_1_What'];
	$Danger_1_Howmuch = $n['Danger_1_Howmuch'];
    	$Danger_1_Withwho = $n['Danger_1_Withwho'];
    
    $Danger_2_When = $n['Danger_2_When'];
    $Danger_2_Where = $n['Danger_2_Where'];
    $Danger_2_What = $n['Danger_2_What'];
    $Danger_2_Howmuch = $n['Danger_2_Howmuch'];
    $Danger_2_Withwho = $n['Danger_2_Withwho'];
    
    $Danger_3_When = $n['Danger_3_When'];
    $Danger_3_Where = $n['Danger_3_Where'];
    $Danger_3_What = $n['Danger_3_What'];
    $Danger_3_Howmuch = $n['Danger_3_Howmuch'];
    $Danger_3_Withwho = $n['Danger_3_Withwho'];
    
    $Danger_4_When = $n['Danger_4_When'];
    $Danger_4_Where = $n['Danger_4_Where'];
    $Danger_4_What = $n['Danger_4_What'];
    $Danger_4_Howmuch = $n['Danger_4_Howmuch'];
    $Danger_4_Withwho = $n['Danger_4_Withwho'];
    
    $Danger_5_When = $n['Danger_5_When'];
    $Danger_5_Where = $n['Danger_5_Where'];
    $Danger_5_What = $n['Danger_5_What'];
    $Danger_5_Howmuch = $n['Danger_5_Howmuch'];
    $Danger_5_Withwho = $n['Danger_5_Withwho'];
    
   $Preoccupation_1_When = $n['Preoccupation_1_When'];
   $Preoccupation_1_Where = $n['Preoccupation_1_Where'];
   $Preoccupation_1_What = $n['Preoccupation_1_What'];
   $Preoccupation_1_Howmuch = $n['Preoccupation_1_Howmuch'];
   $Preoccupation_1_Withwho = $n['Preoccupation_1_Withwho'];
    
   $Preoccupation_2_When = $n['Preoccupation_2_When'];
   $Preoccupation_2_Where = $n['Preoccupation_2_Where'];
   $Preoccupation_2_What = $n['Preoccupation_2_What'];
   $Preoccupation_2_Howmuch = $n['Preoccupation_2_Howmuch'];
   $Preoccupation_2_Withwho = $n['Preoccupation_2_Withwho'];
    
   $Preoccupation_3_When = $n['Preoccupation_3_When'];
   $Preoccupation_3_Where = $n['Preoccupation_3_Where'];
   $Preoccupation_3_What = $n['Preoccupation_3_What'];
   $Preoccupation_3_Howmuch = $n['Preoccupation_3_Howmuch'];
   $Preoccupation_3_Withwho = $n['Preoccupation_3_Withwho'];
    
   $Preoccupation_4_When = $n['Preoccupation_4_When'];
   $Preoccupation_4_Where = $n['Preoccupation_4_Where'];
   $Preoccupation_4_What = $n['Preoccupation_4_What'];
   $Preoccupation_4_Howmuch = $n['Preoccupation_4_Howmuch'];
   $Preoccupation_4_Withwho = $n['Preoccupation_4_Withwho'];
    
   $Preoccupation_5_When = $n['Preoccupation_5_When'];
   $Preoccupation_5_Where = $n['Preoccupation_5_Where'];
   $Preoccupation_5_What = $n['Preoccupation_5_What'];
   $Preoccupation_5_Howmuch = $n['Preoccupation_5_Howmuch'];
   $Preoccupation_5_Withwho = $n['Preoccupation_5_Withwho'];
    
    $Relapses_1_When = $n['Relapses_1_When'];
    $Relapses_1_Where = $n['Relapses_1_Where'];
    $Relapses_1_What = $n['Relapses_1_What'];
    $Relapses_1_Howmuch = $n['Relapses_1_Howmuch'];
    $Relapses_1_Withwho = $n['Relapses_1_Withwho'];
    
    $Relapses_2_When = $n['Relapses_2_When'];
    $Relapses_2_Where = $n['Relapses_2_Where'];
    $Relapses_2_What = $n['Relapses_2_What'];
    $Relapses_2_Howmuch = $n['Relapses_2_Howmuch'];
    $Relapses_2_Withwho = $n['Relapses_2_Withwho'];
    
    $Relapses_3_When = $n['Relapses_3_When'];
    $Relapses_3_Where = $n['Relapses_3_Where'];
    $Relapses_3_What = $n['Relapses_3_What'];
    $Relapses_3_Howmuch = $n['Relapses_3_Howmuch'];
    $Relapses_3_Withwho = $n['Relapses_3_Withwho'];
    
    $Relapses_4_When = $n['Relapses_4_When'];
    $Relapses_4_Where = $n['Relapses_4_Where'];
    $Relapses_4_What = $n['Relapses_4_What'];
    $Relapses_4_Howmuch = $n['Relapses_4_Howmuch'];
    $Relapses_4_Withwho = $n['Relapses_4_Withwho'];
    
    $Relapses_5_When = $n['Relapses_5_When'];
    $Relapses_5_Where = $n['Relapses_5_Where'];
    $Relapses_5_What = $n['Relapses_5_What'];
    $Relapses_5_Howmuch = $n['Relapses_5_Howmuch'];
    $Relapses_5_Withwho = $n['Relapses_5_Withwho'];
    
    $Control_Attempt_1_When = $n['Control_Attempt_1_When'];
    $Control_Attempt_1_Where = $n['Control_Attempt_1_Where'];
    $Control_Attempt_1_What = $n['Control_Attempt_1_What'];
    $Control_Attempt_1_Howmuch = $n['Control_Attempt_1_Howmuch'];
    $Control_Attempt_1_Withwho = $n['Control_Attempt_1_Withwho'];
    
    $Control_Attempt_2_When = $n['Control_Attempt_2_When'];
    $Control_Attempt_2_Where = $n['Control_Attempt_2_Where'];
    $Control_Attempt_2_What = $n['Control_Attempt_2_What'];
    $Control_Attempt_2_Howmuch = $n['Control_Attempt_2_Howmuch'];
    $Control_Attempt_2_Withwho = $n['Control_Attempt_2_Withwho'];
    
    $Control_Attempt_3_When = $n['Control_Attempt_3_When'];
    $Control_Attempt_3_Where = $n['Control_Attempt_3_Where'];
    $Control_Attempt_3_What = $n['Control_Attempt_3_What'];
    $Control_Attempt_3_Howmuch = $n['Control_Attempt_3_Howmuch'];
    $Control_Attempt_3_Withwho = $n['Control_Attempt_3_Withwho'];
    
    $Control_Attempt_4_When = $n['Control_Attempt_4_When'];
    $Control_Attempt_4_Where = $n['Control_Attempt_4_Where'];
    $Control_Attempt_4_What = $n['Control_Attempt_4_What'];
    $Control_Attempt_4_Howmuch = $n['Control_Attempt_4_Howmuch'];
    $Control_Attempt_4_Withwho = $n['Control_Attempt_4_Withwho'];
    
    $Control_Attempt_5_When = $n['Control_Attempt_5_When'];
    $Control_Attempt_5_Where = $n['Control_Attempt_5_Where'];
    $Control_Attempt_5_What = $n['Control_Attempt_5_What'];
    $Control_Attempt_5_Howmuch = $n['Control_Attempt_5_Howmuch'];
    $Control_Attempt_5_Withwho = $n['Control_Attempt_5_Withwho'];
    
    $Control_Loss_1_When = $n['Control_Loss_1_When'];
    $Control_Loss_1_Where = $n['Control_Loss_1_Where'];
    $Control_Loss_1_What = $n['Control_Loss_1_What'];
    $Control_Loss_1_Howmuch = $n['Control_Loss_1_Howmuch'];
    $Control_Loss_1_Withwho = $n['Control_Loss_1_Withwho'];
    
    $Control_Loss_2_When = $n['Control_Loss_2_When'];
    $Control_Loss_2_Where = $n['Control_Loss_2_Where'];
    $Control_Loss_2_What = $n['Control_Loss_2_What'];
    $Control_Loss_2_Howmuch = $n['Control_Loss_2_Howmuch'];
    $Control_Loss_2_Withwho = $n['Control_Loss_2_Withwho'];
    
    $Control_Loss_3_When = $n['Control_Loss_3_When'];
    $Control_Loss_3_Where = $n['Control_Loss_3_Where'];
    $Control_Loss_3_What = $n['Control_Loss_3_What'];
    $Control_Loss_3_Howmuch = $n['Control_Loss_3_Howmuch'];
    $Control_Loss_3_Withwho = $n['Control_Loss_3_Withwho'];
    
    $Control_Loss_4_When = $n['Control_Loss_4_When'];
    $Control_Loss_4_Where = $n['Control_Loss_4_Where'];
    $Control_Loss_4_What = $n['Control_Loss_4_What'];
    $Control_Loss_4_Howmuch = $n['Control_Loss_4_Howmuch'];
    $Control_Loss_4_Withwho = $n['Control_Loss_4_Withwho'];
    
    $Control_Loss_5_When = $n['Control_Loss_5_When'];
    $Control_Loss_5_Where = $n['Control_Loss_5_Where'];
    $Control_Loss_5_What = $n['Control_Loss_5_What'];
    $Control_Loss_5_Howmuch = $n['Control_Loss_5_Howmuch'];
    $Control_Loss_5_Withwho = $n['Control_Loss_5_Withwho'];
    
    $Destructive_1_When = $n['Destructive_1_When'];
    $Destructive_1_Where = $n['Destructive_1_Where'];
    $Destructive_1_What = $n['Destructive_1_What'];
    $Destructive_1_Howmuch = $n['Destructive_1_Howmuch'];
    $Destructive_1_Withwho = $n['Destructive_1_Withwho'];
    
    $Destructive_2_When = $n['Destructive_2_When'];
    $Destructive_2_Where = $n['Destructive_2_Where'];
    $Destructive_2_What = $n['Destructive_2_What'];
    $Destructive_2_Howmuch = $n['Destructive_2_Howmuch'];
    $Destructive_2_Withwho = $n['Destructive_2_Withwho'];
    
    $Destructive_3_When = $n['Destructive_3_When'];
    $Destructive_3_Where = $n['Destructive_3_Where'];
    $Destructive_3_What = $n['Destructive_3_What'];
    $Destructive_3_Howmuch = $n['Destructive_3_Howmuch'];
    $Destructive_3_Withwho = $n['Destructive_3_Withwho'];
    
    $Destructive_4_When = $n['Destructive_4_When'];
    $Destructive_4_Where = $n['Destructive_4_Where'];
    $Destructive_4_What = $n['Destructive_4_What'];
    $Destructive_4_Howmuch = $n['Destructive_4_Howmuch'];
    $Destructive_4_Withwho = $n['Destructive_4_Withwho'];
    
    $Destructive_5_When = $n['Destructive_5_When'];
    $Destructive_5_Where = $n['Destructive_5_Where'];
    $Destructive_5_What = $n['Destructive_5_What'];
    $Destructive_5_Howmuch = $n['Destructive_5_Howmuch'];
    $Destructive_5_Withwho = $n['Destructive_5_Withwho'];
    
    $Financial_1_When = $n['Financial_1_When'];
    $Financial_1_Where = $n['Financial_1_Where'];
    $Financial_1_What = $n['Financial_1_What'];
    $Financial_1_Howmuch = $n['Financial_1_Howmuch'];
    $Financial_1_Withwho = $n['Financial_1_Withwho'];
    
    $Financial_2_When = $n['Financial_2_When'];
    $Financial_2_Where = $n['Financial_2_Where'];
    $Financial_2_What = $n['Financial_2_What'];
    $Financial_2_Howmuch = $n['Financial_2_Howmuch'];
    $Financial_2_Withwho = $n['Financial_2_Withwho'];
    
    $Financial_3_When = $n['Financial_3_When'];
    $Financial_3_Where = $n['Financial_3_Where'];
    $Financial_3_What = $n['Financial_3_What'];
    $Financial_3_Howmuch = $n['Financial_3_Howmuch'];
    $Financial_3_Withwho = $n['Financial_3_Withwho'];
    
    $Financial_4_When = $n['Financial_4_When'];
    $Financial_4_Where = $n['Financial_4_Where'];
    $Financial_4_What = $n['Financial_4_What'];
    $Financial_4_Howmuch = $n['Financial_4_Howmuch'];
    $Financial_4_Withwho = $n['Financial_4_Withwho'];
    
    $Financial_5_When = $n['Financial_5_When'];
    $Financial_5_Where = $n['Financial_5_Where'];
    $Financial_5_What = $n['Financial_5_What'];
    $Financial_5_Howmuch = $n['Financial_5_Howmuch'];
    $Financial_5_Withwho = $n['Financial_5_Withwho'];
    
    $Social_1_When = $n['Social_1_When'];
    $Social_1_Where = $n['Social_1_Where'];
    $Social_1_What = $n['Social_1_What'];
    $Social_1_Howmuch = $n['Social_1_Howmuch'];
    $Social_1_Withwho = $n['Social_1_Withwho'];
    
    $Social_2_When = $n['Social_2_When'];
    $Social_2_Where = $n['Social_2_Where'];
    $Social_2_What = $n['Social_2_What'];
    $Social_2_Howmuch = $n['Social_2_Howmuch'];
    $Social_2_Withwho = $n['Social_2_Withwho'];
    
    $Social_3_When = $n['Social_3_When'];
    $Social_3_Where = $n['Social_3_Where'];
    $Social_3_What = $n['Social_3_What'];
    $Social_3_Howmuch = $n['Social_3_Howmuch'];
    $Social_3_Withwho = $n['Social_3_Withwho'];
    
    $Social_4_When = $n['Social_4_When'];
    $Social_4_Where = $n['Social_4_Where'];
    $Social_4_What = $n['Social_4_What'];
    $Social_4_Howmuch = $n['Social_4_Howmuch'];
    $Social_4_Withwho = $n['Social_4_Withwho'];
    
    $Social_5_When = $n['Social_5_When'];
    $Social_5_Where = $n['Social_5_Where'];
    $Social_5_What = $n['Social_5_What'];
    $Social_5_Howmuch = $n['Social_5_Howmuch'];
    $Social_5_Withwho = $n['Social_5_Withwho'];
    
    $Family_1_When = $n['Family_1_When'];
    $Family_1_Where = $n['Family_1_Where'];
    $Family_1_What = $n['Family_1_What'];
    $Family_1_Howmuch = $n['Family_1_Howmuch'];
    $Family_1_Withwho = $n['Family_1_Withwho'];
    
    $Family_2_When = $n['Family_2_When'];
    $Family_2_Where = $n['Family_2_Where'];
    $Family_2_What = $n['Family_2_What'];
    $Family_2_Howmuch = $n['Family_2_Howmuch'];
    $Family_2_Withwho = $n['Family_2_Withwho'];
    
    $Family_3_When = $n['Family_3_When'];
    $Family_3_Where = $n['Family_3_Where'];
    $Family_3_What = $n['Family_3_What'];
    $Family_3_Howmuch = $n['Family_3_Howmuch'];
    $Family_3_Withwho = $n['Family_3_Withwho'];
    
    $Family_4_When = $n['Family_4_When'];
    $Family_4_Where = $n['Family_4_Where'];
    $Family_4_What = $n['Family_4_What'];
    $Family_4_Howmuch = $n['Family_4_Howmuch'];
    $Family_4_Withwho = $n['Family_4_Withwho'];
    
    $Family_5_When = $n['Family_5_When'];
    $Family_5_Where = $n['Family_5_Where'];
    $Family_5_What = $n['Family_5_What'];
    $Family_5_Howmuch = $n['Family_5_Howmuch'];
    $Family_5_Withwho = $n['Family_5_Withwho'];
    
    $Health_1_When = $n['Health_1_When'];
    $Health_1_Where = $n['Health_1_Where'];
    $Health_1_What = $n['Health_1_What'];
    $Health_1_Howmuch = $n['Health_1_Howmuch'];
    $Health_1_Withwho = $n['Health_1_Withwho'];
    
    $Health_2_When = $n['Health_2_When'];
    $Health_2_Where = $n['Health_2_Where'];
    $Health_2_What = $n['Health_2_What'];
    $Health_2_Howmuch = $n['Health_2_Howmuch'];
    $Health_2_Withwho = $n['Health_2_Withwho'];
    
    $Health_3_When = $n['Health_3_When'];
    $Health_3_Where = $n['Health_3_Where'];
    $Health_3_What = $n['Health_3_What'];
    $Health_3_Howmuch = $n['Health_3_Howmuch'];
    $Health_3_Withwho = $n['Health_3_Withwho'];
    
    $Health_4_When = $n['Health_4_When'];
    $Health_4_Where = $n['Health_4_Where'];
    $Health_4_What = $n['Health_4_What'];
    $Health_4_Howmuch = $n['Health_4_Howmuch'];
    $Health_4_Withwho = $n['Health_4_Withwho'];
    
    $Health_5_When = $n['Health_5_When'];
    $Health_5_Where = $n['Health_5_Where'];
    $Health_5_What = $n['Health_5_What'];
    $Health_5_Howmuch = $n['Health_5_Howmuch'];
    $Health_5_Withwho = $n['Health_5_Withwho'];
    
    $Work_1_When = $n['Work_1_When'];
    $Work_1_Where = $n['Work_1_Where'];
    $Work_1_What = $n['Work_1_What'];
    $Work_1_Howmuch = $n['Work_1_Howmuch'];
    $Work_1_Withwho = $n['Work_1_Withwho'];
    
    $Work_2_When = $n['Work_2_When'];
    $Work_2_Where = $n['Work_2_Where'];
    $Work_2_What = $n['Work_2_What'];
    $Work_2_Howmuch = $n['Work_2_Howmuch'];
    $Work_2_Withwho = $n['Work_2_Withwho'];
    
    $Work_3_When = $n['Work_3_When'];
    $Work_3_Where = $n['Work_3_Where'];
    $Work_3_What = $n['Work_3_What'];
    $Work_3_Howmuch = $n['Work_3_Howmuch'];
    $Work_3_Withwho = $n['Work_3_Withwho'];
    
    $Work_4_When = $n['Work_4_When'];
    $Work_4_Where = $n['Work_4_Where'];
    $Work_4_What = $n['Work_4_What'];
    $Work_4_Howmuch = $n['Work_4_Howmuch'];
    $Work_4_Withwho = $n['Work_4_Withwho'];
    
    $Work_5_When = $n['Work_5_When'];
    $Work_5_Where = $n['Work_5_Where'];
    $Work_5_What = $n['Work_5_What'];
    $Work_5_Howmuch = $n['Work_5_Howmuch'];
    $Work_5_Withwho = $n['Work_5_Withwho'];
    
    $Spiritual_1_When = $n['Spiritual_1_When'];
    $Spiritual_1_Where = $n['Spiritual_1_Where'];
    $Spiritual_1_What = $n['Spiritual_1_What'];
    $Spiritual_1_Howmuch = $n['Spiritual_1_Howmuch'];
    $Spiritual_1_Withwho = $n['Spiritual_1_Withwho'];
    
    $Spiritual_2_When = $n['Spiritual_2_When'];
    $Spiritual_2_Where = $n['Spiritual_2_Where'];
    $Spiritual_2_What = $n['Spiritual_2_What'];
    $Spiritual_2_Howmuch = $n['Spiritual_2_Howmuch'];
    $Spiritual_2_Withwho = $n['Spiritual_2_Withwho'];
    
    $Spiritual_3_When = $n['Spiritual_3_When'];
    $Spiritual_3_Where = $n['Spiritual_3_Where'];
    $Spiritual_3_What = $n['Spiritual_3_What'];
    $Spiritual_3_Howmuch = $n['Spiritual_3_Howmuch'];
    $Spiritual_3_Withwho = $n['Spiritual_3_Withwho'];
    
    $Spiritual_4_When = $n['Spiritual_4_When'];
    $Spiritual_4_Where = $n['Spiritual_4_Where'];
    $Spiritual_4_What = $n['Spiritual_4_What'];
    $Spiritual_4_Howmuch = $n['Spiritual_4_Howmuch'];
    $Spiritual_4_Withwho = $n['Spiritual_4_Withwho'];
    
    $Spiritual_5_When = $n['Spiritual_5_When'];
    $Spiritual_5_Where = $n['Spiritual_5_Where'];
    $Spiritual_5_What = $n['Spiritual_5_What'];
    $Spiritual_5_Howmuch = $n['Spiritual_5_Howmuch'];
    $Spiritual_5_Withwho = $n['Spiritual_5_Withwho'];
    
    $Fears = $n['Fears'];
    $Old_ways = $n['Old_ways'];
    $Avoid = $n['Avoid'];
    $Change = $n['Change'];
    $Different = $n['Different'];
    
    $Marker = $n['Marker'];
    $Marker_Comments = $n['Marker_Comments'];
	}
?>

<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/fontawesome5/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">

<link rel="stylesheet" href="css/noteedit.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - 60 Stories - "));
</script>
	<script src="../enquiry/js/jquery.min.js"></script>
	<script src="js/60stories.js"></script>
	<script src="js/60stories1.js"></script>
<link rel="shortcut icon" href="Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="Images/papaicon.ico" type="image/x-icon">
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<style>
@font-face {

   font-family: 'myIndie' ;
   src: url('/enquiry/fonts/Indie_Flower/IndieFlower-Regular.ttf') format('truetype');

}
      buttoncomplete{
      width: 125px;
      padding: 5px;
      border: none;
      border-radius: 5px; 
      color: orange;
      background: salmon;
      font-size: 14px;
      cursor: pointer;
      }
      buttoncomplete:hover {
      color:yellow;
      background: orange;
      }
body {
  max-width: 640px;
  margin-left: auto;
  margin-right: auto;
  padding-left: 16px;
  padding-right: 16px;
}
.wrapper {
  max-width: 640px;
  margin-left: auto;
  margin-right: auto;
  padding-left: 16px;
  padding-right: 16px;
}

textarea#area {
    width: 480px;
    height: 100px;
    padding: 10px;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12px
/*    padding: 0 0 0 60px; */

    line-height: 30px;
    box-sizing: border-box;
 /*   background: #fff url("Documents/Pictures/notepad.jpg") no-repeat -75px -160px */
    background: #fff url("Documents/Pictures/notepadmid.jpg") no-repeat -50px -160px;
}
textarea#storyarea {
    width: 480px;
    height: 500px;
    padding: 10px;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12px
/*    padding: 0 0 0 60px; */

    line-height: 30px;
    box-sizing: border-box;
 /*   background: #fff url("Documents/Pictures/notepad.jpg") no-repeat -75px -160px */
    background: #fff url("Documents/Pictures/notepadmid.jpg") no-repeat -50px -160px;
}
      h3 {
      position: absolute;
      margin: 0;
      font-family: myIndie, Arial, sans-serif;
      font-size: 32px;
      color: green;
      z-index: 1;
      }
      h4 {
      position: absolute;
      margin: 0;
      font-family: myIndie, Arial, sans-serif;
      font-size: 20px;
      color: green;
      z-index: 1;
      }
      .testbox {
      display: flex;
      justify-content: center;
      align-items: center;
      height: inherit;
      padding: 20px;
      }
      buttonstart{
      width: 125px;
      padding: 5px;
      border: none;
      border-radius: 5px; 
      color: white;
      background: blue;
      font-size: 14px;
      cursor: pointer;
      }
      buttonstart:hover {
      color:blue;
      background: lightblue;
      }
      buttonupdate{
      width: 125px;
      padding: 5px;
      border: none;
      border-radius: 5px; 
      color: white;
      background: green;
      font-size: 14px;
      cursor: pointer;
      }
      buttonupdate:hover {
      color:green;
      background: lightgreen;
      }
</style>
</head>
<body>
<!-- experiment -->
        <div class="banner">
	   <h3>        papa Treatment Centre  </h3>
	</div>
	
        <div class="bannerall1">
	<h1> <font face="Arial, sans-serif"><font size="4" style="font-size: 22pt" color="brown"><b>Step 1</font></h1><br><br>
<?php if (isset($login) && ($login != ''))
{ ?>
	<font face="Arial, sans-serif"><font size="4" style="font-size: 18pt" color="brown"><?php echo $Name  . $Issued . $Allocater ?> </b></font></i>
	</div>
<a href="online.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/step_60.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_60.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>

<?php } ?>
<!-- experiment -->
<?php if (isset($operator) && ($operator != ''))
{ ?>
	<font face="Arial, sans-serif"><font size="4" style="font-size: 14pt" color="lightgreen"><?php echo $Name  . $Issued . $Allocater . "</b></i><br>Being marked by: <b>" . $_SESSION['username'] . "</font></b>" ?>
	</div>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/step_60.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<?php } ?>




<?php 
if (isset($Start_Date) && ($Start_Date != ''))
{
echo "<h4>Start Date " . $Start_Date . "</h4><br>";
?>
	<div class="wrapper">

	<h1>Step 1:
 “We Admitted that we were
Powerless and that our lives had
become Unmanageable”</h1>
  <form id="Principles" class="form" method = "post" action="Principlesserver.php">

      <?php echo "<font face='Arial, sans-serif'><font size='4' style='font-size: 14pt'><b><i>What are the Principles of Recovery?</b></i><br>" ;
?>
<textarea id="area" name="Principles" onchange="savePrinciples(this);" value="<?php echo $Principles ?>"><?php echo $Principles ?>
</textarea>
<br>
      <?php echo "<b><i>What is the meaning of “Powerlessness” to you?</b></i><br>" ?>
<textarea id="area" name="Powerless" onchange="savePowerless(this);" value="<?php echo $Powerless ?>"><?php echo $Powerless ?>
</textarea>
<br>
     <?php echo "<b><i>What does the word “Unmanageability” mean to you?</b></i><br></font?>" ?>
<textarea id="area" name="Unmanageable" onchange="saveUnmanageable(this);" value="<?php echo $Unmanageable ?>"><?php echo $Unmanageable ?>
</textarea>
<br>
<h2>
60 Stories:
In the forms below, write 5 Stories per Sub heading:
Remember to include your realisation in the form below each
story.
</h2>
<h1><u>POWERLESSNESS:</h1></u>
<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt"><i>Write how you are powerless over your addiction based on the following categories:</i></font><br>
<h2>1. Dangerous Situations <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_1_When" onchange="saveDanger_1_When(this);" value="<?php echo $Danger_1_When ?>"><?php echo $Danger_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_1_Where" onchange="saveDanger_1_Where(this);" value="<?php echo $Danger_1_Where ?>"><?php echo $Danger_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_1_What" onchange="saveDanger_1_What(this);" value="<?php echo $Danger_1_What ?>"><?php echo $Danger_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_1_Howmuch" onchange="saveDanger_1_Howmuch(this);" value="<?php echo $Danger_1_Howmuch ?>"><?php echo $Danger_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_1_Withwho" onchange="saveDanger_1_Withwho(this);" value="<?php echo $Danger_1_Withwho ?>"><?php echo $Danger_1_Withwho ?>
</textarea>
<br>

<h2>1. Dangerous Situations <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_2_When" onchange="saveDanger_2_When(this);" value="<?php echo $Danger_2_When ?>"><?php echo $Danger_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_2_Where" onchange="saveDanger_2_Where(this);" value="<?php echo $Danger_2_Where ?>"><?php echo $Danger_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_2_What" onchange="saveDanger_2_What(this);" value="<?php echo $Danger_2_What ?>"><?php echo $Danger_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_2_Howmuch" onchange="saveDanger_2_Howmuch(this);" value="<?php echo $Danger_2_Howmuch ?>"><?php echo $Danger_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_2_Withwho" onchange="saveDanger_2_Withwho(this);" value="<?php echo $Danger_2_Withwho ?>"><?php echo $Danger_2_Withwho ?>
</textarea>
<br>

<h2>1. Dangerous Situations <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_3_When" onchange="saveDanger_3_When(this);" value="<?php echo $Danger_3_When ?>"><?php echo $Danger_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_3_Where" onchange="saveDanger_3_Where(this);" value="<?php echo $Danger_3_Where ?>"><?php echo $Danger_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>";?>

<textarea id="storyarea" name="Danger_3_What" onchange="saveDanger_3_What(this);" value="<?php echo $Danger_3_What ?>"><?php echo $Danger_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_3_Howmuch" onchange="saveDanger_3_Howmuch(this);" value="<?php echo $Danger_3_Howmuch ?>"><?php echo $Danger_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_3_Withwho" onchange="saveDanger_3_Withwho(this);" value="<?php echo $Danger_3_Withwho ?>"><?php echo $Danger_3_Withwho ?>
</textarea>
<br>

<h2>1. Dangerous Situations <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_4_When" onchange="saveDanger_4_When(this);" value="<?php echo $Danger_4_When ?>"><?php echo $Danger_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_4_Where" onchange="saveDanger_4_Where(this);" value="<?php echo $Danger_4_Where ?>"><?php echo $Danger_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_4_What" onchange="saveDanger_4_What(this);" value="<?php echo $Danger_4_What ?>"><?php echo $Danger_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_4_Howmuch" onchange="saveDanger_4_Howmuch(this);" value="<?php echo $Danger_4_Howmuch ?>"><?php echo $Danger_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_4_Withwho" onchange="saveDanger_4_Withwho(this);" value="<?php echo $Danger_4_Withwho ?>"><?php echo $Danger_4_Withwho ?>
</textarea>
<br>

<h2>1. Dangerous Situations <b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_5_When" onchange="saveDanger_5_When(this);" value="<?php echo $Danger_5_When ?>"><?php echo $Danger_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_5_Where" onchange="saveDanger_5_Where(this);" value="<?php echo $Danger_5_Where ?>"><?php echo $Danger_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_5_What" onchange="saveDanger_5_What(this);" value="<?php echo $Danger_5_What ?>"><?php echo $Danger_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_5_Howmuch" onchange="saveDanger_5_Howmuch(this);" value="<?php echo $Danger_5_Howmuch ?>"><?php echo $Danger_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Danger_5_Withwho" onchange="saveDanger_5_Withwho(this);" value="<?php echo $Danger_5_Withwho ?>"><?php echo $Danger_5_Withwho ?>
</textarea>
<br>

<h2>2. Pre-Occupation <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_1_When" onchange="savePreoccupation_1_When(this);" value="<?php echo $Preoccupation_1_When ?>"><?php echo $Preoccupation_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_1_Where" onchange="savePreoccupation_1_Where(this);" value="<?php echo $Preoccupation_1_Where ?>"><?php echo $Preoccupation_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_1_What" onchange="savePreoccupation_1_What(this);" value="<?php echo $Preoccupation_1_What ?>"><?php echo $Preoccupation_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_1_Howmuch" onchange="savePreoccupation_1_Howmuch(this);" value="<?php echo $Preoccupation_1_Howmuch ?>"><?php echo $Preoccupation_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_1_Withwho" onchange="savePreoccupation_1_Withwho(this);" value="<?php echo $Preoccupation_1_Withwho ?>"><?php echo $Preoccupation_1_Withwho ?>
</textarea>
<br>

<h2>2. Pre-Occupation <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_2_When" onchange="savePreoccupation_2_When(this);" value="<?php echo $Preoccupation_2_When ?>"><?php echo $Preoccupation_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_2_Where" onchange="savePreoccupation_2_Where(this);" value="<?php echo $Preoccupation_2_Where ?>"><?php echo $Preoccupation_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_2_What" onchange="savePreoccupation_2_What(this);" value="<?php echo $Preoccupation_2_What ?>"><?php echo $Preoccupation_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_2_Howmuch" onchange="savePreoccupation_2_Howmuch(this);" value="<?php echo $Preoccupation_2_Howmuch ?>"><?php echo $Preoccupation_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_2_Withwho" onchange="savePreoccupation_2_Withwho(this);" value="<?php echo $Preoccupation_2_Withwho ?>"><?php echo $Preoccupation_2_Withwho ?>
</textarea>
<br>

<h2>2. Pre-Occupation <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_3_When" onchange="savePreoccupation_3_When(this);" value="<?php echo $Preoccupation_3_When ?>"><?php echo $Preoccupation_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_3_Where" onchange="savePreoccupation_3_Where(this);" value="<?php echo $Preoccupation_3_Where ?>"><?php echo $Preoccupation_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_3_What" onchange="savePreoccupation_3_What(this);" value="<?php echo $Preoccupation_3_What ?>"><?php echo $Preoccupation_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_3_Howmuch" onchange="savePreoccupation_3_Howmuch(this);" value="<?php echo $Preoccupation_3_Howmuch ?>"><?php echo $Preoccupation_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_3_Withwho" onchange="savePreoccupation_3_Withwho(this);" value="<?php echo $Preoccupation_3_Withwho ?>"><?php echo $Preoccupation_3_Withwho ?>
</textarea>
<br>

<h2>2. Pre-Occupation <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_4_When" onchange="savePreoccupation_4_When(this);" value="<?php echo $Preoccupation_4_When ?>"><?php echo $Preoccupation_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_4_Where" onchange="savePreoccupation_4_Where(this);" value="<?php echo $Preoccupation_4_Where ?>"><?php echo $Preoccupation_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_4_What" onchange="savePreoccupation_4_What(this);" value="<?php echo $Preoccupation_4_What ?>"><?php echo $Preoccupation_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_4_Howmuch" onchange="savePreoccupation_4_Howmuch(this);" value="<?php echo $Preoccupation_4_Howmuch ?>"><?php echo $Preoccupation_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_4_Withwho" onchange="savePreoccupation_4_Withwho(this);" value="<?php echo $Preoccupation_4_Withwho ?>"><?php echo $Preoccupation_4_Withwho ?>
</textarea>
<br>

<h2>2. Pre-Occupation <b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_5_When" onchange="savePreoccupation_5_When(this);" value="<?php echo $Preoccupation_5_When ?>"><?php echo $Preoccupation_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_5_Where" onchange="savePreoccupation_5_Where(this);" value="<?php echo $Preoccupation_5_Where ?>"><?php echo $Preoccupation_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_5_What" onchange="savePreoccupation_5_What(this);" value="<?php echo $Preoccupation_5_What ?>"><?php echo $Preoccupation_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_5_Howmuch" onchange="savePreoccupation_5_Howmuch(this);" value="<?php echo $Preoccupation_5_Howmuch ?>"><?php echo $Preoccupation_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Preoccupation_5_Withwho" onchange="savePreoccupation_5_Withwho(this);" value="<?php echo $Preoccupation_5_Withwho ?>"><?php echo $Preoccupation_5_Withwho ?>
</textarea>
<br>

<h2>3. Relapses <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_1_When" onchange="saveRelapses_1_When(this);" value="<?php echo $Relapses_1_When ?>"><?php echo $Relapses_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_1_Where" onchange="saveRelapses_1_Where(this);" value="<?php echo $Relapses_1_Where ?>"><?php echo $Relapses_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_1_What" onchange="saveRelapses_1_What(this);" value="<?php echo $Relapses_1_What ?>"><?php echo $Relapses_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_1_Howmuch" onchange="saveRelapses_1_Howmuch(this);" value="<?php echo $Relapses_1_Howmuch ?>"><?php echo $Relapses_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_1_Withwho" onchange="saveRelapses_1_Withwho(this);" value="<?php echo $Relapses_1_Withwho ?>"><?php echo $Relapses_1_Withwho ?>
</textarea>
<br>

<h2>3. Relapses <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_2_When" onchange="saveRelapses_2_When(this);" value="<?php echo $Relapses_2_When ?>"><?php echo $Relapses_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_2_Where" onchange="saveRelapses_2_Where(this);" value="<?php echo $Relapses_2_Where ?>"><?php echo $Relapses_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_2_What" onchange="saveRelapses_2_What(this);"<?php echo $Relapses_2_What ?>"><?php echo $Relapses_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_2_Howmuch" onchange="saveRelapses_2_Howmuch(this);" value="<?php echo $Relapses_2_Howmuch ?>"><?php echo $Relapses_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_2_Withwho" onchange="saveRelapses_2_Withwho(this);" value="<?php echo $Relapses_2_Withwho ?>"><?php echo $Relapses_2_Withwho ?>
</textarea>
<br>

<h2>3. Relapses <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_3_When" onchange="saveRelapses_3_When(this);" value="<?php echo $Relapses_3_When ?>"><?php echo $Relapses_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_3_Where" onchange="saveRelapses_3_Where(this);" value="<?php echo $Relapses_3_Where ?>"><?php echo $Relapses_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_3_What" onchange="saveRelapses_3_What(this);" value="<?php echo $Relapses_3_What ?>"><?php echo $Relapses_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_3_Howmuch" onchange="saveRelapses_3_Howmuch(this);" value="<?php echo $Relapses_3_Howmuch ?>"><?php echo $Relapses_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_3_Withwho" onchange="saveRelapses_3_Withwho(this);" value="<?php echo $Relapses_3_Withwho ?>"><?php echo $Relapses_3_Withwho ?>
</textarea>
<br>

<h2>3. Relapses <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_4_When" onchange="saveRelapses_4_When(this);" value="<?php echo $Relapses_4_When ?>"><?php echo $Relapses_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_4_Where" onchange="saveRelapses_4_Where(this);" value="<?php echo $Relapses_4_Where ?>"><?php echo $Relapses_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_4_What" onchange="saveRelapses_4_What(this);" value="<?php echo $Relapses_4_What ?>"><?php echo $Relapses_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_4_Howmuch" onchange="saveRelapses_4_Howmuch(this);" value="<?php echo $Relapses_4_Howmuch ?>"><?php echo $Relapses_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_4_Withwho" onchange="saveRelapses_4_Withwho(this);" value="<?php echo $Relapses_4_Withwho ?>"><?php echo $Relapses_4_Withwho ?>
</textarea>
<br>

<h2>3. Relapses <b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_5_When" onchange="saveRelapses_5_When(this);" value="<?php echo $Relapses_5_When ?>"><?php echo $Relapses_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_5_Where" onchange="saveRelapses_5_Where(this);" value="<?php echo $Relapses_5_Where ?>"><?php echo $Relapses_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_5_What" onchange="saveRelapses_5_What(this);" value="<?php echo $Relapses_5_What ?>"><?php echo $Relapses_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_5_Howmuch" onchange="saveRelapses_5_Howmuch(this);" value="<?php echo $Relapses_5_Howmuch ?>"><?php echo $Relapses_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Relapses_5_Withwho" onchange="saveRelapses_5_Withwho(this);" value="<?php echo $Relapses_5_Withwho ?>"><?php echo $Relapses_5_Withwho ?>
</textarea>
<br>

<h2>4. Attempts to Control <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_1_When" onchange="saveControl_Attempt_1_When(this);" value="<?php echo $Control_Attempt_1_When ?>"><?php echo $Control_Attempt_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_1_Where" onchange="saveControl_Attempt_1_Where(this);" value="<?php echo $Control_Attempt_1_Where ?>"><?php echo $Control_Attempt_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_1_What" onchange="saveControl_Attempt_1_What(this);" value="<?php echo $Control_Attempt_1_What ?>"><?php echo $Control_Attempt_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_1_Howmuch" onchange="saveControl_Attempt_1_Howmuch(this);" value="<?php echo $Control_Attempt_1_Howmuch ?>"><?php echo $Control_Attempt_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_1_Withwho" onchange="saveControl_Attempt_1_Withwho(this);" value="<?php echo $Control_Attempt_1_Withwho ?>"><?php echo $Control_Attempt_1_Withwho ?>
</textarea>
<br>

<h2>4. Attempts to Control <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_2_When" onchange="saveControl_Attempt_2_When(this);" value="<?php echo $Control_Attempt_2_When ?>"><?php echo $Control_Attempt_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_2_Where" onchange="saveControl_Attempt_2_Where(this);" value="<?php echo $Control_Attempt_2_Where ?>"><?php echo $Control_Attempt_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_2_What" onchange="saveControl_Attempt_2_What(this);" value="<?php echo $Control_Attempt_2_What ?>"><?php echo $Control_Attempt_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_2_Howmuch" onchange="saveControl_Attempt_2_Howmuch(this);" value="<?php echo $Control_Attempt_2_Howmuch ?>"><?php echo $Control_Attempt_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_2_Withwho" onchange="saveControl_Attempt_2_Withwho(this);" value="<?php echo $Control_Attempt_2_Withwho ?>"><?php echo $Control_Attempt_2_Withwho ?>
</textarea>
<br>

<h2>4. Attempts to Control <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_3_When" onchange="saveControl_Attempt_3_When(this);" value="<?php echo $Control_Attempt_3_When ?>"><?php echo $Control_Attempt_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_3_Where" onchange="saveControl_Attempt_3_Where(this);" value="<?php echo $Control_Attempt_3_Where ?>"><?php echo $Control_Attempt_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_3_What" onchange="saveControl_Attempt_3_What(this);" value="<?php echo $Control_Attempt_3_What ?>"><?php echo $Control_Attempt_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_3_Howmuch" onchange="saveControl_Attempt_3_Howmuch(this);" value="<?php echo $Control_Attempt_3_Howmuch ?>"><?php echo $Control_Attempt_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_3_Withwho" onchange="saveControl_Attempt_3_Withwho(this);" value="<?php echo $Control_Attempt_3_Withwho ?>"><?php echo $Control_Attempt_3_Withwho ?>
</textarea>
<br>

<h2>4. Attempts to Control <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_4_When" onchange="saveControl_Attempt_4_When(this);" value="<?php echo $Control_Attempt_4_When ?>"><?php echo $Control_Attempt_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_4_Where" onchange="saveControl_Attempt_4_Where(this);" value="<?php echo $Control_Attempt_4_Where ?>"><?php echo $Control_Attempt_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_4_What" onchange="saveControl_Attempt_4_What(this);" value="<?php echo $Control_Attempt_4_What ?>"><?php echo $Control_Attempt_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_4_Howmuch" onchange="saveControl_Attempt_4_Howmuch(this);" value="<?php echo $Control_Attempt_4_Howmuch ?>"><?php echo $Control_Attempt_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_4_Withwho" onchange="saveControl_Attempt_4_Withwho(this);" value="<?php echo $Control_Attempt_4_Withwho ?>"><?php echo $Control_Attempt_4_Withwho ?>
</textarea>
<br>

<h2>4. Attempts to Control<b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_5_When" onchange="saveControl_Attempt_5_When(this);" value="<?php echo $Control_Attempt_5_When ?>"><?php echo $Control_Attempt_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_5_Where" onchange="saveControl_Attempt_5_Where(this);" value="<?php echo $Control_Attempt_5_Where ?>"><?php echo $Control_Attempt_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_5_What" onchange="saveControl_Attempt_5_What(this);" value="<?php echo $Control_Attempt_5_What ?>"><?php echo $Control_Attempt_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_5_Howmuch" onchange="saveControl_Attempt_5_Howmuch(this);" value="<?php echo $Control_Attempt_5_Howmuch ?>"><?php echo $Control_Attempt_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Attempt_5_Withwho" onchange="saveControl_Attempt_5_Withwho(this);" value="<?php echo $Control_Attempt_5_Withwho ?>"><?php echo $Control_Attempt_5_Withwho ?>
</textarea>
<br>

<h2>5. Loss of Control <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_1_When" onchange="saveControl_Loss_1_When(this);" value="<?php echo $Control_Loss_1_When ?>"><?php echo $Control_Loss_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_1_Where" onchange="saveControl_Loss_1_Where(this);" value="<?php echo $Control_Loss_1_Where ?>"><?php echo $Control_Loss_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_1_What" onchange="saveControl_Loss_1_What(this);" value="<?php echo $Control_Loss_1_What ?>"><?php echo $Control_Loss_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_1_Howmuch" onchange="saveControl_Loss_1_Howmuch(this);" value="<?php echo $Control_Loss_1_Howmuch ?>"><?php echo $Control_Loss_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_1_Withwho" onchange="saveControl_Loss_1_Withwho(this);" value="<?php echo $Control_Loss_1_Withwho ?>"><?php echo $Control_Loss_1_Withwho ?>
</textarea>
<br>

<h2>5. Loss of Control <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_2_When" onchange="saveControl_Loss_2_When(this);" value="<?php echo $Control_Loss_2_When ?>"><?php echo $Control_Loss_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_2_Where" onchange="saveControl_Loss_2_Where(this);" value="<?php echo $Control_Loss_2_Where ?>"><?php echo $Control_Loss_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_2_What" onchange="saveControl_Loss_2_What(this);" value="<?php echo $Control_Loss_2_What ?>"><?php echo $Control_Loss_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_2_Howmuch" onchange="saveControl_Loss_2_Howmuch(this);" value="<?php echo $Control_Loss_2_Howmuch ?>"><?php echo $Control_Loss_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_2_Withwho" onchange="saveControl_Loss_2_Withwho(this);" value="<?php echo $Control_Loss_2_Withwho ?>"><?php echo $Control_Loss_2_Withwho ?>
</textarea>
<br>

<h2>5. Loss of Control <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_3_When" onchange="saveControl_Loss_3_When(this);" value="<?php echo $Control_Loss_3_When ?>"><?php echo $Control_Loss_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_3_Where" onchange="saveControl_Loss_3_Where(this);" value="<?php echo $Control_Loss_3_Where ?>"><?php echo $Control_Loss_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_3_What" onchange="saveControl_Loss_3_What(this);" value="<?php echo $Control_Loss_3_What ?>"><?php echo $Control_Loss_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_3_Howmuch" onchange="saveControl_Loss_3_Howmuch(this);" value="<?php echo $Control_Loss_3_Howmuch ?>"><?php echo $Control_Loss_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_3_Withwho" onchange="saveControl_Loss_3_Withwho(this);" value="<?php echo $Control_Loss_3_Withwho ?>"><?php echo $Control_Loss_3_Withwho ?>
</textarea>
<br>

<h2>5. Loss of Control <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_4_When" onchange="saveControl_Loss_4_When(this);" value="<?php echo $Control_Loss_4_When ?>"><?php echo $Control_Loss_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_4_Where" onchange="saveControl_Loss_4_Where(this);" value="<?php echo $Control_Loss_4_Where ?>"><?php echo $Control_Loss_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_4_What" onchange="saveControl_Loss_4_What(this);" value="<?php echo $Control_Loss_4_What ?>"><?php echo $Control_Loss_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_4_Howmuch" onchange="saveControl_Loss_4_Howmuch(this);" value="<?php echo $Control_Loss_4_Howmuch ?>"><?php echo $Control_Loss_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_4_Withwho" onchange="saveControl_Loss_4_Withwho(this);" value="<?php echo $Control_Loss_4_Withwho ?>"><?php echo $Control_Loss_4_Withwho ?>
</textarea>
<br>

<h2>5. Loss of Control<b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_5_When" onchange="saveControl_Loss_5_When(this);" value="<?php echo $Control_Loss_5_When ?>"><?php echo $Control_Loss_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_5_Where" onchange="saveControl_Loss_5_Where(this);" value="<?php echo $Control_Loss_5_Where ?>"><?php echo $Control_Loss_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_5_What" onchange="saveControl_Loss_5_What(this);" value="<?php echo $Control_Loss_5_What ?>"><?php echo $Control_Loss_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_5_Howmuch" onchange="saveControl_Loss_5_Howmuch(this);" value="<?php echo $Control_Loss_5_Howmuch ?>"><?php echo $Control_Loss_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Control_Loss_5_Withwho" onchange="saveControl_Loss_5_Withwho(this);" value="<?php echo $Control_Loss_5_Withwho ?>"><?php echo $Control_Loss_5_Withwho ?>
</textarea>
<br>


<h2>6. Self-Destructive Behaviour <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_1_When" onchange="saveDestructive_1_When(this);"  value="<?php echo $Destructive_1_When ?>"><?php echo $Destructive_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_1_Where" onchange="saveDestructive_1_Where(this);"  value="<?php echo $Destructive_1_Where ?>"><?php echo $Destructive_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_1_What" onchange="saveDestructive_1_What(this);"  value="<?php echo $Destructive_1_What ?>"><?php echo $Destructive_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_1_Howmuch" onchange="saveDestructive_1_Howmuch(this);"  value="<?php echo $Destructive_1_Howmuch ?>"><?php echo $Destructive_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_1_Withwho" onchange="saveDestructive_1_Withwho(this);"  value="<?php echo $Destructive_1_Withwho ?>"><?php echo $Destructive_1_Withwho ?>
</textarea>
<br>

<h2>6. Self-Destructive Behaviour <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_2_When" onchange="saveDestructive_2_When(this);"  value="<?php echo $Destructive_2_When ?>"><?php echo $Destructive_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_2_Where" onchange="saveDestructive_2_Where(this);" value="<?php echo $Destructive_2_Where ?>"><?php echo $Destructive_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_2_What" onchange="saveDestructive_2_What(this);"  value="<?php echo $Destructive_2_What ?>"><?php echo $Destructive_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_2_Howmuch" onchange="saveDestructive_2_Howmuch(this);" value="<?php echo $Destructive_2_Howmuch ?>"><?php echo $Destructive_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_2_Withwho" onchange="saveDestructive_2_Withwho(this);" value="<?php echo $Destructive_2_Withwho ?>"><?php echo $Destructive_2_Withwho ?>
</textarea>
<br>

<h2>6. Self-Destructive Behaviour <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_3_When" onchange="saveDestructive_3_When(this);"  value="<?php echo $Destructive_3_When ?>"><?php echo $Destructive_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_3_Where" onchange="saveDestructive_3_Where(this);" value="<?php echo $Destructive_3_Where ?>"><?php echo $Destructive_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_3_What" onchange="saveDestructive_3_What(this);"  value="<?php echo $Destructive_3_What ?>"><?php echo $Destructive_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_3_Howmuch" onchange="saveDestructive_3_Howmuch(this);" value="<?php echo $Destructive_3_Howmuch ?>"><?php echo $Destructive_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_3_Withwho" onchange="saveDestructive_3_Withwho(this);" value="<?php echo $Destructive_3_Withwho ?>"><?php echo $Destructive_3_Withwho ?>
</textarea>
<br>

<h2>6. Self-Destructive Behaviour <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_4_When" onchange="saveDestructive_4_When(this);"  value="<?php echo $Destructive_4_When ?>"><?php echo $Destructive_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_4_Where" onchange="saveDestructive_4_Where(this);" value="<?php echo $Destructive_4_Where ?>"><?php echo $Destructive_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_4_What" onchange="saveDestructive_4_What(this);"  value="<?php echo $Destructive_4_What ?>"><?php echo $Destructive_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_4_Howmuch" onchange="saveDestructive_4_Howmuch(this);" value="<?php echo $Destructive_4_Howmuch ?>"><?php echo $Destructive_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_4_Withwho" onchange="saveDestructive_4_Withwho(this);" value="<?php echo $Destructive_4_Withwho ?>"><?php echo $Destructive_4_Withwho ?>
</textarea>
<br>

<h2>6. Self-Destructive Behaviour<b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_5_When" onchange="saveDestructive_5_When(this);"  value="<?php echo $Destructive_5_When ?>"><?php echo $Destructive_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_5_Where" onchange="saveDestructive_5_Where(this);" value="<?php echo $Destructive_5_Where ?>"><?php echo $Destructive_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_5_What" onchange="saveDestructive_5_What(this);"  value="<?php echo $Destructive_5_What ?>"><?php echo $Destructive_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_5_Howmuch" onchange="saveDestructive_5_Howmuch(this);" value="<?php echo $Destructive_5_Howmuch ?>"><?php echo $Destructive_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Destructive_5_Withwho" onchange="saveDestructive_5_Withwho(this);" value="<?php echo $Destructive_5_Withwho ?>"><?php echo $Destructive_5_Withwho ?>
</textarea>
<br>

<h1><u>UNMANAGEABILTY:</h1></u>
<font face="Arial, sans-serif"><font size="2" style="font-size: 10pt"><i>Write how your life has become unmanageable in the following categories:</i></font><br>

<h2>1. Financial <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_1_When" onchange="saveFinancial_1_When(this);" value="<?php echo $Financial_1_When ?>"><?php echo $Financial_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_1_Where" onchange="saveFinancial_1_Where(this);" value="<?php echo $Financial_1_Where ?>"><?php echo $Financial_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_1_What" onchange="saveFinancial_1_What(this);" value="<?php echo $Financial_1_What ?>"><?php echo $Financial_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_1_Howmuch" onchange="saveFinancial_1_Howmuch(this);" value="<?php echo $Financial_1_Howmuch ?>"><?php echo $Financial_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_1_Withwho" onchange="saveFinancial_1_Withwho(this);" value="<?php echo $Financial_1_Withwho ?>"><?php echo $Financial_1_Withwho ?>
</textarea>
<br>

<h2>1. Financial <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_2_When" onchange="saveFinancial_2_When(this);" value="<?php echo $Financial_2_When ?>"><?php echo $Financial_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_2_Where" onchange="saveFinancial_2_Where(this);" value="<?php echo $Financial_2_Where ?>"><?php echo $Financial_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_2_What" onchange="saveFinancial_2_What(this);" value="<?php echo $Financial_2_What ?>"><?php echo $Financial_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_2_Howmuch" onchange="saveFinancial_2_Howmuch(this);" value="<?php echo $Financial_2_Howmuch ?>"><?php echo $Financial_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_2_Withwho" onchange="saveFinancial_2_Withwho(this);" value="<?php echo $Financial_2_Withwho ?>"><?php echo $Financial_2_Withwho ?>
</textarea>
<br>

<h2>1. Financial <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_3_When" onchange="saveFinancial_3_When(this);" value="<?php echo $Financial_3_When ?>"><?php echo $Financial_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_3_Where" onchange="saveFinancial_3_Where(this);" value="<?php echo $Financial_3_Where ?>"><?php echo $Financial_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_3_What" onchange="saveFinancial_3_What(this);" value="<?php echo $Financial_3_What ?>"><?php echo $Financial_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_3_Howmuch" onchange="saveFinancial_3_Howmuch(this);" value="<?php echo $Financial_3_Howmuch ?>"><?php echo $Financial_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_3_Withwho" onchange="saveFinancial_3_Withwho(this);" value="<?php echo $Financial_3_Withwho ?>"><?php echo $Financial_3_Withwho ?>
</textarea>
<br>

<h2>1. Financial <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_4_When" onchange="saveFinancial_4_When(this);" value="<?php echo $Financial_4_When ?>"><?php echo $Financial_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_4_Where" onchange="saveFinancial_4_Where(this);" value="<?php echo $Financial_4_Where ?>"><?php echo $Financial_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_4_What" onchange="saveFinancial_4_What(this);" value="<?php echo $Financial_4_What ?>"><?php echo $Financial_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_4_Howmuch" onchange="saveFinancial_4_Howmuch(this);" value="<?php echo $Financial_4_Howmuch ?>"><?php echo $Financial_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_4_Withwho" onchange="saveFinancial_4_Withwho(this);" value="<?php echo $Financial_4_Withwho ?>"><?php echo $Financial_4_Withwho ?>
</textarea>
<br>

<h2>1. Financial <b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_5_When" onchange="saveFinancial_5_When(this);" value="<?php echo $Financial_5_When ?>"><?php echo $Financial_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_5_Where" onchange="saveFinancial_5_Where(this);" value="<?php echo $Financial_5_Where ?>"><?php echo $Financial_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_5_What" onchange="saveFinancial_5_What(this);" value="<?php echo $Financial_5_What ?>"><?php echo $Financial_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_5_Howmuch" onchange="saveFinancial_5_Howmuch(this);" value="<?php echo $Financial_5_Howmuch ?>"><?php echo $Financial_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Financial_5_Withwho" onchange="saveFinancial_5_Withwho(this);" value="<?php echo $Financial_5_Withwho ?>"><?php echo $Financial_5_Withwho ?>
</textarea>
<br>

<h2>2. Social <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Social_1_When" onchange="saveSocial_1_When(this);" value="<?php echo $Social_1_When ?>"><?php echo $Social_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Social_1_Where" onchange="saveSocial_1_Where(this);" value="<?php echo $Social_1_Where ?>"><?php echo $Social_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Social_1_What" onchange="saveSocial_1_What(this);" value="<?php echo $Social_1_What ?>"><?php echo $Social_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Social_1_Howmuch" onchange="saveSocial_1_Howmuch(this);" value="<?php echo $Social_1_Howmuch ?>"><?php echo $Social_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Social_1_Withwho" onchange="saveSocial_1_Withwho(this);" value="<?php echo $Social_1_Withwho ?>"><?php echo $Social_1_Withwho ?>
</textarea>
<br>

<h2>2. Social <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Social_2_When" onchange="saveSocial_2_When(this);" value="<?php echo $Social_2_When ?>"><?php echo $Social_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Social_2_Where" onchange="saveSocial_2_Where(this);" value="<?php echo $Social_2_Where ?>"><?php echo $Social_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Social_2_What" onchange="saveSocial_2_What(this);" value="<?php echo $Social_2_What ?>"><?php echo $Social_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Social_2_Howmuch" onchange="saveSocial_2_Howmuch(this);" value="<?php echo $Social_2_Howmuch ?>"><?php echo $Social_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Social_2_Withwho" onchange="saveSocial_2_Withwho(this);" value="<?php echo $Social_2_Withwho ?>"><?php echo $Social_2_Withwho ?>
</textarea>
<br>

<h2>2. Social <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Social_3_When" onchange="saveSocial_3_When(this);" value="<?php echo $Social_3_When ?>"><?php echo $Social_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Social_3_Where" onchange="saveSocial_3_Where(this);" value="<?php echo $Social_3_Where ?>"><?php echo $Social_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Social_3_What" onchange="saveSocial_3_What(this);" value="<?php echo $Social_3_What ?>"><?php echo $Social_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Social_3_Howmuch" onchange="saveSocial_3_Howmuch(this);" value="<?php echo $Social_3_Howmuch ?>"><?php echo $Social_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Social_3_Withwho" onchange="saveSocial_3_Withwho(this);" value="<?php echo $Social_3_Withwho ?>"><?php echo $Social_3_Withwho ?>
</textarea>
<br>

<h2>2. Social <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Social_4_When" onchange="saveSocial_4_When(this);" value="<?php echo $Social_4_When ?>"><?php echo $Social_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Social_4_Where" onchange="saveSocial_4_Where(this);" value="<?php echo $Social_4_Where ?>"><?php echo $Social_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Social_4_What" onchange="saveSocial_4_What(this);" value="<?php echo $Social_4_What ?>"><?php echo $Social_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Social_4_Howmuch" onchange="saveSocial_4_Howmuch(this);" value="<?php echo $Social_4_Howmuch ?>"><?php echo $Social_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Social_4_Withwho" onchange="saveSocial_4_Withwho(this);" value="<?php echo $Social_4_Withwho ?>"><?php echo $Social_4_Withwho ?>
</textarea>
<br>

<h2>2. Social <b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Social_5_When" onchange="saveSocial_5_When(this);" value="<?php echo $Social_5_When ?>"><?php echo $Social_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Social_5_Where" onchange="saveSocial_5_Where(this);" value="<?php echo $Social_5_Where ?>"><?php echo $Social_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Social_5_What" onchange="saveSocial_5_What(this);" value="<?php echo $Social_5_What ?>"><?php echo $Social_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Social_5_Howmuch" onchange="saveSocial_5_Howmuch(this);" value="<?php echo $Social_5_Howmuch ?>"><?php echo $Social_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Social_5_Withwho" onchange="saveSocial_5_Withwho(this);" value="<?php echo $Social_5_Withwho ?>"><?php echo $Social_5_Withwho ?>
</textarea>
<br>

<h2>3. Family <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Family_1_When" onchange="saveFamily_1_When(this);" value="<?php echo $Family_1_When ?>"><?php echo $Family_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Family_1_Where" onchange="saveFamily_1_Where(this);" value="<?php echo $Family_1_Where ?>"><?php echo $Family_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Family_1_What" onchange="saveFamily_1_What(this);" value="<?php echo $Family_1_What ?>"><?php echo $Family_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Family_1_Howmuch" onchange="saveFamily_1_Howmuch(this);" value="<?php echo $Family_1_Howmuch ?>"><?php echo $Family_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Family_1_Withwho" onchange="saveFamily_1_Withwho(this);" value="<?php echo $Family_1_Withwho ?>"><?php echo $Family_1_Withwho ?>
</textarea>
<br>

<h2>3. Family <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Family_2_When" onchange="saveFamily_2_When(this);" value="<?php echo $Family_2_When ?>"><?php echo $Family_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Family_2_Where" onchange="saveFamily_2_Where(this);" value="<?php echo $Family_2_Where ?>"><?php echo $Family_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Family_2_What" onchange="saveFamily_2_What(this);" value="<?php echo $Family_2_What ?>"><?php echo $Family_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Family_2_Howmuch" onchange="saveFamily_2_Howmuch(this);" value="<?php echo $Family_2_Howmuch ?>"><?php echo $Family_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Family_2_Withwho" onchange="saveFamily_3_Withwho(this);" value="<?php echo $Family_2_Withwho ?>"><?php echo $Family_2_Withwho ?>
</textarea>
<br>

<h2>3. Family <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Family_3_When" onchange="saveFamily_3_When(this);" value="<?php echo $Family_3_When ?>"><?php echo $Family_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Family_3_Where" onchange="saveFamily_3_Where(this);" value="<?php echo $Family_3_Where ?>"><?php echo $Family_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Family_3_What" onchange="saveFamily_3_What(this);" value="<?php echo $Family_3_What ?>"><?php echo $Family_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Family_3_Howmuch" onchange="saveFamily_3_Howmuch(this);" value="<?php echo $Family_3_Howmuch ?>"><?php echo $Family_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Family_3_Withwho" onchange="saveFamily_3_Withwho(this);" value="<?php echo $Family_3_Withwho ?>"><?php echo $Family_3_Withwho ?>
</textarea>
<br>

<h2>3. Family <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Family_4_When" onchange="saveFamily_4_When(this);" value="<?php echo $Family_4_When ?>"><?php echo $Family_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Family_4_Where" onchange="saveFamily_4_Where(this);" value="<?php echo $Family_4_Where ?>"><?php echo $Family_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Family_4_What" onchange="saveFamily_4_What(this);" value="<?php echo $Family_4_What ?>"><?php echo $Family_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Family_4_Howmuch" onchange="saveFamily_4_Howmuch(this);" value="<?php echo $Family_4_Howmuch ?>"><?php echo $Family_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Family_4_Withwho" onchange="saveFamily_4_Withwho(this);" value="<?php echo $Family_4_Withwho ?>"><?php echo $Family_4_Withwho ?>
</textarea>
<br>

<h2>3. Family <b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Family_5_When" onchange="saveFamily_5_When(this);" value="<?php echo $Family_5_When ?>"><?php echo $Family_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Family_5_Where" onchange="saveFamily_5_Where(this);" value="<?php echo $Family_5_Where ?>"><?php echo $Family_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Family_5_What" onchange="saveFamily_5_What(this);" value="<?php echo $Family_5_What ?>"><?php echo $Family_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Family_5_Howmuch" onchange="saveFamily_5_Howmuch(this);" value="<?php echo $Family_5_Howmuch ?>"><?php echo $Family_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Family_5_Withwho" onchange="saveFamily_5_Withwho(this);" value="<?php echo $Family_5_Withwho ?>"><?php echo $Family_5_Withwho ?>
</textarea>
<br>

<h2>4. Health & Wellness <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Health_1_When" onchange="saveHealth_1_When(this);" value="<?php echo $Health_1_When ?>"><?php echo $Health_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Health_1_Where" onchange="saveHealth_1_Where(this);" value="<?php echo $Health_1_Where ?>"><?php echo $Health_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Health_1_What" onchange="saveHealth_1_What(this);" value="<?php echo $Health_1_What ?>"><?php echo $Health_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Health_1_Howmuch" onchange="saveHealth_1_Howmuch(this);" value="<?php echo $Health_1_Howmuch ?>"><?php echo $Health_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Health_1_Withwho" onchange="saveHealth_1_Withwho(this);" value="<?php echo $Health_1_Withwho ?>"><?php echo $Health_1_Withwho ?>
</textarea>
<br>

<h2>4. Health & Wellness <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Health_2_When" onchange="saveHealth_2_When(this);" value="<?php echo $Health_2_When ?>"><?php echo $Health_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Health_2_Where" onchange="saveHealth_2_Where(this);" value="<?php echo $Health_2_Where ?>"><?php echo $Health_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Health_2_What" onchange="saveHealth_2_What(this);" value="<?php echo $Health_2_What ?>"><?php echo $Health_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Health_2_Howmuch" onchange="saveHealth_2_Howmuch(this);" value="<?php echo $Health_2_Howmuch ?>"><?php echo $Health_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Health_2_Withwho" onchange="saveHealth_2_Withwho(this);" value="<?php echo $Health_2_Withwho ?>"><?php echo $Health_2_Withwho ?>
</textarea>
<br>

<h2>4. Health & Wellness <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Health_3_When" onchange="saveHealth_3_When(this);" value="<?php echo $Health_3_When ?>"><?php echo $Health_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Health_3_Where" onchange="saveHealth_3_Where(this);" value="<?php echo $Health_3_Where ?>"><?php echo $Health_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Health_3_What" onchange="saveHealth_3_What(this);" value="<?php echo $Health_3_What ?>"><?php echo $Health_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Health_3_Howmuch" onchange="saveHealth_3_Howmuch(this);" value="<?php echo $Health_3_Howmuch ?>"><?php echo $Health_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Health_3_Withwho" onchange="saveHealth_3_Withwho(this);" value="<?php echo $Health_3_Withwho ?>"><?php echo $Health_3_Withwho ?>
</textarea>
<br>

<h2>4. Health & Wellness <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Health_4_When" onchange="saveHealth_4_When(this);" value="<?php echo $Health_4_When ?>"><?php echo $Health_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Health_4_Where" onchange="saveHealth_4_Where(this);" value="<?php echo $Health_4_Where ?>"><?php echo $Health_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Health_4_What" onchange="saveHealth_4_What(this);" value="<?php echo $Health_4_What ?>"><?php echo $Health_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Health_4_Howmuch" onchange="saveHealth_4_Howmuch(this);" value="<?php echo $Health_4_Howmuch ?>"><?php echo $Health_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Health_4_Withwho" onchange="saveHealth_4_Withwho(this);" value="<?php echo $Health_4_Withwho ?>"><?php echo $Health_4_Withwho ?>
</textarea>
<br>

<h2>4. Health & Wellness <b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Health_5_When" onchange="saveHealth_5_When(this);" value="<?php echo $Health_5_When ?>"><?php echo $Health_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Health_5_Where" onchange="saveHealth_5_Where(this);" value="<?php echo $Health_5_Where ?>"><?php echo $Health_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Health_5_What" onchange="saveHealth_5_What(this);" value="<?php echo $Health_5_What ?>"><?php echo $Health_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Health_5_Howmuch" onchange="saveHealth_5_Howmuch(this);" value="<?php echo $Health_5_Howmuch ?>"><?php echo $Health_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Health_5_Withwho" onchange="saveHealth_5_Withwho(this);" value="<?php echo $Health_5_Withwho ?>"><?php echo $Health_5_Withwho ?>
</textarea>
<br>

<h2>5. Work / Studies <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Work_1_When" onchange="saveWork_1_When(this);" value="<?php echo $Work_1_When ?>"><?php echo $Work_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Work_1_Where" onchange="saveWork_1_Where(this);" value="<?php echo $Work_1_Where ?>"><?php echo $Work_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Work_1_What" onchange="saveWork_1_What(this);" value="<?php echo $Work_1_What ?>"><?php echo $Work_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Work_1_Howmuch" onchange="saveWork_1_Howmuch(this);" value="<?php echo $Work_1_Howmuch ?>"><?php echo $Work_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Work_1_Withwho" onchange="saveWork_1_Withwho(this);" value="<?php echo $Work_1_Withwho ?>"><?php echo $Work_1_Withwho ?>
</textarea>
<br>

<h2>5. Work / Studies <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Work_2_When" onchange="saveWork_2_When(this);" value="<?php echo $Work_2_When ?>"><?php echo $Work_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Work_2_Where" onchange="saveWork_2_Where(this);" value="<?php echo $Work_2_Where ?>"><?php echo $Work_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Work_2_What" onchange="saveWork_2_What(this);" value="<?php echo $Work_2_What ?>"><?php echo $Work_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Work_2_Howmuch" onchange="saveWork_2_Howmuch(this);" value="<?php echo $Work_2_Howmuch ?>"><?php echo $Work_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Work_2_Withwho" onchange="saveWork_2_Withwho(this);" value="<?php echo $Work_2_Withwho ?>"><?php echo $Work_2_Withwho ?>
</textarea>
<br>

<h2>5. Work / Studies <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Work_3_When" onchange="saveWork_3_When(this);" value="<?php echo $Work_3_When ?>"><?php echo $Work_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Work_3_Where" onchange="saveWork_3_Where(this);" value="<?php echo $Work_3_Where ?>"><?php echo $Work_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Work_3_What" onchange="saveWork_3_What(this);" value="<?php echo $Work_3_What ?>"><?php echo $Work_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Work_3_Howmuch" onchange="saveWork_3_Howmuch(this);" value="<?php echo $Work_3_Howmuch ?>"><?php echo $Work_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Work_3_Withwho" onchange="saveWork_3_Withwho(this);" value="<?php echo $Work_3_Withwho ?>"><?php echo $Work_3_Withwho ?>
</textarea>
<br>

<h2>5. Work / Studies <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Work_4_When" onchange="saveWork_4_When(this);" value="<?php echo $Work_4_When ?>"><?php echo $Work_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Work_4_Where" onchange="saveWork_4_Where(this);" value="<?php echo $Work_4_Where ?>"><?php echo $Work_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Work_4_What" onchange="saveWork_4_What(this);" value="<?php echo $Work_4_What ?>"><?php echo $Work_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Work_4_Howmuch" onchange="saveWork_4_Howmuch(this);" value="<?php echo $Work_4_Howmuch ?>"><?php echo $Work_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Work_4_Withwho" onchange="saveWork_4_Withwho(this);" value="<?php echo $Work_4_Withwho ?>"><?php echo $Work_4_Withwho ?>
</textarea>
<br>

<h2>5. Work / Studies <b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Work_5_When" onchange="saveWork_5_When(this);" value="<?php echo $Work_5_When ?>"><?php echo $Work_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Work_5_Where" onchange="saveWork_5_Where(this);" value="<?php echo $Work_5_Where ?>"><?php echo $Work_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Work_5_What" onchange="saveWork_5_What(this);" value="<?php echo $Work_5_What ?>"><?php echo $Work_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Work_5_Howmuch" onchange="saveWork_5_Howmuch(this);" value="<?php echo $Work_5_Howmuch ?>"><?php echo $Work_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Work_5_Withwho" onchange="saveWork_5_Withwho(this);" value="<?php echo $Work_5_Withwho ?>"><?php echo $Work_5_Withwho ?>
</textarea>
<br>

<h2>6. Spiritual <b><i>1</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_1_When" onchange="saveSpiritual_1_When(this);" value="<?php echo $Spiritual_1_When ?>"><?php echo $Spiritual_1_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_1_Where" onchange="saveSpiritual_1_Where(this);" value="<?php echo $Spiritual_1_Where ?>"><?php echo $Spiritual_1_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_1_What" onchange="saveSpiritual_1_What(this);" value="<?php echo $Spiritual_1_What ?>"><?php echo $Spiritual_1_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_1_Howmuch" onchange="saveSpiritual_1_Howmuch(this);" value="<?php echo $Spiritual_1_Howmuch ?>"><?php echo $Spiritual_1_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_1_Withwho" onchange="saveSpiritual_1_Withwho(this);" value="<?php echo $Spiritual_1_Withwho ?>"><?php echo $Spiritual_1_Withwho ?>
</textarea>
<br>

<h2>6. Spiritual <b><i>2</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_2_When" onchange="saveSpiritual_2_When(this);" value="<?php echo $Spiritual_2_When ?>"><?php echo $Spiritual_2_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_2_Where" onchange="saveSpiritual_2_Where(this);" value="<?php echo $Spiritual_2_Where ?>"><?php echo $Spiritual_2_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_2_What" onchange="saveSpiritual_2_What(this);" value="<?php echo $Spiritual_2_What ?>"><?php echo $Spiritual_2_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_2_Howmuch" onchange="saveSpiritual_2_Howmuch(this);" value="<?php echo $Spiritual_2_Howmuch ?>"><?php echo $Spiritual_2_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_2_Withwho" onchange="saveSpiritual_2_Withwho(this);" value="<?php echo $Spiritual_2_Withwho ?>"><?php echo $Spiritual_2_Withwho ?>
</textarea>
<br>

<h2>6. Spiritual <b><i>3</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_3_When" onchange="saveSpiritual_3_When(this);" value="<?php echo $Spiritual_3_When ?>"><?php echo $Spiritual_3_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_3_Where" onchange="saveSpiritual_3_Where(this);" value="<?php echo $Spiritual_3_Where ?>"><?php echo $Spiritual_3_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_3_What" onchange="saveSpiritual_3_What(this);" value="<?php echo $Spiritual_3_What ?>"><?php echo $Spiritual_3_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_3_Howmuch" onchange="saveSpiritual_3_Howmuch(this);" value="<?php echo $Spiritual_3_Howmuch ?>"><?php echo $Spiritual_3_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_3_Withwho" onchange="saveSpiritual_3_Withwho(this);" value="<?php echo $Spiritual_3_Withwho ?>"><?php echo $Spiritual_3_Withwho ?>
</textarea>
<br>

<h2>6. Spiritual <b><i>4</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_4_When" onchange="saveSpiritual_4_When(this);" value="<?php echo $Spiritual_4_When ?>"><?php echo $Spiritual_4_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_4_Where" onchange="saveSpiritual_4_Where(this);" value="<?php echo $Spiritual_4_Where ?>"><?php echo $Spiritual_4_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_4_What" onchange="saveSpiritual_4_What(this);" value="<?php echo $Spiritual_4_What ?>"><?php echo $Spiritual_4_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_4_Howmuch" onchange="saveSpiritual_4_Howmuch(this);" value="<?php echo $Spiritual_4_Howmuch ?>"><?php echo $Spiritual_4_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_4_Withwho" onchange="saveSpiritual_4_Withwho(this);" value="<?php echo $Spiritual_4_Withwho ?>"><?php echo $Spiritual_4_Withwho ?>
</textarea>
<br>

<h2>6. Spiritual <b><i>5</i><b> </h2>
      <?php echo "<b><i>When?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_5_When" onchange="saveSpiritual_5_When(this);" value="<?php echo $Spiritual_5_When ?>"><?php echo $Spiritual_5_When ?>
</textarea>
<br>
      <?php echo "<b><i>Where?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_5_Where" onchange="saveSpiritual_5_Where(this);" value="<?php echo $Spiritual_5_Where ?>"><?php echo $Spiritual_5_Where ?>
</textarea>
<br>
      <?php echo "<b><i>What?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_5_What" onchange="saveSpiritual_5_What(this);" value="<?php echo $Spiritual_5_What ?>"><?php echo $Spiritual_5_What ?>
</textarea>
<br>
      <?php echo "<b><i>How Much?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_5_Howmuch" onchange="saveSpiritual_5_Howmuch(this);" value="<?php echo $Spiritual_5_Howmuch ?>"><?php echo $Spiritual_5_Howmuch ?>
</textarea>
<br>
      <?php echo "<b><i>With Who?</b></i><br>" ?>
<textarea id="storyarea" name="Spiritual_5_Withwho" onchange="saveSpiritual_5_Withwho(this);" value="<?php echo $Spiritual_5_Withwho ?>"><?php echo $Spiritual_5_Withwho ?>
</textarea>
<br>

<h1>Aborting treatment; Aborting recovery</h1>
<h2>You have done an incident report. What this should have shown you
is that you still have tendencies to give up when things get difficult.
You still seek drugs to avoid reality and taking responsibility. </h2>

<?php echo "<font face='Arial, sans-serif'><font size='4' style='font-size: 12pt'><b><i>1. What do you think drives this? What are the fears? <br>List and
explain them. </b></i><br>" ?>
<textarea id="area" name="Fears" onchange="saveFears(this);" value="<?php echo $Fears ?>"><?php echo $Fears ?>
</textarea>
<br>

<?php echo "<font face='Arial, sans-serif'><font size='4' style='font-size: 12pt'><b><i>2. In your own words explain what happens when your thinking and
behaviours drive the need to go back to your old ways.<br>What does
this look like?</b></i><br>" ?>
<textarea id="area" name="Old_ways" onchange="saveOld_ways(this);" value="<?php echo $Old_ways ?>"><?php echo $Old_ways ?>
</textarea>
<br>

<?php echo "<font face='Arial, sans-serif'><font size='4' style='font-size: 12pt'><b><i>3. This time around, what are the things you are trying to avoid
working through?<br>List them</b></i><br>" ?>
<textarea id="area" name="Avoid" onchange="saveAvoid(this);" value="<?php echo $Avoid ?>"><?php echo $Avoid ?>
</textarea>
<br>

<?php echo "<font face='Arial, sans-serif'><font size='4' style='font-size: 12pt'><b><i>4. What do you think you need to work through?<br>What needs to
change?<br>List them</b></i><br>" ?>
<textarea id="area" name="Change" onchange="saveChange(this);" value="<?php echo $Change ?>"><?php echo $Change ?>
</textarea>
<br>

<?php echo "<font face='Arial, sans-serif'><font size='4' style='font-size: 12pt'><b><i>5. What is going to be different this time?<br>What are you going to do?</b></i><br>" ?>
<textarea id="area" name="Different" onchange="saveDifferent(this);" value="<?php echo $Different ?>"><?php echo $Different ?>
</textarea>
<br>

<?php if (isset($operator) && ($operator != ''))
{ ?>
<?php echo "<font face='Arial, sans-serif' color='blue'><font size='4' style='font-size: 12pt'><b><i> $marker`s Additonal Comments:</b></i><br>" ?>
<textarea id="area" name="Marker_Comments" onchange="saveMarker_Comments(this);" value="<?php echo $Marker_Comments ?>"><?php echo $Marker_Comments ?>
</textarea>
<br>
<?php echo "<font face='Arial, sans-serif' color='blue'><font size='4' style='font-size: 12pt'><b><i> Mark Booklet:</b></i><br>" ?>
  <input type="radio" id="pass" name="grade" value="pass">
  <label for="html"><?php echo "<font face='Arial, sans-serif' color='green'><font size='4' style='font-size: 12pt'><b><i> Pass</b></i><br>" ?></label><br>
  <input type="radio" id="redo" name="grade" value="redo">
  <label for="css"><?php echo "<font face='Arial, sans-serif' color='red'><font size='4' style='font-size: 12pt'><b><i> Redo</b></i><br>" ?></label><br>

<?php } ?>

	</div>

	<input type="hidden" name="resid" value="<?php echo $Res_ID; ?>">
<?php if (isset($login) && ($login != ''))
{ ?>
<a href="/papa/php_pages/step_60.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_60.php?function=complete&resid=<?php echo $Res_ID; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>
<?php } ?>
<?php if (isset($operator) && ($operator != ''))
{ ?>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/step_60.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

	<input type="hidden" name="resid" value="<?php echo $Res_ID; ?>">
	<input type="hidden" name="marker" value="<?php echo $marker; ?>">
	<input type="hidden" name="Marker_Comments" value="<?php echo $Marker_Comments; ?>">
<button class="buttonstart" type="submit" id="marked" name="marked" >Mark Booklet</button>

<?php } ?>


</form>
<?php }
else
{ ?>
  <form id="Principles" class="form" method = "post" action="Principlesserver.php">
<img title="60 Stories" src="Documents/Pictures/60_Stories.jpg" style="width:125px;height:150px" /></a><br>
	<input type="hidden" name="resid" value="<?php echo $Res_ID; ?>">
<button class="buttonstart" type="submit" id="start" name="start" >Open Booklet</button>
</form>
<?php
}
?>
<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa All Rights Reserved.</div>
</footer>
</div>
</body>
</html>
