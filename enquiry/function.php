<?php 
// ***unlink t.msg***
$old_path = getcwd(); 
chdir('/var/www/html/telegram/');
    unlink('/var/www/html/telegram/t.msg');
    unlink('/var/www/html/telegram/t_lb.msg');
chdir($old_path);

    include("/var/www/html/papa/conn.php");
$result = mysqli_query($conn,"call papa.New_Admission_Make_JSON()");
      $maxsize = 262144000; // 250MB
if ($result){
echo    "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> 
        Message file created, you may now send. </div>"; 
}

else {
    echo "The query failed because of: " . mysqli_error($conn); 
}

$old_path = getcwd();
chdir('/var/www/html/telegram/');
exec('/bin/bash trim_t_lb.sh');
exec('chmod 777 t.msg');
chdir($old_path);

//***TESTING REMOVE START
//$old_path = getcwd();
//chdir('/var/www/html/usr/bin');
exec_timeout('../usr/bin/telegram-cli -W server.pub -e "send_text Simon_Landau ../telegram/t.msg"', '1');
// chdir('/var/www/html/telegram/');
//  $tgfile = popen('/bin/bash tg1.sh', 'r');
// pclose($tgfile);
//chdir($old_path);
echo    "<div style='text-align: center; background: #4CB974;  
        padding: 0px; font-size: 32px; color: #fff'> 
        Message file Sent. </div>"; 
//***TESTING REMOVE END

/**
 * Execute a command and return it's output. Either wait until the command exits or the timeout has expired.
 *
 * @param string $cmd     Command to execute.
 * @param number $timeout Timeout in seconds.
 * @return string Output of the command.
 * @throws \Exception
 */
function exec_timeout($cmd, $timeout) {
  // File descriptors passed to the process.
  $descriptors = array(
    0 => array('pipe', 'r'),  // stdin
    1 => array('pipe', 'w'),  // stdout
    2 => array('pipe', 'w')   // stderr
  );

  // Start the process.
  $process = proc_open('exec ' . $cmd, $descriptors, $pipes);

  if (!is_resource($process)) {
    throw new \Exception('Could not execute process');
  }

  // Set the stdout stream to none-blocking.
  stream_set_blocking($pipes[1], 0);

  // Turn the timeout into microseconds.
  $timeout = $timeout * 10000;

 // Output buffer.
  $buffer = '';

  // While we have time to wait.
  while ($timeout > 0) {
    $start = microtime(true);

    // Wait until we have output or the timer expired.
    $read  = array($pipes[1]);
    $other = array();
    stream_select($read, $other, $other, 0, $timeout);

    // Get the status of the process.
    // Do this before we read from the stream,
    // this way we can't lose the last bit of output if the process dies between these     functions.
    $status = proc_get_status($process);

    // Read the contents from the buffer.
    // This function will always return immediately as the stream is none-blocking.
    $buffer .= stream_get_contents($pipes[1]);

    if (!$status['running']) {
      // Break from this loop if the process exited before the timeout.
      break;
    }

    // Subtract the number of microseconds that we waited.
    $timeout -= (microtime(true) - $start) * 1000000;
  }

  // Check if there were any errors.
  $errors = stream_get_contents($pipes[2]);

  if (!empty($errors)) {
    throw new \Exception($errors);
  }

  // Kill the process in case the timeout expired and it's still running.
  // If the process already exited this won't do anything.
  proc_terminate($process, 9);

  // Close all streams.
  fclose($pipes[0]);
  fclose($pipes[1]);
  fclose($pipes[2]);

  proc_close($process);

  return $buffer;
}
?>
