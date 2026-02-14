<html>
<head>
<link href="https:fonts.googleapis.com/css?family=Open+Sans:400,400i,600&display=swap" rel="stylesheet" />
<link href="https:fonts.googleapis.com/css?family=Roboto+Condensed:400,700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https:cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
</head>
<?php
include('lib/config.php');
$site_email=get_symbol($res_setting[0]["web_email"]); 
$table_mail="`".DB_PREFIX."_mail`";
$sql_mail="select * from $table_mail";
$res_mail=$db_cms->select_query_with_rows($sql_mail);
$twilio_number = "+12057843507";  
$whatsapp_number="+14155238886";
$website=$_POST['website'];
$track_toemail="info@sghometuitions.com";
$track_fromemail="no-replytrack@sghometuitions.com";

// contact form
if(isset($_POST["btn_Submit"]))
{
$subject = "Students Gate | Contact Details";
$track_body=$db_cms->sendtrack($_POST);
//$db_cms->send($track_toemail, $track_fromemail, $subject, $track_body, "Tuition");
$name=$db_cms->removeQuote(get_entity($_POST['txt_Name']));
$mobile=$db_cms->removeQuote(get_entity($_POST['txt_Phone']));
$email=$db_cms->removeQuote(get_entity($_POST['txt_Email']));
$message=$db_cms->removeQuote(get_entity($_POST['txt_Msg']));

if($email != ""){
	
	if(preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$email)){
		$email_chk="0";
	}
	else{
	 	$email_chk="1";
	}
}
if(preg_match('/^[6-9]{1}[0-9]{9}$/',$mobile))
{
 $mob_chk="0";	
}
else{
 $mob_chk="1";		
}
if($name == "" || $mobile == ""  || $message == "" || $email_chk == "1" || $mob_chk == "1" || $website != ""){ ?>
<script>window.location.href='contactus.php?action=fail';</script>
<?php
}
else
{
$table_media="`".DB_PREFIX."_contact_form`";
$sql="INSERT INTO $table_media(`name`,`phone`,`email`,`message`) VALUES ('".$name."','".$mobile."','".$email."','".$message."')";
$res = $db_cms->insert_query($sql);


$mail_body = "<html>
        <head></head>
        <body>
				<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%'>
	   <tbody>
		<tr>
			<td style='background-color:#f6f5f1'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:70%; margin-top:60px; margin-bottom:60px;border:1px solid #dedede;'>
				<tbody>
					<tr>
						<td colspan='3' style='background-color:#0071bd; text-align:center; padding:10px 0%'><img src='http://www.sghometuitions.com/images/logo.png' alt='logo'  style='padding:20px;'/></td>
					</tr>
					<tr>
						<td style='background-color:#ffffff'>
						<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:80%;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif; font-size: 13px;'>
							<tbody>
								<tr>
									<td colspan='3' height='60px' style='vertical-align:center;font-size: 15px;'>
									<p><b>Hi Admin,</b></p>
									</td>
								</tr>
								<tr>
									<td height='30px'  style='vertical-align:center;font-size: 14px;'>
									<p><b>Here is your new contact form request</b></p>
									</td>
								</tr>
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											<tr><td height='30' align='left'>Name:&nbsp;&nbsp;&nbsp;  ".get_symbol($name)."</td></tr>
											
											<tr><td height='30' align='left'>Email:&nbsp;&nbsp;&nbsp; ".get_symbol($email)."</td></tr>
											<tr>
											<tr><td height='30' align='left'>Phone:&nbsp;&nbsp;&nbsp; ".get_symbol($mobile)."</td></tr>
											<tr><td height='30' align='left'>Message:&nbsp;&nbsp;&nbsp; ".get_symbol($message)."</td></tr>
											<tr>
											
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".get_symbol($name)."</p></b>
									</td>
								</tr>
								
							</tbody>
						</table>
						</td>
					</tr>
					<tr>
		<td colspan='3' style='background-color:#0071bd; text-align:center; padding:20px 0%'>&copy; 2020 Studentsgate.in. All rights reserved.</td>
		</tr>
				</tbody>
			</table>
			</td>
		</tr>
	</tbody>
</table>
</body>
</html>";
$to_mail="info@sghometuitions.com";
$from="no-replytrack@sghometuitions.com";
$body="
Hi ".get_symbol($name).",\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008\n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.
";

if($res == TRUE){
$smtp =$db_cms->send($to_mail, $from, $subject, $mail_body, get_symbol($name));
}
// After the form data is inserted into the database and the admin email is sent
if ($res == TRUE) {
    // Send Thank You email to the user
    $user_subject = "Thank You for Reaching Us";
    $user_mail_body = "<html>
        <head></head>
        <body>
            <p>Hi " . get_symbol($name) . ",</p>
            <p>Thank you for reaching us. Soon we will contact you. For more info, please log on to our website <a href='https://www.sghometuitions.com'>www.sghometuitions.com</a> or you can reach us at 7540020008.</p>
            <p>StudentsGate - A unique solution for all your tuition needs at your doorsteps.</p>
        </body>
    </html>";
    
    // Send the email to the user
    $smtp_user = $db_cms->send($email, $from, $user_subject, $user_mail_body, get_symbol($name));
    
    // Check if both the admin email and user email were sent successfully
    if ($smtp_user == TRUE) {
        echo "<script>window.location.href='contactus.php?action=send';</script>";
    } else {
        echo "<script>window.location.href='contactus.php?action=fail';</script>";
    }
} else {
    echo "<script>window.location.href='contactus.php?action=fail';</script>";
}

if($res == TRUE)
{  ?> 
<script>window.location.href='contactus.php?action=send';</script>
<?php }
else
{ ?>
<script>window.location.href='contactus.php?action=fail';</script>
<?php
}
}
}


//online form
if(isset($_POST["online_Submit"]))
{
$subject = "Students Gate | online enquiry";
$track_body=$db_cms->sendtrack($_POST);
$name=$db_cms->removeQuote(get_entity($_POST['txt_Name']));
$mobile=$db_cms->removeQuote(get_entity($_POST['txt_Phone']));
$email=$db_cms->removeQuote(get_entity($_POST['txt_Email']));
$services=$db_cms->removeQuote(get_entity($_POST['txt_services']));
date_default_timezone_set("Asia/Kolkata");   //India time (GMT+5:30)
$date= date('d-m-Y H:i:s');

// date_default_timezone_set('Asia/Kolkata');
// $date = date('d-m-y h:i:s');
// $date=date_create();
// $datetime = date_timestamp_get($date);
if($email != ""){
	if(preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$email)){
		$email_chk="0";
	}
	else{
	 	$email_chk="1";
	}
}
if(preg_match('/^[6-9]{1}[0-9]{9}$/',$mobile))
{
 $mob_chk="0";	
}
else{
 $mob_chk="1";		
}
if($name == "" || $mobile == ""  || $services == "" || $email_chk == "1" || $mob_chk == "1" || $website != ""){ ?>
<script>window.location.href='online_tuition.php?action=fail';</script>
<?php
}
else
{
$table_media="`".DB_PREFIX."_online`";

$sql="INSERT INTO $table_media (`web_name`,`web_email`,`web_phone`,`web_services`,`web_datetime`) VALUES ('".$name."','".$email."','".$mobile."','".$services."','".$date."')";
$res = $db_cms->insert_query($sql);
// print_r($sql);
// exit;

$mail_body = "<html>
       <head></head>
       <body>
 				<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%'>
 	   <tbody>
 		<tr>
 			<td style='background-color:#f6f5f1'>
 			<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:70%; margin-top:60px; margin-bottom:60px;border:1px solid #dedede;'>
 				<tbody>
 					<tr>
 						<td colspan='3' style='background-color:#0071bd; text-align:center; padding:10px 0%'><img src='http:www.sghometuitions.com/images/logo.png' alt='logo'  style='padding:20px;'/></td>
 					</tr>
 					<tr>
 						<td style='background-color:#ffffff'>
 						<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:80%;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif; font-size: 13px;'>
 							<tbody>
 								<tr>
 									<td colspan='3' height='60px' style='vertical-align:center;font-size: 15px;'>
 									<p><b>Hi Admin,</b></p>
 									</td>
 								</tr>
 								<tr>
 									<td height='30px'  style='vertical-align:center;font-size: 14px;'>
 									<p><b>Here is your new online form request</b></p>
 									</td>
 								</tr>
 								<tr>
 									<td> 
 										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
 											<tr><td height='30' align='left'>Name:&nbsp;&nbsp;&nbsp;  ".get_symbol($name)."</td></tr>
											
 											<tr><td height='30' align='left'>Email:&nbsp;&nbsp;&nbsp; ".get_symbol($email)."</td></tr>
 											<tr>
 											<tr><td height='30' align='left'>Phone:&nbsp;&nbsp;&nbsp; ".get_symbol($mobile)."</td></tr>
 											<tr><td height='30' align='left'>Services:&nbsp;&nbsp;&nbsp; ".get_symbol($services)."</td></tr>
 											<tr>
											
 									</table>
 									</td>
 								</tr>
 								<tr>
 									<td height='100' style='vertical-align:middle'>
 									<b><p>Thanks &amp; Regards ,</p>
 									<p>".get_symbol($name)."</p></b>
 									</td>
 								</tr>
								
 							</tbody>
 						</table>
 						</td>
 					</tr>
 					<tr>
 		<td colspan='3' style='background-color:#0071bd; text-align:center; padding:20px 0%'>&copy; 2020 Studentsgate.in. All rights reserved.</td>
 		</tr>
 				</tbody>
 			</table>
 			</td>
 		</tr>
 	</tbody>
 </table>
 </body>
 </html>";
//$to_mail=$res_mail[0]['web_email'];
$to_mail="info@sghometuitions.com";  //"sivaponnarasi.zerosoft@gmail.com";
$from="no-reply@sghometuitions.com";
$body="
Hi ".get_symbol($name).",\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008\n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.
";
if($res == TRUE){
$smtp =$db_cms->send($to_mail, $from, $subject, $mail_body, get_symbol($name));
}
// After the form data is inserted into the database and the admin email is sent
if ($res == TRUE) {
    // Send Thank You email to the user
    $user_subject = "Thank You for Reaching Us";
    $user_mail_body = "<html>
        <head></head>
        <body>
            <p>Hi " . get_symbol($name) . ",</p>
            <p>Thank you for reaching us. Soon we will contact you. For more info, please log on to our website <a href='https://www.sghometuitions.com'>www.sghometuitions.com</a> or you can reach us at 7540020008.</p>
            <p>StudentsGate - A unique solution for all your tuition needs at your doorsteps.</p>
        </body>
    </html>";
    
    // Send the email to the user
    $smtp_user = $db_cms->send($email, $from, $user_subject, $user_mail_body, get_symbol($name));
    
    // Check if both the admin email and user email were sent successfully
    if ($smtp_user == TRUE) {
        echo "<script>window.location.href='online_tuition.php?action=send';</script>";
    } else {
        echo "<script>window.location.href='online_tuition.php?action=fail';</script>";
    }
} else {
    echo "<script>window.location.href='online_tuition.php?action=fail';</script>";
}

if($res == TRUE)
{  ?> 
<script>window.location.href='online_tuition.php?action=send';</script>
<?php }
else
{ ?>
<script>window.location.href='online_tuition.php?action=fail';</script>
<?php
}
}
}





//career form
if(isset($_POST["apply_submit"]))
{ 
$subject = "Students Gate | Enquiry Details";
$track_body=$db_cms->sendtrack($_POST);
//$db_cms->send($track_toemail, $track_fromemail, $subject, $track_body, "Tuition");
 $id=$_POST['result_id'];					
  $name=$db_cms->removeQuote(get_entity($_POST['txt_Name']));
  $phone_no=$db_cms->removeQuote(get_entity($_POST['txt_Phone']));
  $post=$db_cms->removeQuote(get_entity($_POST['txt_post']));
  
$characters='0123456789';
$charactersLength = strlen($characters);

$randomString = '';

for ($i = 0; $i < 6; $i++) {

$randomString .= $characters[rand(0, $charactersLength - 1)];

}
$path_parts = pathinfo($_FILES["uploaded_file"]["name"]);
$extension = $path_parts['extension'];
$path = "uploads/career_document/";
// $path = $path . basename( $_FILES['uploaded_file']['name']);
$path = $path.''.str_replace(" ","_",$name).'_'.$post_.'_resume_'.$randomString.'.'.$extension;

if(move_uploaded_file($_FILES['uploaded_file']['tmp_name'], $path)) {
//$file_name=basename( $_FILES['uploaded_file']['name']);
$file_name=str_replace(" ","_",$name).'_'.$post_.'_resume_'.$randomString.'.'.$extension;
} 

if(preg_match('/^[6-9]{1}[0-9]{9}$/',$phone_no))
{
 $mob_chk="0";	
}
else{
 $mob_chk="1";		
}

if($name == "" || $phone_no == ""  || $post == "" || $mob_chk == "1" || $file_name == "" || $website != ""  ){
echo "fail";exit;
?>
<script>window.location.href='career.php?action=fail';</script>
<?php
}else{

 $table_media="`".DB_PREFIX."_career_form`";
 $sql="INSERT INTO $table_media(`name`,`phone_no`,`post`,`document`) VALUES ('".$name."','".$phone_no."','".$post."','".$db_cms->removeQuote(get_entity($file_name))."')";
$res = $db_cms->insert_query($sql);
//$file_name=get_symbol($file_name);
$to_mail="info@sghometuitions.com";

$mail_body = "<html>
        <head></head>
        <body>
				<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%'>
	   <tbody>
		<tr>
			<td style='background-color:#f6f5f1'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:70%; margin-top:60px; margin-bottom:60px;border:1px solid #dedede;'>
				<tbody>
					<tr>
						<td colspan='3' style='background-color:#0071bd; text-align:center; padding:10px 0%'><img src='http://www.sghometuitions.com/images/logo.png' alt='logo'  style='padding:20px;'/></td>
					</tr>
					<tr>
						<td style='background-color:#ffffff'>
						<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:80%;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif; font-size: 13px;'>
							<tbody>
								<tr>
									<td colspan='3' height='60px' style='vertical-align:center;font-size: 15px;'>
									<p><b>Hi Admin,</b></p>
									</td>
								</tr>
								<tr>
									<td height='30px'  style='vertical-align:center;font-size: 14px;'>
									<p><b>Here is your career request</b></p>
									</td>
								</tr>
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											<tr><td height='30' align='left'>Name:&nbsp;&nbsp;&nbsp;  ".get_symbol($name)."</td></tr>
											<tr><td height='30' align='left'>Job Posting:&nbsp;&nbsp;&nbsp; ".get_symbol($post)."</td></tr>
											<tr>
											<tr><td height='30' align='left'>Phone:&nbsp;&nbsp;&nbsp; ".get_symbol($phone_no)."</td></tr>
											<tr><td height='30' align='left'>CV / Resume:&nbsp;&nbsp;&nbsp; <a href='https://sghometuitions.com/uploads/career_document/$file_name' target='_blank' ><i class='fa fa-file-pdf-o fa-4x ' aria-hidden='true'></i>".$file_name." </a></td></tr>
											<tr>
											
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".get_symbol($name)."</p></b>
									</td>
								</tr>
								
							</tbody>
						</table>
						</td>
					</tr>
					<tr>
		<td colspan='3' style='background-color:#0071bd; text-align:center; padding:20px 0%'>&copy; 2020 Studentsgate.in. All rights reserved.</td>
		</tr>
				</tbody>
			</table>
			</td>
		</tr>
	</tbody>
</table>
</body>
</html>";
$to_mail="info@sghometuitions.com";
$from='no-replytrack@sghometuitions.com';
$body="
Hi ".get_symbol($name)."\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008\n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.";
if($res == TRUE){
$smtp =$db_cms->send($to_mail, $from, $subject, $mail_body, get_symbol($name));
}

if($res== TRUE)
{  ?> 
<script>window.location.href='career.php?action=send';</script>
<?php }
else
{ ?>
<script>window.location.href='career.php?action=fail';</script>
<?php
}
} 
}

// joinus tutor

if(isset($_POST["apply_tutor"]))
{ 
$subject = "Students Gate | Join us as a Tutor";
$track_body=$db_cms->sendtrack($_POST);
//$db_cms->send($track_toemail, $track_fromemail, $subject, $track_body, "Tuition");
 $name=$db_cms->removeQuote(get_entity($_POST['name']));
 $phone_no=$db_cms->removeQuote(get_entity($_POST['phone_no']));
 $alt_phone=$db_cms->removeQuote(get_entity($_POST['alt_phone']));
 $email=$db_cms->removeQuote(get_entity($_POST['email']));
 $address=$db_cms->removeQuote(get_entity($_POST['address']));
 $dob=$db_cms->removeQuote(get_entity($_POST['dob']));
 $pincode=$db_cms->removeQuote(get_entity($_POST['pincode']));
 $qualification=$db_cms->removeQuote(get_entity($_POST['qualification']));
 $field_qualification=$db_cms->removeQuote(get_entity($_POST['field_qualification']));
 
 $characters='0123456789';
$charactersLength = strlen($characters);

$randomString = '';

for ($i = 0; $i < 6; $i++) {

$randomString .= $characters[rand(0, $charactersLength - 1)];

}
$path_parts_doc = pathinfo($_FILES["uploaded_file"]["name"]);
$extension_doc = $path_parts_doc['extension'];
$path_parts_image = pathinfo($_FILES["uploaded_photo"]["name"]);
$extension_image = $path_parts_image['extension'];

$path_file = "uploads/jointutor_document/";
//$path_file = $path_file . basename( $_FILES['uploaded_file']['name']);
$path_file = $path_file.''.str_replace(" ","_",$name).'_resume_'.$randomString.'.'.$extension_doc;

if(move_uploaded_file($_FILES['uploaded_file']['tmp_name'], $path_file)) {
$file_name=str_replace(" ","_",$name).'_resume_'.$randomString.'.'.$extension_doc;		
} 

$path_image = "uploads/jointutor_document/";

//$pname= str_replace(" ","_",$_FILES['uploaded_photo']['name']);
$path_image = $path_image.''.str_replace(" ","_",$name).'_profile_'.$randomString.'.'.$extension_image;


if(move_uploaded_file($_FILES['uploaded_photo']['tmp_name'], $path_image)) {
$image_name=str_replace(" ","_",$name).'_profile_'.$randomString.'.'.$extension_image;	
} 

if($email != ""){
	
	if(preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$email)){
		 $email_chk="0";
	}
	else{
	  	$email_chk="1";
	}
}
if(preg_match('/^[6-9]{1}[0-9]{9}$/',$phone_no))
{
  $mob_chk="0";	
}
else{
  $mob_chk="1";		
}
$fqual=is_numeric($field_qualification);
$qual=is_numeric($qualification);

if($name == ""  || $email_chk == "1" || $mob_chk == "1" || $address == "" || $dob == "" || $pincode == "" || $qualification == "" || $field_qualification == "" || $image_name == "" ||  $file_name == "" || $website != ""  || $fqual == '1' || $qual == '1'){ ?>
<script>window.location.href='joinus_tutor.php?action=fail';</script>
<?php
} 
else{  
				
 $table_media="`".DB_PREFIX."_tutor_form`";
$sql="INSERT INTO $table_media(`name`,`phone_no`,`alt_phone`,`email`,`address`,`dob`,`pincode`,`qualification`,`field_qualification`,`document`,`photo`) VALUES ('".$name."','".$phone_no."','".$alt_phone."','".$email."','".$address."','".$dob."','".$pincode."','".$qualification."','".$field_qualification."','".$db_cms->removeQuote(get_entity($file_name))."','".$db_cms->removeQuote(get_entity($image_name))."')";
$res = $db_cms->insert_query($sql);
$to_mail="info@sghometuitions.com";


$mail_body = "<html>
        <head></head>
        <body>
				<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%'>
	   <tbody>
		<tr>
			<td style='background-color:#f6f5f1'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:70%; margin-top:60px; margin-bottom:60px;border:1px solid #dedede;'>
				<tbody>
					<tr>
						<td colspan='3' style='background-color:#0071bd; text-align:center; padding:10px 0%'><img src='http://www.sghometuitions.com/images/logo.png' alt='logo'  style='padding:20px;'/></td>
					</tr>
					<tr>
						<td style='background-color:#ffffff'>
						<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:80%;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif; font-size: 13px;'>
							<tbody>
								<tr>
									<td colspan='3' height='60px' style='vertical-align:center;font-size: 15px;'>
									<p><b>Hi Admin,</b></p>
									</td>
								</tr>
								<tr>
									<td height='30px'  style='vertical-align:center;font-size: 14px;'>
									<p><b>Here is your Join as a Tutor</b></p>
									</td>
								</tr>
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											<tr><td height='30' align='left'>Name:&nbsp;&nbsp;&nbsp;  ".get_symbol($name)."</td></tr>
											<tr><td height='30' align='left'>Phone:&nbsp;&nbsp;&nbsp; ".get_symbol($phone_no)."</td></tr>
											<tr><td height='30' align='left'>Alternate Phone:&nbsp;&nbsp;&nbsp;  ".get_symbol($alt_phone)."</td></tr>
											
											<tr><td height='30' align='left'> Email:&nbsp;&nbsp;&nbsp; ".get_symbol($email)."</td></tr>
											<tr>
											<tr><td height='30' align='left'>Address:&nbsp;&nbsp;&nbsp; ".get_symbol($address)."</td></tr>
											<tr><td height='30' align='left'>Date of Birth:&nbsp;&nbsp;&nbsp;  ".get_symbol($dob)."</td></tr>
											
											<tr><td height='30' align='left'>Pincode:&nbsp;&nbsp;&nbsp; ".get_symbol($pincode)."</td></tr>
											<tr>
											<tr><td height='30' align='left'>Field of Qualification - Major:&nbsp;&nbsp;&nbsp;  ".get_symbol($field_qualification)."</td></tr>
											<tr><td height='30' align='left'>Educational qualification:&nbsp;&nbsp;&nbsp; ".$qualification."</td></tr>
											<tr><td height='30' align='left'>CV / Resume:&nbsp;&nbsp;&nbsp; <a href='https://sghometuitions.com/uploads/jointutor_document/$file_name' target='_blank'> $file_name</a></td></tr>
											<tr>
											<tr><td height='30' align='left'> Photo:&nbsp;&nbsp;&nbsp; <a href='https://sghometuitions.com/uploads/jointutor_document/$image_name' target='_blank'><img src='https://sghometuitions.com/uploads/jointutor_document/$image_name' height='100px' width='100px'/></a>&nbsp;&nbsp;&nbsp;<a href='https://sghometuitions.com/download.php?file=uploads/jointutor_document/$image_name' style='color:red' >Download here</a></td></tr>
											<tr>
										</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".get_symbol($name)."</p></b>
									</td>
								</tr>
								
							</tbody>
						</table>
						</td>
					</tr>
					<tr>
		<td colspan='3' style='background-color:#0071bd; text-align:center; padding:20px 0%'> &copy; 2020 Studentsgate.in. All rights reserved.</td>
		</tr>
				</tbody>
			</table>
			</td>
		</tr>
	</tbody>
</table>
</body>
</html>";
$to_mail="info@sghometuitions.com"; 
$from='no-replytrack@sghometuitions.com';

$body="
Hi ".get_symbol($name)."\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008 \n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.";
if($res == TRUE){
$smtp =$db_cms->send($to_mail, $from, $subject, $mail_body, get_symbol($name));
}
// After the form data is inserted into the database and the admin email is sent
if ($res == TRUE) {
    // Send Thank You email to the user
    $user_subject = "Thank You for Reaching Us";
    $user_mail_body = "<html>
        <head></head>
        <body>
            <p>Hi " . get_symbol($name) . ",</p>
            <p>Thank you for reaching us. Soon we will contact you. For more info, please log on to our website <a href='https://www.sghometuitions.com'>www.sghometuitions.com</a> or you can reach us at 7540020008.</p>
            <p>StudentsGate - A unique solution for all your tuition needs at your doorsteps.</p>
        </body>
    </html>";
    
    // Send the email to the user
    $smtp_user = $db_cms->send($email, $from, $user_subject, $user_mail_body, get_symbol($name));
    
    // Check if both the admin email and user email were sent successfully
    if ($smtp_user == TRUE) {
        echo "<script>window.location.href='joinus_tutor.php?action=send';</script>";
    } else {
        echo "<script>window.location.href='joinus_tutor.php?action=fail';</script>";
    }
} else {
    echo "<script>window.location.href='joinus_tutor.php?action=fail';</script>";
}

if($res == True)
{  ?> 
<script>window.location.href='joinus_tutor.php?action=send';</script>
<?php }
else
{ ?>
<script>window.location.href='joinus_tutor.php?action=fail';</script>
<?php
} 
}
}?>
</html>
