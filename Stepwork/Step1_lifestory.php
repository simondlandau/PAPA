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
			$n = mysqli_fetch_array($record);
			$ID = $n['Loan_ID'];
			$Start_Date = $n['Start_Date'];
			$Name = $n['Name'];
			$Issued = $n['Issued'];
			$Allocater = $n['Allocater'];
		
	$sqlflds="select 
	`egg`,
	`Admit`,
	`Struggle`,
	`Help`,
	`Serve`,
	`Cry`,
	`Counsel`,
	`Blame`,
	`Mask`,
	`Judge`,
	`Doctor`,
	`Namecourage1`,
	`Nameis`,
	`Reaction`,
	`Understanding`,
	`Addiction`,
	`Unmanageability`,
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
	`Accept`,
	`Sabotage`,
	`Toxic`,
	`Namecourage`,
	`Story`,
	`Redo_Date`,

    `Marker`,
    `Marker_Comments`
    
from
	`Step1_lifestory`
where
	`Res_ID` = $Res_ID;";
		$flds = mysqli_query($db,$sqlflds);
			$n = mysqli_fetch_array($flds);
			
	$egg = $n['egg'];
	$Admit = $n['Admit'];
	$Struggle = $n['Struggle'];
	$Help = $n['Help'];
	$Serve = $n['Serve'];
	$Cry = $n['Cry'];
	$Counsel = $n['Counsel'];
	$Blame = $n['Blame'];
	$Mask = $n['Mask'];
	$Judge = $n['Judge'];
	$Doctor = $n['Doctor'];
	$Namecourage1 = $n['Namecourage1'];
	$Nameis = $n['Nameis'];
	$Reaction = $n['Reaction'];
	$Understanding = $n['Understanding'];
	$Addiction = $n['Addiction'];
	$Unmanageability = $n['Unmanageability'];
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
	$Accept = $n['Accept'];
	$Sabotage = $n['Sabotage'];
	$Toxic = $n['Toxic'];
	$Namecourage = $n['Namecourage'];
	$Story = $n['Story'];
	$Redo_Date = $n['Redo_Date'];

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
 <script type="text/javascript" src="/enquiry/js/jquery-2.1.3.min.js"></script>
	<script src="js/Step1_ls.js"></script>
     <script>
     $(document).ready(function(){
$("input:checkbox").on("change", function () {
    var val = $(this).val();
    var apply = $(this).is(':checked') ? 1 : 0;
    $.ajax({type: "POST",
        url: "Ajax/1/cbox.php",
        data: {val: val, apply: apply}
    });
});    });
    </script>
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
.egg-shape{
  width: 120px;
  height: 120px;
  border-radius: 80% 15% 55% 50% / 55% 15% 80% 50%;
  border: 3px solid #1c446b;
  transform: rotate(-45deg);
      font-family: Carlito, Helvetica, sans-serif;
     font-size: 18px; 
      font-weight: bold;
      font-style: italic;
  padding: 20px;
  margin-top: 30px;
  background: #ffc000;
}.fancy {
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
  padding: 5px;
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
  #Namecourage1 {
    background-color:#F5F5F5;
    color:black;
    outline:2px double #FF6A6A;
    width:200px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Namecourage1:focus {
    background-color:#DCE3E9;
       outline: 2px double #0090D2;
    width:200px;
    height:20px;
    font-size:12px;
}
  #Nameis {
    background-color:#F5F5F5;
    color:black;
    outline:2px double #FF6A6A;
    width:200px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Nameis:focus {
    background-color:#DCE3E9;
       outline: 2px double #0090D2;
    width:200px;
    height:20px;
    font-size:12px;
}
  #Spend {
    background-color:lightgreen;
    color:black;
    outline:2px double #FF6A6A;
    width:200px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Spend:focus {
    background-color:#DCE3E9;
       outline: 2px double #0090D2;
    width:200px;
    height:20px;
    font-size:12px;
}
  #Total {
    background-color:black;
    color:yellow;
    outline:2px double #FF6A6A;
    width:200px;
    height:20px;
    font-size:12px;
    transition:height .5s;
    -webkit-transition:height .5s;
}
#Total:focus {
    background-color:black;
    color: yellow
       outline: 2px double #0090D2;
    width:200px;
    height:20px;
    font-size:12px;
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
<?php 
if (isset($Redo_Date) && ($Redo_Date != ''))
{
echo "<h4>Redo Date " . $Redo_Date . "</h4><br>";
?>
<div class="greybox">
<?php echo $Marker_Comments; ?>
</div>
<?php 
}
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
<div class="bluebox">
Let us test your answer with a quick quiz:
</div>
<div class="fldbox"><b>1.</b> Do you struggle to admit problems when you have them?
</div>
<textarea id="area" name="Struggle" onchange="saveStruggle(this);" value="<?php echo $Struggle ?>"><?php echo $Struggle ?>
</textarea>
<div class="fldbox"><b>2.</b> Do you struggle to ask for help?
</div>
<textarea id="area" name="Help" onchange="saveHelp(this);" value="<?php echo $Help ?>"><?php echo $Help ?>
</textarea>
<div class="fldbox"><b>3.</b> Do you find it easier to serve than to be served?
</div>
<textarea id="area" name="Serve" onchange="saveServe(this);" value="<?php echo $Serve ?>"><?php echo $Serve ?>
</textarea>
<div class="fldbox"><b>4.</b> Are you afraid to cry? 
</div>
<textarea id="area" name="Cry" onchange="saveCry(this);" value="<?php echo $Cry ?>"><?php echo $Cry ?>
</textarea>
<div class="fldbox"><b>5.</b> Would you struggle to go for counselling?
</div>
<textarea id="area" name="Counsel" onchange="saveCounsel(this);" value="<?php echo $Counsel ?>"><?php echo $Counsel ?>
</textarea>
<div class="fldbox"><b>6.</b> Do you tend to blame others for your failures? 
</div>
<textarea id="area" name="Blame" onchange="saveBlame(this);" value="<?php echo $Blame ?>"><?php echo $Blame ?>
</textarea>
<div class="fldbox"><b>7.</b> Do you sometimes wear a mask of self-sufficiency?
</div>
<textarea id="area" name="Mask" onchange="saveMask(this);" value="<?php echo $Mask ?>"><?php echo $Mask ?>
</textarea>
<div class="fldbox"><b>8.</b> Do you judge others when they speak of their weaknesses? 
</div>
<textarea id="area" name="Judge" onchange="saveJudge(this);" value="<?php echo $Judge ?>"><?php echo $Judge ?>
</textarea>
<div class="fldbox"><b>9.</b> Are you reluctant to go to the doctor when you are not feeling well?
</div>
<textarea id="area" name="Doctor" onchange="saveDoctor(this);" value="<?php echo $Doctor ?>"><?php echo $Doctor ?>
</textarea>
<div class="txtbox">
You may have noticed that your answers were a little bit contradictory. Before we continue, this booklet requires you to sit still and really think about the question being asked, to be really honest with yourself. If you are not honest the only person you are now lying to is yourself. Continuing to wear your mask of self-sufficiency and control is not going to allow you to change. 
</div></br>
I, <input type="text" id="Namecourage1" name="Namecourage1" onchange="saveNamecourage1(this);" value="<?php echo $Namecourage1 ?>"> have the courage to be honest with myself
and in so doing show that I have the courage to change!</br>
<div class="txtbox">
<div class="bluebox">
Let’s begin….
</div>
We are building up your story, your own personal bibliography that hopefully one day
we can print and publish. The rest of your journey will contribute to your story for now
we are focusing on your “Step 1 – My Story”.
Telling a truthful story has one lasting value that’s impossible to see while we are in
active addiction. While using, everyday seems much like the last sometimes worse –
there is no past, no value in the present and certainly no future. But when we tell a
truthful story about our lives, we own our past, take joy in the present and look forward
to the future.
When we share our story we become open to letting other people see what we have
tried so long to hide and by doing so start to see the very things we have hidden from
ourselves. It helps us break through some of the isolation and the guilt and the shame
that have blocked our spiritual, emotional and psychological growth in recovery.
Like any good recovery story let’s start with:
</br>
<div class="txtbox">
Hi my name is <input type="text" id="Nameis" name="Nameis" onchange="saveNameis(this);" value="<?php echo $Nameis ?>"><?php echo $Nameis ?> and I am a grateful recovering addict.</br>
<div class="greybox">
Write this as your opening line filling in the blank with your name and then…..
</div>
</div>
<b>Answer the following questions in your exam pad:</b><br><i> (Please answer in full sentences as
if you were writing a story).</i></br>
⚪ How did it feel referring to yourself as a recovering addict for the first time? What does this word “Grateful” mean to you today?</br>
⚪ Where were you born and how old are you?</br>
⚪ Describe your immediate family – your mom, your dad, and your siblings, your wife (if married), your children (if you have any). Are your parents still married? Are your grandparents still alive?</br>
⚪ Briefly describe each ones personality and how your relationship is with them at present.</br>
⚪ Where did you grow up?</br>
⚪ What was your childhood like? Identify with at least 3 predominant emotions of your childhood.</br>
⚪ Describe in detail your fondest memory of your childhood?</br>
⚪ Where did you go to primary school? Who was your best friend during this time? Where is this person today and what is your relationship like with them now?</br>
⚪ What were you really good at in primary school? Did you win any awards? What was your greatest achievement?</br>
⚪ What was your first experience of feeling like a failure – describe.</br>
⚪ Have you ever felt like you were a success?</br>
⚪ Did you find you were always getting into trouble?</br>
⚪ What was one of your best days in Primary School? Can you describe that day in detail.</br>
</div>
<div class="txtbox">
<div class="greybox">
Activity time: TRAUMA EGG
</div>
<div class="bluebox">
<i>You may need to go and see your counsellor at this stage and get some help with this next activity.</i>
</div>
Think about your life from the day you were born until today. Can you identify in your mind times or events you would have described as traumatic. Loss of a family member or close friend, divorce of your parents or your own divorce, an argument, an abusive relationship, a rape, an assault, a hi-jacking, time in jail, a car crash etc.</br><br>Most of us, specifically those who have been through addiction, have experienced trauma in some way or another. We may not have experienced it as traumatic at the time because that is how we coped or survived but that does not mean that we were not affected or shaped in some way by it.</br><br>On the sheet provided, please fill in the blank lines using one word, a code word that will remind you of the event or time, and then draw in the box a simple picture or symbol that you will use to represent this trauma.</br><br>“Crack” the egg into different sized portions by drawing lines and place your picture/ symbols into a portion dependant on the impact the trauma has had in your life. Those traumas that impacted you the most should be placed into bigger portions of the cracked egg.
</div>

<p>
<div class="egg-shape" id="targetanchor">
<a type="button" href="/Stepwork/egg/save_canvas_image.php?egg=<?php echo $egg; ?>" target="_self">Crack your egg</a>
</div>

<p>
<div class="bluebox"><i>
Congratulations!! You have just visually represented a portion of your treatment. These events will need to be processed at the appropriate time during treatment. For now, take the sheet and place it in the front of your file for reference in the very near future. </i>
</div>	

<div class="txtbox">
<div class="bluebox">
Back to your story….
</div>
⚪ If you would like to share one of your earlier recalled traumatic events please add it to your life-story in whatever detail you feel comfortable with. You may just want to add your worst day at primary school.</br>
As addicts we often experience very similar problems. We struggle with change, we struggle with anxieties and we struggle with insecurities all of which shape our choices, mould our behaviour and start to define how we interact with the world. Identifying these weaknesses and character defects throughout our story is important in order to identify how our addiction has been developed. In your story add the following:
</br>
⚪ Describe how the transition from primary school to high school was for you. Where did you fit into this new world? What were the overriding feelings?<br>⚪ What were your strengths and your achievements? Did you excel at anything and if so did you give this up later on?<br>⚪ Did you find yourself getting into trouble?<br>⚪ Where you expelled and if so why?<br>⚪ Did you have to change schools, how was this experience?<br>⚪ What started to change in you as you adapted to societal pressures?<br>⚪ Did you have any romantic relationships? How long did these relationships last for?<br>⚪ What was your best and your worst memory of high school?<br>⚪ Did you identify a trauma from this time frame that you would like to share?<br>⚪ What was your home life like during this time in your life?<br>⚪ Did you finish school?<br>⚪ List and briefly explain the other milestones in your life (For example: Started University but did not finish, went overseas to London for 2 years, got married, had my first child, got arrested etc.). 
</div>
<div class="txtbox">
<div class="greybox">
Chapter 1 – The beginning of the end
</div>
As with any journey the first step is the most important. Step 1 of the 12 Step Program asks you to acknowledge and identify the addiction in your life. The purpose of Step 1 is not to label us but to help us learn new ways of thinking, of feeling and of acting that will make us more comfortable with ourselves and help to get our life working again. Part of step 1 is actually realizing that we cannot control how any situation turns out - we can only be responsible for the effort and contribution we put  in. Chances are you did not start using with the intention of becoming an addict and despite numerous attempts to control your addiction it has managed to control you 9 times out of 10. Your step 1 story is the painful recounting of events that brought you to realizing your powerlessness. Our first step story opens the door to recovery and allows us to connect all the other steps. Telling your story gives you the chance to see new perspectives of events in your life.
<div class="bluebox">
So let’s continue our story…..
</div>
⚪ Describe the time when you first got drunk – Where were you, who were you with, how old where you, how much did you drink, what happened, what were you feeling before and after? Describe as much of that day and experience as possible paying special attention to your senses (Sight, Sound, Touch, and Smell).<br>⚪ For every substance that you have used write out the time you first tried it. Use the same outline as above: Where, Who, What, How Much, How old etc. What were you feeling before and after? Describe as much of that day and experience as possible paying special attention to your senses (Sight, Sound, Touch, and Smell).<br>⚪ Why in your mind did you first try Alcohol and/ or substance?<br>⚪ Describe some times where you have gone overboard – what happened? How much did you use/ drink? Did you disappoint or hurt anyone? Where you running away from a specific event or emotion?<br>⚪ Have you ever gone out for just 1 drink and ended up getting completely wasted? Describe such an event – where were you, what were you doing, had you made promises to anyone to be home early, how did they react to you when you broke that promise, how did you react to them?<br>⚪ Have you ever been arrested because of your drug or alcohol use? Describe what happened. Have you ever done something that you could have been arrested for if you were caught? Describe.<br>⚪ Have you ever assaulted anyone or been assaulted while intoxicated? Please describe what happened.
</div>
<div class="txtbox">
<div class="fancy">
<div class="greybox">
Step 1
</div>
“We admitted we were powerless over our addiction -
that our lives had become unmanageable”
</div>
Take a minute to really soak up what this step is asking you to do. Read it a couple of
times. Look at each specific word and ask yourself why this word has been used. 
</div>
<div class="fldbox"><b>What is you first initial reaction reading this principle?</b>
</div>
<textarea id="area" name="Reaction" onchange="saveReaction(this);" value="<?php echo $Reaction ?>"><?php echo $Reaction ?>
</textarea>
<div class="txtbox">
Words like Powerlessness and unmanageability are big words to swallow – Remember - the purpose of step 1 is not to label us but to help us learn new ways of thinking, feeling and acting that will make us more comfortable with ourselves and help to get your life working again.
</div>
<div class="fldbox"><b>What is your understanding of powerlessness?</b>
</div>
<textarea id="area" name="Understanding" onchange="saveUnderstanding(this);" value="<?php echo $Understanding ?>"><?php echo $Understanding ?>
</textarea>
<div class="fldbox"><b>What is your understanding of addiction?</b>
</div>
<textarea id="area" name="Addiction" onchange="saveAddiction(this);" value="<?php echo $Addiction ?>"><?php echo $Addiction ?>
</textarea>
<div class="fldbox"><b>What is your understanding of unmanageability?</b>
</div>
<textarea id="area" name="Unmanageability" onchange="saveUnmanageability(this);" value="<?php echo $Unmanageability ?>"><?php echo $Unmanageability ?>
</textarea>
<div class="txtbox">
<div class="greybox">
Let’s look at the main parts found in the First Step:
</div>
<div class="bluebox">
"We..."
</div>
The<i><b>"we"</b></i> in the first step is very important to understand. Our illness caused us to be self-centred (something we will explore shortly). The only relationship that really mattered to us was our relationship we had with Alcohol or Substance. We didn’t care about anyone else and if we are totally honest we didn’t even care about ourselves.</br><br>We trusted drugs and alcohol more than we trusted people. We trusted drugs and alcohol more than we ever trusted our Higher Power. We tried to get our emotional needs met through alcohol and drugs, and not through people or a Higher Power. This was a sick and damaging relationship that hurt not only us but those that loved us most.</br><br>The<i><b>"we"</b></i> of the First Step lets us know we are now part of a loving community. We are with people like us. We are with people who understand and who have gone through exactly what you are going through. Because we have people to help us we no longer need to struggle alone.</br><br>The<i><b>"we"</b></i> of the First Step is about relationships. To work the First Step we need to believe we are one of many who struggle with this illness. We cannot fight this alone – we have tried but we only became sicker. Other addicts can’t fight their addiction alone; we need them as much as they need us.
</div>
<div class="fldbox"><b>What are your thoughts and feelings toward this new found concept of “we”?</b>
</div>
<textarea id="area" name="We" onchange="saveWe(this);" value="<?php echo $We ?>"><?php echo $We ?>
</textarea>
<div class="txtbox">
<div class="bluebox">
"...admitted..."
</div>
These new relationships require honesty. The First Step requires you to be honest, firstly with yourself and then with others. We had become slaves to our addiction – no ifs, ands or buts. A large part of our illness is rooted in denial – we lied to ourselves and then we lied to others. We would drink or use and tell ourselves we would stop.</br><br>Denial allows us to ignore or minimize the costs and consequences our addiction has had on our personal relationships and our physical, economic and spiritual well-being. We cannot see the way denial works in our lives on our own. We need other people to keep us honest.</br><br>Admitting is just speaking the truth. Our truth was that one or two was never enough; we wanted the high. Our truth was that Alcohol and Drugs had become more important than our family, friends or higher power. We put our lives in danger and we were willing to do anything to protect our relationship with drugs and alcohol. 
<div class="bluebox">
"...we were powerless..."
</div>
<div class="fancy">
<br>I do not understand my own actions. For I do</br>not do what I want to do but I do the very<br>thing that I hate….<br>I can will what is right but I cannot do it.
</div>
We don’t want bad things to happen but when we use they do.</br><br>We don’t want to hurt our families, but when we use, we do.</br><br>We don’t want to put our jobs and career on the line, but when we use, we often do.</br><br>If anyone stood between us and our alcohol or drug use we would fight and argue until we got what we wanted. Did we truly want to? Looking back with sober eyes the answer is probably <b><i>NO!</i></b> We wanted happiness and peace just as everyone does. But we were sick and we acted the way addicts do. We hated the guilt that we felt but that only drove us back to using.</br>
<div class="bluebox">
Let’s get back to your story…
</div>
<br>⚪ Give a detailed account of three things you have done that you would never have done sober, things that have caused you to feel shame.<br>⚪ Give three detailed accounts of ways you have violated your own value system when using alcohol or drugs.<br>⚪ What values have you totally discarded since you have started drinking or using – values that were previously important to you.<br>⚪ How have you hurt others through your drinking or using, if possible give some examples that you haven’t already written about.<br>⚪ Has your addiction ever caused you to come close to losing your life – please explain?
</div>
<div class="txtbox">
<div class="greybox">
Activity time: Let’s do some maths.
</div>
Step 1 is saying there was a cost to our drinking and our drug use – the biggest lie we tell ourselves is that this is not true, our addiction hurt no one but ourselves – For drug and alcohol dependencies there is always a cost!!!! 
<div class="bluebox">
Let’s try answering the following questions:
</div>
	<table>
<td>  <label for="Spendday"><strong>💵 On a good day how much would you spend on drugs or alcohol? <strong></label></td>
<td><input type="text" id="Spend" name="Spendday" onchange="saveSpendday(this);" value="<?php echo $Spendday; ?>"></td>
<tr></tr>
<td>  <label for="Spendweek"><strong>💵On a good week how much?  <strong></label></td>
<td><input type="text" id="Spend" name="Spendweek" onchange="saveSpendweek(this);" value="<?php echo $Spendweek; ?>"></td>
<tr></tr>
<td>  <label for="Spendmonth"><strong>💵In a month?  <strong></label></td>
<td><input type="text" id="Spend" name="Spendmonth" onchange="saveSpendmonth(this);" value="<?php echo $Spendmonth; ?>"></td>
<tr></tr>
<td>  <label for="Spendyear"><strong>💵In a year?  <strong></label></td>
<td><input type="text" id="Spend" name="Spendyear" onchange="saveSpendyear(this);" value="<?php echo $Spendyear; ?>"></td>
<tr></tr>
<td>  <label for="Multiply"><strong>💵Multiply that by the number of years you have been using:  <strong></label></td>
<td><input type="text" id="Spend" name="Multiply" onchange="saveMultiply(this);" value="<?php echo $Multiply; ?>"></td>
<tr></tr>
<td>  <label for="Study"><strong>💵How many opportunities to study did you fail or drop out of? How much did that cost?  <strong></label></td>
<td><input type="text" id="Spend" name="Study" onchange="saveStudy(this);" value="<?php echo $Study; ?>"></td>
<tr></tr>
<td>  <label for="Cars"><strong>💵How many cars have you wrecked and at what value?   <strong></label></td>
<td><input type="text" id="Spend" name="Cars" onchange="saveCars(this);" value="<?php echo $Cars; ?>"></td>
<tr></tr>
<td>  <label for="Stolen"><strong>💵How much money have you stolen?  <strong></label></td>
<td><input type="text" id="Spend" name="Stolen" onchange="saveStolen(this);" value="<?php echo $Stolen; ?>"></td>
<tr></tr>
<td>  <label for="Bank"><strong>💵How much do you have in the bank today?  <strong></label></td>
<td><input type="text" id="Spend" name="Bank" onchange="saveBank(this);" value="<?php echo $Bank; ?>"></td>
<tr></tr>
<td>  <label for="Treatment"><strong>💵How many times have you been into treatment? Can you calculate those costs?  <strong></label></td>
<td><input type="text" id="Spend" name="Treatment" onchange="saveTreatment(this);" value="<?php echo $Treatment; ?>"></td>
<tr></tr>
<td>  <label for="Lent"><strong>💵How much money have your family lent or spent on you in an attempt to rectify the consequences of your addiction (Lawyers, credit card debt, bail money, hospital fees, medication, psychologist, psychiatrist):  <strong></label></td>
<td><input type="text" id="Spend" name="Lent" onchange="saveLent(this);" value="<?php echo $Lent; ?>"></td>
<tr></tr>
<td>  <label for="Total"><strong>💵What is the total:  <strong></label></td>
<td><input type="text" id="Total" name="Total" onchange="saveTotal(this);" value="<?php echo $Total; ?>"></td>
<tr></tr>
</table>
<div class="bluebox">
Please share this figure in your story and then add to your story the answers to the
following questions:</div>⚪ How many times do you think your loved ones have stayed up waiting for you or fought with you when you got home at 2am and still had to go and work the next day?<br>⚪ How many additional days leave have they put in to support you or to recover from your chaos?<br>⚪ Have they had to see a professional, go onto medication, or go into hospital because of the stress and pressure your addiction put on them?<br>⚪ How do you think your addiction has impacted your siblings or children or spouse or parents?
</div>
<div class="txtbox">
<div class="bluebox">
"....that our lives had become unmanageable..."
</div>
The First Step asks us to admit two things: one, that we are powerless over our addiction; and two, that our lives have become unmanageable. Actually, we would be hard pressed to admit one and not the other. If we can admit our powerlessness then we can easily see the unmanageability.</br><br>Our unmanageability is the outward evidence of our powerlessness. There are two general types of unmanageability: outward unmanageability, the kind that can be seen by others; and inner, or personal, unmanageability.</br><br>Outward unmanageability is often identified by such things as arrests, job losses, and family problems. Some of us have never been able to sustain any kind of relationship for more than a few months. Some of us have been cut off from our families, asked never again to contact them.</br><br>Inner or personal unmanageability is often identified by unhealthy or untrue belief Systems about ourselves, the world we live in, and the people in our lives. We may believe we're worthless. We may believe that the world revolves around us -not just that it should, but that it does. We may believe that it isn't really our job to take care of ourselves; someone else should do that. We may believe that the responsibilities the average person takes on as a matter of course are just too large a burden for us to bear. We may over or under react to events in our lives - Emotional volatility is often one of the most obvious ways in which we can identify personal unmanageability.
<table>
<td>  <label for="Accepted"><strong>Have you accepted powerlessnes over your addiction?   <strong></label></td>
<td><input type="text" id="Accepted" name="Accepted" onchange="saveAccepted(this);" value="<?php echo $Accepted; ?>"></td>
</table>
<div class="greybox">
If your answer is no, please go and see your counsellor before continuing.
</div>
<div class="bluebox">
If your answer is yes can you please describe in your story what the unmanageability looks like in the following areas of your life:
</div>⚪ Your family life<br>⚪ Your social life<br>⚪ Your spiritual life<br>⚪ Your financial life<br>⚪ Your physical health
<div class="bluebox">
Answer the following questions in your story:
</div>⚪ Describe a time where you knew you needed to be unselfish but instead were selfish.<br>⚪ Describe a time you missed important family events because of your addiction.<br>⚪ Describe a time when you did something knowing that if the other person found out it would hurt them deeply but you did it anyway.<br>⚪ How has your use interfered with your personal goals?<br>⚪ Which emotions have you tried to control through the use of substance?</br><br>Admitting Step 1 is hard. Acknowledging the truth means that we have been living in a lie and that is not easy to accept. In fact, we will have to acknowledge and admit step 1 on a regular basis as our denial tries to protect us from the negative emotions associated to acknowledging our own powerlessness and unmanageability. 
</div>
<div class="fldbox"><b>What are you feeling after having written and thought about some of these events and problems?</b>
</div>
<textarea id="area" name="Feelings" onchange="saveFeelings(this);" value="<?php echo $Feelings ?>"><?php echo $Feelings ?>
</textarea>
<div class="fldbox"><b>What have you realised about yourself as an addict?</b>
</div>
<textarea id="area" name="Realised" onchange="saveRealised(this);" value="<?php echo $Realised ?>"><?php echo $Realised ?>
</textarea>
<div class="fldbox"><b>What personality traits could block you from acknowledging your powerlessness? </b>
</div>
<textarea id="area" name="Traits" onchange="saveTraits(this);" value="<?php echo $Traits ?>"><?php echo $Traits ?>
</textarea>
<div class="txtbox">
<div class="bluebox">
Let’s finish this chapter of your story off…..
</div><br>⚪ What Crisis or sequence of events brought you to papa Treatment Centre?<br>⚪ Is this the first treatment centre you have been to? If not can you remember and describe the crisis that took you into your previous treatment attempts.<br>⚪ What have you blamed your addiction on up to this point?<br>⚪ What excuses have you used to justify not changing?
<div class="bluebox">
And Finally:
</div>
Check which ones you identify with in terms of your weaknesses:</br>
<table>
<td><label for="Control"><strong>Need to control control <strong></label></td><td></td><td>
<input type="checkbox" id="Control" name="Control" value="<?php echo "Control"; ?>" <?php if(($Control)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>


<td><label for="Anger"><strong>Anger and Aggression  <strong></label></td><td></td><td>
<input type="checkbox" id="Anger" name="Anger" value="<?php echo "Anger"; ?>" <?php if(($Anger)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Isolate"><strong>Tendency Isolation  <strong></label></td><td></td><td>
<input type="checkbox" id="Isolate" name="Isolate" value="<?php echo "Isolate"; ?>" <?php if(($Isolate)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Insecure"><strong>Insecureties <strong></label></td><td></td><td>
<input type="checkbox" id="Insecure" name="Insecure" value="<?php echo "Insecure"; ?>" <?php if(($Insecure)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Fear"><strong>Fear  <strong></label></td><td></td><td>
<input type="checkbox" id="Fear" name="Fear" value="<?php echo "Fear"; ?>" <?php if(($Fear)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Anxiety"><strong>Anxieties  <strong></label></td><td></td><td>
<input type="checkbox" id="Anxiety" name="Anxiety" value="<?php echo "Anxiety"; ?>" <?php if(($Anxiety)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Self"><strong>Tendency to be self-centred  <strong></label></td><td></td><td>
<input type="checkbox" id="Self" name="Self" value="<?php echo "Self"; ?>" <?php if(($Self)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Perfect"><strong>Need to be perfect  <strong></label></td><td></td><td>
<input type="checkbox" id="Perfect" name="Perfect" value="<?php echo "Perfect"; ?>" <?php if(($Perfect)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Manipulate"><strong>Tendency to manipulate to get my own way  <strong></label></td><td></td><td>
<input type="checkbox" id="Manipulate" name="Manipulate" value="<?php echo "Manipulate"; ?>" <?php if(($Manipulate)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Denial"><strong>Denial  <strong></label></td><td></td><td>
<input type="checkbox" id="Denial" name="Denial" value="<?php echo "Denial"; ?>" <?php if(($Denial)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Choice"><strong>Tendency to do the wrong thing and to make bad choices  <strong></label></td><td></td><td>
<input type="checkbox" id="Choice" name="Choice" value="<?php echo "Choice"; ?>" <?php if(($Choice)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Depression"><strong>Depression  <strong></label></td><td></td><td>
<input type="checkbox" id="Depression" name="Depression" value="<?php echo "Depression"; ?>" <?php if(($Depression)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Arrogance"><strong>Arrogance  <strong></label></td><td></td><td>
<input type="checkbox" id="Arrogance" name="Arrogance" value="<?php echo "Arrogance"; ?>" <?php if(($Arrogance)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Gambling"><strong>Gambling  <strong></label></td><td></td><td>
<input type="checkbox" id="Gambling" name="Gambling" value="<?php echo "Gambling"; ?>" <?php if(($Gambling)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Porn"><strong>Pornography  <strong></label></td><td></td><td>
<input type="checkbox" id="Porn" name="Porn" value="<?php echo "Porn"; ?>" <?php if(($Porn)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Exercise"><strong>Need to over exercise <strong></label></td><td></td><td>
<input type="checkbox" id="Exercise" name="Exercise" value="<?php echo "Exercise"; ?>" <?php if(($Exercise)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Eat"><strong>Tendency to over eat  <strong></label></td><td></td><td>
<input type="checkbox" id="Eat" name="Eat" value="<?php echo "Eat"; ?>" <?php if(($Eat)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Weight"><strong>Tendency to want to control my weight  <strong></label></td><td></td><td>
<input type="checkbox" id="Weight" name="Weight" value="<?php echo "Weight"; ?>" <?php if(($Weight)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Instant"><strong>Need for instant gratification  <strong></label></td><td></td><td>
<input type="checkbox" id="Instant" name="Instant" value="<?php echo "Instant"; ?>" <?php if(($Instant)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Want"><strong>To get what you want when you want  <strong></label></td><td></td><td>
<input type="checkbox" id="Want" name="Want" value="<?php echo "Want"; ?>" <?php if(($Want)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Accepted"><strong>To be accepted by your peers for all the wrong reasons <strong></label></td><td></td><td>
<input type="checkbox" id="Accept" name="Accept" value="<?php echo "Accepted"; ?>" <?php if(($Accepted)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Sabotage"><strong>Tendency to self-sabotage <strong></label></td><td></td><td>
<input type="checkbox" id="Sabotage" name="Sabotage" value="<?php echo "Sabotage"; ?>" <?php if(($Sabotage)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

<td><label for="Toxic"><strong>Tendency to get into toxic relationships <strong></label></td><td></td><td>
<input type="checkbox" id="Toxic" name="Toxic" value="<?php echo "Toxic"; ?>" <?php if(($Toxic)=='1') echo "checked='checked'"; ?> data-toggle="checkbox"></td></tr>

</table>
</div>
<div class="txtbox">
<div class="bluebox">
To end off your Step 1 Story, please write out this sentence for every identified weakness filling that weakness in the blank space.
</div>
<font face="Comic Sans MS">
			<font size="4" style="font-size: 10pt">I, <i>( Insert your name )</i>, admit that I am powerless over my <i>(insert weakness)</i>  and that because of this <i>(insert weakness)</i> my life has become unmanageable.</font>
<div class="bluebox">
There is always hope!!!!
</div>
<div class="greybox">
Well done on completing your step 1. It is normal to be feeling shameful or guilty. It is normal to feel hopeless or like a teddy bear with the stuffing pulled out. It is time to share your story. It is time to meet your new community, who will love you, support you, understand you, help you achieve your future and hold you accountable to truth and honesty. It is time to open up and share your weaknesses. 
</div></br>
I, <input type="text" id="Nameis" name="Namecourage" onchange="saveNamecourage(this);" value="<?php echo $Namecourage ?>"> have the courage to change.</br>
</div>


<!-- END INPUT -->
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
  <label for="redo"><?php echo "<font face='Arial, sans-serif' color='red'><font size='4' style='font-size: 12pt'><b><i> Redo</b></i><font face='Arial, sans-serif' color='black'><font size='4' style='font-size: 12pt'><br>" ?></label><br>
<?php } ?>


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
