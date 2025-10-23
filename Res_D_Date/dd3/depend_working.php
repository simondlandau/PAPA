<?php
require_once('/var/www/html/Adapt/database.php');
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
        <title>Dependent dropdown in PHP, MySQL</title>
        <script type="text/javascript">
            /**
             * You can have a look at https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Statements/with * for more information on with() function.
             */
            function autoSubmit()
            {
                with (window.document.form) {
                    /**
                     * We have if and else block where we check the selected index for parent category(mcat) and * accordingly we change the URL in the browser.
                     */
                    if (mcat.selectedIndex === 0) {
                        window.location.href = 'depend.php';
                    } else {
                        window.location.href = 'depend.php?mcat=' + mcat.options[mcat.selectedIndex].value + '&&rcat=' + rcat.options[rcat.selectedIndex].value;
                    }
                }
            }
        </script>
    </head>
    <body>
        <?php
        $actual_link = "http://192.168.0.133/StepTest/dd3/depend.php";
        ?>
<!--        <form class="form" id="form" name="form" method="post" action="<?php echo $actual_link; ?>"> -->
        <form class="form" id="form" name="form" method="post" action="../Stepwork_Path.php">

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
			$sql="select distinct ID, Title from Media where Edition=" . $mmenu." and Media.ID not in (select Media_ID from Loan where Resident_ID =" . $rmenu.") order by Title";
echo $sql;
                    $result = dbQuery($sql);
                    if (dbNumRows($result) > 0) {
                        ?>
                        <p class="bg">
                            <label for="scat">Select Stepwork</label>
                            <select id="scat" name="scat">
                                <option value="">-- Select Stepwork --</option>
                                <?php
                                //POPULATE DROP DOWN WITH STEPS FROM A GIVEN PARENT MODULE
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['ID']}\" " . ($smenu == $row['ID'] ? " selected" : "") . ">{$row['Title']}</option>");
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
