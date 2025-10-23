<?php 
	session_start();
	include('mysqli_connect.php');
	// initialize variables
			$ID = $_POST['ID'];
			$Male_Female = $_POST['Male_Female'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
			$Age = $_POST['Age'];
			$created_date = mysqli_real_escape_string($db, $_POST['created_date']);
			$Cont1_Name = mysqli_real_escape_string($db, $_POST['Cont1_Name']);
			$Cont1_MNumber = mysqli_real_escape_string($db, $_POST['Cont1_MNumber']);
			$Cont1_EMail = mysqli_real_escape_string($db, $_POST['Cont1_EMail']);

if(isset($_SESSION['ID']))
    unset($_SESSION['ID']); 
        $_SESSION['ID'] = $ID;
if(isset($_SESSION['Male_Female']))
    unset($_SESSION['Male_Female']); 
        $_SESSION['Male_Female'] = $Male_Female;
if(isset($_SESSION['FirstName']))
    unset($_SESSION['FirstName']); 
        $_SESSION['FirstName'] = $FirstName;
if(isset($_SESSION['LastName']))
    unset($_SESSION['LastName']); 
        $_SESSION['LastName'] = $LastName;
if(isset($_SESSION['Age']))
    unset($_SESSION['Age']); 
        $_SESSION['Age'] = $Age;
if(isset($_SESSION['created_date']))
    unset($_SESSION['created_date']); 
        $_SESSION['created_date'] = $created_date;
if(isset($_SESSION['Cont1_Name']))
    unset($_SESSION['Cont1_Name']); 
        $_SESSION['Cont1_Name'] = $Cont1_Name;
if(isset($_SESSION['Cont1_MNumber']))
    unset($_SESSION['Cont1_MNumber']); 
        $_SESSION['Cont1_MNumber'] = $Cont1_MNumber;
if(isset($_SESSION['Cont1_EMail']))
    unset($_SESSION['Cont1_EMail']); 
        $_SESSION['Cont1_EMail'] = $Cont1_EMail;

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
		header('location: /enquiry/send_register_server.php');
endif ;

?>
