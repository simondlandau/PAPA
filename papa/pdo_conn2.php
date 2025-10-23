<?php
$servername = "localhost";
$username = "demo";
$password = "demo";

try {
  $conn = new PDO("mysql:host=$servername;dbname=dolibarrdebian", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  echo "Connected successfully";

$sth = $conn->prepare("SELECT Product, Quantity FROM dolibarrdebian.for_Make_Tuck_JSON;");
$sth->execute();

/* Exercise PDOStatement::fetch styles */
print("PDO::FETCH_OBJ: ");
print("Return next row as an anonymous object with column names as properties\n");
$result = $sth->fetch(PDO::FETCH_OBJ);
print $result->name?><br><?php;
?><br><?php

print("PDO::FETCH_ASSOC: ");
print("Return next row as an array indexed by column name\n");
$result = $sth->fetch(PDO::FETCH_ASSOC);
print_r($result)?><br><?php;
?><br><?php

print("PDO::FETCH_BOTH: ");
print("Return next row as an array indexed by both column name and number\n");
$result = $sth->fetch(PDO::FETCH_BOTH);
print_r($result)?><br><?php;
?><br><?php


print("PDO::FETCH_LAZY: ");
print("Return next row as an anonymous object with column names as properties\n");
$result = $sth->fetch(PDO::FETCH_LAZY);
print_r($result)?><br><?php;
?><br><?php

} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
?>

<?php
function readDataForwards($dbh) {
    $sql = 'SELECT nom, Product, Quantity FROM dolibarrdebian.for_Make_Tuck_JSON ORDER BY Product';
    $stmt = $dbh->prepare($sql, array(PDO::ATTR_CURSOR => PDO::CURSOR_SCROLL));
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_NUM, PDO::FETCH_ORI_NEXT)) {
        $data = $row[0] . "\t" . $row[1] . "\t" . $row[2] . "\n";
        print $data;
    }
}
function readDataBackwards($dbh) {
    $sql = 'SELECT nom, Product, Quantity FROM dolibarrdebian.for_Make_Tuck_JSON ORDER BY Product';
    $stmt = $dbh->prepare($sql, array(PDO::ATTR_CURSOR => PDO::CURSOR_SCROLL));
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_NUM, PDO::FETCH_ORI_LAST);
    do {
        $data = $row[0] . "\t" . $row[1] . "\t" . $row[2] . "\n";
        print $data;
    } while ($row = $stmt->fetch(PDO::FETCH_NUM, PDO::FETCH_ORI_PRIOR));
}

print "Reading forwards:\n";
readDataForwards($conn);

print "Reading backwards:\n";
readDataBackwards($conn);
?>
