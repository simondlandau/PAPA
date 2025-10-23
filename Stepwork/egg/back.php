<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php 
	include('../papa/mysqli_connect.php');

$operator=$_SESSION["id"];
$lastid=$_GET['lastid'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - Triber - Checks - "));
</script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">

  <link rel="stylesheet" href="back.css">
</head>
  <div id="signature-pad" class="signature-pad">
    <div class="signature-pad--body">
      <canvas>
        Update your browser to support the canvas element!
      </canvas>
    </div>
    <div class="signature-pad--footer">
      <div class="description">Drawing</div>

      <div class="signature-pad--actions">
        <form action="#" enctype="multipart/form-data">
          <label for="fileupload" id="buttonlabel">
                   <table><tr><td><button onclick="javascript:DrawPic();return false;">Draw Picture</button></td><td><button onclick="javascript:UploadPic();return false;">Upload Picture to Server</button></td></tr></table>
          </label>
          <input type="file" id="fileupload" accept="image/*" value="images/triberol.png">
        </form>
        <div>
          <button type="button" class="button clear" data-action="clear">Clear</button>
          <button type="button" class="button" data-action="change-color">Change color</button>
          <button type="button" class="button" data-action="undo">Undo</button>

        </div>
<div id="dom-target" style="display: none;">
    <?php
        $output = $lastid; // Again, do some operation, get the output.
        echo htmlspecialchars($output); /* You have to escape because the result
                                           will not be valid HTML otherwise. */
    ?>
</div>
        <div>
          <button type="button" class="button save" data-action="save-png">Save as PNG</button>
        </div>
      </div>
    </div>
  </div>
    <script src="signature_pad.umd.js"></script>
    <script src="JsCode.js"></script>
  <script src="back.js"></script>

  </body>
