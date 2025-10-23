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
    concat(`FirstName`, '`s Step 3 (part 2). Issued: ') as `Name`,
	(select
		`Start_Date`
	from
		`Step3_2`
	where
		`Step3_2`.`Res_ID` = $Res_ID) as `Start_Date`,

	(select
		`ID`
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 6
	and
		`Loan`.`Resident_ID` = `Residents`.`Res_ID`) as `Loan_ID`,
	(select
		date_format(`Loan_Date`, '%D %M %Y')
	from
		`Loan`
	where
		`Loan`.`Media_ID` = 6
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
			`Loan`.`Media_ID` = 6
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
	`Plan`,
	`Develop`,
	`See`,
	`Open`,
	`Mountain`,
	`Deeper`,
	`Commitments`,
	`Promises`,

    `Marker`,
    `Marker_Comments`
    
from
	`Step3_2`
where
	`Res_ID` = $Res_ID;";
		$flds = mysqli_query($db,$sqlflds);
			$n = mysqli_fetch_array($flds);
			
	$Plan = $n['Plan'];
	$Develop = $n['Develop'];
	$See = $n['See'];
	$Open = $n['Open'];
	$Mountain = $n['Mountain'];
	$Deeper = $n['Deeper'];
	$Commitments = $n['Commitments'];
	$Promises = $n['Promises'];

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
}(" - Step 3 (part 2) - "));
</script>
	<script src="../enquiry/js/jquery.min.js"></script>
	<script src="js/Step3_2.js"></script>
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

<a href="/papa/php_pages/Step3_2.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_Step3_2.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>

<?php } ?>
<!-- experiment -->
<?php if (isset($operator) && ($operator != ''))
{ ?>
	<font face="Arial, sans-serif"><font size="4" style="font-size: 14pt" color="lightgreen"><?php echo $Name  . $Issued . $Allocater . "</b></i><br>Being marked by: <b>" . $_SESSION['username'] . "</font></b>" ?>
	</div>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step3_2.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<?php } ?>




<?php 
if (isset($Start_Date) && ($Start_Date != ''))
{
echo "<h4>Start Date " . $Start_Date . "</h4><br>";
?>
	<div class="wrapper">

	<h1>Step 3 (Part 2) - Surrender</h1>

</br><div class="txtbox">
<div class="bluebox">
Victory lies in the admission of defeat – Surrender to win!
</div></br>
<div class="greybox">
<b>“We must be willing to lose our lives if we are to find them”</b>
</div><br>
It is time to take a good hard look at our understanding of God. If we have admitted our powerlessness in step 1, acknowledging that addiction was most certainly a power greater than ourselves, and we have admitted that our lives were unmanageable in our own attempts to control them, so much so that agreed that we needed to be restored to sanity, and we acknowledged that we cannot do this alone, that we needed something, a Power greater than ourselves, to help us get restoration, then there can be only one next step – handing over our will and our lives to the care of God.</br><br>If we turn away from this step of self-surrender our lives will continue to be marked by those painful things that happen when we refuse to change and always want to be in charge. Surrender is both a definite decision and a life-long process. Each new day we will need to renew our act of surrender – shifting from a self-centred lifestyle to a God centred one takes a lifetime. </br><br>Surrender involves saying yes to what God wants in every area of our lives. Almost every day we will be confronted with those parts of our life that wants to be in charge again. We need to pray at these moments for God to make us willing to change, remembering that we are seeking spiritual progress not perfection. </br><br>Surrender is a persistent struggle. We can sincerely hand our will and our lives over to the care of God but an hour later find we are obsessively worrying about work, finances and such things. We need to pray for the courage to accept the things we cannot change and to change the things we can and we must. </br><br>Surrender does not mean that we abdicate our responsibility to respond to life’s difficulties and challenges. When we give our lives to God we are empowered to take responsibility for our lives in a new way, and become more proactive in doing what needs to be done. </br><br>Surrender begins with a definite and deliberate decision to hand our will and our lives over. It continues as a daily process during which we seek (and sometimes struggle) to find and do Gods’ will. Rather than turning into passive spectators, surrender empowers us to live more responsibly and creatively than before. </br><br>A God who cares: Have you ever stopped to think honestly about your picture of God? If we are going to place our lives into Gods’ hands we need to give some thought into what type of hands these are. Are they safe hands? Are they trustworthy hands? </br><br>We are starting a new story today. We are making a simple decision to change direction, to stop rebelling at the natural and logical flow of events in our lives, to stop wearing ourselves out trying to make everything happen as if we were in charge of the world. We are accepting that a Power greater than ourselves will do a better job of caring for our will and our lives than we could or have. We are furthering the spiritual process of recovery by beginning to explore what we understand the word "God" to mean to us as individuals. </br><br>In the journal provided, please write out a prayer that will remind you daily of the decision you have taken to surrender and ask God for assistance in maintaining your commitment to this decision. </br><br>Secondly describe in detail your understanding of God paying specific attention to His ability to care for your life and to restore you back to sanity. </br><br>We are going on an expedition, a time of self-reflection, a time to be quiet and to ask yourself what exactly do you want from life and how are you going to get it. This a time to wrestle with your trust and faith in God knowing that He has a plan for your life, a plan that will surpass all your expectations – all that is required from you is to get out of the driving seat – stop playing God and allow the process to unfold. </br>It is essential that we involve our hearts and spirits in this decision. Though the word "decision" sounds like something that takes place mostly in the mind, we need to do the work necessary to go beyond an intellectual understanding and internalize this choice. </br><br>Your first task in your new journal is to write in as many words or paragraphs the journey you have taken since you arrived at papa. What was day 1 like? What have been some of the challenges you have faced? What have you learnt about yourself? What realizations have you come to about recovery and the 12 Step Program? What was your best day so far? What was your worst day? </br><br>Your journal is going to carry you through the rest of your recovery. We will do Step 10 next to help you understand the value of journaling – a daily moral inventory – as it is referred to in step 10. For now we are documenting our experience in developing our relationship with God. </br><br>As important as it is to figure out what our God is to us, it is more important that we develop a relationship with whatever we understand God to be. We can do this in a variety of ways. First, we need to somehow communicate with God. Some of us call this prayer, and some call it other things. This communication does not have to be formal or even verbal – remember that you are developing your own personal relationship with God as you understand Him.
</div>
  <form id="Step3_2" class="form" method = "post" action="Step3_2server.php">

<div class="fldbox">How do you plan on communicating with God?
</div>
<textarea id="storyarea" name="Plan" onchange="savePlan(this);" value="<?php echo $Plan ?>"><?php echo $Plan ?>
</textarea>
      <div class="fldbox">What do you need to do to ensure that you develop your relationship with God?<br>Please explain: </div>
<textarea id="storyarea" name="Develop" onchange="saveDevelop(this);" value="<?php echo $Develop ?>"><?php echo $Develop ?>
</textarea>
</br><div class="txtbox">
Second, we need to be open to communication from God. This may be done by paying attention to how we feel, our reactions, and what is going on inside and around us. Or we may have a personal routine that helps us connect with God. It may be that God speaks to us or helps us see the right thing to do through our fellow recovering peers or family or counsellors.</div>
      <div class="fldbox">How do you see God communicating with you?</div>
<textarea id="storyarea" name="See" onchange="saveSee(this);" value="<?php echo $See ?>"><?php echo $See ?>
</textarea>
      <div class="fldbox">What can you do to become more receptive and open to what God is trying to tell you? </div>
<textarea id="storyarea" name="Open" onchange="saveOpen(this);" value="<?php echo $Open ?>"><?php echo $Open ?>
</textarea>
</br><div class="txtbox">
Third, we need to allow ourselves to have feelings about the God of our understanding. We may get angry. We may feel love. We may feel frightened. We may feel grateful. It's okay to share the entire range of human emotion with our Higher Power. This allows us to feel closer to God upon which we rely and helps develop our trust in Him.</br><br>As our understanding of a Higher Power grows and evolves, we'll find that we react differently to what goes on in our lives. We may find ourselves able to courageously face situations that used to strike fear in our hearts. We may deal with frustrations more gracefully. We may find ourselves able to pause and think about a situation before acting. We'll probably be calmer, less compulsive, and more able to see beyond the immediacy of the moment.</div>
      <div class="fldbox">As you journeyed through the mountain did you experience God? If so what was that experience like?</div>
<textarea id="storyarea" name="Mountain" onchange="saveMountain(this);" value="<?php echo $Mountain ?>"><?php echo $Mountain ?>
</textarea>
      <div class="fldbox">Did you come to any realizations or deeper understandings in your quite times with God? Please note them down here. </div>
<textarea id="storyarea" name="Deeper" onchange="saveDeeper(this);" value="<?php echo $Deeper ?>"><?php echo $Deeper ?>
</textarea>
<br>
      <div class="fldbox">Did you make any commitments to God? If so what were they? </div>
<textarea id="storyarea" name="Commitments" onchange="saveCommitments(this);" value="<?php echo $Commitments ?>"><?php echo $Commitments ?>
</textarea>
     <div class="fldbox">Did you hear God making any promises to you? What were they?</div>
<textarea id="storyarea" name="Promises" onchange="savePromises(this);" value="<?php echo $Promises ?>"><?php echo $Promises ?>
</textarea>
</br><div class="txtbox">
 It is important for you to document your journey, your prayer requests, your commitments and God’s promises over your life. In your journal, if you have not already done this, write about your experience with God on the mountain. Congratulations. You have successfully come to accepting the need to apply this crucial principle. You have surrendered and made a decision to turn your will and your life over to the care of God as you understand Him.</br><br>This is the beginning of a new journey for you. As <b><i>AA</i></b> says:
 <div class="bluebox">
  “Established on such a footing we become less and less interested in ourselves, our  little plans and designs. More and more we become interested in seeing what we could contribute to life.”
</div> </div></br>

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
<a href="/papa/php_pages/Step3_2.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

<a href="complete_Step3_2.php?function=complete&resid=<?php echo $Res_ID; ?>&name=<?php echo $Name; ?>" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This will send your completed work for marking. Are you sure?');">Complete Booklet</a>
<?php } ?>
<?php if (isset($operator) && ($operator != ''))
{ ?>
<a href="/papa/Cabinet_stepwork.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Reset</a>

<a href="/papa/php_pages/Step3_2.php?edit=<?php echo $Res_ID; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: green;background: lightgreen;font-size: 14px;cursor: pointer;" >View Booklet</a>

	<input type="hidden" name="resid" value="<?php echo $Res_ID; ?>">
	<input type="hidden" name="marker" value="<?php echo $marker; ?>">
	<input type="hidden" name="Marker_Comments" value="<?php echo $Marker_Comments; ?>">
<button class="buttonstart" type="submit" id="marked" name="marked" >Mark Booklet</button>

<?php } ?>


</form>
<?php }
else
{ ?>
  <form id="Step3_2" class="form" method = "post" action="Step3_2server.php">
<img title="Step 3 (2)" src="Documents/Pictures/surrender.jpg" style="width:125px;height:150px" /></a><br>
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
