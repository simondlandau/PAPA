<?php 
	session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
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
}(" - Step Work Allocaton - "));
</script>
	<script src="js/jquery.min.js"></script>
<link rel="shortcut icon" href="Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="Images/papaicon.ico" type="image/x-icon">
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
$rmenu = $smenu = null;
if (isset($_GET["rcat"]) && is_numeric($_GET["rcat"])) {
    $rmenu = $_GET["rcat"];
}

//when submit button is pressed then Module id and Step id are displayed to the user

if (isset($_POST['submit'])) {
    if (isset($_POST['receive'])) {
        $rmenu = $_POST['rcat'];
    }
    if (isset($_POST['receive']) && is_numeric($_POST['receive'])) {
        $smenu = $_POST['receive'];
    }
    if (isset($_POST['receive']) && is_numeric($_POST['receive'])) {
        echo 'Module Id: ' . $rmenu . ' -> ' . 'Step Id: ' . $smenu;
    } else if (isset($_POST['receive'])) {
        echo 'Module Id: ' . $rmenu;
    }
}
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

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
        <script type="text/javascript">
            function autoSubmit()
            {
                with (window.document.form) {
                    /**
                     * We have if and else block where we check the selected index for Resident(rcat) and * accordingly we change the URL in the browser.
                     */
                    if (rcat.selectedIndex === 0) {
                        window.location.href = 'receive.php';
                    } else {
                        window.location.href = 'receive.php?rcat=' + rcat.options[rcat.selectedIndex].value;
                    }
                }
            }
        </script>
    </head>
    <body>
<?php
$operator=$_SESSION["id"];
?>
<div id="wrapper">
  <div id="content">
 <div class="bg-img">
<img src="/papa/Images/Banner.jpg" style="width:100%;">
<h1>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]) ; ?></b>. Please select a Resident to begin:</h1>
    <p>
        <a href="/Stepwork/call_Stepwork.php" class="btn btn-warning">New Selection</a>
        <a href="/Stepwork/dd3/receive.php" class="btn btn-danger">Reset</a>
    </p>
        <?php
        $actual_link = "http://192.168.0.27/Stepwork/Stepwork_Receive.php";
        ?>
        <form class="form" id="form" name="form" method="post" action="<?php echo $actual_link; ?>"> 

            <fieldset>
                <p class="bg">
                    <label for="rcat">Select Resident</label>
                    <select id="rcat" name="rcat" onchange="autoSubmit();">
                        <option value="">-- Select Resident --</option>
                        <?php
                        //select Resident
                        $sql = "select Res_ID, concat(FirstName, ' ', LastName) ResName, Status from Residents where isnull(D_Date) and (Status = 3 or Status = 4 or Status = 28 or Status = 29 or Status = 34 or Res_ID = 1514) order by FirstName, LastName";
                        $result = dbQuery($sql);
                        while ($row = dbFetchAssoc($result)) {
                            echo ("<option value=\"{$row['Res_ID']}\" " . ($rmenu == $row['Res_ID'] ? " selected" : "") . ">{$row['ResName']}</option>");
                        }
                        ?>
                    </select>
                </p>
                <?php
                //check whether Resident was really selected and Resident ID is numeric
                if ($rmenu != '' && is_numeric($rmenu)) {
// Select Handed in Steps
			$sql="SELECT DISTINCT Media_ID, (select Title from Media where Media.ID = Loan.Media_ID) Title FROM Loan where isnull(Return_Date) and Resident_ID=" . $rmenu." order by (select Title from Media where Media.ID = Loan.Media_ID)";
                    $result = dbQuery($sql);
                    if (dbNumRows($result) > 0) {
                        ?>
                        <p class="bg">
                            <label for="receive">Select <i><b>Allocated</i></b> Stepwork</label>
                            <select id="receive" name="receive">
                                <option value="">-- Receive Stepwork --</option>
                                <?php
                                //POPULATE DROP DOWN WITH STEPS FROM Residents
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Media_ID']}\" " . ($smenu == $row['Media_ID'] ? " selected" : "") . ">{$row['Title']}</option>");
                                }
                                ?>
                            </select>
                        </p>
                        <?php
                    }
                }
                ?>
                <p><input name="submit" value="Submit" type="submit" /></p>
            </fieldset>
        </form>
</div>
</div>

<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa All Rights Reserved.</div>
</footer>
    </body>
</html>
