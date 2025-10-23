<?php 
	session_start();
?>
<?php
$csql="SELECT DISTINCT `ID` as `Prev_Clr_File_ID`, `CFName` as `Prev_Clr` FROM `papa`.`Counsellors` where isnull(`L_Date`) and (`Status` = 9 or `Status` = 10 or `ID` = 5) order by CFName;";
                    $cresult = mysqli_query($conn,$csql);
                                //POPULATE DROP DOWN WITH NAMES FROM Country
                                while ($crow = mysqli_fetch_array($cresult)){
                                    echo ("<option value=" . $crow['Prev_Clr_File_ID'] . ">" . $crow['Prev_Clr'] . "</option>");
                                }
                                
 ?>
