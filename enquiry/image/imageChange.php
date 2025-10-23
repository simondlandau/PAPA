<!DOCTYPE html>
<html>
<head>
	<title>Power Tricks by fk</title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<script src='js/bootstrap.min.js'></script>
<script src='js/jquery.js'></script>
<script type="text/javascript">
	$(document).ready(function(){

		//jquery script
		$("#uname").change(function(){
			var uname = $(this).val();
			//now sending this uname to ajax page for geting img saved against this username.
			$.ajax({
				url:"ajaxpage.php",
				data:{data:uname}
			}).done(function(result)
			{
				//now assign result to its related place
				$(".img").html(result);
			})
		});

	});
</script>
<style type="text/css">
	.cntr {width: 50% ;margin: auto}
</style>
</head>
<body>

<div class="well well-sm cntr">
	<h3 class="well well-sm " style="text-align: center;">Login here</h3>
	<div class="img ">
		<img src="photo/user.png"  class="img-responsive center" style="width: 233px;margin: auto;">
	</div><br>
	<input type="text" placeholder="uname" class="form-control cntr input-sm" id="uname">
	<input type="text" placeholder="password" class="form-control cntr input-sm" name=""><br>
	<button class="btn btn-primary btn-sm btn-block cntr">Login</button>
</div>

</body>
</html>
