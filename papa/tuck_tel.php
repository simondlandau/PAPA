<?php
include('pdo_conn.php');

$this_dir = dirname(__FILE__);

// admin's parent dir path can be represented by admin/..
$parent_dir = realpath($this_dir . '/..');

// concatenate the target path from the parent dir path
$tuck = $parent_dir . '/telegram/' . 'tuck.msg';
$tuckmsg = $parent_dir . '/telegram/' . 'tuckmsg.msg';
// concatenate the target path from the parent dir path
$target_path = $parent_dir . '/telegram/' . 'tuck.msg';

unlink($tuck);
unlink($tuckmsg);

echo "Deleted old".$tuck." Deleted old".$tuckmsg;

// open the file
//$ourFileHandle = fopen($target_path, 'w') or die("can't open file");
                
                $filename = 'tuck.msg';
                // Get backup data from MYSQL database
                $result_users = $conn->prepare('SELECT nom, Product, Quantity FROM dolibarrdebian.for_Make_Tuck_JSON ORDER BY Product');
                $result_users->execute(array('myarray'));
// Create array
            $list = array ();

            // Append results to array
            array_push($list, array("🍭 Tuck Shop Order Notification 🍯"));
            while ($row = $result_users->fetch(PDO::FETCH_ASSOC)) {
                array_push($list, array_values($row));
            }
            array_push($list, array("📛 Do NOT Purchase - Test Only. 📛"));

            // Output array into CSV file
//            $fp = fopen('php://output', 'w');
$fp = fopen($target_path, 'w') or die("can't open file");
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="'.$target_path.'"');
            foreach ($list as $ferow) {
                fputcsv($fp, $ferow);
            }

$old_path = getcwd();
chdir('/var/www/html/telegram/');
// $output = shell_exec('/bin/bash trim_t_lb.sh');
exec('/bin/bash trim_tuck.sh');
exec('chmod 777 tuckmsg.msg');
chdir($old_path);

/*$note_private = 'TELEGRAM_SENT'];
// query

$sql = "UPDATE dolibarrdebian.llx_commande_fournisseur 
        SET note_private=?
		WHERE (note_private is null
		or
		note_private <> ?)";
$q = $conn->prepare($sql);
$q->execute(array($note_private));*/
include('pdo_conn.php');
  $sql = "UPDATE dolibarrdebian.llx_commande_fournisseur  SET note_private='TELEGRAM_SENT' 		WHERE (note_private is null
		or
		note_private <> 'TELEGRAM_SENT')";

  // Prepare statement
  $stmt = $conn->prepare($sql);

  // execute the query
  $stmt->execute();

  // echo a message to say the UPDATE succeeded
  echo $stmt->rowCount() . " records UPDATED successfully";
  
  $old_path = getcwd();
chdir("/usr");
exec('telegram-cli -W server.pub -e "send_text Logistics /var/www/html/telegram/tuckmsg.msg"');
//chdir('/var/www/html/telegram/');
//exec('/bin/bash ./group.sh');
// chdir('/var/www/html/telegram/');
//  $tgfile = popen('/bin/bash tg1.sh', 'r');
// pclose($tgfile);
chdir($old_path);
echo    "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> 
        Message file Sent. </div>"; 
?>

