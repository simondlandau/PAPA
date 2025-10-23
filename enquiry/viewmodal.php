<!-- viewallpast -->

<div class="modal fade" id="viewall_modal" 
tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
<div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
     <form action='../enquiry/timeframe.php' method='post'>
     <div class="modal-header">
<button type="button" class="close" data-dismiss="modal" 
aria-hidden="true">&times;</button>
 <center><h4 class="modal-title" id="viewModalLabel">Change Counsellor/Case Load: </h4></center>
</div>
<?php 	include('../papa/database.php'); ?>
<?php 	include('../papa/server.php'); ?>
                   <div class="modal-body">
                <div class="form-group">                  
                      <label for="repclr"><strong>Select Counsellor:</strong></label>
	<select id="repclr" name="repclr" required>
	<option value="<?php echo $resclr; ?>" ><?php echo $caseclr; ?></option>
	<?php
		$sql="SELECT `ID`, `CFName` FROM `papa`.`Counsellors` where isnull(`L_Date` and (`Status` between 9 and 11 or `ID` = 1)) order by `CFName`, `CLName` asc;";
 		$result = mysqli_query($db, $sql);
			while ($row = dbFetchAssoc($result)) {
echo ("<option value=\"{$row['ID']}\" " . ($operator == $row['ID'] ? " selected" : "") . ">{$row['CFName']}</option>");
                                }
	?></select>

</div>
            </div>
            <div class="modal-footer">
           <button class="btn-warning btn-xs" data-dismiss="modal" aria-hidden="true">Close</button>
                <input id='submit' name='submit' type='submit' value='select' class='btn-primary'>
            </div>

          </form>

      </div>

    </div>
</div>

<!-- /.modal -->
