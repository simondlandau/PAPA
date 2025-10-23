<?php
  session_start();
?>
<?php

require 'configclr.php';  // Database connection
//////// End of connecting to database ////////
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
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<SCRIPT language=JavaScript>
function reload(form)
{
var val=form.cat.options[form.cat.options.selectedIndex].value;
self.location='clr.php?cat=' + val ;
}

</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="form1.css" rel="stylesheet">

    </head>
    <body>
<div class="ex2"><img src="https://192.168.0.133/CaseFiling/headder.png" style="width:25%;"><br/>
<div class="w3-panel w3-pale-green w3-bottombar w3-border-green w3-border w3-text-blue" style="text-shadow:1px 1px 0 #444">
  <p>Select Resident for Case Management FIling.</p></div>


<?Php

@$cat=$_GET['cat']; // Use this line or below line if register_global is off
if(strlen($cat) > 0 and !is_numeric($cat)){ // to check if $cat is numeric data or not. 
echo "Data Error";
exit;
}



///////// Getting the data from Mysql table for first list box//////////
$quer2="select Week_ID,WeekName from Case_Management_Week order by Week_ID"; 
///////////// End of query for first list box////////////

/////// for second drop down list we will check if category is selected else we will display all the subcategory///// 
if(isset($cat) and strlen($cat) > 0){


//$quer="SELECT DISTINCT WeekName FROM Case_Management_Week where Week_ID=$cat order by Week_ID"; 

$quer="SELECT 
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
                $cat = '1'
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
                    $cat = '2'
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
                        $cat = '3'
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
                            $cat = '4'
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



}else{$quer="SELECT DISTINCT Res_ID FROM Residents WHERE D_Date IS NOT NULL order by Res_ID"; } 
////////// end of query for second subcategory drop down list box ///////////////////////////

echo "<form method=post name=f1 action='dd-check.php'>";
/// Add your form processing page address to action in above line. Example  action=dd-check.php////
//////////        Starting of first drop downlist /////////
echo "<select name='cat' onchange=\"reload(this.form)\"><option value=''>Select Week</option>";
foreach ($select_db->query($quer2) as $noticia2) {
if($noticia2['Week_ID']==@$cat){echo "<option selected value='$noticia2[Week_ID]'>$noticia2[WeekName]</option>"."<BR>";}
else{echo  "<option value='$noticia2[Week_ID]'>$noticia2[WeekName]</option>";}
}
echo "</select>";
//////////////////  This will end the first drop down list ///////////

//////////        Starting of second drop downlist /////////
echo "<select name='subcat'><option value=''>Select Resident</option>";
foreach ($select_db->query($quer) as $noticia) {
echo  "<option value='$noticia[Res_ID]'>$noticia[FirstName]</option>";
}
echo "</select>";
//////////////////  This will end the second drop down list ///////////
//// Add your other form fields as needed here/////
echo "<input type=submit value=Submit>";
echo "</form>";
?>
<br><br>
<a href=clr.php>Reset and start again</a>
<br><br>
<center><a href='http://www.plus2net.com' rel="nofollow">Case Management Filing</a></center> 
</body>

</html>
