<html>
<head><link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i,600&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:400,700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
</head>
<?php
include('lib/config.php');

if(isset($_REQUEST["contact_form_Submit"]) && ($_POST['token']==$_REQUEST['token']))
{ 
$name=$_REQUEST['txt_Name'];
$mobile=$_REQUEST['txt_Phone'];
$email=$_REQUEST['txt_Email'];
$message=$_REQUEST['txt_Msg'];
$table_contact="`".DB_PREFIX."_contact_form`";
$sql="INSERT INTO $table_contact(`t_name`,`t_email`,`t_phone`,`t_comments`) VALUES ('".$name."',
'".$email."','".$mobile."','".$message."')";
$res = $db_cms->update_query($sql);
$subject = "Contact Form | Toronto Addiction Treatment Clinics";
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
						<td colspan='3' style='background-color:white; text-align:center; padding:10px 0%'><img alt='logo' src='http://www.nskfix.com/dev/tatc/images/logo-header.png' style='padding:20px;'/></td>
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
											<tr><td height='30' align='left'>Name:&nbsp;&nbsp;&nbsp;  ".$name."</td></tr>
											
											<tr><td height='30' align='left'>Email:&nbsp;&nbsp;&nbsp; ".$email."</td></tr>
											<tr>
											<tr><td height='30' align='left'>Phone:&nbsp;&nbsp;&nbsp; ".$mobile."</td></tr>
											<tr><td height='30' align='left'>Comments:&nbsp;&nbsp;&nbsp; ".$message."</td></tr>
											<tr>
											
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									<b><p>Thanks &amp; Regards ,</p>
									<p>".$name."</p></b>
									</td>
								</tr>
								
							</tbody>
						</table>
						</td>
					</tr>
					<tr>
		<td colspan='3' style='background-color:white; text-align:center; padding:20px 0%'></td>
		</tr>
				</tbody>
			</table>
			</td>
		</tr>
	</tbody>
</table>
</body>
</html>";
/*$to_mail=$res_mail[0]['web_email'];*/
$to_mail=$res_setting[0]['t_email'];
$from=$email;
$smtp =$db_cms->send($to_mail, $from, $subject, $mail_body, $name);
if($smtp == TRUE)
{  ?> 
<script>window.location.href='contactus.php?action=send';</script>
<?php }
else
{ ?>
<script>window.location.href='contactus.php?action=fail';</script>
<?php
} 
}

if(isset($_REQUEST["form_submit"]))
{ 
$name1=$_REQUEST['txt_Name1'];
$email1=$_REQUEST['txt_Email1'];
$email2=$_REQUEST['txt_Email2'];
$table_url="`".DB_PREFIX."_url_form`";
$sql="INSERT INTO $table_url(`t_name`,`t_email`,`t_femail`) VALUES ('".$name1."',
'".$email1."','".$email2."')";
$res = $db_cms->update_query($sql);
$subject = "Website recommendation | Toronto Addiction Treatment Clinics";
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
						<td colspan='3' style='background-color:white; text-align:center; padding:10px 0%'><img alt='logo' src='http://www.nskfix.com/dev/tatc/images/logo-header.png' style='padding:20px;'/></td>
					</tr>
					<tr>
						<td style='background-color:#ffffff'>
						<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:80%;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif; font-size: 13px;'>
							<tbody>
								
								<tr>
									<td height='30px'  style='vertical-align:center;font-size: 14px;'>
									<p><b></b></p>
									</td>
								</tr>
								<tr>
									<td> 
										<table align='center' border='0' cellpadding='0' cellspacing='0' style='width:100%; border-collapse: collapse; '>
											<tr><td height='30' align='left'>  
											
											 ".$name1."  recommended you the following site <a href='http://www.tatchealth.com/' target='_blank' data-saferedirecturl='https://www.google.com/url?q=http://www.tatchealth.com/&amp;source=gmail&amp;ust=1582268007053000&amp;usg=AFQjCNHD16rCCZe71SX2SkvGbNp-HasPHA'>http://www.tatchealth.com/</a>
											</td></tr>
									</table>
									</td>
								</tr>
								<tr>
									<td height='100' style='vertical-align:middle'>
									
									</td>
								</tr>
							</tbody>
						</table>
						</td>
					</tr>
					<tr>
		<td colspan='3' style='background-color:white; text-align:center; padding:20px 0%'></td>
		</tr>
				</tbody>
			</table>
			</td>
		</tr>
	</tbody>
</table>
</body>
</html>";
/*$to_mail=$res_mail[0]['web_email'];*/
$to_mail=$email2;
$from=$email1;
$smtp =$db_cms->send($to_mail, $from, $subject, $mail_body, $name);
if($smtp == TRUE)
{  ?> 
<script>window.location.href='index.php';</script>
<?php }
else
{ ?>
<script>window.location.href='index.php';</script>
<?php
} 
}

