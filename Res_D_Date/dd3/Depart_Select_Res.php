<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <script defer src="/fontawesome5/js/all.js"></script> <!-- load fontawesome 5 script -->
<link rel="stylesheet" href="/menucss/menu.css" type='text/css' />
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA Select Resident- "));
</script>
	<script src="js/jquery.min.js"></script>
<style>
.btn-warning {
  color: #212529;
  background-color: #ffc107;
  border-color: #ffc107;
}

.btn-warning:hover {
  color: #212529;
  background-color: #e0a800;
  border-color: #d39e00;
}

.btn-warning:focus, .btn-warning.focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.5);
}
.btn-danger {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}

.btn-danger:hover {
  color: #fff;
  background-color: #c82333;
  border-color: #bd2130;
}

.btn-danger:focus, .btn-danger.focus {
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.5);
}

</style>
<?php
require_once('/var/www/html/papa/database.php');
?>
<script>
		$(function() {
		$("#Country").change(function() {
			  $("#Region").load("getarea.php?country=" + $("#Country").val());
			});

		$("#Region").change(function() {
			  $("#Town").load("gettown.php?region=" + $("#Region").val());
			});
});
	</script>

 <link rel="shortcut icon" href="/Adapt/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/Adapt/Images/papaicon.ico" type="image/x-icon">
    </head>
     <body>
<?php
$operator=$_SESSION["id"];
?>
<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<img src="/Adapt/Images/Banner.jpg" style="width:100%;">
<h1>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Please select a Resident to Discharge: 🛫 </h1>
    <p>
        <a href="/papa/call_papa_menu.php" class="btn btn-warning">Menu</a>
        <a href="/Res_D_Date/dd3/Depart_Select_Res.php" class="btn btn-danger">Reset</a>
    </p>
  <form class="form" method = "post" action="/Res_D_Date/Medical_Depart_Res.php" class="container">

  <container>
     <fieldset>
	<div class="input-group">
	<table>
	<tr>
<td><label for="txtid"><strong>Resident:</strong></label></td>
               	<td><select id="txtid" name="txtid" >
                                 <option value="<?php echo $Res_ID; ?>" ><?php echo $Res_Name; ?></option> 
                    <?php
                    $sql="SELECT 
Res_ID, concat(FirstName, ' ', LastName) Res_Name, 
(select Status from Status where Status.ID = Residents.Status) Status, 
A_Date, D_Date, Discharge_Comment, Discharge_Notice FROM Residents 
where 
(isnull(D_Date) and (Status = 3 or Status = 4 or Status = 28 or Status = 29 or Status = 34)) 
and 
(Res_ID not in
	(select
		Res_ID 
			from
		Discharge)
	or
(Res_ID in 
	(select
		Res_ID
	from
		Discharge
	where
		isnull(Discharge.Sign_Date))))
order by FirstName, LastName;";
                    $result = dbQuery($sql);
                                //POPULATE DROP DOWN WITH NAMES FROM Residents
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Res_ID']}\" " . ($bmenu == $row['Res_ID'] ? " selected" : "") . ">{$row['Res_Name']}</option>");
                                }
                                ?>
                            </select></td>
                            </tr>
                            </table>
                            </div>
                            </fieldset>
                            </p>
			<button class="btn" type="submit" id="submit" name="submit" >Select</button>
<!--                <p><input name="submit" value="Submit" type="submit" /></p> -->
</p>
        </form>
</div>
</div>

<footer id="footer">
<?php include('../../papa/footer.php'); ?>
</footer>
    </body>
</html>
