<?php
$ID = $_GET['edit'];
$popupName = $_GET['name'];
echo "<SCRIPT>
        alert('No Records for $popupName')
        window.location.replace('http://192.168.0.27/papa/Cabinet.php?edit=$ID');
    </SCRIPT>";  
?>
