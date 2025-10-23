<!DOCTYPE html>
<html>
    <head>
        <title>PHP MySQL Stored Procedure Demo 1</title>
        <link rel="stylesheet" href="css/table.css" type="text/css" />
    </head>
    <body>
        <?php
        require '/var/www/html/papa/conn.php';

mysqli_multi_query ($conn, "CALL New_Admission_Clear_HTML()") OR DIE (mysqli_error($conn));

echo "Clear HTML";
$conn->close();

        require 'config-mysqli.php';
mysqli_multi_query ($conn, "CALL New_Admission_Make_HTML()") OR DIE (mysqli_error($conn));

echo "Make HTML";
$conn->close();

        require 'config-mysqli.php';
mysqli_multi_query ($conn, "CALL New_Admission_Send_PHP()") OR DIE (mysqli_error($conn));

echo "Send HTML";
$conn->close();

        require 'config-mysqli.php';
	$sql="UPDATE Residents SET Residents.Info_Sent = 1 WHERE isnull(Residents.Info_Sent)";
if (mysqli_query($conn, $sql)) {
} else {
    echo "Error updating Admission Date: " . mysqli_error($conn) . "<br>" . "<br>";
}

echo "Clear NULL";
$conn->close();

?>
    </body>
</html>


