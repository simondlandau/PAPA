<?php 
	session_start();
?>
<?php
$servername = "192.168.0.27";
$username = "demo";
$password = "demo";
$dbname = "papa";

// Create connection
$db = new mysqli($servername, $username, $password, $dbname, 3306);
// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

?><?php
$lsql="SELECT 
`ID` as `Snap_ID`,
	(select
		`CFName`
	from
		`Counsellors`
	where
		`Counsellors`.`ID` = `Clr_Res_Snapshot`.`Clr_ID`) as `Clr`,
	`Date` as `Allocated`
 FROM 
	`papa`.`Clr_Res_Snapshot`
 where
	`Clr_Res_Snapshot`.`Res_ID` = 25
 order by `Date` asc;";
                    $lresult = mysqli_query($db,$lsql);
                                while ($lrow = mysqli_fetch_array($lresult)) { ?>
			<td><?php echo $lrow['Clr']; ?></td>
			<td><?php echo $lrow['Allocated']; ?></td>
	<?php } ?>
                                
 
