<?php 
	session_start();
include('/Stepwork/mysqli_connect.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// Check if Staff User logged in
if(isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] == true){
    // header("location: /papa/login/login.php");
//    exit;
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
    
    $isegg = $_GET['egg'];
	$youregg = "uploads/" . $isegg . ".png";

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<style>
#cnv1 {
position:relative;
display:block;
margin:8px auto;
background:#fefefe;
border:2px solid #111;
}
#btn_cnvimg {
display:block;
margin:8px auto;
}
#ajaxresp {
margin:20px auto;
text-align:center;
font-weight:700;
}
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Trauma Egg - "));
</script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<body onload="InitThis();">
    <script src="/enquiry/js/jquery-2.1.3.min.js" type="text/javascript"></script>
<?php if (isset($isegg) && ($isegg != ''))
{ ?>
<canvas id="cnv1" width="1024" height="610">
        <img src=<?php echo $youregg; ?> id="img">
</canvas>
<?php }
else
{ ?>
<canvas id="cnv1" width="1024" height="610">
        <img src="eggland.png" id="img">
</canvas>
<?php
}
?>
        Line width : <select id="selWidth">
            <option value="1" selected="selected">1</option>
            <option value="3">3</option>
            <option value="5">5</option>
            <option value="7">7</option>
            <option value="9">9</option>
            <option value="11">11</option>
        </select> 
        Color : <select id="selColor">
            <option value="black" selected="selected">black</option>
            <option value="blue">blue</option>
            <option value="red">red</option>
            <option value="green">green</option>
            <option value="yellow">yellow</option>
            <option value="gray">gray</option>
        </select> 
<button id="btn_cnvimg">Save your egg</button>
<a href="/Stepwork/egg/save_canvas_image.php" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: blue;background: lightblue;font-size: 14px;cursor: pointer;" onclick="return confirm('This clear the canvas. Are you sure?');">Clear your canvas</a>
<a href="/Stepwork/Step1_lifestory.php?edit=<?php echo $resid . '#targetanchor'; ?>" target="_self" style="width:125px; padding: 5px;border: none;border-radius: 5px;color: yellow;background: black;font-size: 14px;cursor: pointer;" >Continue your story</a>
<!--<div id="ajaxresp">Ajax response</div> -->
<script>
var cnv = document.getElementById('cnv1');  //Replace 'cnv1' with your canvas ID
var php_file ='save_cnvimg.php';  //address of php file that get and save image on server

/* Ajax Function
 Send "data" to "php", using the method added to "via", and pass response to "callback" function
 data - object with data to send, name:value; ex.: {"name1":"val1", "name2":"2"}
 php - address of the php file where data is send
 via - request method, a string: 'post', or 'get'
 callback - function called to proccess the server response
*/
function ajaxSend(data, php, via, callback) {
  var ob_ajax =  (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');  //XMLHttpRequest object

  //put data from 'data' into a string to be send to 'php'
  var str_data ='';
  for(var k in data) {
    str_data += k +'='+ data[k].replace(/\?/g, '%3F').replace(/=/g, '%3D').replace(/&/g, '%26').replace(/[ ]+/g, '%20') +'&'
  }
  str_data = str_data.replace(/&$/, '');  //delete ending &

  //send data to php
  ob_ajax.open(via, php, true);
  if(via =='post') ob_ajax.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
  ob_ajax.send(str_data);

  //check the state request, if completed, pass the response to callback function
  ob_ajax.onreadystatechange = function(){
    if (ob_ajax.readyState == 4) callback(ob_ajax.responseText);
  }
}

//register click on #btn_cnvimg to get and save image
var btn_cnvimg = document.getElementById('btn_cnvimg');
if(btn_cnvimg) btn_cnvimg.addEventListener('click', function(e){
var imgname = 'noname';

  if(imgname !== null){
    //set data that will be send with ajaxSend() to php (base64 PNG image-data of the canvas, and image-name)
    var img_data = {'cnvimg':cnv.toDataURL('image/png', 1.0), 'imgname':imgname};

    //send image-data to php file
    ajaxSend(img_data, php_file, 'post', ); /*function(resp){
      //show server response in #ajaxresp, if not exist, alert response
/*      if(document.getElementById('ajaxresp')) document.getElementById('ajaxresp').innerHTML = resp;
      else alert(resp);
    }); */
  }
});
</script>


<script>
function onld(){
var can = document.getElementById('cnv1');
var img = document.getElementById('img');
var ctx = can.getContext('2d');
ctx.fillStyle = 'rgba(217, 87, 83, 1)';
ctx.fillRect = 'rgba(10,10,500,500)';
ctx.globalAlpha=0.6;
ctx.drawImage(img,10,10);
}
window.addEventListener('load',onld);      

var mousePressed = false;
var lastX, lastY;
var ctx;

function InitThis() {
    ctx = document.getElementById('cnv1').getContext("2d");

    $('#cnv1').mousedown(function (e) {
        mousePressed = true;
        Draw(e.pageX - $(this).offset().left, e.pageY - $(this).offset().top, false);
    });

    $('#cnv1').mousemove(function (e) {
        if (mousePressed) {
            Draw(e.pageX - $(this).offset().left, e.pageY - $(this).offset().top, true);
        }
    });

    $('#cnv1').mouseup(function (e) {
        mousePressed = false;
    });

    $('#cnv1').mouseleave(function (e) {
        mousePressed = false;
    });
}


function Draw(x, y, isDown) {
    if (isDown) {
        ctx.beginPath();
        ctx.strokeStyle = $('#selColor').val();
        ctx.lineWidth = $('#selWidth').val();
        ctx.lineJoin = "round";
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(x, y);
        ctx.closePath();
        ctx.stroke();
    }
    lastX = x;
    lastY = y;
}
</script>
</body>
</html>
