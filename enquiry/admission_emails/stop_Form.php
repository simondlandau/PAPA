<?php 
	session_start();
// Check if the user is logged in, if not then redirect him to login page
//if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
  //  header("location: /papa/login/login.php");
    //exit;
    //}
                                $_SESSION["loggedin"] = true;

?>
<?php 
include('/var/www/html/papa/mysqli_connect.php');

	if (isset($_GET['id'])) {
		$ID = $_GET['id'];
		$sql="SELECT 
	`ID`, 
	`FirstName`,
	(select
		`Cont1_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `CallName`,
    (select
		`Cont1_Email`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `CallEmail`

FROM `Enquiry`
where isnull(`Resident_Number`)
and ID = $ID";
		$record = mysqli_query($db,$sql);

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$ID = $n['ID'];
			$FirstName = $n['FirstName'];
			$CallName = $n['CallName'];
			$CallEmail = $n['CallEmail'];
		}

	}

     	$sql="UPDATE 
Enquiry 
SET
Keep = '3'
 WHERE ID = '$ID';";
		mysqli_query($db, $sql);
		$_SESSION['message'] = "<i>" . "Signature Updated!" . "</i>"; 

?>
<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
    <style>
      html, body {
      min-height: 100%;
      }
      body, div, form, input, select, textarea, p { 
      padding: 0;
      margin: 0;
      outline: none;
      font-family: Roboto, Arial, sans-serif;
      font-size: 14px;
      color: #666;
      line-height: 20px;
      }
      h1 {
      position: absolute;
      margin: 0;
      font-size: 36px;
      color: #fff;
      z-index: 2;
      }
      .testbox {
      display: flex;
      justify-content: center;
      align-items: center;
      height: inherit;
      padding: 20px;
      }
      form {
      width: 50%;
      padding: 20px;
      border-radius: 6px;
      background: #fff;
      box-shadow: 0 0 20px 0 #333; 
      }
      .banner {
      position: relative;
      height: 75px;
      background-image: url("/papa/Images/apply_header.jpg");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      }
      .banner::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.4); 
      position: absolute;
      width: 100%;
      height: 100%;
      }
      .bannerh {
      position: relative;
      height: 50px;
      background-image: url("/papa/Images/apply_header.png");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      }
      .bannerh::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.4); 
      position: absolute;
      width: 100%;
      height: 100%;
      }
      input, textarea, select {
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 3px;
      }
      input {
      width: calc(50% - 10px);
      padding: 5px;
      }
      select {
      width: 25%;
      padding: 7px 0;
      background: transparent;
      }
      textarea {
      width: calc(50% - 12px);
      padding: 5px;
      }
      .item:hover p, .item:hover i, .question:hover p, .question label:hover, input:hover::placeholder {
      color: blue;
      }
      .item input:hover, .item select:hover, .item textarea:hover {
      border: 1px solid transparent;
      box-shadow: 0 0 6px 0 #333;
      color: #333;
      }
      .item {
      position: relative;
      margin: 10px 0;
      }
      input[type="time"]::-webkit-inner-spin-button {
      margin: 2px 22px 0 0;
      }
      input[type=radio], input.other {
      display: none;
      }
      label.radio {
      position: relative;
      display: inline-block;
      margin: 5px 20px 10px 0;
      cursor: pointer;
      }
      .question span {
      margin-left: 30px;
      }
      label.radio:before {
      content: "";
      position: absolute;
      top: 2px;
      left: 0;
      width: 15px;
      height: 15px;
      border-radius: 50%;
      border: 2px solid #ccc;
      }
      #radio_5:checked ~ input.other {
      display: block;
      }
      input[type=radio]:checked + label.radio:before {
      border: 2px solid #444;
      background: #444;
      }
      label.radio:after {
      content: "";
      position: absolute;
      top: 7px;
      left: 5px;
      width: 7px;
      height: 4px;
      border: 3px solid #fff;
      border-top: none;
      border-right: none;
      transform: rotate(-45deg);
      opacity: 0;
      }
      input[type=radio]:checked + label:after {
      opacity: 1;
      }
      .btn-block {
      margin-top: 2px;
      text-align: center;
      }
      button {
      width: 125px;
      padding: 5px;
      border: none;
      border-radius: 5px; 
      color: white;
      background: blue;
      font-size: 14px;
      cursor: pointer;
      }
      button:hover {
      color:blue;
      background: lightblue;
      }
      @media (min-width: 568px) {
      .name-item, .city-item {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      }
      .name-item input, .city-item input {
      width: calc(50% - 20px);
      }
      .Age select {
      width: calc(50% - 8px);
      }
footer {
  width:100%;
  background-color:lightgrey;
  min-height:65px;    
}
.column {
  width:30%;
  background-color:lightgrey;
  height:65px;
  float:left;
  margin:0 10px;
}
#footer-content {
    background:#CCB76C;
  font-size: 10pt;
  height:10px;
    padding: 1em 0;
    text-align: center;
    color: blue;
}
#meta-links {
 width:100%;
 background-color:#75f3a1;
 float:right;   
 height:20px;
}
      }
    </style>
<script>
(function titleScroller(text) {
    document.title = text;
    setTimeout(function () {
        titleScroller(text.substr(1) + text.substr(0, 1));
    }, 500);
}(" - papa Application - "));
</script>
	<script src="js/jquery.min.js"></script>

 <link rel="shortcut icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
<link rel="icon" href="/papa/Images/papaicon.ico" type="image/x-icon">
</head>

<body>
    <div class="testbox">
  <form id="SignupForm" class="form" method = "post" action="apply_web_server_sig.php">
        <div class="banner">
<!--	<h1> Resident Application</h1> -->
	</div>
	
        <div class="bannerh">
	<h1> Resident Application</h1>
	</div>
        <div class="item">
	<p><strong><?php echo "Dear " . $CallName . "."?></strong></p></br>
	</p>Thank you for your recent enquiry to papaTreatment Centre regarding <?php echo $FirstName?>.</p><br>
	<p>Your email address, <i><?php echo $CallEmail?></i>, has been removed from our mailing list, but you are welcome to contact one of our therapeutic team should you wish to discuss the care of your loved one.</p></br>
	<p>Yours faithfully</br>
	The papa Treatment Team.</p>
<footer id="footer">
       <div class="column"><font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">papa Treatment Centre (Pty) Ltd</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">Registration NO.: 2016/389249/07</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">Boekenhoutskloof, Kampersrus AH</font></div>
        <div class="column"></div>
        <div class="column"><font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">Tel: +27711001639</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">info@jahara.co.za</font></br>
       <font face="Arial, sans-serif"><font style="font-size: 8pt"><font color="#808080">www.jahara.co.za</font></div>
        <div id="meta-links">

  <div id="footer-content">© 2021 papa </a> All Rights Reserved.</div></div>
</footer>
</body>
</html>
<!-- partial -->
	<script src="js/jquery-2.1.3.min.js"></script> 
  <script  src="apply_web_js.js"></script> 

</body>
</html>
