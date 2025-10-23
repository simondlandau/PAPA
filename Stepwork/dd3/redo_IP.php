<?php
require_once('/var/www/html/papa/database.php');
$mmenu = $smenu = $mmenu = null;
if (isset($_GET["mcat"]) && is_numeric($_GET["mcat"])) {
    $mmenu = $_GET["mcat"];
}
if (isset($_GET["rcat"]) && is_numeric($_GET["rcat"])) {
    $rmenu = $_GET["rcat"];
}

//when submit button is pressed then Module id and Step id are displayed to the user

if (isset($_POST['submit'])) {
    if (isset($_POST['scat'])) {
        $mmenu = $_POST['mcat'];
    }
    if (isset($_POST['rcat'])) {
        $rmenu = $_POST['rcat'];
    }
    if (isset($_POST['scat']) && is_numeric($_POST['scat'])) {
        $smenu = $_POST['scat'];
    }
    if (isset($_POST['scat']) && is_numeric($_POST['scat'])) {
        echo 'Resident ID: ' . $rmenu . 'Module Id: ' . $mmenu . ' -> ' . 'Step Id: ' . $smenu;
    } else if (isset($_POST['scat'])) {
        echo 'Module Id: ' . $mmenu;
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
        <title>Allocate Steps</title>
        <script type="text/javascript">
            function autoSubmit()
            {
                with (window.document.form) {
                    /**
                     * We have if and else block where we check the selected index for parent category(mcat) and * accordingly we change the URL in the browser.
                     */
                    if (mcat.selectedIndex === 0) {
                        window.location.href = 'redo.php';
                    } else {
                        window.location.href = 'redo.php?mcat=' + mcat.options[mcat.selectedIndex].value + '&&rcat=' + rcat.options[rcat.selectedIndex].value;
                    }
                }
            }
        </script>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    </head>
    <body>
<div class="ex2"><img src="http://bkings-sc.000webhostapp.com/headder.png" style="width:100%;"><br/>
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Select Resident and Allocate Stepwork.</p></div>
        <?php
        $actual_link = "http://192.168.0.133/Stepwork/Stepwork_Allocate.php";
        ?>
        <form class="form" id="form" name="form" method="post" action="<?php echo $actual_link; ?>"> 

            <fieldset>
                        <p class="bg">
                            <label for="rcat">Select Resident</label>
                            <select id="rcat" name="rcat">
                                <option value="">-- Select Resident --</option>
                                <?php
                                //select Resident ID
                        $sql = "select Res_ID, concat(FirstName, ' ', LastName) ResName, Status from Residents where isnull(D_Date) and (Status = 3 or Status = 4 or Status = 28 or Status = 29 or Status = 34 or Res_ID = 1514) order by FirstName, LastName";
                        $result = dbQuery($sql);
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Res_ID']}\" " . ($rmenu == $row['Res_ID'] ? " selected" : "") . ">{$row['ResName']}</option>");
                                }
                                ?>
                            </select>
                        </p>
                <p class="bg">
                    <label for="mcat">Select Module</label> <!-- MODULE SELECTION -->
                    <select id="mcat" name="mcat" onchange="autoSubmit();">
                        <option value="">-- Select Module --</option>
                        <?php
                        //select parent Modules
                        $sql = "select Module_ID,Module from Stepwork_Modules order by Module";
                        $result = dbQuery($sql);
                        while ($row = dbFetchAssoc($result)) {
                            echo ("<option value=\"{$row['Module_ID']}\" " . ($mmenu == $row['Module_ID'] ? " selected" : "") . ">{$row['Module']}</option>");
                        }
                        ?>
                    </select>
                </p>
                <?php
                //check whether parent Module was really selected and parent Module id is numeric
                if ($mmenu != '' && is_numeric($mmenu)) {
                    ////select Steps for a given parent Module id
//                    $sql = "select ID,Title from Media where Edition=" . $mmenu." order by Title";
//			$sql="select distinct ID, Title from Media where Edition=" . $mmenu." and Media.ID not in (select Media_ID from Loan where Resident_ID =" . $rmenu.") order by Title";
			$sql="SELECT DISTINCT Media_ID, (select Title from Media where Media.ID = Loan.Media_ID) Title FROM Loan where isnull(Return_Date) and Resident_ID=" . $rmenu." order by (select Title from Media where Media.ID = Loan.Media_ID)";
                    $result = dbQuery($sql);
                    if (dbNumRows($result) > 0) {
                        ?>
                        <p class="bg">
                            <label for="scat">Select unallocated Stepwork</label>
                            <select id="scat" name="scat">
                                <option value="">-- Select Stepwork --</option>
                                <?php
                                //POPULATE DROP DOWN WITH STEPS FROM PARENT MODULE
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
