<?php 
	session_start();
include('../papa/mysqli_connect.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];

$sql="SELECT CFName, CLName, Signature from Counsellors where ID = $operator"; 
		$logby = mysqli_query($db,$sql);

		if (count($logby) == 1 ) {
			$n = mysqli_fetch_array($logby);
			$cfname = $n['CFName'];
			$clname = $n['CLName'];
			$Signature = $n['Signature'];
	}

$sql="SELECT Image_ID, Image_Name, Image_Type from Image_BLOBS where Image_ID = 50"; 
		$photo = mysqli_query($db,$sql);

		if (count($photo) == 1 ) {
			$n = mysqli_fetch_array($photo);
			$image = $n['Image_Name'];
			$bgtext = $n['Image_Type'];
}
?>
<!DOCTYPE html>
<html>
<head>
<script src="jquery-3.3.1.slim.min.js"></script>
<script src="popper.min.js"></script>
  <link rel="stylesheet" href="/enquiry/css/3.4.1/bootstrap.min.css">
  <script src="/enquiry/js/3.4.1/bootstrap.min.js"></script> 
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Resident Fire Drill - "));
</script>
	<script src="/enquiry/js/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>
<style>
footer {
  height: 25px; /* the footer's total height */
    background:#CCB76C;
    text-align: center;
    color: blue;
}
@media print  { .noprint  { display: none; } }
@media screen { .noscreen { display: none; } }
</style>
<div class="container">
<div class="col-md-12 head"><div class="float-right"><img src="/papa/php_pages/php_page_header.png" name="papa_Logo" align="bottom" width="303" height="94" border="0"/>

<div class="noprint">
<a href="/papa/call_papa_menu.php" target="_self" class="btn btn-primary btn-xs">Menu</a><a class="buttonhead" href="" target="_self"></font></a>
<input type="button" value="Print this page" onClick="window.print()">
</div>
    <div class="col-sm-6">
 <div class="alert alert-success">Welcome <?php echo $cfname . ". "?>
   Female Resident Fire Drill
<b>Drill Date: </b><?php echo date("d-M-Y");?>

<body>
      <?php
		$sql="SELECT 
    USER() AS `Operator`,
(SELECT CONCAT(`a`.`FirstName`, ' ', `a`.`LastName`)) AS `RName`,
(CASE
	WHEN
		LEFT(`a`.`LastName`, 4) = ('van ')
	THEN
		(SELECT 
			CONCAT(@curRow:=@curRow + 1,
			' ',
			`a`.`FirstName`,
			' ',
			LEFT(`a`.`LastName`, 1),
			MID(`a`.`LastName`, 5, 1),
			'.')
		)
	ELSE (CASE
		WHEN
			LEFT(`a`.`LastName`, 3) = 'de '
			OR LEFT(`a`.`LastName`, 3) = 'du '
		THEN
			(SELECT 
				CONCAT(@curRow:=@curRow + 1,
				' ',
				`a`.`FirstName`,
				' ',
				LEFT(`a`.`LastName`, 1),
				MID(`a`.`LastName`, 4, 1),
				'.')
			)
	ELSE (CASE
		WHEN
			LEFT(`a`.`LastName`, 2) = 'mc'
		THEN
			(SELECT 
				CONCAT(@curRow:=@curRow + 1,
				' ',
				`a`.`FirstName`,
				' ',
				LEFT(`a`.`LastName`, 1),
				MID(`a`.`LastName`, 3, 1),
				'.')
			)
	ELSE (SELECT 
			CONCAT(@curRow:=@curRow + 1,
				' ',
				`a`.`FirstName`,
				' ',
				LEFT(`a`.`LastName`, 1),
				'.')
			)
	END)
        END)
			END) AS `FName`,
    `a`.`D_Date` AS `D_Date`,
    (SELECT 
            `Enquiry`.`Male_Female`
        FROM
            `Enquiry`
        WHERE
            (`a`.`Res_ID` = `Enquiry`.`Resident_Number`)) AS `MF`,
    (TO_DAYS(CURDATE()) - TO_DAYS(`a`.`A_Date`)) AS `DIP`,
        (CASE
        WHEN
            ISNULL((SELECT 
                            CONCAT(`Rooms`.`Block`,
                                        ', ',
                                        `Rooms`.`Room`,
                                        ', ',
                                        `Rooms`.`Bed`)
                        FROM
                            `Rooms`
                        WHERE
                            (`Rooms`.`Res_ID` = `a`.`Res_ID`)))
        THEN
            (SELECT 
                    `Status`.`Status`
                FROM
                    `Status`
                WHERE
                    (`Status`.`ID` = `a`.`Status`))
        ELSE (SELECT 
                CONCAT(`Rooms`.`Block`,
                            ', ',
                            `Rooms`.`Room`,
                            ', ',
                            `Rooms`.`Bed`)
            FROM
                `Rooms`
            WHERE
                (`Rooms`.`Res_ID` = `a`.`Res_ID`))
    END) AS `Location`,
    CURDATE() as `repdate`
    FROM
    `Residents` `a`
        JOIN
    (SELECT @curRow:=0) r
WHERE
    (ISNULL(`a`.`D_Date`)
        AND ((`a`.`Status` = 3)
        OR (`a`.`Status` = 28)
        OR (`a`.`Status` = 29)
        OR (`a`.`Status` = 34))
        AND ((SELECT 
            `Enquiry`.`Male_Female`
        FROM
            `Enquiry`
        WHERE
            (`a`.`Res_ID` = `Enquiry`.`Resident_Number`)) = 'Female'))
ORDER BY CONCAT(`a`.`FirstName`, ' ', `a`.`LastName`);";      

$result = mysqli_query($db, $sql); // using mysqli_query instead
?>
<form>
    <table width='100%' border=0>
        
            <td>Name</td>
            <td>Location </td>
            <td>Present </td>
            
        </tr>
        <?php 
     
        while($res = mysqli_fetch_array($result)) {  ?>
            <tr>
            <td><input type="text" id="ResName" name="ResName" readonly value="<?php echo $res['RName'] ?>"></td>
            <td><input type="text" id="Location" name="Location" readonly value="<?php echo $res['Location'] ?>"></td>
            <td><input type="checkbox" name="checkbox_name" value="checkox_value"></td>
</tr>                    
<?php }?>
    </table>
</form>
<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa All Rights Reserved.</div>
</footer>
</body>
</html>
