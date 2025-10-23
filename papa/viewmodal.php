<!-- viewallpast -->
<div class="modal fade" id="viewall_modal" 
tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
<div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
     <form action='timeframe.php' method='post'>
     <div class="modal-header">
<button type="button" class="close" data-dismiss="modal" 
aria-hidden="true">&times;</button>
 <center><h4 class="modal-title" id="viewModalLabel">Change Counsellor Case Load: </h4></center>
</div>
                   <div class="modal-body">
                <div class="form-group">                  
                      <label for="repclr"><strong>Choose Counsellor:</strong></label>
                     <!-- <input type="date" id="repmonth" name="repmonth"  class="date"> -->
  <select id="repclr" name="repclr" class="date">
  	<option value="" selected disallowed><-- select Counsellor--></option>
                    <?php
                    $sql="SELECT `ID`, `CFName` FROM papa.Counsellors where isnull(`L_Date`) and (`Status` = 9 or `Status` = 10` or `Status` = 99) order by `CFName` asc ;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM YNU
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($bmenu == $row['ID'] ? " selected" : "") . ">{$row['CFName']}</option>");
                                }
                                ?>
                            </select></td>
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
