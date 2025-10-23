<?php 
	session_start();

include('../mysqli_connect.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
$operator=$_SESSION["id"];
$function = $_GET["function"];
$comic_id = $_GET["id"];
if ($function == "edit") {
echo "<form action='edit.php?function=edited' method='POST'>";
echo "<table>";
$sql = "SELECT COMIC.ID, Comic_Name, Publisher_ID, Publisher_Name from COMIC, PUBLISHER where COMIC.Publisher_ID = PUBLISHER.ID and COMIC.ID = $comic_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>ID</td>";
echo "  <td>".$row[0]."</td>"; // not changeable
echo "</tr>";
echo "<tr>";
echo "  <td>Title</td>";
echo "  <td><input type='text' name='edited_comic_title' value='".$row[1]."'/></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Publisher:</td>";

echo "  <td><select name='edited_publisher_id' id='edited_publisher_id' >
<option value=$row[2]>$row[3]</option>";
$sql1 = "select PUBLISHER.ID as publish_id, Publisher_Name from PUBLISHER where PUBLISHER.ID not like $row[2] order by PUBLISHER.ID asc;";
$result = mysqli_query($db, $sql1);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo ("<option value=\"{$row['publish_id']}\" " . ($bmenu == $row['publish_id'] ? " selected" : "") . ">{$row['Publisher_Name']}</option>");
                                }
echo "</select><td>";
echo "</tr>";
}
echo "</table>";
echo "<input name='comic_id' value='$comic_id' type='hidden'/>";
echo "<input name='Save' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "edited") {
$edited_comic_title = $_POST["edited_comic_title"];
$edited_publisher_id = $_POST["edited_publisher_id"];
$comic_id = $_POST["comic_id"];
$sql = "update COMIC set Comic_Name = '$edited_comic_title', Publisher_ID = $edited_publisher_id where ID = $comic_id";
mysqli_query($db, $sql);
header('Location: Goals.php');
}

if ($function == "new") {
echo "<form action='edit.php?function=new_done' method='POST'>";
echo "<table>";
echo "<tr>";
echo "  <td>Title</td>";
echo "  <td><input type='text' name='new_comic_title' value=''/></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Publisher:</td>";

echo "  <td><select name='new_publisher_id' id='new_publisher_id' >
<option value=''></option>";
$sql1 = "select PUBLISHER.ID as publish_id, Publisher_Name from PUBLISHER order by PUBLISHER.ID asc;";
$result = mysqli_query($db, $sql1);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo ("<option value=\"{$row['publish_id']}\" " . ($bmenu == $row['publish_id'] ? " selected" : "") . ">{$row['Publisher_Name']}</option>");
                                }
echo "</select><td>";
echo "</tr>";

echo "</table>";
echo "<input name='Save' value='Insert' type='submit'/>";
echo "</form>";
}


if ($function == "new_done") {
$new_comic_title = $_POST["new_comic_title"];
$new_publisher_id = $_POST["new_publisher_id"];
$sql = "insert into COMIC (Comic_Name, Publisher_ID) values ('$new_comic_title', $new_publisher_id)";
mysqli_query($db, $sql);
header('Location: Goals.php');
}
?>
