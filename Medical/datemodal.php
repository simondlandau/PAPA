<!-- viewallpast -->
<div class="modal fade" id="viewdate_modal<?php echo $row['Res_ID']; ?>" 
tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
<div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
     <form action='Resident_Consumables.php?resid=<?php echo $row['Res_ID']; ?>&operator=<?php echo $operator; ?>&datemodal=<?php echo "True"; ?>' method='post'>
     <div class="modal-header">
<button type="button" class="close" data-dismiss="modal" 
aria-hidden="true">&times;</button>
 <center><h4 class="modal-title" id="viewModalLabel">Select Month and Year: <?php echo $row['FirstName'];?></h4></center>
</div>
<?php $new_Year=date("Y"); ?>
                   <div class="modal-body">
                <div class="form-group">                  
                      <label for="Month"><strong> Month: </strong></label>
                      <select id="new_Month" name="new_Month"  class="form-control">
	<option value=<?php echo date("m");?>><?php echo date("M");?></option>
	<option value="1">January</option>
	<option value="2">February</option>
	<option value="3">March</option>
	<option value="4">April</option>
	<option value="5">May</option>
	<option value="6">June</option>
	<option value="7">July</option>
	<option value="8">August</option>
	<option value="9">September</option>
	<option value="10">October</option>
	<option value="11">November</option>
	<option value="12">December</option>
</select>
<br>
                      <label for="Year"><strong> Year: </strong></label>
<input type='number' id='new_Year' name='new_Year' min='2018' step='1' value=<?php echo date("Y"); ?> class="form-control" />
</select>

</div>
            </div>
            <div class="modal-footer">
            <button class="btn-warning btn-xs" data-dismiss="modal" aria-hidden="true">Close</button>
                <input id='submit' name='update' type='submit' value='Select' class='btn-primary'>
            </div>

          </form>

      </div>

    </div>
</div>

<!-- /.modal -->
