<?php 
	session_start();
	include('/var/www/html/papa/database.php');
?>
<?php 
include('server.php');
?>
<!DOCTYPE html>
<head>
	<meta charset='UTF-8'>
	
	<title>Dynamic Dropdown</title>
	
	<link rel='stylesheet' href='css/style.css'>
	
	<script src="js/jquery.min.js"></script>

	<script>
		$(function() {
		
			$("#text-one").change(function() {
				$("#text-two").load("textdata/" + $(this).val() + ".txt");
			});
			
			$("#json-one").change(function() {
			
				var $dropdown = $(this);
			
				$.getJSON("jsondata/data.json", function(data) {
				
					var key = $dropdown.val();
					var vals = [];
										
					switch(key) {
						case 'beverages':
							vals = data.beverages.split(",");
							break;
						case 'snacks':
							vals = data.snacks.split(",");
							break;
						case 'base':
							vals = ['Please choose from above'];
					}
					
					var $jsontwo = $("#json-two");
					$jsontwo.empty();
					$.each(vals, function(index, value) {
						$jsontwo.append("<option>" + value + "</option>");
					});
			
				});
			});
			
		$("#Country").change(function() {
			  $("#Region").load("getarea.php?country=" + $("#Country").val());
			});

		$("#Region").change(function() {
			  $("#Town").load("gettown.php?region=" + $("#Region").val());
			});

		});
	</script>
</head>

<body>

	<div id="page-wrap">
	
		<h1>Pulls from text files</h1>

		<select id="text-one">
			<option selected value="base">Please Select</option>
			<option value="beverages">Beverages</option>
			<option value="snacks">Snacks</option>
		</select>
		
		<br />
		
		<select id="text-two">
			<option>Please choose from above</option>
		</select>
		
		<h1>Pulls from JSON</h1>

		<select id="json-one">
			<option selected value="base">Please Select</option>
			<option value="beverages">Beverages</option>
			<option value="snacks">Snacks</option>
		</select>
	
		<br />
	
		<select id="json-two">
			<option>Please choose from above</option>
		</select>

		<h1>Pulls from Database</h1>

		<select id="first-choice">
			<option selected value="base">Please Select</option>
			<option value="beverages">Beverages</option>
			<option value="snacks">Snacks</option>
		</select>
	
		<br />
	
		<select id="second-choice">
			<option>Please choose from above</option>
		</select>

		<h1>Enquiry Value</h1>
	
	<select id="Country" name="Country" >
                                 <option value="" ><?php echo $Country; ?></option> 
                    <?php
                    $sql="SELECT DISTINCT Country_ID, Country FROM DOOR_Suite.Country order by Country;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Marketing_Platform
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Country_ID']}\" " . ($bmenu == $row['Country_ID'] ? " selected" : "") . ">{$row['Country']}</option>");
                                }
                                ?>
                            </select>

		<select id="Region" name="Region">
			<option>Please choose from above</option>
		</select>

		<select id="Town" name="Town">
			<option>Please choose from above</option>
		</select>
	<br/>
	</div>
	
</body>

</html>
