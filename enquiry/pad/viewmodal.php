<!-- viewallpast -->
<div class="modal fade" id="viewall_modal<?php echo $row['Res_ID']; ?>" 
tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
<div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
<form action="process.php" method="post" 
name="DAFORM" onSubmit="submitForm();" enctype="multipart/form-data" target="_self">
     <div class="modal-header">
<button type="button" class="close" data-dismiss="modal" 
aria-hidden="true">&times;</button>
 <center><h4 class="modal-title" id="viewModalLabel">Change Resident Signature: <?php echo $row['FirstName'];?></h4></center>
 </div>
<?php $Res_ID = $row['Res_ID']; ?>
<?php $FirstName = $row['FirstName']; ?>
<?php $returnto = $page_no; ?>
                   <div class="modal-body">
                <div class="form-group">                  
<!--<div id="signature-pad" class="m-signature-pad">
    <div class="m-signature-pad--body">
        <canvas></canvas> -->
                      <label for="res"><strong>Res:<?php echo $FirstName ?></strong></label>
      <input type='hidden' value=<?php echo $Res_ID; ?> id='Res_ID' name='Res_ID'>
     <input type='hidden' value=<?php echo $returnto; ?> id='returnto' name='returnto'>
        <input type="hidden" name="signature" id="signature" value="">
    </div>
		</div>
            <div class="modal-footer">
            <button class="btn-warning btn-xs" data-dismiss="modal" aria-hidden="true">Close</button>
                <input id='submit' name='update' type='submit' value='Update' class='btn-primary'>
            </div>

          </form>
<!-- <script> var wrapper = document.getElementById("signature-pad"),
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
}</script> -->
      </div>

    </div>
</div>

<!-- /.modal -->
