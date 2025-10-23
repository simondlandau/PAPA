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

//call procedures
  try {
    $conn = new PDO("mysql:host=localhost;dbname=papa", "demo", "demo");

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo 'Connected to the make database.<br>';

    $sql = "CALL make_Admission_html();";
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

    $sql = "CALL send_Admission();";
      $stmt = $conn->prepare($sql);
      $stmt->execute();  
$conn = null;
}
  catch(PDOException $err) {
    echo "ERROR: Unable to connect send: " . $err->getMessage();
  }

		header('location: /enquiry/register_sent.php?edit='.$NewEnqID);

?>
