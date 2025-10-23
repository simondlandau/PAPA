<?php 
	session_start();
	include('../papa/mysqli_connect.php');
	if(isset($_POST['save'])){
      $status = 'error'; 
  }
	// initialize variables
	$status = $statusMsg = ''; 
	$update = false;
	if (isset($_POST['save'])) {
			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$check_by = mysqli_real_escape_string($db, $_POST['check_by']);
			$vehicle = $_POST['vehicle'];
			$vehicleid = $_POST['vehicleid'];
			$mileage = $_POST['mileage'];
#			$c_date = mysqli_real_escape_string($db, $_POST['c_date']);
			$suspension = $_POST['suspension'];
			$tyres = $_POST['tyres'];
			$tread = $_POST['tread'];
			$tax = $_POST['tax'];
			$damage = $_POST['damage'];
			$screen = $_POST['screen'];
			$oil = $_POST['oil'];
			$washer = $_POST['washer'];
			$spare = $_POST['spare'];
			$triangle = $_POST['triangle'];
			$firstaid = $_POST['firstaid'];
			$bags = $_POST['bags'];
			$ropes = $_POST['ropes'];
			$clean = $_POST['clean'];
			$odours = $_POST['odours'];
			$fuel = $_POST['fuel'];
			$lights = $_POST['lights'];
			$card = $_POST['card'];
			$phone = $_POST['phone'];
			$notes = mysqli_real_escape_string($db, $_POST['notes']);
			$chart = mysqli_real_escape_string($db, $_POST['chart']);


    if(!empty($_FILES["image"]["name"])) { 
        // Get file info 
        $fileName = basename($_FILES["image"]["name"]); 
        $fileType = pathinfo($fileName, PATHINFO_EXTENSION); 
         
        // Allow certain file formats 
        $allowTypes = array('jpg','png','jpeg','gif','JPG','PNG','JPEG'); 
        if(in_array($fileType, $allowTypes)){ 
            $image = $_FILES['image']['tmp_name']; 
            $imgContent = addslashes(file_get_contents($image)); 

            // Insert image content into database 
            $insert = $db->query("INSERT INTO v_checklist (vehicle, Res_ID, c_date, mileage, suspension, tyres, tread, tax, damage, cracks, oil, washer, spare, triangle, firstaid, bags, ropes, clean, odours, fuel, lights, card, phone, notes, uploaded, image) VALUES 
	('$vehicleid', '$operator', now(), '$mileage', '$suspension', '$tyres', '$tread', '$tax', '$damage', '$screen', '$oil', '$washer', '$spare', '$triangle', '$firstaid', '$bags', '$ropes', '$clean', '$odours', '$fuel', '$lights', '$card', '$phone', '$notes', '$fileName', '$imgContent')"); 
             
            if($insert){ 
                $status = 'success'; 
                $statusMsg = "File updated successfully. With Image"; 
		$_SESSION['message'] = "<i>" . "File updated successfully. With Image" . "</i>"; 
                
            }else{ 
                $statusMsg = 'Failed image selected'; 
            }  
        }else{ 
            $statusMsg = 'Sorry, only JPG, JPEG, PNG, & GIF files are allowed to upload.'; 
        } 
   }else{ 
            $insert = $db->query("INSERT INTO v_checklist (vehicle, Res_ID, c_date, mileage, suspension, tyres, tread, tax, damage, cracks, oil, washer, spare, triangle, firstaid, bags, ropes, clean, odours, fuel, lights, card, phone, notes) VALUES 
	('$vehicleid', '$operator', now(), '$mileage', '$suspension', '$tyres', '$tread', '$tax', '$damage', '$screen', '$oil', '$washer', '$spare', '$triangle', '$firstaid', '$bags', '$ropes', '$clean', '$odours', '$fuel', '$lights', '$card', '$phone', '$notes')"); 
             
            if($insert){ 
                $status = 'success'; 
                $statusMsg = "File updated successfully. No Image"; 
		$_SESSION['message'] = "<i>" . "File updated successfully. With Image" . "</i>"; 
            }else{ 
                $statusMsg = 'Failed. no image selected'; 
            }  
   } 


/*	$sql = "INSERT INTO v_checklist (vehicle, Res_ID, c_date, mileage, suspension, tyres, tread, tax, damage, cracks, oil, washer, spare, triangle, firstaid, bags, ropes, clean, odours, fuel, lights, card, phone, notes, uploaded, image) VALUES 
	('$vehicle', '$operator', now(), '$mileage', '$suspension', '$tyres', '$tread', '$tax', '$damage', '$screen', '$oil', '$washer', '$spare', '$triangle', '$firstaid', '$bags', '$ropes', '$clean', '$odours', '$fuel', '$lights', '$card', '$phone', '$notes'), '$imgContent', NOW())";
		mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Check Saved" . "</i>"; */
//		echo $fileType ?></br><?php
//		echo $fileName ?></br><?php
		header('location: triber.php?vehicleid='.$vehicleid);
}
	if (isset($_POST['update'])) {
			$ID = $_POST['ID'];
			$operator = $_POST['operator'];
			$Clr_Signature = mysqli_real_escape_string($db, $_POST['Clr_Signature']);
			$Sponsor_Sig = mysqli_real_escape_string($db, $_POST['Sponsor_Sig']);
			$EnqDate = mysqli_real_escape_string($db, $_POST['EnqDate']);
			$CallName = mysqli_real_escape_string($db, $_POST['CallName']);
			$ContNumber = mysqli_real_escape_string($db, $_POST['ContNumber']);
			$SLLNumber = mysqli_real_escape_string($db, $_POST['SLLNumber']);
			$SEMail = mysqli_real_escape_string($db, $_POST['SEMail']);
			$SName = mysqli_real_escape_string($db, $_POST['SName']);
			$Relation = mysqli_real_escape_string($db, $_POST['Relation']);
			$Referred = mysqli_real_escape_string($db, $_POST['Referred']);
			$Marketing = $_POST['Marketing'];
			$Country = $_POST['Country'];
			$Region = $_POST['Region'];
			$Town = $_POST['Town'];
			$DocSent = $_POST['DocSent'];
			$ProgDesc = $_POST['ProgDesc'];
			$FeesCom = $_POST['FeesCom'];
			$FeesQuote = $_POST['FeesQuote'];
			$FinProb = $_POST['FinProb'];
			$Program = $_POST['Program'];
			$Male_Female = $_POST['Male_Female'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$Age = $_POST['Age'];
			$EDesc = mysqli_real_escape_string($db, $_POST['EDesc']);
			$Previous = mysqli_real_escape_string($db, $_POST['Previous']);
			$PsychEval = mysqli_real_escape_string($db, $_POST['PsychEval']);
			$MedAid = $_POST['MedAid'];
			$MedProvider = mysqli_real_escape_string($db, $_POST['MedProvider']);
			$Substance = $_POST['Substance'];
			$Persistence = $_POST['Persistence'];
			$Social = $_POST['Social'];
			$Obsessive = $_POST['Obsessive'];
			$Eating = $_POST['Eating'];
			$EatDesc = mysqli_real_escape_string($db, $_POST['EatDesc']);
			$Detox = $_POST['Detox'];
			$DetoxDetail = mysqli_real_escape_string($db, $_POST['DetoxDetail']);
			$Employed = $_POST['Employed'];
			$EmpDetail = mysqli_real_escape_string($db, $_POST['EmpDetail']);
			$Legal = $_POST['Legal'];
			$LegalDetail = mysqli_real_escape_string($db, $_POST['LegalDetail']);
			$Keep = $_POST['Keep'];
			$Disposition = $_POST['Disposition'];
			$Notes = mysqli_real_escape_string($db, $_POST['Notes']);
			$Marital = $_POST['Marital'];
			$Children = $_POST['Children'];

	$sql="UPDATE Enquiry SET ID='$ID',  Clr_Sig='$Clr_Signature', EDate='$EnqDate', Referred='$Referred', Marketing_Platform='$Marketing', Country='$Country', Area='$Region', Town='$Town', DocSent='$DocSent', ProgDesc='$ProgDesc', FeesCom='$FeesCom', Fee_Quote='$FeesQuote', FinProb='$FinProb', P_Type='$Program', Male_Female='$Male_Female', FirstName='$FirstName', LastName='$LastName', Age='$Age', MedAid='$MedAid', Substance='$Substance', Persistence='$Persistence', Social='$Social', Insanity='$Obsessive', Eating='$Eating', Detox='$Detox', DetoxDesc='$DetoxDetail', Employed='$Employed', EmployedDesc='$EmpDetail', LegalAction='$Legal', LegalActionDesc='$LegalDetail', Keep='$Keep', Disposition='$Disposition', Marital='$Marital', Children='$Children' WHERE ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Enquiry Updated!" . "</i>"; 
//		echo $sql; ?><br><?php
//		header('location: index.php?operator='.$operator);

	$sql="UPDATE Contact_Information SET Cont1_Name='$CallName', Cont1_MNumber='$ContNumber',  Cont1_LLNumber='$SLLNumber', Cont1_EMail='$SEMail', Cont2_Name='$SName', Cont2_Relation='$Relation' WHERE Contact_Information.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Contact Information Updated!" . "</i>"; 
//		echo $sql;
//		header('location: index.php?operator='.$operator);

	$sql="UPDATE Medical SET  Signature_Sponsor='$Sponsor_Sig', `Desc`='$EDesc', Previous='$Previous', PsychEval='$PsychEval', MedAidDesc='$MedProvider', Eating_Desc='$EatDesc', Notes='$Notes' WHERE Medical.Enq_ID='$ID'";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Medical File Updated!" . "</i>"; 
		echo $sql;
//		header('location: triber.php?vehicleid='.$vehicleid);

	}

if (isset($_GET['del'])) {
	$ID = $_GET['del'];
	$vehicleid = $_GET['vehicleid'];
	mysqli_query($db, "DELETE FROM v_checklist WHERE ID=$ID");
	$_SESSION['message'] = "<i>" . "Check  deleted!" . "</i>"; 
		echo $sql; ?><br><?php
//		header('location: triber.php?vehicleid='.$vehicleid);
}


	$results = mysqli_query($db, "SELECT * FROM v_checklist");


?>
