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
    concat(`FirstName`, '`s 20 Secrets. Issued: ') as `Name`,
	(select
		`Start_Date`
	from
		`Twenty_Secrets`
	where
		`Twenty_Secrets`.`Res_ID` = $Res_ID) as `Start_Date`,

	(select
		`ID`
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 7
	and
		`Loan`.`Resident_ID` = `Residents`.`Res_ID`) as `Loan_ID`,
	(select
		date_format(`Loan_Date`, '%D %M %Y')
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 7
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
			`Loan`.`Media_ID` = 7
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
	`Secret_1`,
	`Secret_2`,
	`Secret_3`,
	`Secret_4`,
	`Secret_5`,
	`Secret_6`,
	`Secret_7`,
	`Secret_8`,
	`Secret_9`,
	`Secret_10`,
	`Secret_11`,
	`Secret_12`,
	`Secret_13`,
	`Secret_14`,
	`Secret_15`,
	`Secret_16`,
	`Secret_17`,
	`Secret_18`,
	`Secret_19`,
	`Secret_20`,

    `More_Secrets`,
    
    `Marker`,
    `Marker_Comments`
    
from
	`Twenty_Secrets`
where
	`Res_ID` = $Res_ID;";
		$flds = mysqli_query($db,$sqlflds);
			$n = mysqli_fetch_array($flds);
			
	$Secret_1 = $n['Secret_1'];
	$Secret_2 = $n['Secret_2'];
	$Secret_3 = $n['Secret_3'];
	$Secret_4 = $n['Secret_4'];
	$Secret_5 = $n['Secret_5'];
	$Secret_6 = $n['Secret_6'];
	$Secret_7 = $n['Secret_7'];
	$Secret_8 = $n['Secret_8'];
	$Secret_9 = $n['Secret_9'];
	$Secret_10 = $n['Secret_10'];
	$Secret_11 = $n['Secret_11'];
	$Secret_12 = $n['Secret_12'];
	$Secret_13 = $n['Secret_13'];
	$Secret_14 = $n['Secret_14'];
	$Secret_15 = $n['Secret_15'];
	$Secret_16 = $n['Secret_16'];
	$Secret_17 = $n['Secret_17'];
	$Secret_18 = $n['Secret_18'];
	$Secret_19 = $n['Secret_19'];
	$Secret_20 = $n['Secret_20'];

    $More_Secrets = $n['More_Secrets'];
    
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
}(" - 20 Secrets - "));
</script>
	<script src="../enquiry/js/jquery.min.js"></script>
	<script src="js/20secrets.js"></script>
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
<a href="online_20.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/20_secrets.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_20.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>

<?php } ?>
<!-- experiment -->
<?php if (isset($operator) && ($operator != ''))
{ ?>
	<font face="Arial, sans-serif"><font size="4" style="font-size: 14pt" color="lightgreen"><?php echo $Name  . $Issued . $Allocater . "</b></i><br>Being marked by: <b>" . $_SESSION['username'] . "</font></b>" ?>
	</div>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/20_secrets.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<?php } ?>




<?php 
if (isset($Start_Date) && ($Start_Date != ''))
{
echo "<h4>Start Date " . $Start_Date . "</h4><br>";
?>
	<div class="wrapper">

	<h1>20 Secrets:</h1>
<b>List 20 secrets, deeds, thoughts, or feelings that you have never told anyone
before.</b><br><br>
<i>Even if someone knows about these secrets, if you still feel they were secrets or
something to hide, write them down.</i><br><br>
<b>Only you and your counsellor will know about these secrets.</b><br><br>
<?php echo "<font face='myIndie, sans-serif'><font size='4' style='font-size: 14pt'><b><i>🔵 They can be small secrets or big secrets.<br>
🔵 Secrets you would not want anyone else to know about</br>
🔵 Use this opportunity to get these secrets off your conscience</b></i><br></font>" ;?>
<font face="Arial, sans-serif"><font size="2" style="font-size: 12pt"><br><b>Your secrets need to be at least one paragraph long, and in the paragraph you will
have to describe how the situation made you feel and how it had an impact on your
life.</b><br></br>
  <form id="Secrets" class="form" method = "post" action="Secretsserver.php">

      <?php echo "<b><i>Secret One</b></i><br>" ?>
<textarea id="storyarea" name="Secret_1" onchange="saveSecret_1(this);" value="<?php echo $Secret_1 ?>"><?php echo $Secret_1 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Two</b></i><br>" ?>
<textarea id="storyarea" name="Secret_2" onchange="saveSecret_2(this);" value="<?php echo $Secret_2 ?>"><?php echo $Secret_2 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Three</b></i><br>" ?>
<textarea id="storyarea" name="Secret_3" onchange="saveSecret_3(this);" value="<?php echo $Secret_3 ?>"><?php echo $Secret_3 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Four</b></i><br>" ?>
<textarea id="storyarea" name="Secret_4" onchange="saveSecret_4(this);" value="<?php echo $Secret_4 ?>"><?php echo $Secret_4 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Five</b></i><br>" ?>
<textarea id="storyarea" name="Secret_5" onchange="saveSecret_5(this);" value="<?php echo $Secret_5 ?>"><?php echo $Secret_5 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Six</b></i><br>" ?>
<textarea id="storyarea" name="Secret_6" onchange="saveSecret_6(this);" value="<?php echo $Secret_6 ?>"><?php echo $Secret_6 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Seven</b></i><br>" ?>
<textarea id="storyarea" name="Secret_7" onchange="saveSecret_7(this);" value="<?php echo $Secret_7 ?>"><?php echo $Secret_7 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Eight</b></i><br>" ?>
<textarea id="storyarea" name="Secret_8" onchange="saveSecret_8(this);" value="<?php echo $Secret_8 ?>"><?php echo $Secret_8 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Nine</b></i><br>" ?>
<textarea id="storyarea" name="Secret_9" onchange="saveSecret_9(this);" value="<?php echo $Secret_9 ?>"><?php echo $Secret_9 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Ten</b></i><br>" ?>
<textarea id="storyarea" name="Secret_10" onchange="saveSecret_10(this);" value="<?php echo $Secret_10 ?>"><?php echo $Secret_10 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Eleven</b></i><br>" ?>
<textarea id="storyarea" name="Secret_11" onchange="saveSecret_11(this);" value="<?php echo $Secret_12 ?>"><?php echo $Secret_11 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Twelve</b></i><br>" ?>
<textarea id="storyarea" name="Secret_12" onchange="saveSecret_12(this);" value="<?php echo $Secret_12 ?>"><?php echo $Secret_12 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Thirteen</b></i><br>" ?>
<textarea id="storyarea" name="Secret_13" onchange="saveSecret_13(this);" value="<?php echo $Secret_13 ?>"><?php echo $Secret_13 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Fourteen</b></i><br>" ?>
<textarea id="storyarea" name="Secret_14" onchange="saveSecret_14(this);" value="<?php echo $Secret_14 ?>"><?php echo $Secret_14 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Fifteen</b></i><br>" ?>
<textarea id="storyarea" name="Secret_15" onchange="saveSecret_15(this);" value="<?php echo $Secret_15 ?>"><?php echo $Secret_15 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Sixteen</b></i><br>" ?>
<textarea id="storyarea" name="Secret_16" onchange="saveSecret_16(this);" value="<?php echo $Secret_16 ?>"><?php echo $Secret_16 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Seventeen</b></i><br>" ?>
<textarea id="storyarea" name="Secret_17" onchange="saveSecret_17(this);" value="<?php echo $Secret_17 ?>"><?php echo $Secret_17 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Eighteen</b></i><br>" ?>
<textarea id="storyarea" name="Secret_18" onchange="saveSecret_18(this);" value="<?php echo $Secret_18 ?>"><?php echo $Secret_18 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Nineteen</b></i><br>" ?>
<textarea id="storyarea" name="Secret_19" onchange="saveSecret_19(this);" value="<?php echo $Secret_19 ?>"><?php echo $Secret_19 ?>
</textarea>
<br>
      <?php echo "<b><i>Secret Twenty</b></i><br>" ?>
<textarea id="storyarea" name="Secret_20" onchange="saveSecret_20(this);" value="<?php echo $Secret_20 ?>"><?php echo $Secret_20 ?>
</textarea>
<br>
      <?php echo "<b><i>More Secrets</b></i><br>" ?>
<textarea id="storyarea" name="More_Secrets" onchange="saveMore_Secrets(this);" value="<?php echo $More_Secrets ?>"><?php echo $More_Secrets ?>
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
  <label for="pass"><?php echo "<font face='Arial, sans-serif' color='green'><font size='4' style='font-size: 12pt'><b><i> Pass</b></i><br>" ?></label><br>
  <input type="radio" id="redo" name="grade" value="redo">
  <label for="redo"><?php echo "<font face='Arial, sans-serif' color='red'><font size='4' style='font-size: 12pt'><b><i> Redo</b></i><br>" ?></label><br>

<?php } ?>

	</div>

	<input type="hidden" name="resid" value="<?php echo $Res_ID; ?>">
<?php if (isset($login) && ($login != ''))
{ ?>
<a href="/papa/php_pages/20_secrets.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_20.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>
<?php } ?>
<?php if (isset($operator) && ($operator != ''))
{ ?>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/20_secrets.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

	<input type="hidden" name="resid" value="<?php echo $Res_ID; ?>">
	<input type="hidden" name="marker" value="<?php echo $marker; ?>">
	<input type="hidden" name="Marker_Comments" value="<?php echo $Marker_Comments; ?>">
<button class="buttonstart" type="submit" id="marked" name="marked" >Mark Booklet</button>

<?php } ?>


</form>
<?php }
else
{ ?>
  <form id="Secrets" class="form" method = "post" action="Secretsserver.php">
<img title="20 Secrets" src="Documents/Pictures/20_secrets.png" style="width:125px;height:150px" /></a><br>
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
