<?php 
try {
    $pdo = new PDO("mysql:host=192.168.0.27;dbname=papa", "demo", "demo");

    $sql = "SELECT 
	`client_id`,
    `client_name`,
    `reg_no`,
    `footer_line_3`,
    `tel_mobile`,
    `tel_land`,
    `email`,
    `web`,
    `post_code`,
    `logo`
FROM 
	`papa`.`client`
where
	`client_id` = 1;";

    $q = $pdo->query($sql);
    $q->setFetchMode(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Could not connect to the database $dbname :" . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>PHP MySQL Query Data Demo</title>
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
    </head>
    <body>
        <div id="container">
            <h1>Employees</h1>
            <table class="table table-bordered table-condensed">
                <thead>
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Job Title</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $q->fetch()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['client_name']) ?></td>
                            <td><?php echo htmlspecialchars($row['web']); ?></td>
                            <td><?php echo htmlspecialchars($row['post_code']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
    </body>
</div>
</html>
