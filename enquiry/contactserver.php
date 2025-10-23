<?php 
	session_start();
	include('/var/www/html/papa/mysqli_connect.php');

	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
	
	$sql="SELECT Enq_ID, Cont1_Consent, Cont2_Consent, Cont3_Consent from Contact_Information where Enq_ID = $ID"; 
		$photo = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($photo);
			$Cont1_Consent = $n['Cont1_Consent'];
			$Cont2_Consent = $n['Cont2_Consent'];
			$Cont3_Consent = $n['Cont3_Consent'];

			$operator = $_POST['operator'];
			$CI_ID = $_POST['CI_ID'];
			$CallName = mysqli_real_escape_string($db, $_POST['CallName']);
			$Cont1_Relation = mysqli_real_escape_string($db, $_POST['Cont1_Relation']);
			$ContNumber = mysqli_real_escape_string($db, $_POST['ContNumber']);
			$Cont1_LLNumber = mysqli_real_escape_string($db, $_POST['Cont1_LLNumber']);
			$Cont1_WNumber = mysqli_real_escape_string($db, $_POST['Cont1_WNumber']);
			$Cont1_EMail = mysqli_real_escape_string($db, $_POST['Cont1_EMail']);
			$Address_Res1 = mysqli_real_escape_string($db, $_POST['Address_Res1']);
			$Address_Post1 = mysqli_real_escape_string($db, $_POST['Address_Post1']);
			$SName = mysqli_real_escape_string($db, $_POST['SName']);
			$Cont2_Relation = mysqli_real_escape_string($db, $_POST['Cont2_Relation']);
			$Cont2_MNumber = mysqli_real_escape_string($db, $_POST['Cont2_MNumber']);
			$Cont2_LLNumber = mysqli_real_escape_string($db, $_POST['Cont2_LLNumber']);
			$Cont2_WNumber = mysqli_real_escape_string($db, $_POST['Cont2_WNumber']);
			$Cont2_EMail = mysqli_real_escape_string($db, $_POST['Cont2_EMail']);
			$Address_Res2 = mysqli_real_escape_string($db, $_POST['Address_Res2']);
			$Address_Post2 = mysqli_real_escape_string($db, $_POST['Address_Post2']);
			$Cont3_Name = mysqli_real_escape_string($db, $_POST['Cont3_Name']);
			$Cont3_Relation = mysqli_real_escape_string($db, $_POST['Cont3_Relation']);
			$Cont3_MNumber = mysqli_real_escape_string($db, $_POST['Cont3_MNumber']);
			$Cont3_LLNumber = mysqli_real_escape_string($db, $_POST['Cont3_LLNumber']);
			$Cont3_WNumber = mysqli_real_escape_string($db, $_POST['Cont3_WNumber']);
			$Cont3_EMail = mysqli_real_escape_string($db, $_POST['Cont3_EMail']);
			$Address_Res3 = mysqli_real_escape_string($db, $_POST['Address_Res3']);
			$Address_Post3 = mysqli_real_escape_string($db, $_POST['Address_Post3']);
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);

	$sql="UPDATE Contact_Information SET ID='$CI_ID', Enq_ID='$ID', Cont1_Name='$CallName',Cont1_Relation='$Cont1_Relation',  Cont1_MNumber='$ContNumber', Cont1_LLNumber='$Cont1_LLNumber', Cont1_WNumber='$Cont1_WNumber', Cont1_EMail='$Cont1_EMail', Address_Res1='$Address_Res1', Address_Post1='$Address_Post1', Cont1_Consent='$Cont1_Consent', Cont2_Name='$SName', Cont2_Relation='$Cont2_Relation', Cont2_MNumber='$Cont2_MNumber', Cont2_LLNumber='$Cont2_LLNumber', Cont2_WNumber='$Cont2_WNumber', Cont2_EMail='$Cont2_EMail', Address_Res2='$Address_Res2', Address_Post2='$Address_Post2', Cont2_Consent='$Cont2_Consent', Cont3_Name='$Cont3_Name', Cont3_Relation='$Cont3_Relation', Cont3_MNumber='$Cont3_MNumber', Cont3_LLNumber='$Cont3_LLNumber', Cont3_WNumber='$Cont3_WNumber', Cont3_EMail='$Cont3_EMail', Address_Res3='$Address_Res3', Address_Post3='$Address_Post3', Cont3_Consent='$Cont3_Consent' WHERE ID='$CI_ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Contact Information Updated!" . "</i>"; 
//		echo $sql . "<br> one" ;

		header('location: contact.php?operator='.$operator.'&edit='.$ID);
	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	mysqli_query($db, "DELETE FROM `papa`.`Contact_Information` WHERE `Enq_ID` = $ID");
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Contact Information Deleted!" . "</i>"; 
//		echo $sql;
//		header('location: contact.php?operator='.$operator);
	}


	$results = mysqli_query($db, "SELECT * FROM Contact Information");


?>
