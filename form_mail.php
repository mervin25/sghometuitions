<?php
include('lib/config.php');
$table_mail="`".DB_PREFIX."_mail`";
$sql_mail="select * from $table_mail";
$res_mail=$db_cms->select_query_with_rows($sql_mail);
$table_location="".DB_PREFIX."_locate";
$table_syllabus="".DB_PREFIX."_syllabus";
$table_marks="".DB_PREFIX."_marks";
$table_time="".DB_PREFIX."_time";
$table_classes="".DB_PREFIX."_classes";
$twilio_number = "+12057843507";   
$whatsapp_number="+14155238886"; 
$track_toemail="info@sghometuitions.com"; //info@sghometuitions.com
$track_fromemail="no-reply@sghometuitions.com";
//$phone="+918838176496";
/*School Form*/
if($_POST['school_submit']!='')
{ 
// $subject_tem = "Students Gate | School Coaching Form";
// $track_body=$db_cms->sendtrack($_POST);
// $db_cms->send($track_toemail, $track_fromemail, $subject_tem, $track_body, "Tuition");
$table_school="tuition_school_coaching";
  $city = $db_cms->removeQuote(get_entity($_POST["city1"]));
  $learners = $db_cms->removeQuote(get_entity($_POST["learners1"]));
  $parent_name = $db_cms->removeQuote(get_entity($_POST["parent_name1"]));
  $parent_mob = $db_cms->removeQuote(get_entity($_POST["parent_mob1"]));
  $parent_alt_mob = $db_cms->removeQuote(get_entity($_POST["parent_alt_mob1"]));
  $email = $db_cms->removeQuote(get_entity($_POST["parent_email1"]));
  $stud_name = $db_cms->removeQuote(get_entity($_POST["stud_name1"]));
  $gender = $db_cms->removeQuote(get_entity($_POST["gender1"]));
  $class = $db_cms->removeQuote(get_entity($_POST["class1"]));
  $subject = $db_cms->removeQuote(get_entity($_POST["subject1"]));
  $school_name = $db_cms->removeQuote(get_entity($_POST["school_name1"]));
  $syllabus = $db_cms->removeQuote(get_entity($_POST["syllabus1"]));
  $marks = $db_cms->removeQuote(get_entity($_POST["marks1"]));
  $abt_student = $db_cms->removeQuote(get_entity($_POST["about_stud1"]));
  $focus = $db_cms->removeQuote(get_entity($_POST["focus1"]));
  $time_duration = $db_cms->removeQuote(get_entity($_POST["duration1"]));
  $no_of_days = $db_cms->removeQuote(get_entity($_POST["days1"]));
  $tuition_timing = $db_cms->removeQuote(get_entity($_POST["time1"]));
  $tutor_pref = $db_cms->removeQuote(get_entity($_POST["tutor1"]));
   $m_address = $db_cms->removeQuote(get_entity($_POST["address1"]));
  $m_pincode = $db_cms->removeQuote(get_entity($_POST["pincode1"]));
  
$chk_gender = array("Female", "Male");

if (in_array($gender, $chk_gender))
{
$gen_value='0';
}
else{
$gen_value='1';
}

if($email != ""){
	
	if(preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$email)){
		$email_chk="0";
	}
	else{
	 	$email_chk="1";
	}
}
if(preg_match('/^[6-9]{1}[0-9]{9}$/',$parent_mob))
{
$mob_chk="0";	
}
else{
$mob_chk="1";		
}
if($city == "" || $learners == ""  || $parent_name == "" || $email_chk == "1" || $mob_chk == "1" || $stud_name == "" || $gender  == "" || $class == "" || $subject == ""  || $syllabus  == "" || $marks == "" || $abt_student == "" || $focus == "" || $time_duration == "" || $no_of_days == "" || $tuition_timing  == "" || $tutor_pref == "" || $m_address =="" || $m_pincode == ""){ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
}else{

$sql="INSERT INTO $table_school(`city`,`learners`,`parent_name`,`parent_mob`,`parent_alt_mob`,`email`,`stud_name`,`gender`,
`class`,`subject`,`school_name`,`syllabus`,`marks`,`abt_student`,`focus`,`time_duration`,`no_of_days`,`tuition_timing`,`tutor_pref`,`address`,`pincode`) VALUES ('".$city."',
  '".$learners."','".$parent_name."','".$parent_mob."','".$parent_alt_mob."','".$email."','".$stud_name."','".$gender."',
  '".$class."','".$subject."','".$school_name."','".$syllabus."','".$marks."','".$abt_student."','".$focus."','".$time_duration."','".$no_of_days."','".$tuition_timing."','".$tutor_pref."','".$m_address."','".$m_pincode."')";

$res=$db_cms->insert_query_last($sql);
$sql_table="SELECT *,(select web_name from $table_location l where l.web_id=t.city) as city_name,(select syllabus from $table_syllabus s where s.web_id=t.syllabus) as syllabus_name ,(select marks from $table_marks m where m.web_id=t.marks) as marks_ob,(select timepreference from $table_time ti where ti.web_id=t.marks) as time_prefer FROM $table_school t WHERE web_id='".$res."' ";

$res_table=$db_cms->select_query_with_row($sql_table);
 $e = explode(',', get_symbol($res_table['class']));
 $sql_class="select * from $table_classes where web_id='$e[0]' ";
 $res_class=$db_cms->select_query_with_row($sql_class);
 $to_mail="info@sghometuitions.com"; //info@sghometuitions.com
$subject_tem = "Students Gate | School Coaching Form";
$mail_body = "<html>
        <head> <meta http-equiv='Content-Type' content='text/html; charset=utf-8' /></head>
        <body>
		<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%'>
	   <tbody>
		<tr>
			<td style='background-color:#f6f5f1'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:70%; margin-top:60px; margin-bottom:60px;border:1px solid #dedede;'>
				<tbody>
					<tr>
						<td colspan='3' style='background-color:#0071bd; text-align:center; padding:10px 0%'><img src='http://www.sghometuitions.com/images/logo.png'alt='logo'  style='padding:20px;'/></td>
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
									<p><b>Here is the application for School Coaching</b></p>
									</td>
								</tr>
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											
											<tr><td height='30' align='left'><b>Parent's Information</b> </td></tr>
											<tr>
											<tr><td height='30' align='left'>Parent's Name:&nbsp;&nbsp;&nbsp;".get_symbol($parent_name)."</td></tr>
											<tr><td height='30' align='left'>Parent's Email: &nbsp;&nbsp;&nbsp;&nbsp;".get_symbol($email)."</td></tr>
											<tr><td height='30' align='left'>Parent's Phone No:&nbsp;&nbsp;&nbsp;&nbsp; ".get_symbol($parent_mob)."</td></tr>
											<tr><td height='30' align='left'>Parent's Alternate Phone No:&nbsp;&nbsp;&nbsp; ".get_symbol($parent_alt_mob)."</td></tr>
											<tr><td height='30' align='left'><b>Student's Information</b></td></tr>
											<tr><td height='30' align='left'>Student's Name: &nbsp;&nbsp;&nbsp;".get_symbol($stud_name)."</td></tr>
											<tr><td height='30' align='left'>Gender: &nbsp;&nbsp;&nbsp;".get_symbol($gender)."
											</td></tr>
											<tr><td height='30' align='left'>Address: &nbsp;&nbsp;&nbsp;".get_symbol($m_address)."</td></tr>
											<tr><td height='30' align='left'>Pincode: &nbsp;&nbsp;&nbsp;".get_symbol($m_pincode)."</td></tr>
											 <tr><td height='30' align='left'>Section:&nbsp;&nbsp;&nbsp;".
											get_symbol($res_class['classname'])."</td></tr>
											<tr><td height='30' align='left'>Class:&nbsp;&nbsp;&nbsp; ".get_symbol($e[1])."
											</td></tr>
											<tr><td height='30' align='left'>Subject:&nbsp;&nbsp;&nbsp; ".get_symbol($subject)."</td></tr>
											<tr><td height='30' align='left'>School Name:&nbsp;&nbsp; ".get_symbol($school_name)."</td></tr>
											<tr><td height='30' align='left'>City: &nbsp;&nbsp;&nbsp; ".get_symbol($res_table['city_name'])."</td></tr>
											<tr><td height='30' align='left'>How Many Learners:&nbsp;&nbsp;&nbsp; ".get_symbol($learners)."</td></tr>
											<tr><td height='30' align='left'>Syllabus:&nbsp;&nbsp;&nbsp; ".get_symbol($res_table['syllabus_name'])."</td></tr>
											<tr><td height='30' align='left'>Marks Obtained:&nbsp;&nbsp;&nbsp; ".get_symbol($res_table['marks_ob'])."</td></tr>
											<tr><td height='30' align='left'>Understand About Student:&nbsp;&nbsp; ".get_symbol($abt_student)."</td></tr>
											<tr><td height='30' align='left'>What We Must Be Focused? :&nbsp;&nbsp;".get_symbol($focus)."</td></tr>
											<tr><td height='30' align='left'>What Duration You Need?:&nbsp;&nbsp; ".get_symbol($time_duration)."</td></tr>
											<tr><td height='30' align='left'>How Many Days You Need?: &nbsp;&nbsp;".get_symbol($no_of_days)."</td></tr>
											<tr><td height='30' align='left'>Time Preference:&nbsp;&nbsp;&nbsp; ".get_symbol($res_table['time_prefer'])."</td></tr>
											<tr><td height='30' align='left'>Choice of Tutor:&nbsp;&nbsp;&nbsp; ".get_symbol($tutor_pref)."</td></tr>
											<tr height='30'></tr>
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".$stud_name."</p></b>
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
$from="no-reply@sghometuitions.com";
$name=$stud_name;
$body="
Hi ".get_symbol($stud_name)."\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008\n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.";
if($res != FALSE){
$smtp =$db_cms->send($to_mail, $from, $subject_tem, $mail_body, $name);
}
// After the form data is inserted into the database and the admin email is sent
if ($res == TRUE) {
    // Send Thank You email to the user
    $user_subject = "Thank You for Reaching Us";
    $user_mail_body = "<html>
        <head></head>
        <body>
            <p>Hi " . get_symbol($stud_name) . ",</p>
            <p>Thank you for reaching us. Soon we will contact you. For more info, please log on to our website <a href='https://www.sghometuitions.com'>www.sghometuitions.com</a> or you can reach us at 7540020008.</p>
            <p>StudentsGate - A unique solution for all your tuition needs at your doorsteps.</p>
        </body>
    </html>";
    
    // Send the email to the user
    $smtp_user = $db_cms->send($email, $from, $user_subject, $user_mail_body, get_symbol($stud_name));
    
    // Check if both the admin email and user email were sent successfully
    if ($smtp_user == TRUE) {
        echo "<script>window.location.href='index.php?action=send';</script>";
    } else {
        echo "<script>window.location.href='index.php?action=fail';</script>";
    }
} else {
    echo "<script>window.location.href='index.php?action=fail';</script>";
}

if($smtp == TRUE && $res != FALSE)
{  ?> 
<script>window.location.href='index.php?action=send';</script>

<?php }
else
{ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
} 
}
}

/*Music Form*/
if($_POST['music_form_submit']!='')
{ 
// $subject_tem = "Students Gate | Music coaching Form";
// $track_body=$db_cms->sendtrack($_POST);
// $db_cms->send($track_toemail, $track_fromemail, $subject_tem, $track_body, "Tuition");
$table_music="tuition_music_coaching";
  $m_city = $db_cms->removeQuote(get_entity($_POST["city7"]));
  $m_learner = $db_cms->removeQuote(get_entity($_POST["learner7"]));
  $m_name = $db_cms->removeQuote(get_entity($_POST["name7"]));
  $m_mob = $db_cms->removeQuote(get_entity($_POST["phone7"]));
  $m_alt_mob = $db_cms->removeQuote(get_entity($_POST["phone7b"]));
  $m_email = $db_cms->removeQuote(get_entity($_POST["email7"]));
  $m_gender = $db_cms->removeQuote(get_entity($_POST["gender7"]));
  $m_qualification = $db_cms->removeQuote(get_entity($_POST["qualification7"]));
  $m_music = $db_cms->removeQuote(get_entity($_POST["music7"]));
  $m_focus = $db_cms->removeQuote(get_entity($_POST["focus7"]));
   $m_address = $db_cms->removeQuote(get_entity($_POST["address7"]));
  $m_pincode = $db_cms->removeQuote(get_entity($_POST["pincode7"]));
  
  
  
 $chk_gender = array("Female", "Male");

if (in_array($m_gender, $chk_gender))
{
$gen_value='0';
}
else{
$gen_value='1';
} 

if($m_email != ""){
	
	if(preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$m_email)){
		$email_chk="0";
	}
	else{
	 	$email_chk="1";
	}
}
if(preg_match('/^[6-9]{1}[0-9]{9}$/',$m_mob))
{
 $mob_chk="0";	
}
else{
 $mob_chk="1";		
}
if($m_city == ""  || $m_learner == "" || $m_name == "" || $email_chk == "1" || $mob_chk == "1" || $m_mob == "" || $m_gender  == ""   || $m_address  == "" || $m_pincode == "" || $m_music == "" || $m_focus == "" ||  $m_qualification== ""){ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
}else{
  
  
   $sql="INSERT INTO $table_music(`city`,`learners`,`stud_name`,`stud_mob`,`stud_alt_mob`,`email`,`gender`,`qualification`,`music`,`studfocus`,`address`,`pincode`) VALUES ('".$m_city."',
  '".$m_learner."','".$m_name."','".$m_mob."','".$m_alt_mob."','".$m_email."','".$m_gender."','".$m_qualification."','".$m_music."','".$m_focus."','".$m_address."','".$m_pincode."')"; 
 
$res=$db_cms->insert_query_last($sql);
$to_mail="info@sghometuitions.com";  //info@sghometuitions.com
$sql_table="SELECT *,(select web_name from $table_location l where l.web_id=t.city) as city_name FROM $table_music t WHERE web_id='".$res."' "; 
$res_table=$db_cms->select_query_with_row($sql_table);
 $e = explode(',', get_symbol($res_table['class']));
 $sql_class="select * from $table_classes where web_id='$e[0]' ";
 $res_class=$db_cms->select_query_with_row($sql_class);

$subject_tem = "Students Gate | Music coaching Form";
$mail_body = "<html>
         <head> <meta http-equiv='Content-Type' content='text/html; charset=utf-8' /></head>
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
									<p><b>Here is the application for Music Coaching</b></p>
									</td>
								</tr>
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											<tr><td height='30' align='left'>Name:&nbsp;&nbsp;&nbsp;  ".get_symbol($m_name)."</td></tr>
											<tr><td height='30' align='left'>Gender:&nbsp;&nbsp;&nbsp; ".get_symbol($m_gender)."</td></tr>
											<tr><td height='30' align='left'>Email:&nbsp;&nbsp;&nbsp; ".get_symbol($m_email)."</td></tr>
											<tr>
											<tr><td height='30' align='left'>Phone:&nbsp;&nbsp;&nbsp; ".get_symbol($m_mob)."</td></tr>
											<tr><td height='30' align='left'>Alternate Phone:&nbsp;&nbsp;&nbsp; ".get_symbol($m_alt_mob)."</td></tr>
											<tr><td height='30' align='left'>Qualification:&nbsp;&nbsp;&nbsp;</b> ".get_symbol($m_qualification)."</td></tr>
											<tr><td height='30' align='left'>Address: &nbsp;&nbsp;&nbsp;".get_symbol($m_address)."</td></tr>
											<tr><td height='30' align='left'>Pincode: &nbsp;&nbsp;&nbsp;".get_symbol($m_pincode)."</td></tr>
											<tr><td height='30' align='left'>City: &nbsp;&nbsp;&nbsp;".get_symbol($res_table['city_name'])."</td></tr>
											<tr><td height='30' align='left'>No.of.Learners: &nbsp;&nbsp;&nbsp;".get_symbol($m_learner)."</td</tr>
											<tr><td height='30' align='left'>Coaching for: &nbsp;&nbsp;&nbsp;".get_symbol($m_music)."</td</tr>
											<tr><td height='30' align='left'>What we must be focused?: &nbsp;&nbsp;&nbsp;".get_symbol($m_focus)."</td</tr>
											
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".$m_name."</p></b>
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
$from="no-reply@sghometuitions.com";
$name=$m_name; 
$body="
Hi ".get_symbol($m_name)."\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008\n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.";
if($res != FALSE){

$smtp =$db_cms->send($to_mail, $from, $subject_tem, $mail_body, $name);
}


// After the form data is inserted into the database and the admin email is sent
if ($res == TRUE) {
    // Send Thank You email to the user
    $user_subject = "Thank You for Reaching Us";
    $user_mail_body = "<html>
        <head></head>
        <body>
            <p>Hi " . get_symbol($m_name) . ",</p>
            <p>Thank you for reaching us. Soon we will contact you. For more info, please log on to our website <a href='https://www.sghometuitions.com'>www.sghometuitions.com</a> or you can reach us at 7540020008.</p>
            <p>StudentsGate - A unique solution for all your tuition needs at your doorsteps.</p>
        </body>
    </html>";
    
    // Send the email to the user
    $smtp_user = $db_cms->send($m_email, $from, $user_subject, $user_mail_body, get_symbol($m_name));
    
    // Check if both the admin email and user email were sent successfully
    if ($smtp_user == TRUE) {
        echo "<script>window.location.href='index.php?action=send';</script>";
    } else {
        echo "<script>window.location.href='index.php?action=fail';</script>";
    }
} else {
    echo "<script>window.location.href='index.php?action=fail';</script>";
}

if($smtp == TRUE && $res != FALSE)
{  ?> 
<script>window.location.href='index.php?action=send';</script>

<?php }
else
{ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
} 
}
}
/*Kid Programme Form*/
if($_POST['child_form_submit']!='')
{ 
// $subject_tem = "Students Gate | Child Enrichment Coaching Form";
// $track_body=$db_cms->sendtrack($_POST);
// $db_cms->send($track_toemail, $track_fromemail, $subject_tem, $track_body, "Tuition");
$table_child="tuition_child_enrichment_coaching";
  $m_city = $db_cms->removeQuote(get_entity($_POST["city6"]));
  $m_learner = $db_cms->removeQuote(get_entity($_POST["learner6"]));
  $m_name = $db_cms->removeQuote(get_entity($_POST["name6"]));
  $m_mob = $db_cms->removeQuote(get_entity($_POST["phone6"]));
  $m_alt_mob = $db_cms->removeQuote(get_entity($_POST["phone6b"]));
  $m_email = $db_cms->removeQuote(get_entity($_POST["email6"]));
  $m_gender = $db_cms->removeQuote(get_entity($_POST["gender6"]));
  $m_age = $db_cms->removeQuote(get_entity($_POST["age6"]));
  $m_course = $db_cms->removeQuote(get_entity($_POST["course6"]));
   $m_address = $db_cms->removeQuote(get_entity($_POST["address6"]));
  $m_pincode = $db_cms->removeQuote(get_entity($_POST["pincode6"]));
  
  
 $chk_gender = array("Female", "Male");

if (in_array($m_gender, $chk_gender))
{
$gen_value='0';
}
else{
$gen_value='1';
} 


if($m_email != ""){
	
	if(preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$m_email)){
		$email_chk="0";
	}
	else{
	 	$email_chk="1";
	}
}
if(preg_match('/^[6-9]{1}[0-9]{9}$/',$m_mob))
{
 $mob_chk="0";	
}
else{
 $mob_chk="1";		
}
if($m_city == ""  || $m_learner == "" || $m_name == "" || $email_chk == "1" || $mob_chk == "1" || $m_mob == "" || $m_gender  == ""   || $m_address  == "" || $m_pincode == "" || $m_course == "" || $m_age== ""){ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
}else{

  $sql="INSERT INTO $table_child(`city`,`learners`,`stud_name`,`stud_mob`,`stud_alt_mob`,`email`,`gender`,`age`,`course`,`address`,`pincode`) VALUES ('".$m_city."',
  '".$m_learner."','".$m_name."','".$m_mob."','".$m_alt_mob."','".$m_email."','".$m_gender."','".$m_age."','".$m_course."','".$m_address."','".$m_pincode."')";
 
$res=$db_cms->insert_query_last($sql);
 $to_mail="info@sghometuitions.com"; //info@sghometuitions.com
$sql_table="SELECT *,(select web_name from $table_location l where l.web_id=t.city) as city_name FROM $table_child t WHERE web_id='".$res."' ";
$res_table=$db_cms->select_query_with_row($sql_table);
 
$subject_tem = "Students Gate | Kids Program Coaching Form";
$mail_body = "<html>
         <head> <meta http-equiv='Content-Type' content='text/html; charset=utf-8' /></head>
        <body>
		<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%'>
	   <tbody>
		<tr>
			<td style='background-color:#f6f5f1'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:70%; margin-top:60px; margin-bottom:60px;border:1px solid #dedede;'>
				<tbody>
					<tr>
						<td colspan='3' style='background-color:#0071bd; text-align:center; padding:10px 0%'><img src='http://www.sghometuitions.com/images/logo.png'alt='logo'  style='padding:20px;'/></td>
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
									<p><b>Here is the application for Kids Program Coaching</b></p>
									</td>
								</tr>
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											<tr><td height='30' align='left'>Name: &nbsp;&nbsp;&nbsp; ".get_symbol($m_name)."</td></tr>
											<tr><td height='30' align='left'>Gender:&nbsp;&nbsp;&nbsp;".get_symbol($m_gender)."</td></tr>
											<tr><td height='30' align='left'>Email:&nbsp;&nbsp;&nbsp; ".get_symbol($m_email)."</td></tr>
											<tr>
											<tr><td height='30' align='left'>Phone: &nbsp;&nbsp;&nbsp;".get_symbol($m_mob)."</td></tr>
											<tr><td height='30' align='left'>Alternate Phone: </b>".get_symbol($m_alt_mob)."</td></tr>
											<tr><td height='30' align='left'>Course: &nbsp;&nbsp;&nbsp;".get_symbol($m_course)."</td></tr>
											
											<tr><td height='30' align='left'>Address: &nbsp;&nbsp;&nbsp;".get_symbol($m_address)."</td></tr>
											<tr><td height='30' align='left'>Pincode: &nbsp;&nbsp;&nbsp;".get_symbol($m_pincode)."</td></tr>
											<tr><td height='30' align='left'>City: &nbsp;&nbsp;&nbsp;".get_symbol($res_table['city_name'])."</td></tr>
											<tr><td height='30' align='left'>No.of.Learners: &nbsp;&nbsp;&nbsp;".get_symbol($m_learner)."</td></tr>
											
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".get_symbol($m_name)."</p></b>
									</td>
								</tr>
								
							</tbody>
						</table>
						</td>
					</tr>
					<tr>
		<td colspan='3' style='background-color:#0071bd; text-align:center; padding:20px 0%'>
&copy; 2020 Studentsgate.in. All rights reserved.</td>
		</tr>
				</tbody>
			</table>
</body>
</html>";
$from="no-reply@sghometuitions.com";
$name=$m_name;
$body="
Hi ".get_symbol($m_name)."\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008\n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.";
if($res != FALSE){
$smtp =$db_cms->send($to_mail, $from, $subject_tem, $mail_body, $name);
}

// After the form data is inserted into the database and the admin email is sent
if ($res == TRUE) {
    // Send Thank You email to the user
    $user_subject = "Thank You for Reaching Us";
    $user_mail_body = "<html>
        <head></head>
        <body>
            <p>Hi " . get_symbol($m_name) . ",</p>
            <p>Thank you for reaching us. Soon we will contact you. For more info, please log on to our website <a href='https://www.sghometuitions.com'>www.sghometuitions.com</a> or you can reach us at 7540020008.</p>
            <p>StudentsGate - A unique solution for all your tuition needs at your doorsteps.</p>
        </body>
    </html>";
    
    // Send the email to the user
    $smtp_user = $db_cms->send($m_email, $from, $user_subject, $user_mail_body, get_symbol($m_name));
    
    // Check if both the admin email and user email were sent successfully
    if ($smtp_user == TRUE) {
        echo "<script>window.location.href='index.php?action=send';</script>";
    } else {
        echo "<script>window.location.href='index.php?action=fail';</script>";
    }
} else {
    echo "<script>window.location.href='index.php?action=fail';</script>";
}

if($smtp == TRUE && $res != FALSE)
{  ?> 
<script>window.location.href='index.php?action=send';</script>

<?php }
else
{ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
} 
}
}
/*Language Coaching Form*/
if($_POST['lang_form_submit']!='')
{ 
// $subject_tem = "Students Gate | Language Coaching Form";
// $track_body=$db_cms->sendtrack($_POST);
// $db_cms->send($track_toemail, $track_fromemail, $subject_tem, $track_body, "Tuition");
$table_lang="tuition_language_coaching";
   $m_city = $db_cms->removeQuote(get_entity($_POST["city5"]));
  $m_learner = $db_cms->removeQuote(get_entity($_POST["learner5"]));
  $m_name = $db_cms->removeQuote(get_entity($_POST["name5"]));
  $m_mob = $db_cms->removeQuote(get_entity($_POST["phone5"]));
  $m_alt_mob = $db_cms->removeQuote(get_entity($_POST["phone5b"]));
  $m_email = $db_cms->removeQuote(get_entity($_POST["email5"]));
  $m_gender = $db_cms->removeQuote(get_entity($_POST["gender5"]));
   $m_qualification = $db_cms->removeQuote(get_entity($_POST["qualification5"]));
  $m_course = $db_cms->removeQuote(get_entity($_POST["course5"]));
  $m_age = $db_cms->removeQuote(get_entity($_POST["age5"]));
   $m_address = $db_cms->removeQuote(get_entity($_POST["address5"]));
  $m_pincode = $db_cms->removeQuote(get_entity($_POST["pincode5"]));
  
  
 $chk_gender = array("Female", "Male");

if (in_array($m_gender, $chk_gender))
{
$gen_value='0';
}
else{
$gen_value='1';
} 

if($m_email != ""){
	
	if(preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$m_email)){
		 $email_chk="0";
	}
	else{
	 	 $email_chk="1";
	}
}
if(preg_match('/^[6-9]{1}[0-9]{9}$/',$m_mob))
{
  $mob_chk="0";	
}
else{
  $mob_chk="1";		
}
if($m_city == ""  || $m_learner == "" || $m_name == "" || $email_chk == "1" || $mob_chk == "1" || $m_mob == "" || $m_gender  == ""  || $m_address  == "" || $m_pincode == "" || $m_course == "" || $m_age== ""){  ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
}else{

  $sql="INSERT INTO $table_lang(`city`,`learners`,`stud_name`,`stud_mob`,`stud_alt_mob`,`email`,`gender`,`qualification`,`language`,`age`,`address`,`pincode`) VALUES ('".$m_city."',
  '".$m_learner."','".$m_name."','".$m_mob."','".$m_alt_mob."','".$m_email."','".$m_gender."','".$m_qualification."','".$m_course."','".$m_age."','".$m_address."','".$m_pincode."')";
 
$res=$db_cms->insert_query_last($sql);
$to_mail="info@sghometuitions.com"; //info@sghometuitions.com
$sql_table="SELECT *,(select web_name from $table_location l where l.web_id=t.city) as city_name FROM $table_lang t WHERE web_id='".$res."' ";
$res_table=$db_cms->select_query_with_row($sql_table);

$subject_tem = "Students Gate | Language Coaching Form";
$mail_body = "<html>
        <head> <meta http-equiv='Content-Type' content='text/html; charset=utf-8' /></head>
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
									<p><b>Here is the application for Language Coaching</b></p>
									</td>
								</tr>
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											<tr><td height='30' align='left'>Name: &nbsp;&nbsp;&nbsp; ".get_symbol($m_name
											)."</td></tr>
											<tr><td height='30' align='left'>Gender: &nbsp;&nbsp;&nbsp;".get_symbol($m_gender)."</td></tr>
											<tr><td height='30' align='left'>Email:&nbsp;&nbsp;&nbsp; ".get_symbol($m_email)."</td></tr>
											<tr>
											<tr><td height='30' align='left'>Phone: &nbsp;&nbsp;&nbsp;".get_symbol($m_mob)."</td></tr>
											<tr><td height='30' align='left'>Alternate Phone: &nbsp;&nbsp;&nbsp;".get_symbol($m_alt_mob)."</td></tr>
											<tr><td height='30' align='left'>Course: &nbsp;&nbsp;&nbsp;".get_symbol($m_course)."</td></tr>
											<tr><td height='30' align='left'>Address: &nbsp;&nbsp;&nbsp;".get_symbol($m_address)."</td></tr>
											<tr><td height='30' align='left'>Pincode: &nbsp;&nbsp;&nbsp;".get_symbol($m_pincode)."</td></tr>
											<tr><td height='30' align='left'>City: &nbsp;&nbsp;&nbsp;".get_symbol($res_table['city_name'])."</td></tr>
											<tr><td height='30' align='left'>No.of.Learners: &nbsp;&nbsp;&nbsp;".get_symbol($m_learner)."</td</tr>
											<tr><td height='30' align='left'>Age: &nbsp;&nbsp;&nbsp;".get_symbol($m_age)."</td</tr>
											
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".get_symbol($m_name)."</p></b>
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
</body>
</html>";
$from="no-reply@sghometuitions.com";
$name=$m_name;
$body="
Hi ".get_symbol($m_name)."\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008\n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.";
if($res != FALSE){
$smtp =$db_cms->send($to_mail, $from, $subject_tem, $mail_body, $name);
}

// After the form data is inserted into the database and the admin email is sent
if ($res == TRUE) {
    // Send Thank You email to the user
    $user_subject = "Thank You for Reaching Us";
    $user_mail_body = "<html>
        <head></head>
        <body>
            <p>Hi " . get_symbol($m_name) . ",</p>
            <p>Thank you for reaching us. Soon we will contact you. For more info, please log on to our website <a href='https://www.sghometuitions.com'>www.sghometuitions.com</a> or you can reach us at 7540020008.</p>
            <p>StudentsGate - A unique solution for all your tuition needs at your doorsteps.</p>
        </body>
    </html>";
    
    // Send the email to the user
    $smtp_user = $db_cms->send($m_email, $from, $user_subject, $user_mail_body, get_symbol($m_name));
    
    // Check if both the admin email and user email were sent successfully
    if ($smtp_user == TRUE) {
        echo "<script>window.location.href='index.php?action=send';</script>";
    } else {
        echo "<script>window.location.href='index.php?action=fail';</script>";
    }
} else {
    echo "<script>window.location.href='index.php?action=fail';</script>";
}

if($smtp == TRUE && $res != FALSE)
{  ?> 
<script>window.location.href='index.php?action=send';</script>

<?php }
else
{ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
} 
}
}

/*International Exam Coaching Form*/
if($_POST['international_form_submit']!='')
{ 
// $subject_tem = "Students Gate | International Exam Coaching Form";
// $track_body=$db_cms->sendtrack($_POST);
// $db_cms->send($track_toemail, $track_fromemail, $subject_tem, $track_body, "Tuition");
$table_int="tuition_international_coaching";
  $m_city = $db_cms->removeQuote(get_entity($_POST["city4"]));
  $m_learner = $db_cms->removeQuote(get_entity($_POST["learner4"]));
  $m_name = $db_cms->removeQuote(get_entity($_POST["name4"]));
  $m_mob = $db_cms->removeQuote(get_entity($_POST["phone4"]));
  $m_alt_mob = $db_cms->removeQuote(get_entity($_POST["phone4b"]));
  $m_email = $db_cms->removeQuote(get_entity($_POST["email4"]));
  $m_gender = $db_cms->removeQuote(get_entity($_POST["gender4"]));
  $m_qualification = $db_cms->removeQuote(get_entity($_POST["qualification4"]));
  $m_course = $db_cms->removeQuote(get_entity($_POST["course4"]));
   $m_address = $db_cms->removeQuote(get_entity($_POST["address4"]));
  $m_pincode = $db_cms->removeQuote(get_entity($_POST["pincode4"]));
  
  
 $chk_gender = array("Female", "Male");

if (in_array($m_gender, $chk_gender))
{
$gen_value='0';
}
else{
$gen_value='1';
} 
 
if($m_email != ""){
	
	if(preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$m_email)){
		$email_chk="0";
	}
	else{
	 	$email_chk="1";
	}
}
if(preg_match('/^[6-9]{1}[0-9]{9}$/',$m_mob))
{
 $mob_chk="0";	
}
else{
 $mob_chk="1";		
}
if($m_city == ""  || $m_learner == "" || $m_name == "" || $email_chk == "1" || $mob_chk == "1" || $m_mob == "" || $m_gender  == ""  || $m_qualification == ""  || $m_address  == "" || $m_pincode == "" || $m_course == ""){ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
}else{
  $sql="INSERT INTO $table_int(`city`,`learners`,`stud_name`,`stud_mob`,`stud_alt_mob`,`email`,`gender`,`qualification`,`examination`,`address`,`pincode`) VALUES ('".$m_city."',
  '".$m_learner."','".$m_name."','".$m_mob."','".$m_alt_mob."','".$m_email."','".$m_gender."','".$m_qualification."','".$m_course."','".$m_address."','".$m_pincode."')";
 
$res=$db_cms->insert_query_last($sql);
$to_mail="info@sghometuitions.com"; //info@sghometuitions.com
$sql_table="SELECT *,(select web_name from $table_location l where l.web_id=t.city) as city_name FROM $table_int t WHERE web_id='".$res."' ";
$res_table=$db_cms->select_query_with_row($sql_table);
$subject_tem = "Students Gate | International Exam Coaching Form";
$mail_body = "<html>
        <head> <meta http-equiv='Content-Type' content='text/html; charset=utf-8' /></head>
        <body>
		<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%'>
	   <tbody>
		<tr>
			<td style='background-color:#f6f5f1'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:70%; margin-top:60px; margin-bottom:60px;border:1px solid #dedede;'>
				<tbody>
					<tr>
						<td colspan='3' style='background-color:#0071bd; text-align:center; padding:10px 0%'><img src='http://www.sghometuitions.com/images/logo.png' alt='logo' style='padding:20px;'/></td>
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
									<p><b>
										Here is the application for International Exam Coaching</b></p>
									</td>
								</tr>
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											<tr><td height='30' align='left'>Name: &nbsp;&nbsp;&nbsp; ".get_symbol($m_name)."</td></tr>
											<tr><td height='30' align='left'>Gender: &nbsp;&nbsp;&nbsp;".get_symbol($m_gender)."</td></tr>
											<tr><td height='30' align='left'>Email:&nbsp;&nbsp;&nbsp; ".get_symbol($m_email)."</td></tr>
											<tr>
											<tr><td height='30' align='left'>Phone: &nbsp;&nbsp;&nbsp;".get_symbol($m_mob)."</td></tr>
											<tr><td height='30' align='left'>Alternate Phone: &nbsp;&nbsp;&nbsp;".get_symbol($m_alt_mob)."</td></tr>
											<tr><td height='30' align='left'>Examination: &nbsp;&nbsp;&nbsp;".get_symbol($m_course)."</td></tr>
											<tr><td height='30' align='left'>Qualification: &nbsp;&nbsp;&nbsp;".get_symbol($m_qualification)."</td></tr>
											<tr><td height='30' align='left'>Address: &nbsp;&nbsp;&nbsp;".get_symbol($m_address)."</td></tr>
											<tr><td height='30' align='left'>Pincode: &nbsp;&nbsp;&nbsp;".get_symbol($m_pincode)."</td></tr>
											<tr><td height='30' align='left'>City: &nbsp;&nbsp;&nbsp;".get_symbol($res_table['city_name'])."</td></tr>
											<tr><td height='30' align='left'>No.of.Learners: &nbsp;&nbsp;&nbsp;".get_symbol($m_learner)."</td</tr>
											
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".get_symbol($m_name)."</p></b>
									</td>
								</tr>
								
							</tbody>
						</table>
						</td>
					</tr>
					<tr>
		<td colspan='3' style='background-color:#0071bd; text-align:center; padding:20px 0%'>
&copy; 2020 Studentsgate.in. All rights reserved.</td>
		</tr>
				</tbody>
			</table>
</body>
</html>";
$from="no-reply@sghometuitions.com";
$name=$m_name;
$body="
Hi ".get_symbol($m_name)."\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008\n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.";
if($res != FALSE){
$smtp =$db_cms->send($to_mail, $from, $subject_tem, $mail_body, $name);
}

// After the form data is inserted into the database and the admin email is sent
if ($res == TRUE) {
    // Send Thank You email to the user
    $user_subject = "Thank You for Reaching Us";
    $user_mail_body = "<html>
        <head></head>
        <body>
            <p>Hi " . get_symbol($m_name) . ",</p>
            <p>Thank you for reaching us. Soon we will contact you. For more info, please log on to our website <a href='https://www.sghometuitions.com'>www.sghometuitions.com</a> or you can reach us at 7540020008.</p>
            <p>StudentsGate - A unique solution for all your tuition needs at your doorsteps.</p>
        </body>
    </html>";
    
    // Send the email to the user
    $smtp_user = $db_cms->send($m_email, $from, $user_subject, $user_mail_body, get_symbol($m_name));
    
    // Check if both the admin email and user email were sent successfully
    if ($smtp_user == TRUE) {
        echo "<script>window.location.href='index.php?action=send';</script>";
    } else {
        echo "<script>window.location.href='index.php?action=fail';</script>";
    }
} else {
    echo "<script>window.location.href='index.php?action=fail';</script>";
}
if($smtp == TRUE && $res != FALSE)
{  ?> 
<script>window.location.href='index.php?action=send';</script>

<?php }
else
{ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
} 
}
}

/*Entrance Exam Coaching Form*/
if($_POST['entrance_form_submit']!='')
{ 
// $subject_tem = "Students Gate | Entrance Exam Coaching Form";
// $track_body=$db_cms->sendtrack($_POST);
// $db_cms->send($track_toemail, $track_fromemail, $subject_tem, $track_body, "Tuition");
$table_ent="tuition_entrance_coaching";
  $m_city = $db_cms->removeQuote(get_entity($_POST["city3"]));
  $m_learner = $db_cms->removeQuote(get_entity($_POST["learner3"]));
  $m_name = $db_cms->removeQuote(get_entity($_POST["name3"]));
  $m_mob = $db_cms->removeQuote(get_entity($_POST["phone3"]));
  $m_alt_mob = $db_cms->removeQuote(get_entity($_POST["phone3b"]));
  $m_email = $db_cms->removeQuote(get_entity($_POST["email3"]));
  $m_gender = $db_cms->removeQuote(get_entity($_POST["gender3"]));
  $m_qualification = $db_cms->removeQuote(get_entity($_POST["qualification3"]));
  $m_course = $db_cms->removeQuote(get_entity($_POST["course3"]));
   $m_address = $db_cms->removeQuote(get_entity($_POST["address3"]));
  $m_pincode = $db_cms->removeQuote(get_entity($_POST["pincode3"]));
  
  
 $chk_gender = array("Female", "Male");

if (in_array($m_gender, $chk_gender))
{
$gen_value='0';
}
else{
$gen_value='1';
} 

if($m_email != ""){
	
	if(preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$m_email)){
		$email_chk="0";
	}
	else{
	 	$email_chk="1";
	}
}
if(preg_match('/^[6-9]{1}[0-9]{9}$/',$m_mob))
{
 $mob_chk="0";	
}
else{
 $mob_chk="1";		
}
if($m_city == ""  || $m_learner == "" || $m_name == "" || $email_chk == "1" || $mob_chk == "1" || $m_mob == "" || $m_gender  == ""   || $m_address  == "" || $m_pincode == ""){ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
}else{
  
  $sql="INSERT INTO $table_ent(`city`,`learners`,`stud_name`,`stud_mob`,`stud_alt_mob`,`email`,`gender`,`qualification`,`examination`,`address`,`pincode`) VALUES ('".$m_city."',
  '".$m_learner."','".$m_name."','".$m_mob."','".$m_alt_mob."','".$m_email."','".$m_gender."','".$m_qualification."','".$m_course."','".$m_address."','".$m_pincode."')";
 
$res=$db_cms->insert_query_last($sql);
$to_mail="info@sghometuitions.com"; //info@sghometuitions.com
$sql_table="SELECT *,(select web_name from $table_location l where l.web_id=t.city) as city_name FROM $table_ent t WHERE web_id='".$res."' ";
$res_table=$db_cms->select_query_with_row($sql_table);
$subject_tem = "Students Gate | Entrance Exam Coaching Form";
$mail_body = "<html>
        <head> <meta http-equiv='Content-Type' content='text/html; charset=utf-8' /></head>
        <body>
		<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%'>
	   <tbody>
		<tr>
			<td style='background-color:#f6f5f1'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:70%; margin-top:60px; margin-bottom:60px;border:1px solid #dedede;'>
				<tbody>
					<tr>
						<td colspan='3' style='background-color:#0071bd; text-align:center; padding:10px 0%'><img src='http://www.sghometuitions.com/images/logo.png' alt='logo' style='padding:20px;'/></td>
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
									<p><b>Here is the application for  Entrance Exam Coaching</b></p>
									</td>
								</tr>
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											<tr><td height='30' align='left'>Name: &nbsp;&nbsp;&nbsp; ".get_symbol($m_name)."</td></tr>
											<tr><td height='30' align='left'>Gender: &nbsp;&nbsp;&nbsp;".get_symbol($m_gender)."</td></tr>
											<tr><td height='30' align='left'>Email:&nbsp;&nbsp;&nbsp; ".get_symbol($m_email)."</td></tr>
											<tr><td height='30' align='left'>Phone: &nbsp;&nbsp;&nbsp;".get_symbol($m_mob)."</td></tr>
											<tr><td height='30' align='left'>Alternate Phone: &nbsp;&nbsp;&nbsp;".get_symbol($m_alt_mob)."</td></tr>
											<tr><td height='30' align='left'>Course: &nbsp;&nbsp;&nbsp; ".get_symbol($m_course)."</td></tr>
											<tr><td height='30' align='left'>Address: &nbsp;&nbsp;&nbsp;".get_symbol($m_address)."</td></tr>
											<tr><td height='30' align='left'>Pincode: &nbsp;&nbsp;&nbsp;".get_symbol($m_pincode)."</td></tr>
											<tr><td height='30' align='left'>City: &nbsp;&nbsp;&nbsp;".get_symbol($res_table['city_name'])."</td></tr>
											<tr><td height='30' align='left'>No.of.Learners: &nbsp;&nbsp;&nbsp;".get_symbol($m_learner)."</td</tr>
											
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".$m_name."</p></b>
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
</body>
</html>";
$from="no-reply@sghometuitions.com";
$name=$m_name;
$body="
Hi ".get_symbol($m_name)."\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008\n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.";
if($res != FALSE){
$smtp =$db_cms->send($to_mail, $from, $subject_tem, $mail_body, $name);
}
// After the form data is inserted into the database and the admin email is sent
if ($res == TRUE) {
    // Send Thank You email to the user
    $user_subject = "Thank You for Reaching Us";
    $user_mail_body = "<html>
        <head></head>
        <body>
            <p>Hi " . get_symbol($m_name) . ",</p>
            <p>Thank you for reaching us. Soon we will contact you. For more info, please log on to our website <a href='https://www.sghometuitions.com'>www.sghometuitions.com</a> or you can reach us at 7540020008.</p>
            <p>StudentsGate - A unique solution for all your tuition needs at your doorsteps.</p>
        </body>
    </html>";
    
    // Send the email to the user
    $smtp_user = $db_cms->send($m_email, $from, $user_subject, $user_mail_body, get_symbol($m_name));
    
    // Check if both the admin email and user email were sent successfully
    if ($smtp_user == TRUE) {
        echo "<script>window.location.href='index.php?action=send';</script>";
    } else {
        echo "<script>window.location.href='index.php?action=fail';</script>";
    }
} else {
    echo "<script>window.location.href='index.php?action=fail';</script>";
}
if($smtp == TRUE && $res != FALSE)
{  ?> 
<script>window.location.href='index.php?action=send';</script>

<?php }
else
{ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
} 
}
}
/*College Coaching Form*/
if($_POST['college_form_submit']!='')
{ 
// $subject_tem = "Students Gate | College Coaching Form";
// $track_body=$db_cms->sendtrack($_POST);
// $db_cms->send($track_toemail, $track_fromemail, $subject_tem, $track_body, "Tuition");
$table_col="tuition_college_coaching";
  $m_city = $db_cms->removeQuote(get_entity($_POST["city2"]));
  $m_learner = $db_cms->removeQuote(get_entity($_POST["learner2"]));
  $m_name = $db_cms->removeQuote(get_entity($_POST["name2"]));
  $m_mob = $db_cms->removeQuote(get_entity($_POST["phone2"]));
  $m_alt_mob = $db_cms->removeQuote(get_entity($_POST["phone2b"]));
  $m_email = $db_cms->removeQuote(get_entity($_POST["email2"]));
  $m_gender = $db_cms->removeQuote(get_entity($_POST["gender2"]));
  $m_degree = $db_cms->removeQuote(get_entity($_POST["qualification2"]));
  $m_specification = $db_cms->removeQuote(get_entity($_POST["department2"]));
  $m_focus = $db_cms->removeQuote(get_entity($_POST["focus2"]));
   $m_address = $db_cms->removeQuote(get_entity($_POST["address2"]));
  $m_pincode = $db_cms->removeQuote(get_entity($_POST["pincode2"]));
  
   
 $chk_gender = array("Female", "Male");

if (in_array($m_gender, $chk_gender))
{
$gen_value='0';
}
else{
$gen_value='1';
} 

if($m_email != ""){
	
	if(preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$m_email)){
		$email_chk="0";
	}
	else{
	 	$email_chk="1";
	}
}
if(preg_match('/^[6-9]{1}[0-9]{9}$/',$m_mob))
{
 $mob_chk="0";	
}
else{
 $mob_chk="1";		
}
if($m_city == "" || $m_learner == ""  || $m_name == "" || $email_chk == "1" || $mob_chk == "1" || $m_mob == "" || $m_gender  == "" || $m_degree == "" || $m_specification == "" || $m_focus == "" || $m_address  == "" || $m_pincode == ""){ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
}else{

  $sql="INSERT INTO $table_col(`city`,`learners`,`stud_name`,`stud_mob`,`stud_alt_mob`,`email`,`gender`,`degree`,`specification`,`studfocus`,`address`,`pincode`) VALUES ('".$m_city."',
  '".$m_learner."','".$m_name."','".$m_mob."','".$m_alt_mob."','".$m_email."','".$m_gender."','".$m_degree."', '".$m_specification."', '".$m_focus."','".$m_address."','".$m_pincode."')";
 
$res=$db_cms->insert_query_last($sql);
$to_mail="info@sghometuitions.com"; //info@sghometuitions.com
$sql_table="SELECT *,(select web_name from $table_location l where l.web_id=t.city) as city_name FROM $table_col t WHERE web_id='".$res."' ";
$res_table=$db_cms->select_query_with_row($sql_table);
$subject_tem = "Students Gate | College Coaching Form";
$mail_body = "<html>
        <head> <meta http-equiv='Content-Type' content='text/html; charset=utf-8' /></head>
        <body>
		<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%'>
	   <tbody>
		<tr>
			<td style='background-color:#f6f5f1'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:70%; margin-top:60px; margin-bottom:60px;border:1px solid #dedede;'>
				<tbody>
					<tr>
						<td colspan='3' style='background-color:#0071bd; text-align:center; padding:10px 0%'><img src='http://www.sghometuitions.com/images/logo.png' alt='logo' style='padding:20px;'/></td>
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
									<p><b>Here is the application for College Coaching </b></p>
									</td>
								</tr>
								
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											<tr><td height='30' align='left'>Name: &nbsp;&nbsp;&nbsp; ".get_symbol($m_name)."</td></tr>
											<tr><td height='30' align='left'>Gender: &nbsp;&nbsp;&nbsp;".get_symbol($m_gender)."</td></tr>
											<tr><td height='30' align='left'>Email:&nbsp;&nbsp;&nbsp; ".get_symbol($m_email)."</td></tr>
											<tr>
											<tr><td height='30' align='left'>Phone: &nbsp;&nbsp;&nbsp;".get_symbol($m_mob)."</td></tr>
											<tr><td height='30' align='left'>Alternate Phone: </b>".get_symbol($m_alt_mob)."</td><?tr>
											<tr><td height='30' align='left'>Degree:&nbsp;&nbsp;&nbsp; ".get_symbol($m_degree)."</td></tr>
											<tr><td height='30' align='left'>Specification: &nbsp;&nbsp;&nbsp;".get_symbol($m_specification)."</td></tr>
											<tr><td height='30' align='left'>Address: &nbsp;&nbsp;&nbsp;".get_symbol($m_address)."</td></tr>
											<tr><td height='30' align='left'>Pincode: &nbsp;&nbsp;&nbsp;".get_symbol($m_pincode)."</td></tr>
											<tr><td height='30' align='left'>City: &nbsp;&nbsp;&nbsp;".get_symbol($res_table['city_name'])."</td></tr>
											<tr><td height='30' align='left'>No.of.Learners: &nbsp;&nbsp;&nbsp;".get_symbol($m_learner)."</td</tr>
											<tr><td height='30' align='left'>What must be focused: &nbsp;&nbsp;&nbsp;".get_symbol($m_focus)."</td</tr>
											
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".$m_name."</p></b>
									</td>
								</tr>
								
							</tbody>
						</table>
						</td>
					</tr>
					<tr>
		<td colspan='3' style='background-color:#0071bd; text-align:center; padding:20px 0%'>
&copy; 2020 Studentsgate.in. All rights reserved.</td>
		</tr>
				</tbody>
			</table>
</body>
</html>";
$from="no-reply@sghometuitions.com";
$name=$m_name;
$body="
Hi ".get_symbol($m_name)."\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008\n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.";
if($res != FALSE){
$smtp =$db_cms->send($to_mail, $from, $subject_tem, $mail_body, $name);
}

// After the form data is inserted into the database and the admin email is sent
if ($res == TRUE) {
    // Send Thank You email to the user
    $user_subject = "Thank You for Reaching Us";
    $user_mail_body = "<html>
        <head></head>
        <body>
            <p>Hi " . get_symbol($m_name) . ",</p>
            <p>Thank you for reaching us. Soon we will contact you. For more info, please log on to our website <a href='https://www.sghometuitions.com'>www.sghometuitions.com</a> or you can reach us at 7540020008.</p>
            <p>StudentsGate - A unique solution for all your tuition needs at your doorsteps.</p>
        </body>
    </html>";
    
    // Send the email to the user
    $smtp_user = $db_cms->send($m_email, $from, $user_subject, $user_mail_body, get_symbol($m_name));
    
    // Check if both the admin email and user email were sent successfully
    if ($smtp_user == TRUE) {
        echo "<script>window.location.href='index.php?action=send';</script>";
    } else {
        echo "<script>window.location.href='index.php?action=fail';</script>";
    }
} else {
    echo "<script>window.location.href='index.php?action=fail';</script>";
}

if($smtp == TRUE && $res != FALSE)
{  ?> 
<script>window.location.href='index.php?action=send';</script>

<?php }
else
{ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
} 
}
}


/*Career Form*/
if($_POST['career_form_submit']!='')
{ 
// $subject_tem = "Students Gate | Career Coaching Form";
// $track_body=$db_cms->sendtrack($_POST);
// $db_cms->send($track_toemail, $track_fromemail, $subject_tem, $track_body, "Tuition");
$table_career="tuition_career_coaching";
  $m_city = $db_cms->removeQuote(get_entity($_POST["city8"]));
  $m_name = $db_cms->removeQuote(get_entity($_POST["name8"]));
  $m_mob = $db_cms->removeQuote(get_entity($_POST["phone8"]));
  $m_alt_mob = $db_cms->removeQuote(get_entity($_POST["phone8b"]));
  $m_email = $db_cms->removeQuote(get_entity($_POST["email8"]));
  $m_gender = $db_cms->removeQuote(get_entity($_POST["gender8"]));
  $m_age = $db_cms->removeQuote(get_entity($_POST["age8"]));
  $m_address = $db_cms->removeQuote(get_entity($_POST["address8"]));
  $m_pincode = $db_cms->removeQuote(get_entity($_POST["pincode8"]));
  $m_service = $db_cms->removeQuote(get_entity($_POST["service8"]));
  
  
  
 $chk_gender = array("Female", "Male");

if (in_array($m_gender, $chk_gender))
{
$gen_value='0';
}
else{
$gen_value='1';
} 

if($m_email != ""){
	
	if(preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/',$m_email)){
		$email_chk="0";
	}
	else{
	 	$email_chk="1";
	}
}
if(preg_match('/^[6-9]{1}[0-9]{9}$/',$m_mob))
{
 $mob_chk="0";	
}
else{
 $mob_chk="1";		
}
if($m_city == ""   || $m_name == "" || $email_chk == "1" || $mob_chk == "1" || $m_mob == "" || $m_gender  == "" || $m_age == "" || $m_service == ""  || $m_address  == "" || $m_pincode == ""){ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
}else{
  
   $sql="INSERT INTO $table_career(`city`,`name`,`phone_no`,`alt_phone_no`,`email`,`age`,`gender`,`address`,`pincode`,`service`) VALUES ('".$m_city."','".$m_name."','".$m_mob."','".$m_alt_mob."','".$m_email."','".$m_age."','".$m_gender."','".$m_address."','".$m_pincode."','".$m_service."')"; 
 
$res=$db_cms->insert_query_last($sql);
$to_mail="info@sghometuitions.com"; //info@sghometuitions.com
$sql_table="SELECT *,(select web_name from $table_location l where l.web_id=t.city) as city_name FROM $table_career t WHERE web_id='".$res."' "; 
$res_table=$db_cms->select_query_with_row($sql_table);


$subject_tem = "Students Gate | Career Coaching Form";
$mail_body = "<html>
        <head> <meta http-equiv='Content-Type' content='text/html; charset=utf-8' /></head>
        <body>
				<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%'>
	   <tbody>
		<tr>
			<td style='background-color:#f6f5f1'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:70%; margin-top:60px; margin-bottom:60px;border:1px solid #dedede;'>
				<tbody>
					<tr>
						<td colspan='3' style='background-color:#0071bd; text-align:center; padding:10px 0%'><img src='http://www.sghometuitions.com/images/logo.png' alt='logo' style='padding:20px;'/></td>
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
									<p><b>Here is the application for Career Coaching</b></p>
									</td>
								</tr>
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											<tr><td height='30' align='left'>Name:&nbsp;&nbsp;&nbsp;  ".get_symbol($m_name)."</td></tr>
											<tr><td height='30' align='left'>Gender:&nbsp;&nbsp;&nbsp; ".get_symbol($m_gender)."</td></tr>
											<tr><td height='30' align='left'>Email:&nbsp;&nbsp;&nbsp; ".get_symbol($m_email)."</td></tr>
											<tr>
											<tr><td height='30' align='left'>Phone:&nbsp;&nbsp;&nbsp; ".get_symbol($m_mob)."</td></tr>
											<tr><td height='30' align='left'>Alternate Phone:&nbsp;&nbsp;&nbsp; ".get_symbol($m_alt_mob)."</td></tr>
											<tr><td height='30' align='left'>Age:&nbsp;&nbsp;&nbsp;</b> ".get_symbol($m_age)."</td></tr>
											<tr><td height='30' align='left'>Address: &nbsp;&nbsp;&nbsp;".get_symbol($m_address)."</td></tr>
											<tr><td height='30' align='left'>Pincode: &nbsp;&nbsp;&nbsp;".get_symbol($m_pincode)."</td></tr>
											<tr><td height='30' align='left'>City: &nbsp;&nbsp;&nbsp;".get_symbol($res_table['city_name'])."</td></tr>
											<tr><td height='30' align='left'>Service Required For: &nbsp;&nbsp;&nbsp;".get_symbol($m_service)."</td</tr>
											
											
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".$m_name."</p></b>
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
$from="no-reply@sghometuitions.com";
$name=$m_name; 
$body="
Hi ".get_symbol($m_name)."\n
Thank you for reaching us.  Soon we will contact you.  For more info please log on to our website www.sghometuitions.com  also you can reach us 7540020008\n
StudentsGate - A unique solution for all your tuition needs at your doorsteps.";
if($res != FALSE){
$smtp =$db_cms->send($to_mail, $from, $subject_tem, $mail_body, $name);
}
// After the form data is inserted into the database and the admin email is sent
if ($res == TRUE) {
    // Send Thank You email to the user
    $user_subject = "Thank You for Reaching Us";
    $user_mail_body = "<html>
        <head></head>
        <body>
            <p>Hi " . get_symbol($m_name) . ",</p>
            <p>Thank you for reaching us. Soon we will contact you. For more info, please log on to our website <a href='https://www.sghometuitions.com'>www.sghometuitions.com</a> or you can reach us at 7540020008.</p>
            <p>StudentsGate - A unique solution for all your tuition needs at your doorsteps.</p>
        </body>
    </html>";
    
    // Send the email to the user
    $smtp_user = $db_cms->send($m_email, $from, $user_subject, $user_mail_body, get_symbol($m_name));
    
    // Check if both the admin email and user email were sent successfully
    if ($smtp_user == TRUE) {
        echo "<script>window.location.href='index.php?action=send';</script>";
    } else {
        echo "<script>window.location.href='index.php?action=fail';</script>";
    }
} else {
    echo "<script>window.location.href='index.php?action=fail';</script>";
}
if($smtp == TRUE && $res != FALSE)
{  ?> 
 <script>window.location.href='index.php?action=send';</script>

<?php }
else
{ ?>
<script>window.location.href='index.php?action=fail';</script>
<?php
} 
}
}
 


