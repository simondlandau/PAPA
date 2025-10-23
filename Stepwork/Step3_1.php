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
    concat(`FirstName`, '`s Step 3 (part 1). Issued: ') as `Name`,
	(select
		`Start_Date`
	from
		`Step3_1`
	where
		`Step3_1`.`Res_ID` = $Res_ID) as `Start_Date`,

	(select
		`ID`
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 5
	and
		`Loan`.`Resident_ID` = `Residents`.`Res_ID`) as `Loan_ID`,
	(select
		date_format(`Loan_Date`, '%D %M %Y')
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 5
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
			`Loan`.`Media_ID` = 5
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
	`Ready_Surrender`,
	`Reluctance`,
	`Fears`,
	`Consequences`,
	`Cost`,
	`Discussion`,
	`Control`,
	`Damage`,
	`Distance`,
	`Protected`,
	`Conscience`,
	`Guilt`,
	`Feelings`,
	`Battle`,
	`Ideas`,
	`Agree`,
	`Will`,
	`Ownway`,
	`Defensive`,
	`Important`,
	`Admit`,
	`Stubborn`,
	`Defeating`,
	`Disagree`,
	`Followed`,
	`Associate`,
	`Describeyou`,
	`Listen`,
	`Yourway`,
	`Controlhow`,
	`Speak`,
	`Point`,
	`Feedback`,
	`Direction`,
	`Trust`,
	`Past`,
	`Process`,
	`Impatience`,
	`Patience`,
	`Assess`,
	`Feel`,
	`Avoid`,
	`Immature`,
	`Behaviour`,
	`Help`,
	`Counsellor`,
	`Give`,
	`Receive`,
	`Confront`,
	`Power`,
	`Tellme`,
	`Resent`,
	`Justify`,
	`Path`,
	`Journey`,
	`Walk`,
	`Letgo`,
	`Surrender`,
	`Decision`,

    `Marker`,
    `Marker_Comments`
    
from
	`Step3_1`
where
	`Res_ID` = $Res_ID;";
		$flds = mysqli_query($db,$sqlflds);
			$n = mysqli_fetch_array($flds);
			
	$Ready_Surrender = $n['Ready_Surrender'];
	$Reluctance = $n['Reluctance'];
	$Fears = $n['Fears'];
	$Consequences = $n['Consequences'];
	$Cost = $n['Cost'];
	$Discussion = $n['Discussion'];
	$Control = $n['Control'];
	$Damage = $n['Damage'];
	$Distance = $n['Distance'];
	$Protected = $n['Protected'];
	$Conscience = $n['Conscience'];
	$Guilt = $n['Guilt'];
	$Feelings = $n['Feelings'];
	$Battle = $n['Battle'];
	$Ideas = $n['Ideas'];
	$Agree = $n['Agree'];
	$Will = $n['Will'];
	$Ownway = $n['Ownway'];
	$Defensive = $n['Defensive'];
	$Important = $n['Important'];
	$Admit = $n['Admit'];
	$Stubborn = $n['Stubborn'];
	$Defeating = $n['Defeating'];
	$Disagree = $n['Disagree'];
	$Followed = $n['Followed'];
	$Associate = $n['Associate'];
	$Describeyou = $n['Describeyou'];
	$Listen = $n['Listen'];
	$Yourway = $n['Yourway'];
	$Controlhow = $n['Controlhow'];
	$Speak = $n['Speak'];
	$Point = $n['Point'];
	$Feedback = $n['Feedback'];
	$Direction = $n['Direction'];
	$Trust = $n['Trust'];
	$Past = $n['Past'];
	$Process = $n['Process'];
	$Patience = $n['Patience'];
	$Impatience = $n['Impatience'];
	$Assess = $n['Assess'];
	$Feel = $n['Feel'];
	$Avoid = $n['Avoid'];
	$Immature = $n['Immature'];
	$Behaviour = $n['Behaviour'];
	$Help = $n['Help'];
	$Counsellor = $n['Counsellor'];
	$Give = $n['Give'];
	$Receive = $n['Receive'];
	$Confront = $n['Confront'];
	$Power = $n['Power'];
	$Tellme = $n['Tellme'];
	$Resent = $n['Resent'];
	$Justify = $n['Justify'];
	$Path = $n['Path'];
	$Journey = $n['Journey'];
	$Walk = $n['Walk'];
	$Letgo = $n['Letgo'];
	$Surrender = $n['Surrender'];
	$Decision = $n['Decision'];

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
}(" - Step 3 (part 1) - "));
</script>
	<script src="../enquiry/js/jquery.min.js"></script>
	<script src="js/Step3_1.js"></script>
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
	<h1> <font face="Arial, sans-serif"><font size="4" style="font-size: 22pt" color="brown"><b>Step 3</font></h1><br><br>
<?php if (isset($login) && ($login != ''))
{ ?>
	<font face="Arial, sans-serif"><font size="4" style="font-size: 18pt" color="brown"><?php echo $Name  . $Issued . $Allocater ?> </b></font></i>
	</div>
<a href="online.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step3_1.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_Step3_1.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>

<?php } ?>
<!-- experiment -->
<?php if (isset($operator) && ($operator != ''))
{ ?>
	<font face="Arial, sans-serif"><font size="4" style="font-size: 14pt" color="lightgreen"><?php echo $Name  . $Issued . $Allocater . "</b></i><br>Being marked by: <b>" . $_SESSION['username'] . "</font></b>" ?>
	</div>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step3_1.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<?php } ?>




<?php 
if (isset($Start_Date) && ($Start_Date != ''))
{
echo "<h4>Start Date " . $Start_Date . "</h4><br>";
?>
	<div class="wrapper">

	<h1>Step 3 (Part 1) – Decision Time</h1>
<div class="bluebox">
“Made a decision to turn our will and our lives</br>
over to the care of God as we understood Him”
</div></br>
<div class="greybox">
<b>Trust in the Lord with all your heart and do not rely on your own insight. </br>In all your ways acknowledge Him and He will make your paths straight.</b>
</div>
</br><div class="txtbox">The decision that lies at the heart of Step 3 does not come easily. It goes against the grain of some of our most powerful natural instincts. Since childhood our lives seem to have been dominated by the assumption that “I am the centre of the universe and everything and everyone should revolve around my wishes, my desires, my interests and my needs’.” We want to be in control or feel at least that we ought to be in control of everything that has to do with our lives. 
Think about this next question very carefully and give an honest answer. This is just the beginning of the step – remember all that is required is honesty specifically honesty with yourself.
</div>
 <br>
  <form id="Step3_1" class="form" method = "post" action="Step3_1server.php">

<div class="fldbox">
Are you ready to give up “Playing God” and to surrender yourselves as completely as you can to God as you understand him?
</div>
<textarea id="storyarea" name="Ready_Surrender" onchange="saveReady_Surrender(this);" value="<?php echo $Ready_Surrender ?>"><?php echo $Ready_Surrender ?>
</textarea>
</br><div class="txtbox">
For many of us the spiritual journey stops here. We have been willing to admit our weakness in Step 1. We believed that there was a power that could help us heal and, we may have even asked Him to help us, but surrendering control, surrendering our lives and our will over to the care of God is too much. We would like God to help us but we want to remain in control. This fear, this reluctance, is what stops us moving beyond step 2 and becomes a major obstacle to a deeper experience of the power of God.
We may at this point be completely shut off to the word God. The mere mention of God just automatically gets our back up against the wall. We have no interest in hearing about God nor do we want to be manipulated or forced into believing in a God that we do not understand or accept. If this describes you just take a minute, breathe and approach this next section with an open mind. Remember you have already practiced the spiritual principle of Open-mindedness in Step 2. 
We must not force ourselves to take the third step, on the contrary, practicing a spiritual program with the principle of honesty is a much better idea and your honesty regarding your reluctance is actually keeping you in the program rather than stopping the process at this point. Perhaps you just need to spend some time becoming willing to surrender. Perhaps you need to start to challenge the very thing that is prohibiting you from letting go. </div></br>
      <div class="fldbox">Can you identify any reluctance towards taking this step? <br>Please explain: </div>
<textarea id="storyarea" name="Reluctance" onchange="saveReluctance(this);" value="<?php echo $Reluctance ?>"><?php echo $Reluctance ?>
</textarea>
</br><div class="txtbox">
The Third Step decision is too big to make in one leap. Our fears of the Third Step, and the dangerous thinking to which those fears lead, can be eased by breaking this step down into a series of smaller, separate hurdles. The Third Step is just one more piece of the path of recovery from our addiction. Making the Third Step decision doesn't necessarily mean that we must suddenly and completely change everything about the way we live our lives. Fundamental changes in our lives happen gradually as we work on our recovery, and all such changes require our participation and permission.</div></br>
      <div class="fldbox">What are some of the fears you have to working step 3? </div>
<textarea id="storyarea" name="Fears" onchange="saveFears(this);" value="<?php echo $Fears ?>"><?php echo $Fears ?>
</textarea>
</br><div class="txtbox">
The scariest part of the 12 Step Program is to surrender; if we let go of our lives, who will run them? Is there really a God? Even if there is a God why should I turn my life over when it is mine? How can I trust God really cares for me when my life has been so full of hardships? How can God exist if there is so much pain in this world? Do I really want to become another “happy clappy” Christian using God as another crutch?</br><br>
To be honest these are questions you should be asking yourself. Even if you have no trouble believing in God you should still ask these questions. As outlined in step 2 if you are not wrestling with yourself and challenging those parts of you that do not believe then you are not working in surrender but rather compliance.</br><br>
If you are like most of us, and are at this very moment feeling anxious and frustrated at the very nature of what this step is asking, please go and see your counsellor. This step needs to be worked at your own personal level and at your own pace. There is no right or wrong way about doing Step 3.
</div>
<div class="bluebox">
Let’s get back to basics quick:
</div>
<div class="txtbox">
Nobody has promised that this would be easy. In fact recovery is probably the hardest thing you are going to have to do. Your greatest enemy at this point is your own denial. Denial is our automatic defence that comes to our rescue when we are feeling overwhelmed by our loss of control or more importantly by the expected or perceived loss of control.</br><br>
The very nature of our disease tells us that we do not have a problem or, that our problem is not as bad as everybody makes it out to be. Our illness makes us believe that we can control our using, that we just need to stay away from certain drugs or places or people. Our denial tells us that everybody else is in the wrong.
</div>
<div class="bluebox">
Go back to your Step 1 story and read through it again.
</div></br>
      <div class="fldbox">List below some of the consequences of your addiction:</div>
<textarea id="storyarea" name="Consequences" onchange="saveConsequences(this);" value="<?php echo $Consequences ?>"><?php echo $Consequences ?>
</textarea>
<br>
      <div class="fldbox">List how much your addiction has cost,</br>and the different opportunities lost and wasted:</div>
<textarea id="storyarea" name="Cost" onchange="saveCost(this);" value="<?php echo $Cost ?>"><?php echo $Cost ?>
</textarea>
</br><div class="txtbox">
Remember that we shared our story in order to be held accountable and honest. We need to ensure that we are constantly kept in reality by speaking and receiving feedback from the people around us.</div></br>
      <div class="fldbox">Have you discussed your consequences with one of your peers and asked<br> them for help in identifying any others you may have missed?<br> Describe how that discussion went: </div>
<textarea id="storyarea" name="Discussion" onchange="saveDiscussion(this);" value="<?php echo $Discussion ?>"><?php echo $Discussion ?>
</textarea>
</br><div class="txtbox">
As addicts we are often the last to know the severity and damage that our addiction is causing not only to us but to others. The self-centred nature of our illness prohibits us from really seeing the effects our choices and behaviours have on those around us. Remember <b>Step 1</b> guided you to an understanding and acceptance that your addiction did come at a cost. </br><br>
Write a letter to your loved ones. Give them an understanding of the process that you have gone through so far. Outline to them some of the realizations you have come to since being in treatment and then ask them to send you an honest and detailed account of how your addiction, your choices and your behaviours have affected them.</br><br>
<font face="Arial, sans-serif"><font size="2" style="font-size: 12pt"><b><i>Take this letter to your counsellor before you continue.</div>
<div class="bluebox">
From Denial into Reality:
</div>
<div class="txtbox">
<i>“We gave everything to our addiction; our relationships, our finances, our self-respect. Our addiction was a Power greater than ourselves and we gave it everything it asked for. We certainly surrendered our lives and our will to it”. </i></br><br>
Our addiction made us believe we were in control. Our anger gave us the illusion of control. Our deceitfulness, our manipulation, our self-will, all made us believe we were in control. This was a lie. We were conned. This powerful, cunning and baffling illness took control and surrendered us useless. 
</div></br>
      <div class="fldbox">How did you control people? </div>
<textarea id="storyarea" name="Control" onchange="saveControl(this);" value="<?php echo $Control ?>"><?php echo $Control ?>
</textarea>
<br>
      <div class="fldbox">What was the damage inflicted on us, and others in our attempts to control? </div>
<textarea id="storyarea" name="Damage" onchange="saveDamage(this);" value="<?php echo $Damage ?>"><?php echo $Damage ?>
</textarea>
</br><div class="txtbox">
We had to have everything our way. We didn’t care if we hurt people. We hurt ourselves and in the con believed it was everybody else’s fault. We became unsafe to those around us who eventually had to cut themselves off emotionally and spiritually in an attempt to protect themselves. </div></br>
     <div class="fldbox">Who in your life has distanced themselves,<br>or cut themselves off from you completely? </div>
<textarea id="storyarea" name="Distance" onchange="saveDistance(this);" value="<?php echo $Distance ?>"><?php echo $Distance ?>
</textarea>
<br>
      <div class="fldbox">Can you identify how those closest to you have perhaps emotionally and<br> spiritually protected themselves from you?<br> Please describe: </div>
<textarea id="storyarea" name="Protected" onchange="saveProtected(this);" value="<?php echo $Protected ?>"><?php echo $Protected ?>
</textarea>
</br><div class="txtbox">
 We too had to protect our “spirit”. We shut it off in an attempt to hide from the guilt and the shame. Our conscience disintegrated. We slowly built a wall around our spirit and put it away, hoping for a time that it would be safe to bring it out again. We had made a decision to turn our will and our lives over to the pain of our addiction. </div></br>
     <div class="fldbox">Can you identify how you have slowly shut off your conscience - <br>(your feelings about right and wrong)? <br>Please explain: </div>
<textarea id="storyarea" name="Conscience" onchange="saveConscience(this);" value="<?php echo $Conscience ?>"><?php echo $Conscience ?>
</textarea>
<br>
      <div class="fldbox">Have you noticed how things you would have previously felt guilty for doing<br>have now become acceptable?<br>Please list a few of these behaviours: </div>
<textarea id="storyarea" name="Guilt" onchange="saveGuilt(this);" value="<?php echo $Guilt ?>"><?php echo $Guilt ?>
</textarea>
<br>
      <div class="fldbox">How have you dealt with quietening the feelings of guilt and shame?</div>
<textarea id="storyarea" name="Feelings" onchange="saveFeelings(this);" value="<?php echo $Feelings ?>"><?php echo $Feelings ?>
</textarea>
<div class="bluebox">
“Made a decision…..”
</div>
<div class="txtbox">
<b>Choice!</b> The third step is about choice. We must choose to repair our spirit. We must choose to break out of the illusion of control. We must choose to take our lives back from addiction. 
The responsibility is ours. “Responsible” means that we are our actions and we are our choices. Step 3 helps us become responsible by making the right choices. Choice teaches us that we have the power - the power to choose or not to choose. 
To make a decision means we start to take the power back; Power that our illness had stolen – our power to choose. Step 3 urges you to make a decision to give up ineffective coping techniques and to open yourself up to the guidance of the 12 step program and the members who have had success in it.</div></br>
     <div class="fldbox">How easy do you think it is to recover? <br>Please explain what you think this battle might be like: </div>
<textarea id="storyarea" name="Battle" onchange="saveBattle(this);" value="<?php echo $Battle ?>"><?php echo $Battle ?>
</textarea>
</br><div class="bluebox">
Roadblocks to taking the decision
</div>
<div class="txtbox">
Part of recovery is identifying and addressing those defects, those weaknesses, those beliefs that stand in the way of us living a life that is filled with peace, joy and serenity. The drugs and alcohol were not the problem - we were. </br><br>
You would have possibly experience by now the some of the great many roadblocks that you encounter as you walk your journey of recovery. Most of these roadblocks are caused by our own blind spots - Parts of ourselves that we either can’t see or do not want to see. It would be good at this stage to identify and understand some of these road blocks that have the greatest potential to stop us progressing in Step 3:
</div>
<div class="bluebox">
Self Will
</div>
<div class="txtbox">
<b>Step 3</b> asks us to turn over our will and our lives.<i> “Excuse me? That’s just about everything!!”</i></br><br>
Your self-will has run riot throughout your addiction. It has wreaked havoc in your life and in the lives of those that love you most. In Step 1 and 2 you acknowledge that your way of doing things, your will, and your choices had brought you here and you identified the damage caused by “your way” not only to yourself but to others.</br><br>
The hard reality of being an addict is that we can no longer rely on ourselves to be our own best judge and, it becomes necessary to surrender your wilfulness enough to allow the remaining 9 steps to work. In other words abandon your old ideas of exactly what will get you, and keep you, sober.
</div></br>
      <div class="fldbox">What ideas do you have about how to get sober and stay sober?</div>
<textarea id="storyarea" name="Ideas" onchange="saveIdeas(this);" value="<?php echo $Ideas ?>"><?php echo $Ideas ?>
</textarea>
<br>
      <div class="fldbox">Have you heard anything from the community about getting<br>and staying sober which you do not agree with?</div>
<textarea id="storyarea" name="Agree" onchange="saveAgree(this);" value="<?php echo $Agree ?>"><?php echo $Agree ?>
</textarea>
</br><div class="txtbox">
When it comes to early sobriety, your sponsor, counsellor, peer group and higher power usually has some better ideas regarding recovery. They should most certainly only have your best interests at heart. It would be wise to try to trust them and their understanding over your own. 
</div>
<div class="bluebox">
Let’s test out whether self-will could be block for you:
</div></br>
      <div class="fldbox">How do you exercise your will? <br>In other words how do you make sure you get what you want when you want?</div>
<textarea id="storyarea" name="Will" onchange="saveWill(this);" value="<?php echo $Will ?>"><?php echo $Will ?>
</textarea>
<br>
      <div class="fldbox">How do you react when that does not work and you don’t get your own way?<br> How do you feel when you can’t do things the way you want,<br>and someone else “wins”?</div>
<textarea id="storyarea" name="Ownway" onchange="saveOwnway(this);" value="<?php echo $Ownway ?>"><?php echo $Ownway ?>
</textarea>
<br>
      <div class="fldbox">How defensive do you become; even just in your own mind,<br>when someone suggests alternatives which you may not have thought of,<br>or more importantly may not agree with?</div>
<textarea id="storyarea" name="Defensive" onchange="saveDefensive(this);" value="<?php echo $Defensive ?>"><?php echo $Defensive ?>
</textarea>
<br>
      <div class="fldbox">How important is it for you to be right?</div>
<textarea id="storyarea" name="Important" onchange="saveImportant(this);" value="<?php echo $Important ?>"><?php echo $Important ?>
</textarea>
<br>
      <div class="fldbox">How easy is it for you to admit you are wrong?</div>
<textarea id="storyarea" name="Admit" onchange="saveAdmit(this);" value="<?php echo $Admit ?>"><?php echo $Admit ?>
</textarea>
<br>
      <div class="fldbox">Would you describe yourself as being stubborn, please explain?	</div>
<textarea id="storyarea" name="Stubborn" onchange="saveStubborn(this);" value="<?php echo $Stubborn ?>"><?php echo $Stubborn ?>
</textarea>
<br>
      <div class="fldbox">How has your stubbornness been self-defeating in the past?</div>
<textarea id="storyarea" name="Defeating" onchange="saveDefeating(this);" value="<?php echo $Defeating ?>"><?php echo $Defeating ?>
</textarea>
</br><div class="txtbox">
Let’s be honest, how often do you sit in a group session and say to yourself “oh yeah right, you don’t know what the hell you talking about, and your certainly don’t know me well enough to be giving me any advice on how to run my life”.</br><br>Check your answers. Have you really thought about the question or have you just given the first immediate answer that comes to mind. Go and discuss your answers with a counsellor or with the group – find out if denial has won again. Go into detail and give examples to validate and/ or explain your answers.</br><br>Remember the goal of recovery is to become willing. This may sound simple but wait until your counsellor or recovery group suggests doing something you don’t want to do or don’t agree with. Many new comers to the program say “I just don’t think this is in my best interest right now”. Talk about how you hate the idea, how you completely disagree with it, how you think your counsellor is a tyrant but do it and see what happens.</div></br>
      <div class="fldbox">Have you been asked to do something you have not agreed with?<br>Please explain:</div>
<textarea id="storyarea" name="Disagree" onchange="saveDisagree(this);" value="<?php echo $Disagree ?>"><?php echo $Disagree ?>
</textarea>
<br>
      <div class="fldbox">What happened when you followed advice you were not certain about?	</div>
<textarea id="storyarea" name="Followed" onchange="saveFollowed(this);" value="<?php echo $Followed ?>"><?php echo $Followed ?>
</textarea>
</br><div class="bluebox">
Need to control
</div>
<div class="txtbox"></b>
This is fairly typical of addicts and even their families. Addiction is characterized by a loss of control. As addicts, and loved ones of addicts, we compensate for this by attempting to control almost everything. We find that our anxiety escalates when we feel we are no longer in control so in an attempt to deal with this negative emotion we try to control. This attempt to control everything can be draining and exhausting. If you think about it this feeling of being drained and exhausted from constantly trying to control everyone and every outcome may have been one of the factors that allowed you to let yourself come to treatment – “sick and tired of being sick and tired”. </br><br>
When it comes to control, recovery is a balance between letting things happen and making things happen. The serenity prayer has this focus as well:</br><br>
<div class="fancy">
<font face="Arial, sans-serif" text-align="center"><font size="2" style="font-size: 12pt" color="green"><i></b>
<br>God, grant me the serenity to accept</br>the things I cannot change, <br>courage to change the things I can,<br>and the wisdom to know the difference.</b></i></font>
</div>
<!-- </br><div class="txtbox"> -->
The controlling persons’ serenity prayer may sound more like this:</br><br></font>
<div class="selfserenity">
<font face="Arial, sans-serif" text-align="center"><font size="2" style="font-size: 12pt" color="red"><i><br>God,<br>move over and grant me the power to change</br>anything I want to,<br>so that it will be exactly how I want it,<br>and grant others the wisdom to see it my way.</b></i></font>
</div>
</div></br>
      <div class="fldbox">Which one do you associate with?</div>
<textarea id="storyarea" name="Associate" onchange="saveAssociate(this);" value="<?php echo $Associate ?>"><?php echo $Associate ?>
</textarea>
</br><div class="txtbox">
The Big Book uses this analogy to describe our need to control by describing an actor who secretly wants to direct:</br><br>
<i>“Each person is like an actor who wants to run the whole show; is forever trying to arrange the lights, the ballet, the scenery and of course the rest of the players in his own way. If his arrangements would only stay put, if only people would do as he wished, the show would be great. Everybody, including himself, would be pleased. Life would be wonderful. In trying to make these arrangements our actor may sometimes be quite virtuous. He may be kind, considerate, patient, generous; even modest and self-sacrificing. On the other hand, he may well be mean, egotistical, selfish and dishonest. But as with most humans he is more likely to have varied traits. </br><br>
What usually happens? The show doesn’t come off very well. He begins to think life doesn’t treat him well. He decides to excerpt himself more. He becomes on the next occasion still more demanding or gracious, as the case may be. Still the play does not suit him. Admitting he may be somewhat at fault he is sure other people are more to blame. If they had just done what he had asked them everything would have been great. He becomes angry, indignant, self-pitying. What is his basic trouble? Is he not really a self-seeker even when trying to be kind? Is he not the victim of the delusion that he can wrest satisfaction and happiness out of this world if he only manages well?”</i></div></br>
	
      <div class="fldbox">Does any of this describe you in anyway?</br> Explain:</div>
<textarea id="storyarea" name="Describeyou" onchange="saveDescribeyou(this);" value="<?php echo $Describeyou ?>"><?php echo $Describeyou ?>
</textarea>
</br>
      <div class="fldbox">Have you ever struggled with the belief that you have many of the</br>answers people are looking for if only they would listen? </div>
<textarea id="storyarea" name="Listen" onchange="saveListen(this);" value="<?php echo $Listen ?>"><?php echo $Listen ?>
</textarea>
</br>
      <div class="fldbox">How do you feel if people don’t heed your advice,</br>or trust that your way might be better? </div>
<textarea id="storyarea" name="Yourway" onchange="saveYourway(this);" value="<?php echo $Yourway ?>"><?php echo $Yourway ?>
</textarea>
</br><div class="txtbox">
Do you compulsively control all the little things, such as how and when the car gets washed, where the pictures get hung, exactly how items are arranged in your desk drawer, who sits where at the dinner table, who drives and by what route?  </br></div>
  </br><div class="fldbox">Can you think of how and what you try to control?</div>
<textarea id="storyarea" name="Controlhow" onchange="saveControlhow(this);" value="<?php echo $Controlhow ?>"><?php echo $Controlhow ?>
</textarea>
</br>
      <div class="fldbox">Are you always first to speak? </div>
<textarea id="storyarea" name="Speak" onchange="saveSpeak(this);" value="<?php echo $Speak ?>"><?php echo $Speak ?>
</textarea>
</br>
      <div class="fldbox">Are you able to listen to others point of view before expressingyour own</br> – do you find yourself trying to get others to agree with your point of view </br>rather than trying to agree with theirs?  </div>
<textarea id="storyarea" name="Point" onchange="savePoint(this);" value="<?php echo $Point ?>"><?php echo $Point ?>
</textarea>
</br><div class="txtbox">
Take your answer and go and check whether those in your community agree with you or if they perceive you in a slightly different way.</div></br>
      <div class="fldbox">What was the feedback from your community? </div>
<textarea id="storyarea" name="Feedback" onchange="saveFeedback(this);" value="<?php echo $Feedback ?>"><?php echo $Feedback ?>
</textarea>
</br><div class="txtbox">
If you fit this profile, and if you are honest you probably do, then there is good and bad news for you. The good news is that much of that motivation and energy can be directed to your recovery specifically the part of “making it happen”. The bad news however is that you are likely to over control or assume that your own direction and pace of recovery are faultless and far superior. </br><br>
Take a decision now to let go of some of this control. Hand it over to your counsellor or to your group of peers. You can complain about just how uncomfortable that makes you but do it anyway. Even if the advice is not 100% correct, it would be good practice for you to let go some of this control and to realize that the world will not end if you do.</div></br>
      <div class="fldbox">Is it easy for you to take direction from others?</br>Give an example: </div>
<textarea id="storyarea" name="Direction" onchange="saveDirection(this);" value="<?php echo $Direction ?>"><?php echo $Direction ?>
</textarea>
<br>
      <div class="fldbox">Have you been hurt in the past by trusting others? </div>
<textarea id="storyarea" name="Trust" onchange="saveTrust(this);" value="<?php echo $Trust ?>"><?php echo $Trust ?>
</textarea>
</br><div class="txtbox">
If you have been seriously hurt and disappointed in the past by trusting others, as most of us have been, trusting the process, God, sponsor, or counsellor won’t be easy. </br><br>
Remember, nobody promised easy. If you want recovery you need to take some risks<br>– some <b><i>real</i></b> risks. </br><br></div>
 </br><div class="fldbox">Is there anyone in your past that has hurt you and betrayed your trust?</br>Please detail this experience:  </div>
<textarea id="storyarea" name="Past" onchange="savePast(this);" value="<?php echo $Past ?>"><?php echo $Past ?>
</textarea>
</br>
      <div class="fldbox">Have you previously been through a recovery process or placed trust in God</br> only to feel let down or as if the process did not work for you?</br>Please explain:</div>
<textarea id="storyarea" name="Process" onchange="saveProcess(this);" value="<?php echo $Process ?>"><?php echo $Process ?>
</textarea>
</br>
<div class="txtbox">
You are likely to need some guidance and support in processing the above examples before you proceed. Please go and see your counsellor and discuss the above two questions with them.</div>
<div class="bluebox">
Impatience
</div>
<div class="txtbox">
As previously described most addicts have this quick-fix, instant gratification mentality. We are far from patient people when we want things done. In our addiction we sought after instant relief. We knew exactly what would relive our pain quickly.  When we wanted to have fun we went out and used. When we wanted excitement, we went out and used. When we wanted to deal with stress we went out and used. </div></br>
      <div class="fldbox">Can you relate to being impatient in any areas of your life?<br>What area do you find yourself struggling with patience the most?</br>Please explain:</div>
<textarea id="storyarea" name="Impatience" onchange="saveImpatience(this);" value="<?php echo $Impatience ?>"><?php echo $Impatience ?>
</textarea></font>
</br>
<div class="txtbox">
Unfortunately real recovery takes time. You cannot rush the process. There are no immediate answers or guarantees. There is only trust, hope, faith and surrender. </div></br>
      <div class="fldbox">How can you practice patience in your recovery process? </div>
<textarea id="storyarea" name="Patience" onchange="savePatience(this);" value="<?php echo $Patience ?>"><?php echo $Patience ?>
</textarea></font>
<div class="bluebox">
Intolerance
</div>
<div class="txtbox">
It is much easier to judge others than to judge yourself. Do you find yourself focusing on others’ faults and shortcomings? Do you find you doing an inventory on your loved ones and their behaviour rather than your own? </div>
<div class="bluebox">
Let’s try an exercise.
</div>
<div class="txtbox">
Ask some members of the community to assess your progress in recovery. Ask them to highlight some of your weaknesses, blind spots and faults. </div></br>
      <div class="fldbox">Take some time to digest the results and write a summary below. </div>
<textarea id="storyarea" name="Assess" onchange="saveAssess(this);" value="<?php echo $Assess ?>"><?php echo $Assess ?>
</textarea></font>
<br>
      <div class="fldbox">How did it feel getting the feedback you got? </div>
<textarea id="storyarea" name="Feel" onchange="saveFeel(this);" value="<?php echo $Feel ?>"><?php echo $Feel ?>
</textarea></font>
<br>
      <div class="fldbox">Were there certain individuals in the community you avoided and why? </div>
<textarea id="storyarea" name="Avoid" onchange="saveAvoid(this);" value="<?php echo $Avoid ?>"><?php echo $Avoid ?>
</textarea></font>
</br><div class="txtbox">
If you examine your thoughts and attitudes toward the process of receiving feedback you will most certainly find at some level judgement. You possibly avoided certain individuals because you don’t trust them or because you feel they are not “wise” enough to guide you. You possibly became quietly frustrated by some of the feedback and justified it as being incorrect because of some judgement you made on that person.
</br><br>Whatever your thoughts and reactions, try to identify levels of intolerance you may have.  
</div>
<div class="bluebox">
Immaturity
</div>
<div class="txtbox">
Admitting that you are immature is a hard one. The steps require a maturity that most of us have not been able to develop throughout our years of abusing substance or alcohol. Our emotional growth was severely stunted the minute we started to attempt to control these emotions with substances. We have thrown tantrums, run away, given people the silent treatment, cut people out of our lives, all to allow us to continue using. </br><br>
We have spent years learning exactly how to get what we want when we want. We manipulate and emotionally blackmailed people. We did everything in our power to get people to give us our every want and need. When they didn’t we turned our hate toward them. </br><br>
We believed that the rules that governed others did not apply to us. This immature and wishful thinking carries over into sobriety. We want to do recovery our way. We want people to give us what we want (not what we need) and often anyone who is not willing to give us what we want become the enemy. 
It clearly isn’t viable to go through recovery with this mentality. It is as they say – time to grow up and take responsibility for the choices we make, for how we behave, for our beliefs and for the impact all of this has on everybody around us. </div></br>
      <div class="fldbox">What immature behaviours, choices or beliefs have you identified in your addiction?</br>Please list and briefly explain:  </div>
<textarea id="storyarea" name="Immature" onchange="saveImmature(this);" value="<?php echo $Immature ?>"><?php echo $Immature ?>
</textarea></font>
</br>
      <div class="fldbox">Have you displayed immature behaviour or thinking since being at papa?</br>Please list and briefly explain:  </div>
<textarea id="storyarea" name="Behaviour" onchange="saveBehaviour(this);" value="<?php echo $Behaviour ?>"><?php echo $Behaviour ?>
</textarea></font>
<div class="bluebox">
Defiance/ Self-reliance</b></font>
</div>
<div class="txtbox">
<b>Let’s do another quick test:</b></div></br>
      <div class="fldbox">Is it difficult to ask for help?</div>
<textarea id="area" name="Help" onchange="saveHelp(this);" value="<?php echo $Help ?>"><?php echo $Help ?>
</textarea>
</br>
     <div class="fldbox">When last did you ask your counsellor for help with something?</br> Please explain:</div>
<textarea id="storyarea" name="Counsellor" onchange="saveCounsellor(this);" value="<?php echo $Counsellor ?>"><?php echo $Counsellor ?>
</textarea></font>
</br>
      <div class="fldbox">Are you more than happy to give to others but struggle to receive? </div>
<textarea id="area" name="Give" onchange="saveGive(this);" value="<?php echo $Give ?>"><?php echo $Give ?>
</textarea>
</br>
     <div class="fldbox">How do you feel when someone gives you something?</div>
<textarea id="storyarea" name="Receive" onchange="saveReceive(this);" value="<?php echo $Receive ?>"><?php echo $Receive ?>
</textarea></font>
</br>
     <div class="fldbox">Do you complain about others behaviours but never confront the situation,</br>or take any action for change?</div>
<textarea id="storyarea" name="Confront" onchange="saveConfront(this);" value="<?php echo $Confront ?>"><?php echo $Confront ?>
</textarea></font>
</br>
     <div class="fldbox">Are you someone who when told not do something wants to do it anyway</br>just to prove the other person wrong or to show that you have the power?</div>
<textarea id="storyarea" name="Power" onchange="savePower(this);" value="<?php echo $Power ?>"><?php echo $Power ?>
</textarea></font>
</br>
     <div class="fldbox">Have you often used phrases in your mind like</br></i>“I’ll show you whose boss”<i> or </i>“don’t tell me what to do”<i>?</div>
<textarea id="storyarea" name="Tellme" onchange="saveTellme(this);" value="<?php echo $Tellme ?>"><?php echo $Tellme ?>
</textarea></font>
</br>
     <div class="fldbox">Have you had trouble in work with resentment building toward your superiors</br>because you have felt like they pick on you or make you do things?</br>Have you left a job because of it?</div>
<textarea id="storyarea" name="Resent" onchange="saveResent(this);" value="<?php echo $Resent ?>"><?php echo $Resent ?>
</textarea></font>
</br>
     <div class="fldbox">Do you fake acceptance of criticism or direction,</br>but do the exact opposite anyway and then try and justify</br>why you were right in the first place?</div>
<textarea id="storyarea" name="Justify" onchange="saveJustify(this);" value="<?php echo $Justify ?>"><?php echo $Justify ?>
</textarea></font>
</br><div class="txtbox">
If you have answered yes to any of the above you are probably struggling to some degree with levels of defiance or self-reliance. Defiance will close you off from information that can literally save your life.</br><br>
You have already struggled with <b>Step 1</b> and <b>2</b> and have faced some hard realities. Now you have to decide – </div></br>
      <div class="fldbox">Will you embrace the principles of the program,</br>or continue in your own way down the same path?  </div>
<textarea id="area" name="Path" onchange="savePath(this);" value="<?php echo $Path ?>"><?php echo $Path ?>
</textarea></font>
</br>
      <div class="fldbox">Are you willing to embark on a journey without knowing for certain</br>where it will lead you? </div>
<textarea id="area" name="Journey" onchange="saveJourney(this);" value="<?php echo $Journey ?>"><?php echo $Journey ?>
</textarea></font>
</br>
      <div class="fldbox">Are you willing to walk with others who have been where you are</br>and can take you in directions you never thought possible?  </div>
<textarea id="area" name="Walk" onchange="saveWalk(this);" value="<?php echo $Walk ?>"><?php echo $Walk ?>
</textarea></font>
</br><div class="txtbox">
You are at the beginning of your journey, but if you insist on controlling the journey’s turns, speed, pit stops, and final destination you will find yourself back on the same road that got you lost countless times before. </div></br>
      <div class="fldbox">Are you ready to let go? </div>
<textarea id="area" name="Letgo" onchange="saveLetgo(this);" value="<?php echo $Letgo ?>"><?php echo $Letgo ?>
</textarea></font>
</br>
      <div class="fldbox">Are you ready to surrender? </div>
<textarea id="area" name="Surrender" onchange="saveSurrender(this);" value="<?php echo $Surrender ?>"><?php echo $Surrender ?>
</textarea></font>
</br>
      <div class="fldbox">Are you ready make a decision? </div>
<textarea id="area" name="Decision" onchange="saveDecision(this);" value="<?php echo $Decision ?>"><?php echo $Decision ?>
</textarea></font>
</br></br>
<div class="packbags">
If you answered <b><i>"YES"</i></b> – </br>pack your bags we are going on a journey!
</div>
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
<a href="/papa/php_pages/Step3_1.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_Step3_1.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>
<?php } ?>
<?php if (isset($operator) && ($operator != ''))
{ ?>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step3_1.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

	<input type="hidden" name="resid" value="<?php echo $Res_ID; ?>">
	<input type="hidden" name="marker" value="<?php echo $marker; ?>">
	<input type="hidden" name="Marker_Comments" value="<?php echo $Marker_Comments; ?>">
<button class="buttonstart" type="submit" id="marked" name="marked" >Mark Booklet</button>

<?php } ?>


</form>
<?php }
else
{ ?>
  <form id="Step3_1" class="form" method = "post" action="Step3_1server.php">
<img title="Step 3 (1)" src="Documents/Pictures/Step3_1.jpg" style="width:125px;height:150px" /></a><br>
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
