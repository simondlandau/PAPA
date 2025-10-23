<?php
// The basic Signature Pad HTML template
//  with the addition of server side validation error messages
?>
<?php
include("/var/www/html/papa/mysqli_connect.php");
?>
<?php
		$sql="SELECT 
				`id`, `signator`, `signature`
			from
				`signatures`
			where
				`signatures`.`id` = 28;";

		$record = mysqli_query($db,$sql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$id = $n['id'];
			$name = $n['signator'];
			$output = $n['signature'];
			}
?>
<form method="post" action="index.php" class="sigPad">
  <?php if (isset($errors['output'])) : ?>
  <p class="error">Please sign the document</p>
  <?php endif; ?>
  <?php if (isset($errors['name'])) : ?>
  <p class="error">Please enter your name</p>
  <?php endif; ?> 
    <label for="name" ><?php echo " This SIgnature: " . $name; ?></label>
<!--     <input type="text" name="name" id="name" class="name<?php echo (isset($errors['name'])) ? ' error' : ''; ?>" value="<?php echo $name; ?>">-->
  <p class="drawItDesc">Draw your signature</p>
  <ul class="sigNav">
    <li class="drawIt"><a href="#draw-it" >Draw It</a></li>
<!--    <li class="clearButton"><a href="#clear">Clear Signature</a></li>
  </ul>-->
  <div class="sig sigWrapper">
    <div class="typed"></div>
    <canvas class="pad" width="198" height="55"></canvas> 

    <input type="hidden" name="output" class="output" value="<?php echo $output; ?>">
    <input type="hidden" name="name" class="name" value="<?php echo $name; ?>">

 </div>
  <button type="submit">Display Saved Signature.</button>
</form>
