<?php
// Fix Api Whatsapp on Desktops
// Dev: Jean Livino
// insert the text and message
$phone = '27607275247';
$message = '🚯 *_PAPA New Resident Admission Notification_*

Patient Name: Pop Eye
File Number: CR/21/5014
Gender: Male
Admission: 05/01/21
Age: 85
Marital: Single
Program: 6 Month Program
Counsellor: Unassigned
Drugs of Choice: Other
Contact name: O.Oyle
Relation: Fiancee
Mobile: 555 12345
Email: olive@olye.disney
Sponsor: W.Disney
Relation: Employer
Mobile: 055 12345
Email: walt@disney.la
Eating: Excessive Spinach Intake				
Behaviours: Aggression		
History: Warner Bros.				
Previous Doctor: E. Fudd
Current Medication: Stilnox		
Chronic Conditions: Pipe Smoking		
Chronic Medication: Nicorrettes		
Recent Medication: Malaquin		
Reoccurring Symptoms: Neuralgia		
Disability: Permanent Squint, enlarged forearms		
Medical Aid: Loony Tunes
Number: 123456';
// DO NOT EDIT BELOW
$message = urlencode($message);
$message = str_replace('+','%20',$message);
$devicesmobile = ["iPhone", "Android", "webOS", "BlackBerry", "iPad", "iPod"];
// check if is a mobile
$isMobile = false;
foreach ($devicesmobile as $key => $device) {
if (strpos($_SERVER['HTTP_USER_AGENT'],$device)){
$isMobile = true;
break;
}
}
if ($ismobile){
header('Location: whatsapp://send?phone='.$phone.'&text='.$message);
//OR
echo "<script>window.location='whatsapp://send?phone='.$phone.'&text='.$message</script>";
}
// all others
else {
header('Location: https://web.whatsapp.com/send?phone='.$phone.'&text='.$message);
//OR
echo "<script>window.location='https://web.whatsapp.com/send?phone='.$phone.'&text='.$message</script>";
}
