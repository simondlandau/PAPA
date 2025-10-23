<!-- viewallpast -->
<div class="modal fade" id="viewall_modal<?php echo $row['Res_ID']; ?>" 
tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
<div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
     <form action='clrserver.php' method='post'>
     <div class="modal-header">
<button type="button" class="close" data-dismiss="modal" 
aria-hidden="true">&times;</button>
 <center><h4 class="modal-title" id="viewModalLabel">Change Previous Counsellor: <?php echo $row['FirstName'];?></h4></center>
</div>
<?php $Res_ID = $row['Res_ID']; ?>
<?php $Prev_Clr = $row['Prev_Clr']; ?>
<?php $Prev_Clr_ID = $row['Prev_Clr_ID']; ?>
<?php $Prev_Clr_File_ID = $row['Prev_Clr_File_ID']; ?>
<?php $FirstName = $row['FirstName']; ?>
<?php $cfiled = $row['cfiled']; ?>
<?php $returnto = $page_no; ?>
                   <div class="modal-body">
                <div class="form-group">                  
                      <label for="Counsellor"><strong>Counsellor:<?php echo $cfiled ?></strong></label>
                      <select id="changeclr" name="changeclr"  class="form-control">
                      <option value="<?php echo $Prev_Clr_ID; ?>" ><?php echo $Prev_Clr; ?></option>        
<?php include('runselect.php')?>
     <input type='hidden' value=<?php echo $Prev_Clr_File_ID; ?> id='Prev_Clr_File_ID' name='Prev_Clr_File_ID'>
     <input type='hidden' value=<?php echo $Res_ID; ?> id='Res_ID' name='Res_ID'>
     <input type='hidden' value=<?php echo $cfiled; ?> id='cfiled' name='cfiled'>
     <input type='hidden' value=<?php echo $returnto; ?> id='returnto' name='returnto'>
     <input type='hidden' value=<?php echo $Prev_Clr; ?> id='Prev_Clr' name='Prev_Clr'>
</select>
<br>
                      <label for="Filed"><strong><?php echo $cfiled . "Filed";?>:</strong></label>
                      <input type="date" id="filed" name="filed"  class="date">

<br>
                      <label for="Complete"><strong>Complete:</strong></label>
                      <input type="date" id="complete" name="complete"  class="date">
</select>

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
