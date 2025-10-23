 <?php 
	session_start();

include('server.php');

$sql="SELECT 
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
		$client = mysqli_query($db,$sql);
			$n = mysqli_fetch_array($client);
			$client_name = $n['client_name'];

	 ?>
	
 <div id="footer-content">© 2020-<?php echo date("Y") . " " . $client_name;?> All Rights Reserved.</div>
