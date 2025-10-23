<?php 
	session_start();
	include('mysqli_connect.php');
	// initialize variables
			$test = $_GET['test'];
			$test1 = $_GET['test1'];
			$ID = $_POST['ID'];
			$Male_Female = $_POST['Male_Female'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$Age = $_POST['Age'];
			$created_date = mysqli_real_escape_string($db, $_POST['created_date']);
			$Cont1_Name = mysqli_real_escape_string($db, $_POST['Cont1_Name']);
			$Cont1_MNumber = mysqli_real_escape_string($db, $_POST['Cont1_MNumber']);
			$Cont1_EMail = mysqli_real_escape_string($db, $_POST['Cont1_EMail']);

$sql="SELECT ID,
		(select 
			ID_Res_ID
		from
			ID_Res_ID
		where
			ID_Res_ID.Enq_ID = Enquiry.ID) as ID_Res_ID
	 from 
	 	Enquiry
	 where 
	 	concat(Enquiry.FirstName, ' ', Enquiry.LastName) = concat('$FirstName', ' ', '$LastName');";

		$fname = mysqli_query($db,$sql);
    $row=mysqli_fetch_row($fname);
    echo $row[0];   
    if ($row[0] > 0) :
		$fname = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($fname);
			$ID_Res_ID = $n['ID_Res_ID'];
			$EnqID = $n['ID'];

		$_SESSION['errmsg'] = "<font face='Arial, sans-serif'><font size='4' style='font-size: 21pt' color='red'><b>" . $FirstName . " " . $LastName . "</b> already exists in our database. </br>Please change your Patient's name </br><i>(maybe include a middle name or initial).</i></br></font>"; 
		header('location: /enquiry/web_name_exists.php?existname='.$EnqID.'&cont1name='.$Cont1_Name); 

else :
echo $FirstName . " " . $LastName . " Not in database " ;
endif ;
?>
