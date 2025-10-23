<!-- viewallpast -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
<div class="modal fade" id="viewall_modal<?php echo $row['Res_ID']; ?>" 
tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
  <link rel="stylesheet" href="css/signature-pad.css">
<style type="text/css">
    .m-signature-pad--body canvas {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        height: 150px;
        background-color: lightblue;
        border: 1px solid #CCCCCC;
    }
</style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Signatures) - "));
</script>
<div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
<form class="w3-container" action="process.php" method="POST" 
name="DAFORM" onSubmit="submitForm();" enctype="multipart/form-data" target="_self">
     <div class="modal-header">
<button type="button" class="close" data-dismiss="modal" 
aria-hidden="true">&times;</button>
<div id="signature-pad" class="m-signature-pad">
    <div class="m-signature-pad--body">
        <canvas></canvas>
        <input type="hidden" name="signature" id="signature" value="">
    </div>
</div>
            </div>
            <div class="modal-footer">
            <button class="btn-warning btn-xs" data-dismiss="modal" aria-hidden="true">Close</button>
                <input id='submit' name='update' type='submit' value='Update' class='btn-primary'>
            </div>

          </form>
<script> var wrapper = document.getElementById("signature-pad"),
    canvas = wrapper.querySelector("canvas"),
    signaturePad;

var signaturePad = new SignaturePad(canvas);
signaturePad.minWidth = 1; 
signaturePad.maxWidth = 5;
signaturePad.penColor = "black";
signaturePad.backgroundColor = "lightgrey"; </script>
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
      </div>

    </div>
</div>

<!-- /.modal -->
