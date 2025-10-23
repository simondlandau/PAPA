<?php 
	session_start();
include('mysqli_connect.php');
	include('/var/www/html/papa/database.php');
include('../enquiry/mysqli_connect.php');
?>
<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<script type="text/javascript" src="/enquiry/js/jquery-2.1.3.min.js"></script>

<link rel="stylesheet" type="text/css" href="/enquiry/css/bootstrap.min.css"/>
<?php
//include connection file 
	$sqlflds="select 
	`Res_ID`,
	`Story`
    
from
	`Step1_lifestory`
where
	`Res_ID` = 1250;";
		$flds = mysqli_query($db,$sqlflds);

			if (count($flds) == 1 ) {
			$n = mysqli_fetch_array($flds);
			
	$Res_ID = $n['Res_ID'];
	$Story = $n['Story'];

	}

?>
<html>
	<head>
		<title>Make Div Contnet Editable</title>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
	</head>
	<body>
		<div contenteditable="true" id="editor" value="<?php echo $Story ?>"><?php echo $Story ?>
		</div>

		<button id="save">Click to Save</button>

<script>		
		document.getElementById("editor").addEventListener("input", (function() {
					$edit = $('#editor').html();
					$.ajax({
						url: 'get.php',
						type: 'post',
						data: {data: $edit},
						datatype: 'html',
/*						success: function(rsp){
								alert(rsp);
							} */
					});
    console.log("input event fired");
}), false);
		</script>
		
		<script type="text/javascript">
			$(document).ready(function(argument) {
				$('#save').click(function(){
					// Get edit field value
					$edit = $('#editor').html();
					$.ajax({
						url: 'get.php',
						type: 'post',
						data: {data: $edit},
						datatype: 'html',
						success: function(rsp){
								alert(rsp);
							}
					});
				});
			});
		</script>
	</body>
</html>

