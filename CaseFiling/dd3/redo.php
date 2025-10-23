<?php
require_once('database.php');
$rmenu = $smenu = null;
if (isset($_GET["rcat"]) && is_numeric($_GET["rcat"])) {
    $rmenu = $_GET["rcat"];
}

//when submit button is pressed then Module id and Step id are displayed to the user

if (isset($_POST['submit'])) {
    if (isset($_POST['complete'])) {
        $rmenu = $_POST['rcat'];
    }
    if (isset($_POST['complete']) && is_numeric($_POST['complete'])) {
        $smenu = $_POST['complete'];
    }
    if (isset($_POST['complete']) && is_numeric($_POST['complete'])) {
        echo 'Module Id: ' . $rmenu . ' -> ' . 'Step Id: ' . $smenu;
    } else if (isset($_POST['complete'])) {
        echo 'Module Id: ' . $rmenu;
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
        <title>Redo Steps</title>
<form action="http://bkings-sc.000webhostapp.com/Stepwork/welcome.php">
    <input type="submit" value="New Action">
</form>
        <script type="text/javascript">
            function autoSubmit()
            {
                with (window.document.form) {
                    /**
                     * We have if and else block where we check the selected index for Resident(rcat) and * accordingly we change the URL in the browser.
                     */
                    if (rcat.selectedIndex === 0) {
                        window.location.href = 'redo.php';
                    } else {
                        window.location.href = 'redo.php?rcat=' + rcat.options[rcat.selectedIndex].value;
                    }
                }
            }
        </script>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    </head>
    <body>
<div class="ex2"><img src="http://bkings-sc.000webhostapp.com/headder.png" style="width:100%;"><br/>
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Select Resident and Re-allocate Stepwork.<?php echo $var_value;?></p></div>
        <?php
        $actual_link = "http://192.168.0.133/Stepwork/Stepwork_Redo.php";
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
// Select Completed Steps
			$sql="SELECT DISTINCT Media_ID, (select Title from Media where Media.ID = Loan.Media_ID) Title FROM Loan where not isnull(Return_Date) and Resident_ID=" . $rmenu." order by (select Title from Media where Media.ID = Loan.Media_ID)";
                    $result = dbQuery($sql);
                    if (dbNumRows($result) > 0) {
                        ?>
                        <p class="bg">
                            <label for="complete">Select <i><b>Completed</i></b> Stepwork</label>
                            <select id="complete" name="complete">
                                <option value="">-- Redo Stepwork --</option>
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
    </body>
</html>
