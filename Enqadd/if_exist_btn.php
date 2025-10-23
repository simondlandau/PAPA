<?php
    $conn = mysql_connect("localhost","root","");
    mysql_select_db("smart_train",$conn);
    $result = mysql_query("SELECT * FROM station");
?>

<?php
    while($row = mysql_fetch_array($result)) {
   ?>
  <tr>
    <td> <?php echo $row["id"];?> </td>
    <td> <?php echo $row["thailand"];?> </td>
    <td> <?php echo $row["malaysia"];?> </td>
    <td>
      <div class="btn-group" >
          <?php if(empty($row["thailand"]) && empty($row["malaysia"]) ){?>
              <a href="add_station.php?id=<?php echo $row["id"];?>">
                  <button onclick="myFunction()" type="button" class="btn btn-warning">Add</button>
              </a>
          <?php }?>
          <a href="update_station.php?id=<?php echo $row["id"];?>">
              <button onclick="myFunction()" type="button" class="btn btn-warning">Update</button>
          </a>
          <a><button type="button" class="btn btn-warning">Delete</button></a>
          <?php if(isset($message)) { echo $message; } ?>
      </div>
    </td>
  </tr>
 <?php } ?>
