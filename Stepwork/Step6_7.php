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
    concat(`FirstName`, '`s Step 6 & 7. Issued: ') as `Name`,
	(select
		`Start_Date`
	from
		`Step6_7`
	where
		`Step6_7`.`Res_ID` = $Res_ID) as `Start_Date`,

	(select
		`ID`
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 91
	and
		`Loan`.`Resident_ID` = `Residents`.`Res_ID`) as `Loan_ID`,
	(select
		date_format(`Loan_Date`, '%D %M %Y')
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 91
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
			`Loan`.`Media_ID` = 91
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
	`Initial`,
	`Principles`,
	`Revelations`,
	`Overview`,
	`Aware`,
	`Guidance`,
	`Patterns`,
	`Deeper`,
	`Faith`,
	`BeAttitude_1`,
	`BeAttitude_2`,
	`BeAttitude_3`,
	`BeAttitude_Mean`,
	`Apply`,
	`Compassion`,
	`SC_compassion`,
	`SC_help`,
	`SC_recovery`,
	`Concept`,
	`Parts`,
	`Struggle`,
	`Division`,
	`Respond`,
	`Portray`,
	`Portray_why`,
	`Hide`,
	`Service`,
	`Believe`,
	`Confident`,
	`Proportion`,
	`Prayer`,

    `Marker`,
    `Marker_Comments`
    
from
	`Step6_7`
where
	`Res_ID` = $Res_ID;";
		$flds = mysqli_query($db,$sqlflds);
			$n = mysqli_fetch_array($flds);
			
	$Initial = $n['Initial'];
	$Principles = $n['Principles'];
	$Revelations = $n['Revelations'];
	$Overview = $n['Overview'];
	$Aware = $n['Aware'];
	$Guidance = $n['Guidance'];
	$Patterns = $n['Patterns'];
	$Deeper = $n['Deeper'];
	$Faith = $n['Faith'];
	$BeAttitude_1 = $n['BeAttitude_1'];
	$BeAttitude_2 = $n['BeAttitude_2'];
	$BeAttitude_3 = $n['BeAttitude_3'];
	$BeAttitude_Mean = $n['BeAttitude_Mean'];
	$Apply = $n['Apply'];
	$Compassion = $n['Compassion'];
	$SC_compassion = $n['SC_compassion'];
	$SC_help = $n['SC_help'];
	$SC_recovery = $n['SC_recovery'];
	$Concept = $n['Concept'];
	$Parts = $n['Parts'];
	$Struggle = $n['Struggle'];
	$Division = $n['Division'];
	$Respond = $n['Respond'];
	$Portray = $n['Portray'];
	$Portray_why = $n['Portray_why'];
	$Hide = $n['Hide'];
	$Service = $n['Service'];
	$Believe = $n['Believe'];
	$Confident = $n['Confident'];
	$Proportion = $n['Proportion'];
	$Prayer = $n['Prayer'];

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
}(" - Step  6 & 7 "));
</script>
	<script src="../enquiry/js/jquery.min.js"></script>
	<script src="js/Step6_7.js"></script>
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
.fancy {
  padding : 1em;
  width: 100%;
  height: 200px;
  box-sizing: border-box;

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
</style>
</head>
<body>
<!-- experiment -->
        <div class="banner">
	   <h3>        papa Treatment Centre  </h3>
	</div>
	
        <div class="bannerall1">
	<h1> <font face="Arial, sans-serif"><font size="4" style="font-size: 22pt" color="brown"><b>Step </br>6 & 7</font></h1><br><br>
<?php if (isset($login) && ($login != ''))
{ ?>
	<font face="Arial, sans-serif"><font size="4" style="font-size: 18pt" color="brown"><?php echo $Name  . $Issued . $Allocater ?> </b></font></i>
	</div>
<a href="online.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step6_7.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_Step6_7.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>

<?php } ?>
<!-- experiment -->
<?php if (isset($operator) && ($operator != ''))
{ ?>
	<font face="Arial, sans-serif"><font size="4" style="font-size: 14pt" color="lightgreen"><?php echo $Name  . $Issued . $Allocater . "</b></i><br>Being marked by: <b>" . $_SESSION['username'] . "</font></b>" ?>
	</div>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step6_7.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<?php } ?>




<?php 
if (isset($Start_Date) && ($Start_Date != ''))
{
echo "<h4>Start Date " . $Start_Date . "</h4><br>";
?>
	<div class="wrapper">

	<h1>Step 6 & 7 – Humbly willing & ready</h1>
<div class="bluebox">
Step 6 - “were entirely ready for God to remove all these defects
of character”.</br>
Step 7 – “humbly asked Him to remove our shortcomings”
</div></br>
<div class="txtbox">Take a moment and examine the words of these two steps. Notice the very first word of step 6 <b><i>“were”</b></i>, notice how that it is past tense. It implies that by the time we get here we have already been ready or at the very least that we have been getting ready. The mere
fact that you have made it this far, have overcome the challenges to get here and are
still fighting along this journey of the 12 steps implies that you are ready.</br><br><b>Take a minute
to let that sink in.</b>
</div>
 <br>
  <form id="Step6_7" class="form" method = "post" action="Step6_7server.php">

<div class="fldbox">
What are your initial thoughts and expectations regarding step 6 & 7?
</div>
<textarea id="storyarea" name="Initial" onchange="saveInitial(this);" value="<?php echo $Initial ?>"><?php echo $Initial ?>
</textarea>
</br><div class="txtbox">
Remember the desperation you have experienced throughout your journey, the
desperation when you arrived at papa and the desperation to get through the
struggles of remaining committed. Think about some of the pain you have gone through
and some of the shame you have worked through. Think about those days of frustration,
depression, anger, irritability, anxiety, stress, panic. You have arrived at the turning
point; it is now time to step into the fullness of your new identity. All that is required
now is for you to continue practising, in increasing measure, the very principles that got
you to this point.</div></br>
      <div class="fldbox">What are some of the recovery principles you have learnt and practiced so far?</div>
<textarea id="storyarea" name="Principles" onchange="savePrinciples(this);" value="<?php echo $Principles ?>"><?php echo $Principles ?>
</textarea>
</br><div class="txtbox">
The rest of the words of the steps may seem like an impossible mountain to climb.
Having our defects of character removed may seem too good to be true, being humble
may be one of the hardest things to achieve – in fact humility has most likely been one
of the more difficult spiritual principles to practice since entering into the 12 steps. The
mere fact that it seems God has a much bigger role to play here may make us panic – we
may be questioning whether we have enough faith for these steps or whether God is
actually there – this fear may in fact push us to trying to become self-sufficient again.</br><br>
In preparing to tackle step 6 and 7 it may seem hard to believe that we can have our
defects and shortcomings removed – take note that this is <b>not</b> actually the emphasis of
step 6 and 7, instead it is understanding that we have actually become ready and
prepared (through step 1-5) for our higher power to do the remainder of the work – we
have become “entirely ready” to become “God’s instrument”.</div></br>
<div class="bluebox">
Before you continue just let that sink in again. Right now, for step
6 & 7 you are not the one who has to do the work!
</div>
<br><div class="fldbox">Since being at papa you have probably heard the concept of building mini “alters”where God had come through for you – perhaps before we go any further we need to
remind ourselves of these “answered prayers” or major shifts and revelations that wehave already experienced: </div>
<textarea id="storyarea" name="Revelations" onchange="saveRevelations(this);" value="<?php echo $Revelations ?>"><?php echo $Revelations ?>
</textarea>
<div class="txtbox">
<div class="bluebox">
We KNOW we need help
</div><br>
When working step 6 we have to remember that we have been unable to change on our
own – these patterns are hard wired into our thinking and we need help to get them out.
More than not being able to help ourselves there are factors way beyond our control
that we have never been able to manage – genetics, family dynamics, relationship
history, trauma.</br><br>Step 6 is separated from Step 7 for one reason – we need to be fully conscious and accepting of the fact that we cannot do what step 7 is asking on our own. Having
identified our defects we must become entirely ready to ask and entirely ready to allow
God to remove our short comings.</br><br>In preparing for step 6 consider the following:</br><br>
<b><i>We see ourselves as we really are</b></i> – Through step 5 we have given ourselves a fresh
evaluation of the way we have been operating in this world. We have seen how our
actions and motives have hurt ourselves and others. We have seen just how entirely
wrong we were in our perceptions. We have seen the ways our life has not worked. </div>
</br>
      <div class="fldbox">Give a brief overview of some of the things that really stood out to you through step 5:</div>
<textarea id="storyarea" name="Overview" onchange="saveOverview(this);" value="<?php echo $Overview ?>"><?php echo $Overview ?>
</textarea>
</br><div class="txtbox">
<b><i>We have realized that there is a power that is entirely more powerful than our
delusional sense of power – or at the very least that there has to be.</b></i></br> In fact if you
have not come to understand a loving, caring Power which is greater than you and that
has the ability to restore your sanity then the process from this point onward is pretty
futile. </div><br>
      <div class="fldbox">Following step 2 have you been aware of, and experienced God and the process of restoration to sanity following your decision to hand your will and life over to the care
God in step 3?</br> Explain:</div>
<textarea id="storyarea" name="Aware" onchange="saveAware(this);" value="<?php echo $Aware ?>"><?php echo $Aware ?>
</textarea>
</br><div class="txtbox">
<b><i>We have found comfort up to this point in the caring compassion of our Power
Greater than ourselves which has, if we look back, walked us through this journey
so far</b></i>– we have relied on our higher Power for guidance, for strength and for protection
especially when going through step 4 and step 5. </div></br>
      <div class="fldbox">When working through step 4 and 5 how did you experience Gods care, guidance and power?</div>
<textarea id="storyarea" name="Guidance" onchange="saveGuidance(this);" value="<?php echo $Guidance ?>"><?php echo $Guidance ?>
</textarea>
</br><div class="txtbox">
<b><i>We have discovered in admitting the exact nature of our wrongs in step 5, patterns
of behaviour </b></i>– we see that in certain situations we respond usually in pretty much
predetermined ways – we have seen that these ways have been destructive to our lives
and to the lives of others. Our insanity in step 2 was seen as doing the same thing over
and over expecting different results.
</div><br>
      <div class="fldbox">What were some of the predominant patterns of behaviour in your life that were identified as being destructive and harmful to you and others? </div>
<textarea id="storyarea" name="Patterns" onchange="savePatterns(this);" value="<?php echo $Patterns ?>"><?php echo $Patterns ?>
</textarea>
<div class="txtbox">
<b><i>In admitting these patterns to God, to ourselves and to another human being we
have anchored this knowledge </b></i>– we can no longer say that we are unaware of our
destructive thoughts, beliefs and behaviours. We understand by now at a much deeper
level that we do in fact have problems.
<div class="bluebox">
We lay down our arms
</div>

In a sense step 6 is a repeat of step 1 and 2 – the accepting of the absolute inability to
change ourselves on the deep unconscious level – this gives us a whole new meaning of
surrender – surrender at a deeper unconscious level. We know we must change – our life
depends on it – we need to get rid of that last shred of the idea that we can deeply,
permanently and completely change on our own.
</div><br>
      <div class="fldbox">What do you think may stop you from complete surrender at a deeper conscious level? </div>
<textarea id="storyarea" name="Deeper" onchange="saveDeeper(this);" value="<?php echo $Deeper ?>"><?php echo $Deeper ?>
</textarea>
<br><div class="fldbox">How do you think faith plays a part in step 6 & 7?  </div>
<textarea id="storyarea" name="Faith" onchange="saveFaith(this);" value="<?php echo $Faith ?>"><?php echo $Faith ?>
</textarea>
<div class="txtbox">
<div class="bluebox">
We let go of the balloon
</div>
It is time to let go of the things we have held onto for so long – let go of the behaviours,
the resentments, the relationships, the control – most importantly let go of the belief
that you can fix yourself.</br><br>
<b><i>You cannot change your faults but you are willing to let them go.</b></i><br>You are willing to
have them removed – you are willing to let go of the balloon.
<div class="bluebox">
We are only human
</div>
The key to this step is humility. We know in our acknowledgement of our past failures
and our acceptance of our own powerlessness that we need nothing short of a miracle
to have our short-comings removed – it is in this state that we require true humility in
asking.
Humility is not the same as humiliation or shame which states we are wrong – humility
in the sense of asking God to remove our shortcomings is acknowledging not that we
are wrong but that we are human – it is our human condition that forces us to rely on
God.
</div><br>
<div class="greybox">
Think about the first 3 BeAttitudes that you have learnt in Celebrate Recovery. Can you
remember what they were (If not find out) – write them down below:
</div><br>
      <div class="fldbox">BeAttitude 1: </div>
<textarea id="area" name="BeAttitude_1" onchange="saveBeAttitude_1(this);" value="<?php echo $BeAttitude_1 ?>"><?php echo $BeAttitude_1 ?>
</textarea>
      <div class="fldbox">BeAttitude 2: </div>
<textarea id="area" name="BeAttitude_2" onchange="saveBeAttitude_2(this);" value="<?php echo $BeAttitude_2 ?>"><?php echo $BeAttitude_2 ?>
</textarea>
      <div class="fldbox">BeAttitude 3: </div>
<textarea id="area" name="BeAttitude_3" onchange="saveBeAttitude_3(this);" value="<?php echo $BeAttitude_3 ?>"><?php echo $BeAttitude_3 ?>
</textarea>
     <div class="fldbox">What do these three mean to you today and how have you applied them so far to your recovery? </div>
<textarea id="storyarea" name="BeAttitude_Mean" onchange="saveBeAttitude_Mean(this);" value="<?php echo $BeAttitude_Mean ?>"><?php echo $BeAttitude_Mean ?>
</textarea>
      <div class="fldbox">How do you think they apply to step 6 & 7? </div>
<textarea id="storyarea" name="Apply" onchange="saveApply(this);" value="<?php echo $Apply ?>"><?php echo $Apply ?>
</textarea>
<div class="txtbox">
Having progressed this far we have been able to look our past shame directly in the face
and deal with it. We have seen our own growth within the 12 step process. We have
understood and seen that there was a God looking out for us – a God that has shown
love and care as we have journeyed to this point.</br><br>We are humble in the knowledge that we have made mistakes but we differentiate from the fact that we believe we are wrong from we have done wrong. It is our human condition that has failed us time and time again - it has been our addiction at fault.
<div class="bluebox">
We break out of the Shell
</div>
At this point many of us have softened in our attitude and approach – we are not as
hard, defensive, and arrogant as we were when we first started out on the program – we
have already started to generate humility.</br><br>We have already challenged our old ways, tested new ways and experienced life in a different more positive way. You have most likely experienced improvements in your family relationships, in your moods, in your sleeping patterns – without even knowing it you have already been open and willing to being a new you.</br><br>As we have opened up and shared our most hidden parts with God and with others we have begun to experience the non-judgmental and loving response. We have allowed the love from others and from God to soften us and shine light into our lives.</br><br>We have seen how fragile and delicate our ego’s and self-esteem have been and have seen just how futile our attempts to hide this have become. We have seen just how human we are and with this new found perspective have hopefully developed an overwhelming sense of compassion towards ourselves and others and within this compassion found humility. </div></br>
     <div class="fldbox">Think about this word compassion. Can you relate to showing more compassion to yourself and others?</br> Explain:</div>
<textarea id="storyarea" name="Compassion" onchange="saveCompassion(this);" value="<?php echo $Compassion ?>"><?php echo $Compassion ?>
</textarea>
<div class="txtbox">
<div class="bluebox">
We find strength in our weakness
</div>
At this point you may be getting worried – I have become soft, people will use and abuse me again – RETREAT!! Remember that softness is not weakness. In fact this is another one of the great paradoxes of our recovery. We found as we gave up controlling our lives we somehow managed to find control again, when we admitted defeat we became winners and now when we have allowed ourselves to become softer we have found true strength.</br><br>The energy we once spent defending ourselves we now spend listening, praying and experiencing life. Because we have grown in our knowledge of self and have found a balance in our life we seem to not find the need to be so defensive – in fact the compassion we have showed toward ourselves is also the compassion we have begun showing to others – it is this compassion we show to others that again subtly gives us strength and in fact earns us respect from others.</br><br>It is in our acknowledgement of our frail human condition, our acceptance of powerlessness, our awareness of the progress we have already made and in the atmosphere of the loving community and our God that we are able to show ourselves and others compassion and humbly ask for assistance in removing our own shortcomings.
</div></br>
       <div class="fldbox">Which of your “short-comings” is/ has prohibited you from showing compassion to self and others?</div>
<textarea id="storyarea" name="SC_compassion" onchange="saveSC_compassion(this);" value="<?php echo $SC_compassion ?>"><?php echo $SC_compassion ?>
</textarea>
      <div class="fldbox">Which of your short-comings stops you from asking from help?</div>
<textarea id="storyarea" name="SC_help" onchange="saveSC_help(this);" value="<?php echo $SC_help ?>"><?php echo $SC_help ?>
</textarea>
      <div class="fldbox">Which of your short-comings threatens your acceptance and ongoing involvement in the loving community of recovery?</div>
<textarea id="storyarea" name="SC_recovery" onchange="saveSC_recovery(this);" value="<?php echo $SC_recovery ?>"><?php echo $SC_recovery ?>
</textarea>
</textarea>
<div class="txtbox">
<div class="bluebox">
We become able
</div>
As with all the other steps we do step 6&7 in a variety of ways over and over throughout our journey in recovery. We continue working the steps as we experience life and grow in our understanding of ourselves. What we see as our immediate short-comings now will change over time and we will find new shortcomings that we need to hand over and work with.</br><br> As with most of the steps the answers do not lie in the outcome but rather in <b><i>the attitude that is required for us to start experiencing the outcome.</b></i> As was with step 3 when we “made a decision” to hand our will and our life over to the care of God, we did not immediately experience some drastic earth shattering change – the secret to the step was to make a decision however if you look back you will see that in making that decision, over time, God has certainly stepped up and cared for your life.</br><br> So it is with step 6 and 7 – the attitude of being entirely ready and humble is the key to this step not the actual results and as it was with step 3 when we look back after a while we see that slowly but surely these shortcomings are being removed. 
</div></br>
      <div class="fldbox">Have you managed to grasp the concept yet that step 6 & 7 is not actually about the removal of character defects and short comings but rather the attitudes and spiritual principles needed to carry on this journey?<br>Explain:</div>
<textarea id="storyarea" name="Concept" onchange="saveConcept(this);" value="<?php echo $Concept ?>"><?php echo $Concept ?>
</textarea>
<div class="txtbox">
<div class="bluebox">
Ready and Willing
</div>
We must become entirely ready to <b><i>let go of our old selves</b></i> – the good, the bad and the ugly parts of us. We have to be ready to give up our destructive patterns – specifically those stopping our spiritual growth.</br>Think of it like this: the first thing you need to do when buying a new car is to become ready to give up the old one. Think carefully about what your life will look like if you refuse to let go and change? Think about the pain your character defects have caused in your life already? Now think carefully about what you think life will look like if you allowed yourself to be changed?
</div><br>
      <div class="fldbox">What parts of yourself do you not want to let go of?</div>
<textarea id="storyarea" name="Parts" onchange="saveParts(this);" value="<?php echo $Parts ?>"><?php echo $Parts ?>
</textarea>
<div class="txtbox">
<div class="bluebox">
Willing to let God change you
</div>
This is not a DIY job – it cannot be. We may get surface change for a while but our deeply ingrained character flaws need to be removed by a power much greater than ourselves – we cannot white knuckle, and fight our urges and continue to wrestle against the things we know are bad – we will eventually fall – we need God’s help.</br><br>Here is the good news – God wants to help you! Remember step 2 – coming to believe in a power greater than ourselves having the power to restore us to sanity – think about how much restoration of sanity has happened since that step – it may be subtle but that is often how God works.</br><br>Real change always flows from the inside – this is an internal, from the heart kind of change. We are not looking to control the external or superficial surface level changes. It is impossible for us to reach deep down into our own spirit and root out our own character failings – we need a spiritual renewal we need God.</br><br>When you are willing to let God change you it is literally like having a heavy burden lifted from your shoulders – this is not to say that we sit back and do nothing – we need to be responsible for what we can do and allow God to do the rest. We need to carefully plan our efforts and try not to do what only God can do.</br><br>What we can do is stay committed, willing, humble, and honest. We can carry on working the program. Although this may seem like a very difficult thing to grasp we have to try hard to visualize what we are responsible for and what God is responsible for. We must ensure that we stay on the path set out for us and not veer off on our own selfwilled path – we must stay truly committed to our recovery and allow God to direct our steps. 
</div></br>
      <div class="fldbox">Why do you think we struggle to let go of certain character defects?</div>
<textarea id="storyarea" name="Struggle" onchange="saveStruggle(this);" value="<?php echo $Struggle ?>"><?php echo $Struggle ?>
</textarea>
      <div class="fldbox">How would you describe the division of labour between you and God with regards to inner change?<br>I.e. what are you responsible for and what is God responsible for?</div>
<textarea id="storyarea" name="Division" onchange="saveDivision(this);" value="<?php echo $Division ?>"><?php echo $Division ?>
</textarea>
<div class="txtbox">
 Step 7 will turn your life upside down and inside out and send you in a brand new direction. We are really ready to become different people with no guarantee or certainty of where we may end up. Do you Trust God enough that you know if you allow him to do the work he needs to, that no matter what trials and hardships you may face, in the long run you will be better for it.
 <div class="bluebox">
Humbly Ask
</div>
Asking is an important spiritual principle, as is humility. We have been asking for help throughout this process already. If you really want to experience this transformation you must be willing and courageous enough to ask. </br><br>A man sat across from a doctor, <i>“I have an awful headache”</i> he said to the doctor, the doctor asked a few questions: <br><i>“Do you drink alcohol?”, <br>“Alcohol!?”</i> exclaimed the man, <i>“I don’t touch the stuff”</i>. <br><i>“Do you smoke?”</i> asked the doctor,<br><i> “Tobacco is disgusting”</i> says the man <i>“I’ve never smoked in my entire life”.</i><br> The doctor now sensing the mans’ defensiveness ask very gently, <br><i>“Do you happen to sleep around a lot?”</i>. <br>The man quickly jumped to defence and said <i>"of course not doctor, who do you think I am, I am a well respected member of this community in fact, and I’m in bed by 10 every night”.</i><br> The doctor then responded, <i>“tell me, this headache is it a sharp shooting pain?”</i> the man responded, <i>“yes doctor that’s exactly the feeling”</i>, <br><i>“well”</i>, said the doctor, <i>“I know what the problem is……it is that halo over your head is a little bit too tight! You need to loosen up a bit”.</i><br><br>
The moral of this story is that while in theory we may be able to admit our faults we may
find that we still become very defensive when asked about them. </div></br>
      <div class="fldbox">How did you respond the last time someone challenged one of your short comings?</div>
<textarea id="storyarea" name="Respond" onchange="saveRespond(this);" value="<?php echo $Respond ?>"><?php echo $Respond ?>
</textarea>
<div class="txtbox"></b>
True humility is actually about losing our halos. It’s about not trying to be perfect, managed, controlled and faultless. True humility is honest enough with ourselves and others to say that we are not perfect, we are not saints or angels but we are aware of our weaknesses, our faults and are willing to take responsibility for our imperfections. Humility accepts the reality that we are fragile, flawed and fallible human beings who need a power much greater than our limited selves to help us stay on the path God has for us.
<div class="bluebox">
Becoming Humble
</div>
How do we get a greater level of humility? This is a slightly tricky question. Ironically, seeking deeper humility without becoming proud can be difficult. Generally as we try to become more humble we inevitably compare ourselves to others. We slip into the trap of thinking others should be more humble, or that others are not quite as humble as we are.</br><br>The best recipe for humility follows these three things: Stop pretending to be what you know you are not – stop trying to cover up your weaknesses, insecurities and fears and stop trying to over compensate by pretending that you are strong, courageous, fearless and self-sufficient. Stop presuming that we are more important than others are – start serving people quietly and without applause. Stop pushing your will onto everyone else
– think how you try to always correct others or provide them with solutions that fit well into your world view – it can be quite humbling to realize that actually only God knows what is best for others. In short – we need to be ourselves, serve others and let God be God.</div></br>
      <div class="fldbox">How do you still try to portray and/ or be someone you are not?</div>
<textarea id="storyarea" name="Portray" onchange="savePortray(this);" value="<?php echo $Portray ?>"><?php echo $Portray ?>
</textarea>
      <div class="fldbox">Why do you do this?</div>
<textarea id="storyarea" name="Portray_why" onchange="savePortray_why(this);" value="<?php echo $Portray_why ?>"><?php echo $Portray_why ?>
</textarea>
      <div class="fldbox">How do you try to hide your weaknesses and what do you do to compensate?</div>
<textarea id="storyarea" name="Hide" onchange="saveHide(this);" value="<?php echo $Hide ?>"><?php echo $Hide ?>
</textarea>
      <div class="fldbox">How would you rate your levels of service to others and how can you improve in this
regard?</div>
<textarea id="storyarea" name="Service" onchange="saveService(this);" value="<?php echo $Service ?>"><?php echo $Service ?>
</textarea>

</br><div class="txtbox">
Humility is quite a paradox – when we think we have got it we have lost it and those that have it don’t know they do. Humility is actually a gift from God, a heart condition that we need to be open to receive – it cannot be manufactured or earned but can certainly be practiced.
<div class="bluebox">
Spiritual Principles
</div>
In the Seventh Step, we will focus on surrender, trust and faith, patience, and humility. In the Seventh Step, we take our surrender to a deeper level. What began in Step One with an acknowledgment of our addiction now includes an acknowledgment of the shortcomings that go along with our addiction. We also take our Second Step surrender to a deeper level. We come to believe that our Higher Power can do more than help us stay clean. We look to that Power to relieve us of our shortcomings as well. As time goes by, we place more and more of our trust in a Higher Power and in the process of recovery.</br><br>The spiritual principles of trust and faith are central to the Seventh Step. We must be sure enough of our Higher Power to trust that Power with our shortcomings. We have to believe our Higher Power is going to do something with them, or how can we ask with any faith that they be removed? We must avoid any tendency to keep score of how we think God's doing in removing our defects. It's not too hard to see where this kind of thinking can lead if we find we still have certain character defects after some arbitrary amount of time has passed. Instead, we focus on the action we must take in this step: humbly asking, practicing spiritual principles, and getting out of God's way. The results of the Seventh Step may not materialize immediately, but they will in time.</br><br>Trust and faith alone can never carry us through a lifetime of working this step; we need to practice patience, too. Even if it's been a long time since we started asking for the removal of a shortcoming, we still must be patient. Maybe, in fact, impatience is one of our shortcomings. We can look at the times when we have to wait as gifts - the times when we most need to practice the principle of patience. After all, one of the surest ways we progress is by rising up over the barriers we run into on our spiritual path.</br><br>Finally, we need to maintain our awareness of the principle of humility, more than any other, as we work this step. It's fairly easy to see if we're approaching this step with humility by asking ourselves a few questions:</div></br>
	
      <div class="fldbox">Do I believe that only my Higher Power can remove my shortcomings? Or  have I been trying to do it myself?</div>
<textarea id="storyarea" name="Believe" onchange="saveBelieve(this);" value="<?php echo $Believe ?>"><?php echo $Believe ?>
</textarea>
</br>
      <div class="fldbox">Have I become impatient that my shortcomings haven't been removed right away, as soon as I asked? Or am I confident that they will be removed in God's time? </div>
<textarea id="storyarea" name="Confident" onchange="saveConfident(this);" value="<?php echo $Confident ?>"><?php echo $Confident ?>
</textarea>
</br>
      <div class="fldbox">Has my sense of perspective been out of proportion lately? Have I begun thinking of myself as more significant or more powerful than I really am?</div>
<textarea id="storyarea" name="Proportion" onchange="saveProportion(this);" value="<?php echo $Proportion ?>"><?php echo $Proportion ?>
</textarea>
<div class="txtbox">
<div class="bluebox">
Moving On
</div>
At this point, we may wonder how we're supposed to be feeling. We've asked the God of our understanding to remove our shortcomings; we've faithfully practiced the principles of our program to the best of our ability; but we may still find ourselves acting out before we've had a chance to think, and always struggling with our defects. Sure, we're no longer using, and many of the outside circumstances of our lives have probably gotten better - our relationships are more stable, perhaps - but have we changed? Have we become better people?</br><br> In time, we'll find that God has worked in our lives. We may even be startled by the level of maturity or spirituality we've demonstrated in handling a situation that in years past would have had us acting very unspiritual. One day, we'll realize that some of the ways we used to act have become as alien as spiritual principles were when we first started practicing them.</br><br> After such a revelation, we may begin thinking about the person we were when we first came to NA and how little we resemble that person now.</br><br> We begin to live more spiritual lives. We stop thinking so much about what we're going to get, even from our recovery, and start looking at how we can contribute. The things we do to sustain and nourish our spirits become habits; we may even look forward to them.</br><br> We find that we're free to choose how we want to look at any situation in our lives. We stop grumbling about small inconveniences as if they were major tragedies. We become able to hold up our heads with dignity and maintain our integrity, no matter what life presents us. As we begin to get more comfortable with our spiritual selves, our desire to heal our relationships will grow. We begin that process in Step Eight. 
<div class="bluebox">
Finally
</div>
To conclude step 6 & 7 we must stress that this has got nothing to do with the o do with
your ongoing attitude and approach to the program.</br><br> We acknowledge that if we just remain humble, willing and focused on serving others and not ourselves that in time, in very subtle ways God will remove your defects of character. You will see as you progress and reflect on who you used to be that some dramatic changes take place without you even realizing. </br></div>
  </br><div class="fldbox">Write a prayer asking God to keep you humble, to remind you of where you have come from and for the strength to carry on your journey of serving others asking not for Him to remove your shortcomings but rather for Him to equip you for being an instrument for change.</div>
<textarea id="storyarea" name="Prayer" onchange="savePrayer(this);" value="<?php echo $Prayer ?>"><?php echo $Prayer ?>
</textarea>
</br>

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
<a href="/papa/php_pages/Step6_7.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_Step6_7.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>
<?php } ?>
<?php if (isset($operator) && ($operator != ''))
{ ?>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step6_7.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

	<input type="hidden" name="resid" value="<?php echo $Res_ID; ?>">
	<input type="hidden" name="marker" value="<?php echo $marker; ?>">
	<input type="hidden" name="Marker_Comments" value="<?php echo $Marker_Comments; ?>">
<button class="buttonstart" type="submit" id="marked" name="marked" >Mark Booklet</button>

<?php } ?>


</form>
<?php }
else
{ ?>
  <form id="Step6_7" class="form" method = "post" action="Step6_7server.php">
<img title="Step 6 & 7" src="Documents/Pictures/ready.jpg" style="width:125px;height:150px" /></a><br>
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
