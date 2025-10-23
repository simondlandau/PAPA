<!-- viewallpast -->
<div class="modal fade" id="prnall_modal" 
tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
<div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
     <form action='Monthly_Medical_PRN.php?resid=<?php echo $Res_ID; ?>'  method='post'>
     <div class="modal-header">
<button type="button" class="close" data-dismiss="modal" 
aria-hidden="true">&times;</button>
 <center><h4 class="modal-title" id="viewModalLabel">Change Issue Month: </h4></center>
</div>
                   <div class="modal-body">
                <div class="form-group">                  
                      <label for="Postmonth"><strong>Choose Month and Year:</strong></label>

<!--  <input type="month" id="postmonth" name="postmonth" class="date"> -->
 
  <input type="month" id="postmonth" name="postmonth" class="date">


</div>
            </div>
            <div class="modal-footer">
            <button class="btn-warning btn-xs" data-dismiss="modal" aria-hidden="true">Close</button>
                <input id='submit' name='update' type='submit' value='Update' class='btn-primary'>
            </div>

          </form>

      </div>

    </div>
</div>

<!-- /.modal -->
