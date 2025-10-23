<?php 
	session_start();
	include('/var/www/html/papa/database.php');
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /papa/login/login.php");
    exit;
}
?>
<?php
include('/var/www/html/papa/mysqli_connect.php');
$operator=$_SESSION["id"];
	if (isset($_GET['edit'])) {
		$ID = $_GET['edit'];
		}
$sql="SELECT 
		`ID`,
		(select 
			`ID_Res_ID`
		from
			`ID_Res_ID`
		where
			`ID_Res_ID`.`Enq_ID` = `Enquiry`.`ID`) as `ID_Res_ID`,
		(select
			`Salutation`
		from
			`send_Enquiry_use`
		where
			`send_Enquiry_use`.`ID` = 1) as `Salutation`,
		(select
			`Cont1_Name`
		from
			`Contact_Information`
		where
			`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `Cont1_Name`,
		(select
			`Cont1_EMail`
		from
			`Contact_Information`
		where
			`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `Cont1_EMail`,
		(select
			`Subject`
		from
			`send_Enquiry_use`
		where
			`send_Enquiry_use`.`ID` = 1) as `Subject`,
		(select
			`Pointer`
		from
			`send_Enquiry_use`
		where
			`send_Enquiry_use`.`ID` = 1) as `Pointer`,
		(select
			`Tail`
		from
			`send_Enquiry_use`
		where
			`send_Enquiry_use`.`ID` = 1) as `Tail`

	 from 
	 	`Enquiry`
	 where 
	 	`Enquiry`.`ID` = $ID;";

		$send = mysqli_query($db,$sql);

		if (count($send) == 1 ) {
			$n = mysqli_fetch_array($send);
			$Enq_ID = $n['ID'];
			$ID_Res_ID = $n['ID_Res_ID'];
			$Salutation = $n['Salutation'];
			$Cont1_Name = $n['Cont1_Name'];
			$Cont1_EMail = $n['Cont1_EMail'];
			$Subject = $n['Subject'];
			$Pointer = $n['Pointer'];
			$Tail = $n['Tail'];
		
}
?>
<html>
<head>
<link rel="stylesheet" href="/enquiry/css/3.4.1/bootstrap.min.css" > 
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - PAPA - Compose email - "));
</script>
	<script src="js/jquery.min.js"></script>
 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">

      <style>
#form_container
{
	padding:15px 5px;
	margin-top:5px;
	background: rgba(0,0,0,0.5);	
	color:#fff;
}
body
{
	background-color: #000;
	background-image: url("images/stduio-2035349_1280.jpg");
	background-size: cover;
	background-repeat:no-repeat;

}
.upload-btn-wrapper 
{
  position: relative;
  overflow: hidden;
  display: inline-block;
  margin-bottom: -50px; /* the bottom margin is the negative value of the footer's total height */
}

.upload-btn-wrapper input[type=file] 
{
  font-size: 100px;
  position: absolute;
  left: 0;
  top: 0;
  opacity: 0;
  margin-bottom: -50px; /* the bottom margin is the negative value of the footer's total height */
}
#footer {
  height: 50px; /* the footer's total height */
}

#footer-content {
    background:#CCB76C;
    padding: 1em 0;
    text-align: center;
    color: blue;
}

</style>
          <style>
        #orig_article_block {
        position:relative;
        left:100px;
        bottom:0px;
        height:60px;
        width:100%;
        background:#222;
        color:#fff;
        padding: 10px;
        }
        #orig_article_block a
        {
          color:#fff;
          text-decoration: underline;
        }

        /* IE 6 */
        * html #orig_article_block {
        position:absolute;
        top:expression((0-(footer.offsetHeight)+(document.documentElement.clientHeight ? document.documentElement.clientHeight : document.body.clientHeight)+(ignoreMe = document.documentElement.scrollTop ? document.documentElement.scrollTop : document.body.scrollTop))+'px');
        }
      </style>
        </head>
      <div class="container">
        <div class="row">
    <div class="col-md-6 " id="form_container">
        <h2><?php echo $_SESSION['username']?></h2>
        <p>
           Please compose your message to be sent with the documents.
        </p>
          <form class="form" method = "post" action="/enquiry/admission_emails/sendemail.php" class="container">

            <div class="row">
                <div class="col-sm-2 form-group">
                    <label for="name">
                        Salutation:</label>
                    <input type="text" class="form-control" id="Salutation" name="Salutation" required value="<?php echo $Salutation; ?>">
                </div>
                <div class="col-sm-4 form-group">
                    <label for="Cont1_Name">
                        Name:</label>
                    <input type="text" class="form-control" id="Cont1_Name" name="Cont1_Name" required value="<?php echo $Cont1_Name; ?>">
                </div>
                </div>
            <div class="row">
                <div class="col-sm-6 form-group">
                    <label for="name">
                        Email and documents being sent to:</label>
                    <input type="email" class="form-control" id="Cont1_EMail" name="Cont1_EMail" required value="<?php echo $Cont1_EMail; ?>">
                </div>
                <div class="col-sm-6 form-group">
                    <label for="Subject">
                        Subject:</label>
                    <input type="text" class="form-control" id="Subject" name="Subject" required value="<?php echo $Subject; ?>">
                </div>
            <div class="row">
                <div class="col-sm-12 form-group">
                    <label for="Message">
                        Message:</label>
                    <textarea class="form-control" type="textarea" id="Message" name="Message" rows="10"></textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 form-group">
                    <label for="Pointer">
                        Link Note:</label>
                    <textarea class="form-control" type="textarea" id="Pointer" name="Pointer" rows="2" required value=""><?php echo $Pointer; ?></textarea>
                </div>
                <div class="col-sm-8 form-group">
                    <label for="Tail">
                        Signed:</label>
                    <textarea type="text" class="form-control" id="Tail" name="Tail"  rows="2" required value=""><?php echo $Tail; ?></textarea>
            </div>
            </div>

            	<input type="hidden" name="Enq_ID" value="<?php echo $Enq_ID; ?>">
            	<input type="hidden" name="ID_Res_ID" value="<?php echo $ID_Res_ID; ?>">

            <div class="row">
                <div class="col-sm-12 form-group">
                    <button type="submit" class="btn btn-lg btn-default pull-right" >Send &rarr;</button>
                </div>
            </div>

        </form>
    </div>
</div>
      </div>
      
<footer id="footer">
  <div id="footer-content">© 2020-<?php echo date("Y");?> papa All Rights Reserved.</div>
</footer>

  </body>
</html>
