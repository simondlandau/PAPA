<?php 
	session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" 🎥 - PAPA Humour - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="Images/papaicon.ico" type="image/x-icon">
<style>
.btn-card {
  color: blue;
  background-color: grey;
  border-color: #ffc107;
}

.btn-card:hover {
  color: grey;
  background-color: lightgrey;
  border-color: #d39e00;
}

.btn-card:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.5rem rgba(255, 193, 7, 0.5);
}
.btn-warning {
  color: white;
  background-color: blue;
  border-color: #ffc107;
}

.btn-warning:hover {
  color: blue;
  background-color: lightgrey;
  border-color: #d39e00;
}

.btn-warning:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);
}
.buttonhome {
  float: left;
  background-color: #026E83;
  border: none;
  color: white;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 16px;
}

.buttonhome:hover {
  background-color: cyan;
  color: #026E83;
}

.btn-danger {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}

.btn-danger:hover {
  color: #fff;
  background-color: #c82333;
  border-color: #bd2130;
}

.btn-danger:focus, .btn-danger.focus {
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.5);
}
.fset {
  color: white;
  background-color: blue;
  border-color: purple;
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);

}


</style>
    </head>
    <body>
<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<img src="Images/Banner.jpg" style="width:100%;">
<h1><b>Humour 🗿 Selections.</h1>
    <p>
            <a href="/papa/login/login.php" class="btn btn-warning"> 🔑 Login to PAPA</a>
            </p>
<container>
<table>
<tr>
<a class="fset" >Videos 📼 Available:</a></br>
<td><a id="show" href="/papa/Videos/Irish_Haka.webm"  class="buttonhome"> 📼 Play Irish Haka</a></td>
</tr>
</table>

<table>
<tr>
<a class="fset" >Downloads ⏬ Available:</a></br>
<a id="dl1" download="Irish_Haka.webm" href="/papa/Videos/Irish_Haka.webm"  download class="buttonhome"> ⏬ Download Irish Haka</a></td>
</tr><tr>
</tr><tr>
</table>

</container>



</div></div>
<footer id="footer">
  <div id="footer-content">© 2021 papa All Rights Reserved.</div>
</footer>
</body>

