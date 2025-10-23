<?php 
	session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
	include('../papa/mysqli_connect.php');
	if(isset($_POST['save'])){
    }
    
	// initialize variables
$operator=$_SESSION["id"];
	if (isset($_POST['update'])) {
			$Res_ID = $_POST['Res_ID'];
			$Enq_ID = $_POST['Enq_ID'];
			$thisname = $_POST['thisname'];
			$FirstName = mysqli_real_escape_string($db, $_POST['FirstName']);
			$LastName = mysqli_real_escape_string($db, $_POST['LastName']);
    		$Complete_Date = mysqli_real_escape_string($db, $_POST['cdate']);
		$SW_Signature = mysqli_real_escape_string($db, $_POST['SW_Signature']);
			$Social_Worker = mysqli_real_escape_string($db, $_POST['Social_Worker']);


	$sql = "UPDATE Discharge set SW_Signature=" . ($Social_Worker==NULL ? "'$SW_Signature'" : "'$Social_Worker'") . " WHERE Res_ID='$Res_ID'";
		$result = mysqli_query($db, $sql); 
		$_SESSION['message'] = "<i>" . "Discharge Updated!" . "</i>"; 
/*		echo $sql . " sql </br>"; ?><br><?php */

	$sqld="UPDATE Residents set Complete_Date= " . ($Complete_Date==NULL ? "NULL" : "'$Complete_Date'") . "  WHERE Res_ID='$Res_ID'";
// echo "sqld " . $sqld;
     mysqli_query($db, $sqld);
		$_SESSION['message'] = "<i>" . "Residents Discharge Date Updated!" . "</i>"; 
}

/* $todsql="delete FROM `dolibarrdebian`.`llx_facturedet` `da`
WHERE `da`.`fk_facture` IN(
SELECT `rowid` FROM `dolibarrdebian`.`llx_facture` `cu`
where `cu`.`fk_soc` IN (select
					`rowid` 
				FROM 
					`dolibarrdebian`.`llx_societe` `so`
				where 
					`so`.`fax` = '$Res_ID'));";

		$result = mysqli_query($db, $todsql); 

if ($result){
		$_SESSION['message'] = "<i>" . "Tuck Order Details Cleared" . "</i>"; 
		echo $todsql; ?></br><?php
//		header('location: Depart_Record_Res.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> Unable to clear Tuck Order Details because of: </div>" . mysqli_error($db); 
}

$tpsql="delete FROM `dolibarrdebian`.`llx_paiement_facture` `da`
WHERE `da`.`fk_facture` IN(
SELECT `rowid` FROM `dolibarrdebian`.`llx_facture` `cu`
where `cu`.`fk_soc` IN (select
					`rowid` 
				FROM 
					`dolibarrdebian`.`llx_societe` `so`
				where 
					`so`.`fax` = '$Res_ID'));";

		$result = mysqli_query($db, $tpsql); 

if ($result){
		$_SESSION['message'] = "<i>" . "Tuck Payments Cleared" . "</i>"; 
		echo $tpsql; ?></br><?php
//		header('location: Depart_Record_Res.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> Unable to clear Tuck Payments because of: </div>" . mysqli_error($db); 
}

$tosql= "delete FROM `dolibarrdebian`.`llx_facture` `da`
WHERE `fk_soc` IN(
SELECT `rowid` FROM `dolibarrdebian`.`llx_societe` `cu`
where cu.fax = '$Res_ID');";

		$result = mysqli_query($db, $tosql); 

if ($result){
		$_SESSION['message'] = "<i>" . "Tuck Orders Cleared" . "</i>"; 
		echo $tosql; ?></br><?php
//		header('location: Depart_Record_Res.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> Unable to clear Tuck Orders because of: </div>" . mysqli_error($db); 
}

$tasql = "DELETE FROM `dolibarrdebian`.`llx_societe` WHERE (`fax` = '$Res_ID')";

		$result = mysqli_query($db, $tasql); 

if ($result){
		$_SESSION['message'] = "<i>" . "Tuck Account Removed" . "</i>"; 
		echo $tasql; ?></br><?php
//		header('location: Depart_Record_Res.php');
}
else {
    echo "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> Unable to Tuck Account because of: </div>" . mysqli_error($db); 
}
*/
	$results = mysqli_query($db, "SELECT * FROM Discharge");
// Telegram Section

  $botToken="bot1851450590:AAHSOVhydiqa0-a9BbOomOoYXLfrAY8nEWQ";
  $filet = file_get_contents('../telegram/t_lb.msg', true);
  $website="https://api.telegram.org/".$botToken;
  $chatId=-1001451579017;

  /* $chatId=-1001451579017; Group
     $chatId=1458739809; My ID */

  $params=[
      'chat_id'=>$chatId, 
      'text'=>  " 🌀 " . $FirstName . " " . $LastName . " has been Discharged by " . $thisname,
  ];
  $ch = curl_init($website . '/sendMessage');
  curl_setopt($ch, CURLOPT_HEADER, false);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  $result = curl_exec($ch);
  curl_close($ch);

	$sqld="UPDATE Discharge set Info_Sent = 1 WHERE Res_ID='$Res_ID'";
		mysqli_query($db, $sqld);
		$_SESSION['message'] = "<i>" . "Flags Cleared" . "</i>"; 
//		echo $sqld . " sqld  sess " . $_SESSION['message']; ?><br><?php

		header('location: Depart_Record_Res.php');
?>
<input type="button" value="Continue" class="homebutton" id="btnHome" 
onClick="document.location.href='/Res_D_Date/Depart_Record_Res.php?edit=<?php echo $Res_ID; ?>'"/>
