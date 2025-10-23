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
$function = $_GET["function"];
$goal_id = $_GET["id"];
$resid = $_GET["resid"];
if ($function == "edit") {
echo "<form action='edit.php?function=edited' method='POST'>";
echo "<table>";
$sql = "select 
	`id`, 
    `Res_ID`, 
    `Treatment_Goals`, 
    date(`completed`) as `completed`
    from `Treatment_Goals` where `Treatment_Goals`.`id` = $goal_id;";
$stmt = mysqli_query($db, $sql);
while ($row = mysqli_fetch_row($stmt)) {
echo "<tr>";
echo "  <td>Treatment Goal</td>";
echo "  <td><input type='text' name='edited_treatment_goal' value='".$row[2]."'/></td>"; // changeable
echo "</tr>";
 
echo "<tr>";
echo "  <td>Achieved</td>";
echo "  <td><input type='date' name='edited_complete_date' value='".$row[3]."'/></td>"; // changeable
echo "</tr>";
}
echo "</table>";
echo "<input name='goal_id' value='$goal_id' type='hidden'/>";
echo "<input name='resid' value='$resid' type='hidden'/>";
echo "<input name='Update' value='Update' type='submit'/>";
echo "</form>";
}
if ($function == "edited") {
$resid = $_POST["resid"];
$edited_treatment_goal = $_POST["edited_treatment_goal"];
$edited_complete_date = $_POST["edited_complete_date"];
$goal_id = $_POST["goal_id"];
$edited_complete_date = !empty($edited_complete_date) ? "'$edited_complete_date'" : "NULL";
$sql = "update `Treatment_Goals` set `Treatment_Goals` = '$edited_treatment_goal', completed = $edited_complete_date where ID = $goal_id";
mysqli_query($db, $sql);
//echo $sql . "resid " . $resid;
header('Location: Goals.php?resid=' . $resid);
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
