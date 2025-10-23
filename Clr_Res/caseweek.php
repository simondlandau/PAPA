<script language="javascript" type="text/javascript">
function doReload(viewModalLabel){
	document.location = 'caseweek.php?viewModalLabel=' + viewModalLabel;
	
	/* But if you want to submit the form just comment above line and uncomment following lines*/
	//document.frm1.action = 'samepage.php';
	//document.frm1.method = 'post';
	//document.frm1.submit();
}
</script>
<!-- viewallpast -->
     <form action='weekserver.php' method='post'>
 <a class="modal-title" name ="viewModalLabel" id="viewModalLabel" onChange="doReload(this.value);>Change Week, (Currently: <?php echo $week;?>)
<select name="Weekno" id="Weekno" required>
  <option value="">Select...</option>
  <option value="1">01st - 10th</option>
  <option value="2">11th - 17th</option>
  <option value="3">18th - 23th</option>
  <option value="4">24th - End</option>
  <option value="5">All Dates</option>
</select>

                <input id='submit' name='update' type='submit' value='Update' class='btn-primary'>

          </form>

   
 
