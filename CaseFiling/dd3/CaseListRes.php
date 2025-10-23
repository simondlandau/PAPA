<?php
  session_start();
?>
<?php
require_once('database.php');
$rmenu = $smenu = null;
if (isset($_GET["mcat"]) && is_numeric($_GET["mcat"])) {
    $mmenu = $_GET["mcat"];
}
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
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
        <title>Resident Case FIles</title>

<div class="ex2"><!-- <img src="https://192.168.0.133/CaseFiling/headder.png" style="width:25%;"><br/> -->
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
<form action="https://192.168.0.133/call_Jasper_menu.php">
    <input type="submit" value="Menu"> Return to Main Menu</form>


<!-- <form action="https://192.168.0.133/call_Jasper_menu.php">
    <input type="submit" value="Menu">
</form> -->
        <script type="text/javascript">
            function autoSubmit()
            {
                with (window.document.form) {
                    /**
                     * We have if and else block where we check the selected index for Resident(rcat) and * accordingly we change the URL in the browser.
                     */
                    if (rcat.selectedIndex === 0) {
                        window.location.href = 'CaseListRes.php';
                    } else {
                        window.location.href = 'CaseListRes.php?rcat=' + rcat.options[rcat.selectedIndex].value;
                    }
                }
            }
        </script>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="form1.css" rel="stylesheet">

    </head>
    <body>
<div class="ex2"><img src="https://192.168.0.133/CaseFiling/headder.png" style="width:25%;"><br/>
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Select Resident for Case Management FIling.</p></div>
        <?php
        $actual_link = "http://192.168.0.133/CaseFiling/CaseFileRes.php";
        ?>
        <form class="form" id="form" name="form" method="post" action="<?php echo $actual_link; ?>"> 

            <fieldset>
                <p class="bg">
                    <label for="mcat">Select Week</label> <!-- WEEK SELECTION -->
                    <select id="mcat" name="mcat" onchange="autoSubmit();">
                        <option value="">-- Select Week --</option>
                        <?php
                        //select parent Modules
                        $sql = "select Week_ID,WeekName from Case_Management_Week order by Week_ID";
                        $result = dbQuery($sql);
                        while ($row = dbFetchAssoc($result)) {
                            echo ("<option value=\"{$row['Week_ID']}\" " . ($mmenu == $row['Week_ID'] ? " selected" : "") . ">{$row['WeekName']}</option>");
                        }
                        ?>
                    </select>
                </p>
                <?php
                //check whether Week was really selected and Week id is numeric
                if ($mmenu != '' && is_numeric($mmenu)) {
                    ////select Steps for a given parent Module id
//                    $sql = "select ID,Title from Media where Edition=" . $mmenu." order by Title";
			$sql="SELECT 
        `a`.`Res_ID` AS `Res_ID`,
        `a`.`A_Date` AS `A_Date`,
        `a`.`D_Date` AS `D_Date`,
        `a`.`FirstName` AS `FirstName`,
        (CASE
            WHEN
                ((SELECT 
                                MAX(`Loan`.`Loan_Date`)
                            FROM
                                `Loan`
                            WHERE
                                ((`Loan`.`Resident_ID` = `a`.`Res_ID`)
                                    AND (`Loan`.`Return_Date`) IS NULL))) IS NULL
            THEN
                (CASE
                    WHEN
                        ((SELECT 
                                        MAX(`Loan`.`Loan_Date`)
                                    FROM
                                        `Loan`
                                    WHERE
                                        (`Loan`.`Resident_ID` = `a`.`Res_ID`))) IS NULL
                    THEN
                        '1'
                    ELSE (SELECT 
                            `Loan`.`Media_ID`
                        FROM
                            `Loan`
                        WHERE
                            ((`Loan`.`Resident_ID` = `a`.`Res_ID`)
                                AND (`Loan`.`Loan_Date` = (SELECT 
                                    MAX(`Loan`.`Loan_Date`)
                                FROM
                                    `Loan`
                                WHERE
                                    (`Loan`.`Resident_ID` = `a`.`Res_ID`)))))
                END)
            ELSE (SELECT 
                    `Loan`.`Media_ID`
                FROM
                    `Loan`
                WHERE
                    ((`Loan`.`Resident_ID` = `a`.`Res_ID`)
                        AND (`Loan`.`Loan_Date` = (SELECT 
                            MAX(`Loan`.`Loan_Date`)
                        FROM
                            `Loan`
                        WHERE
                            (`Loan`.`Resident_ID` = `a`.`Res_ID`)))))
        END) AS `sw_ID`,
        (CASE
            WHEN
                ((SELECT 
                                MAX(`Loan`.`Loan_Date`)
                            FROM
                                `Loan`
                            WHERE
                                ((`Loan`.`Resident_ID` = `a`.`Res_ID`)
                                    AND (`Loan`.`Return_Date`) IS NULL))) IS NULL
            THEN
                (CASE
                    WHEN
                        ((SELECT 
                                        MAX(`Loan`.`Loan_Date`)
                                    FROM
                                        `Loan`
                                    WHERE
                                        (`Loan`.`Resident_ID` = `a`.`Res_ID`))) IS NULL
                    THEN
                        'No Stepwork Issued'
                    ELSE CONCAT('Last Issue - ',
                            (SELECT 
                                    `Media`.`Title`
                                FROM
                                    `Media`
                                WHERE
                                    (`Media`.`ID` = (SELECT 
                                            `Loan`.`Media_ID`
                                        FROM
                                            `Loan`
                                        WHERE
                                            ((`Loan`.`Resident_ID` = `a`.`Res_ID`)
                                                AND (`Loan`.`Loan_Date` = (SELECT 
                                                    MAX(`Loan`.`Loan_Date`)
                                                FROM
                                                    `Loan`
                                                WHERE
                                                    (`Loan`.`Resident_ID` = `a`.`Res_ID`))))))))
                END)
            ELSE CONCAT('Current - ',
                    (SELECT 
                            `Media`.`Title`
                        FROM
                            `Media`
                        WHERE
                            (`Media`.`ID` = (SELECT 
                                    `Loan`.`Media_ID`
                                FROM
                                    `Loan`
                                WHERE
                                    ((`Loan`.`Resident_ID` = `a`.`Res_ID`)
                                        AND (`Loan`.`Loan_Date` = (SELECT 
                                            MAX(`Loan`.`Loan_Date`)
                                        FROM
                                            `Loan`
                                        WHERE
                                            (`Loan`.`Resident_ID` = `a`.`Res_ID`))))))))
        END) AS `sw`
    FROM
        `Residents` `a`
    WHERE
        ((((SELECT 
                        `Filter_Case_Management`.`Program_Type`
                    FROM
                        `Filter_Case_Management`
                    WHERE
                        (`Filter_Case_Management`.`ROW` = 1))) IS NULL
            OR ((SELECT 
                `Filter_Case_Management`.`Program_Type`
            FROM
                `Filter_Case_Management`
            WHERE
                (`Filter_Case_Management`.`ROW` = 1)) = `a`.`Program_Type`))
            AND (CASE
            WHEN
                $mmenu = '1'
            THEN
                (((DAYOFMONTH(`a`.`A_Date`) BETWEEN '1' AND '10')
                    AND (`a`.`D_Date`) IS NULL
                    AND ((`a`.`Status` = '3')
                    OR (`a`.`Status` = '28')
                    OR (`a`.`Status` = '29')))
                    OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '1' AND '10')
                    AND (`a`.`Status` = '3')
                    AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                    OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '1' AND '10')
                    AND (`a`.`Status` = '28')
                    AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                    OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '1' AND '10')
                    AND (`a`.`Status` = '29')
                    AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                    OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '1' AND '10')
                    AND (`a`.`D_Date`) IS NULL
                    AND (`a`.`Status` = '34'))
                    OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '1' AND '10')
                    AND (`a`.`Status` = '34')
                    AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11)))
            ELSE (CASE
                WHEN
                    $mmenu = '2'
                THEN
                    (((DAYOFMONTH(`a`.`A_Date`) BETWEEN '11' AND '17')
                        AND (`a`.`D_Date`) IS NULL
                        AND ((`a`.`Status` = '3')
                        OR (`a`.`Status` = '28')
                        OR (`a`.`Status` = '29')))
                        OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '11' AND '17')
                        AND (`a`.`Status` = '3')
                        AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                        OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '11' AND '17')
                        AND (`a`.`Status` = '28')
                        AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                        OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '11' AND '17')
                        AND (`a`.`Status` = '29')
                        AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                        OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '11' AND '17')
                        AND (`a`.`D_Date`) IS NULL
                        AND (`a`.`Status` = '34'))
                        OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '11' AND '17')
                        AND (`a`.`Status` = '34')
                        AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11)))
                ELSE (CASE
                    WHEN
                        $mmenu = '3'
                    THEN
                        (((DAYOFMONTH(`a`.`A_Date`) BETWEEN '18' AND '24')
                            AND (`a`.`D_Date`) IS NULL
                            AND ((`a`.`Status` = '3')
                            OR (`a`.`Status` = '28')
                            OR (`a`.`Status` = '29')))
                            OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '18' AND '24')
                            AND (`a`.`Status` = '3')
                            AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                            OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '18' AND '24')
                            AND (`a`.`Status` = '28')
                            AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                            OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '18' AND '24')
                            AND (`a`.`Status` = '29')
                            AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                            OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '18' AND '24')
                            AND (`a`.`D_Date`) IS NULL
                            AND (`a`.`Status` = '34'))
                            OR ((DAYOFMONTH(`a`.`A_Date`) BETWEEN '18' AND '24')
                            AND (`a`.`Status` = '34')
                            AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11)))
                    ELSE (CASE
                        WHEN
                            $mmenu = '4'
                        THEN
                            (((DAYOFMONTH(`a`.`A_Date`) > '24')
                                AND (`a`.`D_Date`) IS NULL
                                AND ((`a`.`Status` = '3')
                                OR (`a`.`Status` = '28')
                                OR (`a`.`Status` = '29')))
                                OR ((DAYOFMONTH(`a`.`A_Date`) > '24')
                                AND (`a`.`Status` = '3')
                                AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                                OR ((DAYOFMONTH(`a`.`A_Date`) > '24')
                                AND (`a`.`Status` = '28')
                                AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                                OR ((DAYOFMONTH(`a`.`A_Date`) > '24')
                                AND (`a`.`Status` = '29')
                                AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                                OR ((DAYOFMONTH(`a`.`A_Date`) > '24')
                                AND (`a`.`D_Date`) IS NULL
                                AND (`a`.`Status` = '34'))
                                OR ((DAYOFMONTH(`a`.`A_Date`) > '24')
                                AND (`a`.`Status` = '34')
                                AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11)))
                        ELSE (((`a`.`D_Date`) IS NULL
                            AND ((`a`.`Status` = '3')
                            OR (`a`.`Status` = '28')
                            OR (`a`.`Status` = '29')))
                            OR ((`a`.`Status` = '3')
                            AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                            OR ((`a`.`Status` = '28')
                            AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                            OR ((`a`.`Status` = '29')
                            AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11))
                            OR ((`a`.`D_Date`) IS NULL
                            AND (`a`.`Status` = '34'))
                            OR ((`a`.`Status` = '34')
                            AND ((TO_DAYS(CURDATE()) - TO_DAYS(`a`.`D_Date`)) < 11)))
                    END)
                END)
            END)
        END))
    ORDER BY DAYOFMONTH(`a`.`A_Date`)";
                    $result = dbQuery($sql);
                    if (dbNumRows($result) > 0) {
                        ?>
                <p class="bg">
                    <label for="rcat">Select Resident</label>
                    <select id="rcat" name="rcat" onchange="autoSubmit();">
                        <option value="">-- Select Resident --</option>
                        <?php
                        //select Resident
                        $sql = "select Res_ID, FirstName as ResName, A_Date, D_Date, sw from Case_Management_Select order by FirstName";
                        $result = dbQuery($sql);
                        while ($row = dbFetchAssoc($result)) {
                            echo ("<option value=\"{$row['Res_ID']}\" " . ($rmenu == $row['Res_ID'] ? " selected" : "") .  ($resname == $row['ResName'] ? " selected" : "") . ">{$row['ResName']}  {$row['sw']} Admitted {$row['A_Date']}</option>") ;
                        }
                        ?>

                    </select>
                </p>
                <?php
                //check whether Resident was really selected and Resident ID is numeric
                if ($rmenu != '' && is_numeric($rmenu)) {
// Select FIled Reviews
			$sql="SELECT DISTINCT ID, Res_ID, (select FirstName from Residents where Res_ID = " .$rmenu.") RName, Filed_Date, Meet_Date, Filed FROM Case_Management_Filed where Res_ID=" . $rmenu." order by Filed_Date";
                    $result = dbQuery($sql);
                    if (dbNumRows($result) > 0) {
                        ?>
                        <p class="bg">
                            <label for="receive">Show <i><b>Filed</i></b> Reviews</label>
                            <select id="receive" name="receive">
                                <option value="">-- Dates Filed --</option>
                                <?php
                                //POPULATE DROP DOWN WITH DATES FROM Residents
                                while ($row = dbFetchAssoc($result)) {
                                    echo ("<option value=\"{$row['Res_ID']}\" " . ($smenu == $row['ResName'] ? " selected" : "") . ">Filed {$row['Filed_Date']} Meeting {$row['Meet_Date']}</option>");
                                }
                                ?>
                            </select>
                        </p>
                        <?php
                    }
                }
                ?>
                <p>

<div class="w3-panel w3-pale-blue w3-bottombar w3-border-blue w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">

    <input name="submit" value="Submit" type="submit" /> File Review</form></p>


            </fieldset>
        </form>
    </body>
</html>
