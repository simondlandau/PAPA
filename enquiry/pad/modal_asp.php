<link rel="stylesheet" href="/tablet/css/signature-pad.css">
<!--   		<?php include("../../papa/database.php"); ?> -->
<form class="w3-container" action="application_Sponsor_process.php" method="POST" 
name="DAFORM" onSubmit="submitForm();" enctype="multipart/form-data" target="_self">
<font size="2" style="font-size: 16pt" color="blue"><b><i>    Sponsor Application Signature </i></b></font>

<!-- <div id="signature-pad" class="m-signature-pad"> -->
    <div class="signature-pad--body">
        <canvas></canvas>
        <input type="hidden" name="thissig" id="thissig" value="<?php echo $thissig; ?>">
        <input type="hidden" name="firstname" id="firstname" value="<?php echo $firstname; ?>">
        <input type="hidden" name="signature" id="signature" value="">
    </div>
</div>
<button class="btn" type="submit" id="save" name="save" >Submit</button> 
</form>

<script> 
  var wrapper = document.getElementById("signature-pad");
    var canvas = wrapper.querySelector("canvas");
    var signaturePad = new SignaturePad(canvas, {
      backgroundColor: 'rgb(255, 255, 255)'
    });

 var signaturePad = new SignaturePad(canvas);
 signaturePad.minWidth = 100; 
signaturePad.maxWidth = 500;
signaturePad.penColor = "black";
 signaturePad.backgroundColor = "green"; </script> 
  <script src="js/signature_pad.umd.js"></script>
  <script src="js/app.js"></script>
  <script> function resizeCanvas() {
    var oldContent = signaturePad.toData();
    var ratio = Math.max(window.devicePixelRatio || 1, 1);
    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = canvas.offsetHeight * ratio;
    canvas.getContext("2d").scale(ratio, ratio);
    signaturePad.clear();
    signaturePad.fromData(oldContent);
}</script>
<script> window.onresize = resizeCanvas;
resizeCanvas();
</script>
<script> function submitForm() {
    document.getElementById('signature').value = signaturePad.toDataURL();
}</script>

