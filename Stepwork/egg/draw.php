<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

﻿<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html>
<head></head>
<body onload="InitThis();">
    <script src="/enquiry/js/jquery-2.1.3.min.js" type="text/javascript"></script>
<!--    <script type="text/javascript" src="JsCode.js"></script> -->
    <div align="center">
        <canvas id="myCanvas" width="600" height="620" style="border:2px solid black">
        <img src="eggmed.png" id="img">
</canvas>
        <br /><br />
<!--        <button onclick="javascript:clearArea();return false;">Clear Area</button> 
        <button onclick="javascript:UploadPic();return false;">Save your egg</button> -->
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
        <a id="download" download="img.jpg"><button type="button" onClick="download()">Save</button></a>
</div>

    </div>
    <script>
function onld(){
var can = document.getElementById('myCanvas');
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
    ctx = document.getElementById('myCanvas').getContext("2d");

    $('#myCanvas').mousedown(function (e) {
        mousePressed = true;
        Draw(e.pageX - $(this).offset().left, e.pageY - $(this).offset().top, false);
    });

    $('#myCanvas').mousemove(function (e) {
        if (mousePressed) {
            Draw(e.pageX - $(this).offset().left, e.pageY - $(this).offset().top, true);
        }
    });

    $('#myCanvas').mouseup(function (e) {
        mousePressed = false;
    });

    $('#myCanvas').mouseleave(function (e) {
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

    function download(){
        var download = document.getElementById("download");
        var image = document.getElementById("MyCanvas").toDataURL("image/jpg")
                    .replace("image/jpg", "image/octet-stream");
              download.setAttribute("href", image);
              //download.setAttribute("download","archive.jpg");
	$.ajax({
  type: "POST",
  url: "photo_upload.php",
  data: {photo : dataUrl}
})
.done(function(respond){console.log("done: "+respond);})
.fail(function(respond){console.log("fail");})
.always(function(respond){console.log("always");})}
    </script>
</body>
</html>
