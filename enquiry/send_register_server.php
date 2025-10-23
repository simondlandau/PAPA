<?php 
	session_start();
	include('mysqli_connect.php');
	// initialize variables

$ID = $_SESSION['ID'];
$Male_Female = $_SESSION['Male_Female'];
$FirstName = $_SESSION['FirstName'];
 $LastName = $_SESSION['LastName'];
$Age = $_SESSION['Age'];
$created_date = $_SESSION['created_date'];
$Cont1_Name = $_SESSION['Cont1_Name'];
$Cont1_MNumber = $_SESSION['Cont1_MNumber'];
$Cont1_EMail = $_SESSION['Cont1_EMail'];

	$sql = "INSERT INTO Enquiry (DOB, P_Type, Enq_Officer, Male_Female, FirstName, LastName, Age, Keep, Marital, Children) VALUES 
	(" . ($DOB==NULL ? "NULL" : "'$DOB'") . ", " . ($Program==NULL ? "'18'" : "'$Program'") . ", '96', '$Male_Female', '$FirstName', '$LastName', '$Age', '1', " . ($Marital==NULL ? "'5'" : "'$Marital'") . ", " . ($Children==NULL ? "'0'" : "'$Children'") . ")";
		$result = mysqli_query($db, $sql); 
// echo "sql 1 " . $sql . "<br>";
$sql="select
	max(ID) as NewEnqID
from
	Enquiry;";

		$newenqid = mysqli_query($db,$sql);

		if (count($newenqid) == 1 ) {
			$n = mysqli_fetch_array($newenqid);
			$NewEnqID = $n['NewEnqID'];
			}

	$sql="UPDATE Contact_Information 
	SET Enq_ID = '$NewEnqID', 
	Cont1_Name = '$Cont1_Name', 
	Cont1_MNumber = '$Cont1_MNumber', 
	Cont1_EMail = '$Cont1_EMail', 
	Created = " . ($created_date==NULL ? "NULL" : "'$created_date'") . "
	WHERE Contact_Information.ID='$ID'";
		mysqli_query($db, $sql);
// echo "sql 2 " . $sql . "<br>";

$sql="SELECT 
		`ID`,
		(select 
			`ID_Res_ID`
		from
			`ID_Res_ID`
		where
			`ID_Res_ID`.`Enq_ID` = `Enquiry`.`ID`) as `ID_Res_ID`,
		(select
			`Cont1_Name`
		from
			`Contact_Information`
		where
			`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `Cont1_Name`,
		(select
			`Cont1_EMail`
		from
			`Contact_Information`
		where
			`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `Cont1_EMail`
	 from 
	 	`Enquiry`
	 where 
	 	`Enquiry`.`ID` = $NewEnqID;";

		$send = mysqli_query($db,$sql);

		if (count($send) == 1 ) {
			$n = mysqli_fetch_array($send);
			$Enq_ID = $n['ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$Cont1_Name = $n['Cont1_Name'];
			$Cont1_EMail = $n['Cont1_EMail'];
			
}

	$sql="UPDATE send_Enquiry SET ID_Res_ID='$ID_Res_ID',  Cont1_Name='$Cont1_Name',  Cont1_EMail='$Cont1_EMail', Enq_ID='$Enq_ID' WHERE ID=1";
		mysqli_query($db, $sql);
// echo "sql 3 " . $sql . "<br>";
//call procedures
  try {
    $conn = new PDO("mysql:host=localhost;dbname=papa", "demo", "demo");

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo 'Connected to the make database.<br>';

    $sql = "CALL make_webAdmission_html();";
      $stmt = $conn->prepare($sql);
      $stmt->execute();  
$conn = null;
}
  catch(PDOException $err) {
    echo "ERROR: Unable to connect make: " . $err->getMessage();
  }

  try {
    $conn = new PDO("mysql:host=localhost;dbname=papa", "demo", "demo");

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo 'Connected to the send database.<br>';

    $sql = "CALL send_webAdmission();";
      $stmt = $conn->prepare($sql);
      $stmt->execute();  
$conn = null;
}
  catch(PDOException $err) {
    echo "ERROR: Unable to connect send: " . $err->getMessage();
  }

		header('location: /enquiry/register_sent.php?edit='.$NewEnqID);

?>
