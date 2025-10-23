<!-- viewallpast -->
<div class="modal fade" id="listall_modal<?php echo $row['Res_ID']; ?>" 
tabindex="-1" role="dialog" aria-labelledby="listModalLabel" aria-hidden="true">
<div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">

     <div class="modal-header">
<button type="button" class="close" data-dismiss="modal" 
aria-hidden="true">&times;</button>
 <center><h4 class="modal-title" id="listModalLabel">List Previous Counsellors: <?php echo $row['FirstName'];?></h4></center>
</div>
<?php $Res_ID = $row['Res_ID']; ?>
<?php $Prev_Clr = $row['Prev_Clr']; ?>
<?php $Prev_Clr_ID = $row['Prev_Clr_ID']; ?>
<?php $Prev_Clr_File_ID = $row['Prev_Clr_File_ID']; ?>
<?php $FirstName = $row['FirstName']; ?>
                   <div class="modal-body">
		<div class="table">
<table>
	<thead>
		<tr>
			<th>Counsellor</th>
			<th>Allocated</th>
		</tr>
	</thead>
				<tr>
			<td><?php echo $lrow['Clr']; ?></td>
			<td><?php echo $lrow['Allocated']; ?></td>
<?php include('listselect.php')?>
</tr>
</div>
	</div>
            <div class="modal-footer">
            <button class="btn-warning btn-xs" data-dismiss="modal" aria-hidden="true">Close</button>
            </div>

</table>

	 </div>

	</div>
</div>

<!-- /.modal -->
