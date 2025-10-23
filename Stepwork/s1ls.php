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
    concat(`FirstName`, '`s Step 1 Life Story. Issued: ') as `Name`,
	(select
		`Start_Date`
	from
		`Step1_lifestory`
	where
		`Step1_lifestory`.`Res_ID` = $Res_ID) as `Start_Date`,

	(select
		`ID`
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 1
	and
		`Loan`.`Resident_ID` = `Residents`.`Res_ID`) as `Loan_ID`,
	(select
		date_format(`Loan_Date`, '%D %M %Y')
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 1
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
			`Loan`.`Media_ID` = 1
            and
            `Loan`.`Resident_ID` = `Residents`.`Res_ID`)) as `Allocater`
 FROM 
	`papa`.`Residents`
 where 
	`Res_ID` = $Res_ID;";
		$record = mysqli_query($db,$sql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$ID = $n['Loan_ID'];
			$Start_Date = $n['Start_Date'];
			$Name = $n['Name'];
			$Issued = $n['Issued'];
			$Allocater = $n['Allocater'];
		}
		
	$sqlflds="select 
	`Admit`,
	`Struggle`,
	`Help`,
	`Serve`,
	`Cry`,
	`Counsel`,
	`Blame`,
	`Mask`,
	`Judge`,
	`Namecourage1`,
	`Nameis`,
	`Reaction`,
	`Understanding`,
	`We`,
	`Spendday`,
	`Spendweek`,
	`Spendmonth`,
	`Spendyear`,
	`Multiply`,
	`Study`,
	`Cars`,
	`Stolen`,
	`Bank`,
	`Treatment`,
	`Lent`,
	`Total`,
	`Accepted`,
	`Feelings`,
	`Realised`,
	`Traits`,
	`Control`,
	`Anger`,
	`Isolate`,
	`Insecure`,
	`Fear`,
	`Anxiety`,
	`Self`,
	`Perfect`,
	`Manipulate`,
	`Denial`,
	`Choice`,
	`Depression`,
	`Arrogance`,
	`Gambling`,
	`Porn`,
	`Exercise`,
	`Eat`,
	`Weight`,
	`Instant`,
	`Want`,
	`Accepted`,
	`Sabotage`,
	`Toxic`,
	`Nameadmit`,
	`Weaknessadmit`,
	`Weaknesslife`,
	`Namecourage`,
	`Story`

    `Marker`,
    `Marker_Comments`
    
from
	`Step1_lifestory`
where
	`Res_ID` = $Res_ID;";
		$flds = mysqli_query($db,$sqlflds);

			if (count($flds) == 1 ) {
			$n = mysqli_fetch_array($flds);
			
	$Admit = $n['Admit'];
	$Struggle = $n['Struggle'];
	$Help = $n['Help'];
	$Serve = $n['Serve'];
	$Cry = $n['Cry'];
	$Counsel = $n['Counsel'];
	$Blame = $n['Blame'];
	$Mask = $n['Mask'];
	$Judge = $n['Judge'];
	$Namecourage1 = $n['Namecourage1'];
	$Nameis = $n['Nameis'];
	$Reaction = $n['Reaction'];
	$Understanding = $n['Understanding'];
	$We = $n['We'];
	$Spendday = $n['Spendday'];
	$Spendweek = $n['Spendweek'];
	$Spendmonth = $n['Spendmonth'];
	$Spendyear = $n['Spendyear'];
	$Multiply = $n['Multiply'];
	$Study = $n['Study'];
	$Cars = $n['Cars'];
	$Stolen = $n['Stolen'];
	$Bank = $n['Bank'];
	$Treatment = $n['Treatment'];
	$Lent = $n['Lent'];
	$Total = $n['Total'];
	$Accepted = $n['Accepted'];
	$Feelings = $n['Feelings'];
	$Realised = $n['Realised'];
	$Traits = $n['Traits'];
	$Control = $n['Control'];
	$Anger = $n['Anger'];
	$Isolate = $n['Isolate'];
	$Insecure = $n['Insecure'];
	$Fear = $n['Fear'];
	$Anxiety = $n['Anxiety'];
	$Self = $n['Self'];
	$Perfect = $n['Perfect'];
	$Manipulate = $n['Manipulate'];
	$Denial = $n['Denial'];
	$Choice = $n['Choice'];
	$Depression = $n['Depression'];
	$Arrogance = $n['Arrogance'];
	$Gambling = $n['Gambling'];
	$Porn = $n['Porn'];
	$Exercise = $n['Exercise'];
	$Eat = $n['Eat'];
	$Weight = $n['Weight'];
	$Instant = $n['Instant'];
	$Want = $n['Want'];
	$Accepted = $n['Accepted'];
	$Sabotage = $n['Sabotage'];
	$Toxic = $n['Toxic'];
	$Nameadmit = $n['Nameadmit'];
	$Weaknessadmit = $n['Weaknessadmit'];
	$Weaknesslife = $n['Weaknesslife'];
	$Namecourage = $n['Namecourage'];
	$Story = $n['Story'];

    $Marker = $n['Marker'];
    $Marker_Comments = $n['Marker_Comments'];

		}

	}
?>

<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
 <script type="text/javascript" src="/enquiry/js/jquery-2.1.3.min.js"></script>

<link rel="stylesheet" type="text/css" href="/enquiry/css/bootstrap.min.css"/>
<style>
/* Split the screen in half */
.split {
  height: 100%;
  width: 50%;
  position: fixed;
  z-index: 1;
  top: 0;
  overflow-x: hidden;
  padding-top: 20px;
}

/* Control the left side */
.left {
  left: 0;
  background-color: lightgrey;
}

/* Control the right side */
.right {
  right: 0;
  background-color: lightblue;
}
span 
{
    border: solid 0.5px grey;
}

</style>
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
.fancy {
  padding : 1em;
  width: 100%;
  height: 200px;
  box-sizing: border-box;
 text-align: left;

      font-family: Carlito, Helvetica, sans-serif;
     font-size: 18px; 
      font-weight: bold;
      font-style: italic;
  width: 80%;
  height: 20;
  box-sizing: border-box;
    border: 2px solid blue;
  padding: 10px;
  border-radius: 25px;

  /* At the bottom of our background stack,
     let's have a misty grey solid color */
  background-color: #E4E4D9;

  /* We stack linear gradients on top of each
     other to create our color strip effect.
     As you will notice, color gradients are
     considered to be images and can be
     manipulated as such */
  background-image: linear-gradient(175deg, rgba(0,0,0,0) 95%, #8da389 95%),
                    linear-gradient( 85deg, rgba(0,0,0,0) 95%, #8da389 95%),
                    linear-gradient(175deg, rgba(0,0,0,0) 90%, #b4b07f 90%),
                    linear-gradient( 85deg, rgba(0,0,0,0) 92%, #b4b07f 92%),
                    linear-gradient(175deg, rgba(0,0,0,0) 85%, #c5a68e 85%),
                    linear-gradient( 85deg, rgba(0,0,0,0) 89%, #c5a68e 89%),
                    linear-gradient(175deg, rgba(0,0,0,0) 80%, #ba9499 80%),
                    linear-gradient( 85deg, rgba(0,0,0,0) 86%, #ba9499 86%),
                    linear-gradient(175deg, rgba(0,0,0,0) 75%, #9f8fa4 75%),
                    linear-gradient( 85deg, rgba(0,0,0,0) 83%, #9f8fa4 83%),
                    linear-gradient(175deg, rgba(0,0,0,0) 70%, #74a6ae 70%),
                    linear-gradient( 85deg, rgba(0,0,0,0) 80%, #74a6ae 80%);
}
.selfserenity {

  text-align: right;

  padding : 1em;
  width: 100%;
  height: 200px;
  box-sizing: border-box;

  /* At the bottom of our background stack,
     let's have a misty grey solid color */
  background-color: orange;

  /* We stack linear gradients on top of each
     other to create our color strip effect.
     As you will notice, color gradients are
     considered to be images and can be
     manipulated as such */
  background-image: linear-gradient(-175deg, rgba(0,0,0,0) 95%, red 95%),
                    linear-gradient( -85deg, rgba(0,0,0,0) 95%, red 90%),
                    linear-gradient(-175deg, rgba(0,0,0,0) 90%, salmon 90%),
                    linear-gradient( -85deg, rgba(0,0,0,0) 92%, salmon 92%),
                    linear-gradient(-175deg, rgba(0,0,0,0) 85%, orange 85%),
                    linear-gradient( -85deg, rgba(0,0,0,0) 89%, orange 89%),
                    linear-gradient(-175deg, rgba(0,0,0,0) 80%, yellow 80%),
                    linear-gradient( -85deg, rgba(0,0,0,0) 86%, yellow 86%),
                    linear-gradient(-175deg, rgba(0,0,0,0) 75%, brown 75%),
                    linear-gradient( -85deg, rgba(0,0,0,0) 83%, brown 83%),
                    linear-gradient(-175deg, rgba(0,0,0,0) 70%, grey 70%),
                    linear-gradient( -85deg, rgba(0,0,0,0) 80%, grey 80%);
}
.packbags {

  text-align: center;

      font-family: myIndie, Arial, sans-serif;
      font-size: 20px;
      color: green;
  width: 80%;
  height: 50;
  box-sizing: border-box;
    border: 2px solid blue;
  padding: 10px;
  border-radius: 25px;

  /* At the bottom of our background stack,
     let's have a misty grey solid color */
  background-color: lightblue;

}

.bluebox {

  text-align: center;

      font-family: Carlito, Helvetica, sans-serif;
      font-size: 20px;
      color: blue;
  width: 80%;
  height: 50;
  box-sizing: border-box;
    border: 2px solid blue;
  padding: 10px;
  border-radius: 25px;

  /* At the bottom of our background stack,
     let's have a light blue color */
  background-color: lightblue;

}
.greybox {

  text-align: center;

      font-family: Carlito, Helvetica, sans-serif;
      font-size: 20px;
      color: black;
  width: 80%;
  height: 50;
  box-sizing: border-box;
    border: 2px solid black;
  padding: 10px;
  border-radius: 25px;

  /* At the bottom of our background stack,
     let's have a misty grey solid color */
  background-color: lightgrey;

}
.fldbox {

  text-align: left;

      font-family: Carlito, Helvetica, sans-serif;
     font-size: 14px; 
      font-weight: bold;
      font-style: italic;
  width: 80%;
  height: 20;
  box-sizing: border-box;
    border: 2px solid blue;
  padding: 10px;
  border-radius: 25px;

  /* At the bottom of our background stack,
     let's have a misty grey solid color */
  background-color: lightgrey;

}
.txtbox {
    padding-top: 5px;
    padding-bottom: 5px;
    padding-left: 5px;
    padding-right: 5px;
    position: relative;
/*   top: 200%; 
    left: 40%; */
    transform: translate(0%,0%);
    background: lightblue;
    text-align: left;

      font-family: Carlito, Helvetica, sans-serif;
     font-size: 14px; 
      font-weight: normal;
      font-style: normal;
  width: 80%;
    border: 2px solid blue;
  border-radius: 25px;

  /* At the bottom of our background stack,
     let's have a misty grey solid color 
  background-color: lightgrey; */

}
      .banner {
      position: relative;
      height: 75px;
      background-image: url("/papa/Images/apply_reg1.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
}
      .banner::after {
      content: "";
      background-color: transparent;
      position: absolute;
      width: 100%;
      height: 100%;
      }
      .bannerh {
      position: relative;
      height: 50px;
      background-image: url("/papa/Images/apply_reg.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: orange;
      }
      .bannerh::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.8); 
      position: absolute;
      width: 100%;
      height: 100%;
      color: orange;
      }
      .bannerall1 {
      position: relative;
      height: 100px;
      background-image: url("/papa/Images/apply_all1.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      }
      .bannerall1::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.4); 
      position: absolute;
      width: 100%;
      height: 100%;
      }
      .bannerall2 {
      position: relative;
      height: 50px;
      background-image: url("/papa/Images/apply_all2.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      }
      .bannerall2::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.4); 
      position: absolute;
      width: 100%;
      height: 100%;
      }
[contenteditable="true"] {
        padding: 5px;
        outline: 2px double #FF6A6A;
        width: 95%;
        background-color: #F5F5F5;
}
[contenteditable="true"]:hover {
       outline: 2px double #0090D2;
       width: 95%;
       background-color: #DCE3E9;
}
p {
       font-family:"Trebuchet MS", Arial, Helvetica, sans-serif;
       font-size: 1em;
}
</style>

<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Step 1 Life Story - "));
</script>
<link rel="shortcut icon" href="Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="Images/papaicon.ico" type="image/x-icon">
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<div class="split left">
        <div class="banner">
	   <h3>        papa Treatment Centre  </h3>
	</div>
	
        <div class="bannerall1">
	 <font face="Arial, sans-serif"><font size="4" style="font-size: 16pt" color="brown"></font>
<?php if (isset($login) && ($login != ''))
{ ?>
	<font face="Arial, sans-serif"><font size="4" style="font-size: 18pt" color="brown"><?php echo $Name  . $Issued . $Allocater ?> </b></font></i>
	</div>
<?php } ?>
<!--  <div class="centered"> -->
<?php if (isset($login) && ($login != ''))
{ ?>

<a href="online.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step1_lifestory.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_Step1_lifestory.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>

<?php } ?>
<?php if (isset($operator) && ($operator != ''))
{ ?>
	<font face="Arial, sans-serif"><font size="4" style="font-size: 14pt" color="lightgreen"><?php echo $Name  . $Issued . $Allocater . "</b></i><br>Being marked by: <b>" . $_SESSION['username'] . "</font></b>" ?>
	</div>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step1_lifestory.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<?php } ?>

	<h1>My Step 1 Story</h1>
<?php 
if (isset($Start_Date) && ($Start_Date != ''))
{
echo "<h4>Start Date " . $Start_Date . "</h4><br>";
?>
<div class="txtbox">
<div class="bluebox">
It is time for change
</div>
<div class="fancy">
<b><br>“God, grant me the serenity to accept<br>the things I cannot change,
courage<br>to change the things I can,
and the<br>wisdom to know the difference”.</b>
</div>
The story we tell about our dependency and the impact it has had on us is the heart of
our recovery. Sharing our story is one of the most powerful tools we have for breaking
through the denial that keeps us stuck in our disease.
Telling our story often means admitting our weaknesses. Admitting our weaknesses is
not easy for most of us, but having the courage to do so is often the first step toward
change. We hope that this booklet will help guide you through the process of both
telling your story and acknowledging your weaknesses. 
<div class="greybox">
“If I must boast I will boast of my weakness….for when I am weak then I am
strong”
</div>
	</div>
  <form id="Step1_lifestory" class="form" method = "post" action="Step1_lifestoryserver.php">

<div class="fldbox">Are you someone who is willing to admit their weakness?
</div>
<textarea id="area" name="Admit" onchange="saveAdmit(this);" value="<?php echo $Admit ?>"><?php echo $Admit ?>
</textarea>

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

	<!--</div>-->

	<input type="hidden" name="resid" value="<?php echo $Res_ID; ?>">
<?php if (isset($login) && ($login != ''))
{ ?>
<a href="/papa/php_pages/Step1_lifestory.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_Step1_lifestory.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>
<?php } ?>
<?php if (isset($operator) && ($operator != ''))
{ ?>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step1_lifestory.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

	<input type="hidden" name="resid" value="<?php echo $Res_ID; ?>">
	<input type="hidden" name="marker" value="<?php echo $marker; ?>">
	<input type="hidden" name="Marker_Comments" value="<?php echo $Marker_Comments; ?>">
<button class="buttonstart" type="submit" id="marked" name="marked" >Mark Booklet</button>

<?php } ?>


</form>
<?php }
else
{ ?>
  <form id="Step1_lifestory" class="form" method = "post" action="Step1_lifestoryserver.php">
<img title="Step 3 (2)" src="Documents/Pictures/surrender.jpg" style="width:125px;height:150px" /></a><br>
	<input type="hidden" name="resid" value="<?php echo $Res_ID; ?>">
<button class="buttonstart" type="submit" id="start" name="start" >Open Booklet</button>
</form>
<?php
}
?>
</div>


<!--	</div> -->

<div class="split right">        <div class="bannerall2">
	<h1> <font face="Arial, sans-serif"><font size="4" style="font-size: 22pt" color="white"><b>My Step 1 Exercise Book</b></font></h1><br><br>
<p></div>
<font face="Arial, sans-serif"><font size="2" style="font-size: 12pt" color="blue"><i>(You can paste text and images, create bold and italic text, and correct spelling errors.)</i></font></br><br>

<?php if (isset($login) && ($login != ''))
{ ?>

<a href="online.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step1_lifestory.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_Step1_lifestory.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>

<?php } ?>
<p>
<?php
	$sqlbook="select 
	`Res_ID`,
	`Story`
    
from
	`Step1_lifestory`
where
	`Res_ID` = $Res_ID;";
		$bookflds = mysqli_query($db,$sqlbook);

			if (count($bookflds) == 1 ) {
			$n = mysqli_fetch_array($bookflds);
			
	$Story = $n['Story'];

	}
?>
<html>
	<body>
		<div contenteditable="true" id="editor" value="<?php echo $Story ?>"><?php echo $Story ?>
		</div>

<script>		
		document.getElementById("editor").addEventListener("input", (function() {
					$edit = $('#editor').html();
					$.ajax({
						url: 'get.php',
						type: 'post',
						data: {data: $edit},
						datatype: 'html',
/*						success: function(rsp){
								alert(rsp);
							} */
					});
    console.log("input event fired");
}), false);
		</script>
		
		<script type="text/javascript">
			$(document).ready(function(argument) {
				$('#save').click(function(){
					// Get edit field value
					$edit = $('#editor').html();
					$.ajax({
						url: 'get.php',
						type: 'post',
						data: {data: $edit},
						datatype: 'html',
/*						success: function(rsp){
								alert(rsp);
							} */
					});
				});
			});
		</script>

</body>
</div>
</div>
<!--	</div>	-->


</html>
